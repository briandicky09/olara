<?php

use App\Models\Reward;
use App\Models\RewardRedemption;
use App\Models\User;
use Database\Seeders\OlaraDatabaseSeeder;

beforeEach(function () {
    $this->seed(OlaraDatabaseSeeder::class);
    $this->user = User::where('email', 'zidan@olara.id')->first();
});

test('reward redemption rejects insufficient points without changing stock or creating redemption', function () {
    $reward = Reward::firstOrFail();
    $initialStock = $reward->stock;
    $this->user->update(['eco_points' => max(0, $reward->points_required - 1)]);

    $response = $this->actingAs($this->user)->post(route('rewards.redeem', $reward->id));

    $response->assertSessionHas('error');
    expect($reward->fresh()->stock)->toBe($initialStock);
    expect(RewardRedemption::where('user_id', $this->user->id)->where('reward_id', $reward->id)->count())->toBe(0);
});

test('reward redemption rejects out-of-stock reward without deducting points', function () {
    $reward = Reward::firstOrFail();
    $reward->update(['stock' => 0]);
    $this->user->update(['eco_points' => $reward->points_required + 500]);
    $initialPoints = $this->user->fresh()->eco_points;

    $response = $this->actingAs($this->user)->post(route('rewards.redeem', $reward->id));

    $response->assertSessionHas('error');
    expect($this->user->fresh()->eco_points)->toBe($initialPoints);
    expect($reward->fresh()->stock)->toBe(0);
});

test('reward redemption atomically deducts points, decrements stock, and records transaction', function () {
    $reward = Reward::where('stock', '>', 0)->firstOrFail();
    $initialStock = $reward->stock;
    $this->user->update(['eco_points' => $reward->points_required + 100]);

    $response = $this->actingAs($this->user)->post(route('rewards.redeem', $reward->id));

    $response->assertRedirect(route('rewards.index'));
    $response->assertSessionHas('success');
    expect($this->user->fresh()->eco_points)->toBe(100);
    expect($reward->fresh()->stock)->toBe($initialStock - 1);
    expect(
        $this->user->pointTransactions()
            ->where('type', 'reward_redeem')
            ->where('amount', -$reward->points_required)
            ->exists()
    )->toBeTrue();
});
