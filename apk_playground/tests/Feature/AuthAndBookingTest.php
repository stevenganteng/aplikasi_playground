<?php

namespace Tests\Feature;

use App\Models\OwnerPayment;
use App\Models\Playground;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndBookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_login_and_booking_flow(): void
    {
        $owner = User::factory()->create([
            'role' => 'owner',
        ]);

        OwnerPayment::create([
            'user_id' => $owner->id,
            'bank_name' => 'BCA',
            'bank_account_number' => '1234567890',
            'bank_account_holder' => 'Owner Name',
        ]);

        $playground = Playground::factory()->create([
            'owner_id' => $owner->id,
            'price_per_hour' => 100000,
            'open_time' => '08:00',
            'close_time' => '20:00',
        ]);

        $response = $this->post('/register', [
            'name' => 'Customer Test',
            'email' => 'customer@example.test',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'customer',
        ]);

        $response->assertRedirect('/dashboard');

        $customer = User::where('email', 'customer@example.test')->first();
        $this->assertNotNull($customer);

        $this->actingAs($customer);

        $bookingResponse = $this->post(route('customer.playgrounds.book.store', $playground), [
            'booking_date' => now()->addDay()->toDateString(),
            'start_time' => '10:00',
            'end_time' => '11:00',
        ]);

        $booking = \App\Models\Booking::where('user_id', $customer->id)->where('playground_id', $playground->id)->first();
        $this->assertNotNull($booking);
        $bookingResponse->assertRedirect(route('customer.bookings.payment', $booking));

        $this->assertDatabaseHas('bookings', [
            'user_id' => $customer->id,
            'playground_id' => $playground->id,
            'status' => 'pending',
            'payment_status' => 'pending',
        ]);
    }

    public function test_booking_blocked_when_owner_payment_incomplete(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $playground = Playground::factory()->create([
            'owner_id' => $owner->id,
            'price_per_hour' => 100000,
            'open_time' => '08:00',
            'close_time' => '20:00',
        ]);

        $customer = User::factory()->create(['role' => 'customer']);
        $this->actingAs($customer);

        $response = $this->get(route('customer.playgrounds.book', $playground));
        $response->assertRedirect(route('playgrounds.show', $playground));
        $response->assertSessionHas('error');
    }

    public function test_owner_payment_settings_accessible_only_by_owner(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer);
        $response = $this->get(route('owner.payments.edit'));
        $response->assertForbidden();

        $this->actingAs($owner);
        $response = $this->get(route('owner.payments.edit'));
        $response->assertOk();
    }
}
