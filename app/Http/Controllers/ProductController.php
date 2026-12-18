<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::with(['category', 'images'])
            ->orderByDesc('product_id')
            ->get();

        return view('admin.products.index', compact('products'));
    }

    public function create(): View
    {
        $categories = Category::where('status', 'Active')
            ->orderBy('category_name')
            ->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'description'  => 'nullable|string',
            'category_id'  => 'required|exists:categories,category_id',
            'price'        => 'required|numeric|min:0',
            'stock'        => 'required|integer|min:0',
            'status'       => 'required|in:Available,Unavailable',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'images'       => 'nullable|array|max:10',
            'images.*'     => 'image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'images.max'        => 'Maksimal upload 10 gambar sekaligus.',
            'images.*.image'    => 'Setiap file yang diunggah harus berupa gambar.',
            'images.*.mimes'    => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'images.*.max'      => 'Ukuran setiap gambar maksimal 5 MB.',
        ]);

        $uploadedFiles = $this->collectUploadedImages($request);

        DB::transaction(function () use ($validated, $uploadedFiles) {
            $product = Product::create([
                'product_name' => trim($validated['product_name']),
                'description'  => $validated['description'] ?? null,
                'category_id'  => $validated['category_id'],
                'price'        => $validated['price'],
                'stock'        => $validated['stock'],
                'status'       => $validated['status'],
                'image'        => null,
            ]);

            $firstPath = null;

            foreach ($uploadedFiles as $index => $file) {
                $path = $file->store('products', 'public');
                if ($firstPath === null) {
                    $firstPath = $path;
                }

                ProductImage::create([
                    'product_id' => $product->product_id,
                    'image_path' => $path,
                    'is_primary' => $index === 0,
                    'sort_order' => $index,
                ]);
            }

            if ($firstPath !== null) {
                $product->update(['image' => $firstPath]);
            }
        });

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    public function show(string $id): RedirectResponse
    {
        return redirect()->route('products.edit', $id);
    }

    public function edit(string $id): View
    {
        $product = Product::with('images')->findOrFail($id);

        $categories = Category::where('status', 'Active')
            ->orderBy('category_name')
            ->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $validated = $request->validate([
            'product_name'    => 'required|string|max:255',
            'description'     => 'nullable|string',
            'category_id'     => 'required|exists:categories,category_id',
            'price'           => 'required|numeric|min:0',
            'stock'           => 'required|integer|min:0',
            'status'          => 'required|in:Available,Unavailable',
            'image'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'images'          => 'nullable|array|max:10',
            'images.*'        => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            'delete_images'   => 'nullable|array',
            'delete_images.*' => 'integer',
        ], [
            'images.max'     => 'Maksimal upload 10 gambar sekaligus.',
            'images.*.image' => 'Setiap file yang diunggah harus berupa gambar.',
            'images.*.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'images.*.max'   => 'Ukuran setiap gambar maksimal 5 MB.',
        ]);

        $product = Product::with('images')->findOrFail($id);
        $uploadedFiles = $this->collectUploadedImages($request);
        $deleteImageIds = $request->input('delete_images', []);

        DB::transaction(function () use ($product, $validated, $uploadedFiles, $deleteImageIds) {
            $product->update([
                'product_name' => trim($validated['product_name']),
                'description'  => $validated['description'] ?? null,
                'category_id'  => $validated['category_id'],
                'price'        => $validated['price'],
                'stock'        => $validated['stock'],
                'status'       => $validated['status'],
            ]);

            // Hapus gambar yang ditandai untuk dihapus
            if (! empty($deleteImageIds)) {
                $imagesToDelete = $product->images()
                    ->whereIn('image_id', $deleteImageIds)
                    ->get();

                foreach ($imagesToDelete as $img) {
                    $this->deletePhysicalFile($img->image_path);
                    $img->delete();
                }
            }

            // Tambahkan gambar baru (multiple file upload)
            $nextSort = (int) ($product->images()->max('sort_order') ?? -1) + 1;
            $hasPrimary = $product->images()->where('is_primary', true)->exists();

            foreach ($uploadedFiles as $offset => $file) {
                $path = $file->store('products', 'public');
                $isPrimary = ! $hasPrimary && $offset === 0;

                ProductImage::create([
                    'product_id' => $product->product_id,
                    'image_path' => $path,
                    'is_primary' => $isPrimary,
                    'sort_order' => $nextSort + $offset,
                ]);

                if ($isPrimary) {
                    $hasPrimary = true;
                }
            }

            $this->syncPrimaryImage($product);
        });

        return redirect()->route('products.edit', $product->product_id)
            ->with('success', 'Produk dan galeri gambar berhasil diperbarui!');
    }

    public function destroyImage(string $productId, string $imageId): RedirectResponse
    {
        $product = Product::findOrFail($productId);
        $image = ProductImage::where('product_id', $product->product_id)
            ->where('image_id', $imageId)
            ->firstOrFail();

        DB::transaction(function () use ($product, $image) {
            $this->deletePhysicalFile($image->image_path);
            $image->delete();

            $this->syncPrimaryImage($product);
        });

        return redirect()->route('products.edit', $product->product_id)
            ->with('success', 'Gambar produk berhasil dihapus.');
    }

    public function setPrimaryImage(string $productId, string $imageId): RedirectResponse
    {
        $product = Product::findOrFail($productId);
        $image = ProductImage::where('product_id', $product->product_id)
            ->where('image_id', $imageId)
            ->firstOrFail();

        DB::transaction(function () use ($product, $image) {
            $product->images()->update(['is_primary' => false]);
            $image->update(['is_primary' => true]);
            $product->update(['image' => $image->image_path]);
        });

        return redirect()->route('products.edit', $product->product_id)
            ->with('success', 'Gambar utama produk berhasil diperbarui.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $product = Product::with('images')->findOrFail($id);

        if ($product->orderDetails()->exists()) {
            return redirect()->route('products.index')
                ->with('error', 'Produk tidak dapat dihapus karena sudah ada dalam riwayat pesanan. Ubah status produk menjadi Unavailable.');
        }

        $pathsToDelete = $product->images->pluck('image_path')->all();
        if ($product->image && ! in_array($product->image, $pathsToDelete, true)) {
            $pathsToDelete[] = $product->image;
        }

        $product->delete();

        foreach ($pathsToDelete as $path) {
            $this->deletePhysicalFile($path);
        }

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }

    private function collectUploadedImages(Request $request): array
    {
        $files = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                if ($file && $file->isValid()) {
                    $files[] = $file;
                }
            }
        }

        if ($request->hasFile('image')) {
            $single = $request->file('image');
            if ($single && $single->isValid()) {
                $files[] = $single;
            }
        }

        return $files;
    }

    private function syncPrimaryImage(Product $product): void
    {
        $remaining = $product->images()->orderByDesc('is_primary')->orderBy('sort_order')->orderBy('image_id')->get();

        if ($remaining->isEmpty()) {
            $product->update(['image' => null]);

            return;
        }

        $primary = $remaining->firstWhere('is_primary', true) ?? $remaining->first();

        if (! $primary->is_primary) {
            $primary->update(['is_primary' => true]);
        }

        $product->update(['image' => $primary->image_path]);
    }

    private function deletePhysicalFile(?string $path): void
    {
        if (! $path) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
