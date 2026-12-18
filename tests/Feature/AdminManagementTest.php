<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_routes_block_guests_and_customers(): void
    {
        $customer = User::factory()->create(['role' => 'Pelanggan']);

        $adminRoutes = [
            route('admin.dashboard'),
            route('products.index'),
            route('categories.index'),
            route('customers.index'),
            route('users.index'),
            route('admin.orders.index'),
            route('reviews.index'),
            route('review-replies.index'),
        ];

        foreach ($adminRoutes as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }

        $this->actingAs($customer);
        foreach ($adminRoutes as $url) {
            $this->get($url)->assertForbidden();
        }
    }

    public function test_admin_dashboard_renders_real_database_metrics(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $customer = User::factory()->create(['role' => 'Pelanggan']);
        $category = Category::create(['category_name' => 'Kukus', 'status' => 'Active']);
        $product = Product::create([
            'product_name' => 'Dimsum Original',
            'category_id'  => $category->category_id,
            'price'        => 20000,
            'stock'        => 4,
            'status'       => 'Available',
        ]);

        $order = Order::create([
            'user_id'          => $customer->id,
            'phone'            => '0811111111',
            'delivery_address' => 'Jl. Mawar',
            'total_price'      => 60000,
            'status'           => Order::STATUS_COMPLETED,
        ]);

        OrderDetail::create([
            'order_id'   => $order->order_id,
            'product_id' => $product->product_id,
            'quantity'   => 3,
            'price'      => 20000,
            'subtotal'   => 60000,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('60.000')
            ->assertSee('Dimsum Original');
    }

    public function test_admin_can_upload_multiple_product_images_and_delete_safely(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'Admin']);
        $category = Category::create(['category_name' => 'Kukus', 'status' => 'Active']);

        $this->actingAs($admin);

        $file1 = UploadedFile::fake()->image('dimsum1.jpg', 400, 400);
        $file2 = UploadedFile::fake()->image('dimsum2.png', 400, 400);

        $this->post(route('products.store'), [
            'product_name' => 'Dimsum Keju',
            'description'  => 'Isi keju lumer',
            'category_id'  => $category->category_id,
            'price'        => 25000,
            'stock'        => 15,
            'status'       => 'Available',
            'images'       => [$file1, $file2],
        ])->assertRedirect(route('products.index'));

        $product = Product::with('images')->where('product_name', 'Dimsum Keju')->first();
        $this->assertNotNull($product);
        $this->assertCount(2, $product->images);

        foreach ($product->images as $img) {
            Storage::disk('public')->assertExists($img->image_path);
        }

        // Guest home menampilkan produk dengan modal galeri
        $this->get('/')
            ->assertOk()
            ->assertSee('Dimsum Keju')
            ->assertSee('2 Foto');

        // Hapus satu gambar dari produk
        $firstImage = $product->images->first();
        $secondImage = $product->images->last();

        $this->delete(route('products.images.destroy', [$product->product_id, $firstImage->image_id]))
            ->assertRedirect(route('products.edit', $product->product_id));

        Storage::disk('public')->assertMissing($firstImage->image_path);
        Storage::disk('public')->assertExists($secondImage->image_path);
        $this->assertSame($secondImage->image_path, $product->fresh()->image);

        // Hapus produk menghapus sisa gambar fisik
        $this->delete(route('products.destroy', $product->product_id))
            ->assertRedirect(route('products.index'));

        Storage::disk('public')->assertMissing($secondImage->image_path);
        $this->assertDatabaseMissing('products', ['product_id' => $product->product_id]);
    }

    public function test_admin_order_cancellation_restores_stock_and_category_relation_is_guarded(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $customer = User::factory()->create(['role' => 'Pelanggan']);
        $category = Category::create(['category_name' => 'Goreng', 'status' => 'Active']);
        $product = Product::create([
            'product_name' => 'Ekado Puyuh',
            'category_id'  => $category->category_id,
            'price'        => 23000,
            'stock'        => 7,
            'status'       => 'Available',
        ]);

        $order = Order::create([
            'user_id'          => $customer->id,
            'phone'            => '08123456',
            'delivery_address' => 'Jl. Anggrek',
            'total_price'      => 69000,
            'status'           => Order::STATUS_PENDING,
        ]);

        OrderDetail::create([
            'order_id'   => $order->order_id,
            'product_id' => $product->product_id,
            'quantity'   => 3,
            'price'      => 23000,
            'subtotal'   => 69000,
        ]);

        $this->actingAs($admin);

        // Kategori yang masih memiliki produk tidak boleh dihapus
        $this->delete(route('categories.destroy', $category->category_id))
            ->assertRedirect(route('categories.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['category_id' => $category->category_id]);

        // Produk yang sudah pernah dipesan tidak boleh dihapus
        $this->delete(route('products.destroy', $product->product_id))
            ->assertRedirect(route('products.index'))
            ->assertSessionHas('error');

        // Membatalkan pesanan mengembalikan stok 7 + 3 = 10
        $this->patch(route('admin.orders.update-status', $order->order_id), [
            'status' => Order::STATUS_CANCELLED,
        ])->assertRedirect(route('admin.orders.show', $order->order_id));

        $this->assertSame(Order::STATUS_CANCELLED, $order->fresh()->status);
        $this->assertSame(10, $product->fresh()->stock);
    }

    public function test_admin_accounts_are_protected_from_deletion_or_demotion(): void
    {
        $admin1 = User::factory()->create(['role' => 'Admin']);
        $admin2 = User::factory()->create(['role' => 'Admin']);
        $customer = User::factory()->create(['role' => 'Pelanggan']);

        $this->actingAs($admin1);

        // Tidak boleh hapus diri sendiri atau admin lain
        $this->delete(route('users.destroy', $admin1->id))->assertSessionHas('error');
        $this->delete(route('users.destroy', $admin2->id))->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin1->id]);
        $this->assertDatabaseHas('users', ['id' => $admin2->id]);

        // Tidak boleh mengubah admin lain atau menurunkan role sendiri
        $this->put(route('users.update', $admin2->id), [
            'name'  => 'Changed',
            'email' => $admin2->email,
            'role'  => 'Pelanggan',
        ])->assertSessionHas('error');

        $this->put(route('users.update', $admin1->id), [
            'name'  => $admin1->name,
            'email' => $admin1->email,
            'role'  => 'Pelanggan',
        ])->assertSessionHasErrors('role');

        // Pelanggan biasa boleh dihapus
        $this->delete(route('users.destroy', $customer->id))
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $customer->id]);
    }

    public function test_admin_can_manage_reviews_and_replies(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $category = Category::create(['category_name' => 'Kukus', 'status' => 'Active']);
        $product = Product::create([
            'product_name' => 'Pao Coklat',
            'category_id'  => $category->category_id,
            'price'        => 18000,
            'stock'        => 10,
            'status'       => 'Available',
        ]);

        $review = Review::create([
            'product_id'    => $product->product_id,
            'customer_name' => 'Rani',
            'rating'        => 5,
            'comment'       => 'Coklatnya lumer!',
        ]);

        $this->actingAs($admin);

        $this->post(route('review-replies.store', $review->review_id), [
            'responder_name' => 'Admin Cece',
            'reply'          => 'Terima kasih kak Rani!',
        ])->assertRedirect(route('review-replies.index'));

        $this->assertDatabaseHas('review_replies', [
            'review_id'      => $review->review_id,
            'responder_name' => 'Admin Cece',
        ]);

        $replyId = $review->reply->reply_id;

        $this->put(route('review-replies.update', $replyId), [
            'responder_name' => 'Owner Cece',
            'reply'          => 'Terima kasih banyak kak Rani!',
        ])->assertRedirect(route('review-replies.index'));

        $this->assertDatabaseHas('review_replies', [
            'reply_id'       => $replyId,
            'responder_name' => 'Owner Cece',
        ]);

        $this->delete(route('review-replies.destroy', $replyId))
            ->assertRedirect(route('review-replies.index'));

        $this->assertDatabaseMissing('review_replies', ['reply_id' => $replyId]);
    }
}
