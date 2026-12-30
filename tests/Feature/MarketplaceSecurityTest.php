<?php

use App\Models\MarketplaceOrder;
use App\Models\MarketplaceProduct;
use App\Models\User;
use Database\Seeders\OlaraDatabaseSeeder;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    $this->seed(OlaraDatabaseSeeder::class);
    $this->owner = User::where('email', 'zidan@olara.id')->first();
    $this->otherUser = User::factory()->create(['eco_points' => 0]);
    $this->order = MarketplaceOrder::create([
        'order_number' => 'ORD-202612-SEC01',
        'user_id' => $this->owner->id,
        'items' => [['name' => 'PET Flakes', 'qty_kg' => 10, 'total' => 100000]],
        'shipping_address' => 'Jl. Keamanan No. 1',
        'subtotal' => 100000,
        'ppn_amount' => 10000,
        'shipping_fee' => 45000,
        'grand_total' => 155000,
        'payment_method' => 'Midtrans',
        'payment_status' => 'pending',
        'shipping_status' => 'diproses',
        'points_earned' => 40,
    ]);
});

test('another user cannot view or mutate someone else marketplace order', function () {
    $this->actingAs($this->otherUser)
        ->get(route('marketplace.orderDetail', $this->order->order_number))
        ->assertForbidden();

    $this->actingAs($this->otherUser)
        ->getJson(route('marketplace.snapToken', $this->order->order_number))
        ->assertForbidden();

    $this->actingAs($this->otherUser)
        ->postJson(route('marketplace.markPaid', $this->order->order_number), [
            'transaction_status' => 'settlement',
        ])
        ->assertForbidden();

    $this->actingAs($this->otherUser)
        ->post(route('marketplace.confirmDelivery', $this->order->order_number))
        ->assertForbidden();

    $this->actingAs($this->otherUser)
        ->post(route('marketplace.updateStatus', $this->order->order_number), [
            'shipping_status' => 'selesai',
        ])
        ->assertForbidden();
});

test('marketplace markAsPaid awards points only once when called repeatedly', function () {
    Http::fake([
        'https://api.sandbox.midtrans.com/v2/*' => Http::response([
            'transaction_status' => 'settlement',
            'fraud_status' => 'accept',
            'payment_type' => 'qris',
            'transaction_id' => 'trx-idempotent-1',
        ], 200),
    ]);

    $initialPoints = $this->owner->eco_points;

    $this->actingAs($this->owner)
        ->postJson(route('marketplace.markPaid', $this->order->order_number))
        ->assertOk();

    $this->actingAs($this->owner)
        ->postJson(route('marketplace.markPaid', $this->order->order_number))
        ->assertOk();

    expect($this->owner->fresh()->eco_points)->toBe($initialPoints + 40);
});

test('marketplace search escapes SQL LIKE wildcards', function () {
    $product = MarketplaceProduct::create([
        'name' => 'Literal 100%_Match',
        'slug' => 'literal-100-match',
        'category' => 'plastik',
        'grade' => 'A',
        'description' => 'Sample literal wildcard test product',
        'price_per_kg' => 5000,
        'min_order_kg' => 10,
        'stock_kg' => 100,
        'co2_savings_per_kg' => 1.2,
    ]);

    $response = $this->actingAs($this->owner)->get(route('marketplace.index', ['search' => '100%_']));
    $response->assertOk();
    $response->assertSee($product->name);

    $wildcardResponse = $this->actingAs($this->owner)->get(route('marketplace.index', ['search' => '%%%%']));
    $wildcardResponse->assertOk();
    $wildcardResponse->assertDontSee($product->name);
});
