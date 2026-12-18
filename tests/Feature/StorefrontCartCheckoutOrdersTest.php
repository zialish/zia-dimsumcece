<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\ReviewReply;
use App\Models\User;
use App\Notifications\OrderConfirmation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class StorefrontCartCheckoutOrdersTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_displays_available_products_with_search_and_category_filter(): void
    {
        $catKukus = Category::create(['category_name' => 'Dimsum Kukus', 'status' => 'Active']);
        $catGoreng = Category::create(['category_name' => 'Dimsum Goreng', 'status' => 'Active']);

        Product::create([
            'product_name' => 'Dimsum Ayam Jamur',
            'description'  => 'Gurih dan lembut',
            'category_id'  => $catKukus->category_id,
            'price'        => 20000,
            'stock'        => 10,
            'status'       => 'Available',
        ]);

        Product::create([
            'product_name' => 'Lumpia Kulit Tahu',
            'description'  => 'Renyah di luar',
            'category_id'  => $catGoreng->category_id,
            'price'        => 22000,
            'stock'        => 8,
            'status'       => 'Available',
        ]);

        Product::create([
            'product_name' => 'Menu Nonaktif',
            'category_id'  => $catKukus->category_id,
            'price'        => 15000,
            'stock'        => 5,
            'status'       => 'Unavailable',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Dimsum Ayam Jamur')
            ->assertSee('Lumpia Kulit Tahu')
            ->assertDontSee('Menu Nonaktif');

        $this->get('/?search=Jamur')
            ->assertOk()
            ->assertSee('Dimsum Ayam Jamur')
            ->assertDontSee('Lumpia Kulit Tahu');

        $this->get('/?category=' . $catGoreng->category_id)
            ->assertOk()
            ->assertSee('Lumpia Kulit Tahu')
            ->assertDontSee('Dimsum Ayam Jamur');
    }

    public function test_cart_validates_stock_updates_quantity_and_removes_items(): void
    {
        $category = Category::create(['category_name' => 'Kukus', 'status' => 'Active']);
        $product = Product::create([
            'product_name' => 'Dimsum Mentai',
            'category_id'  => $category->category_id,
            'price'        => 28000,
            'stock'        => 3,
            'status'       => 'Available',
        ]);

        $this->post(route('cart.store'), ['product_id' => $product->product_id])
            ->assertSessionHas('cart', [$product->product_id => 1]);

        $this->put(route('cart.update', $product->product_id), ['quantity' => 3])
            ->assertSessionHas('cart', [$product->product_id => 3]);

        // Melebihi stok harus ditolak
        $this->put(route('cart.update', $product->product_id), ['quantity' => 5])
            ->assertSessionHas('error')
            ->assertSessionHas('cart', [$product->product_id => 3]);

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Dimsum Mentai')
            ->assertSee('84.000');

        $this->delete(route('cart.destroy', $product->product_id))
            ->assertSessionHas('cart', []);
    }

    public function test_checkout_creates_order_decrements_stock_clears_cart_and_sends_email(): void
    {
        Notification::fake();

        $customer = User::factory()->create(['role' => 'Pelanggan']);
        $otherCustomer = User::factory()->create(['role' => 'Pelanggan']);
        $category = Category::create(['category_name' => 'Kukus', 'status' => 'Active']);

        $product = Product::create([
            'product_name' => 'Siomay Udang',
            'category_id'  => $category->category_id,
            'price'        => 25000,
            'stock'        => 10,
            'status'       => 'Available',
        ]);

        $this->actingAs($customer)
            ->withSession(['cart' => [$product->product_id => 2]])
            ->post(route('checkout.store'), [
                'phone'            => '081234567890',
                'delivery_address' => 'Jl. Melati No. 12',
            ])
            ->assertRedirect();

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertSame($customer->id, $order->user_id);
        $this->assertEquals(50000, $order->total_price);
        $this->assertSame(8, $product->fresh()->stock);
        $this->assertEmpty(session('cart'));

        $this->assertDatabaseHas('order_details', [
            'order_id'   => $order->order_id,
            'product_id' => $product->product_id,
            'quantity'   => 2,
            'subtotal'   => 50000,
        ]);

        Notification::assertSentTo($customer, OrderConfirmation::class);

        // Pelanggan pemilik bisa melihat detail pesanan
        $this->actingAs($customer)
            ->get(route('customer.orders.show', $order->order_id))
            ->assertOk()
            ->assertSee('Siomay Udang');

        // Pelanggan lain tidak bisa mengakses pesanan milik orang lain
        $this->actingAs($otherCustomer)
            ->get(route('customer.orders.show', $order->order_id))
            ->assertForbidden();
    }

    public function test_authenticated_customer_can_submit_review_and_reply_is_displayed(): void
    {
        $customer = User::factory()->create([
            'name' => 'Siti Aisyah',
            'role' => 'Pelanggan',
        ]);
        $category = Category::create(['category_name' => 'Kukus', 'status' => 'Active']);
        $product = Product::create([
            'product_name' => 'Hakau Udang',
            'category_id'  => $category->category_id,
            'price'        => 24000,
            'stock'        => 5,
            'status'       => 'Available',
        ]);

        // Guest tidak boleh langsung post ulasan
        $this->post(route('reviews.store'), [
            'product_id' => $product->product_id,
            'rating'     => 5,
            'comment'    => 'Mantap',
        ])->assertRedirect(route('login'));

        // Customer login tidak bisa memalsukan user_id / customer_name
        $this->actingAs($customer)->post(route('reviews.store'), [
            'product_id'    => $product->product_id,
            'user_id'       => 9999,
            'customer_name' => 'Nama Palsu',
            'rating'        => 5,
            'comment'       => 'Enak sekali hakaunya!',
        ])->assertRedirect('/#ulasan-pelanggan');

        $review = Review::first();
        $this->assertSame($customer->id, $review->user_id);
        $this->assertSame('Siti Aisyah', $review->customer_name);

        ReviewReply::create([
            'review_id'      => $review->review_id,
            'responder_name' => 'Admin Dimsum Cece',
            'reply'          => 'Terima kasih kak Siti!',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Enak sekali hakaunya!')
            ->assertSee('Terima kasih kak Siti!');
    }
}
