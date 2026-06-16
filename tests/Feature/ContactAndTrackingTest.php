<?php

namespace Tests\Feature;

use App\Models\Consumer;
use App\Models\Farmer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactAndTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_contact_form_persists_name_email_and_message(): void
    {
        $response = $this->post(route('contact.submit'), [
            'name' => 'Visitor',
            'email' => 'visitor@example.com',
            'message' => 'Hello from the contact form.',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Visitor',
            'email' => 'visitor@example.com',
            'consumer_id' => null,
            'farmer_id' => null,
        ]);
    }

    public function test_consumer_can_contact_farmer_about_owned_order(): void
    {
        $farmer = Farmer::create([
            'name' => 'Farmer One',
            'email' => 'farmer@example.com',
            'phone' => '123',
            'password' => bcrypt('secret123'),
        ]);

        $consumer = Consumer::create([
            'name' => 'Consumer One',
            'email' => 'consumer@example.com',
            'phone' => '456',
            'password' => bcrypt('secret123'),
        ]);

        $product = Product::create([
            'farmer_id' => $farmer->id,
            'name' => 'Rice',
            'description' => 'Fresh rice',
            'price' => 99.50,
            'quantity' => 10,
        ]);

        $order = Order::create([
            'consumer_id' => $consumer->id,
            'product_id' => $product->id,
            'status' => 'pending',
        ]);

        $response = $this->withSession(['consumer_id' => $consumer->id])
            ->post(route('consumer.contactFarmer', $order->id), [
                'message' => 'Please share the delivery timeline.',
            ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('contact_messages', [
            'consumer_id' => $consumer->id,
            'farmer_id' => $farmer->id,
            'message' => 'Please share the delivery timeline.',
        ]);
    }

    public function test_consumer_cannot_track_someone_elses_order(): void
    {
        $farmer = Farmer::create([
            'name' => 'Farmer One',
            'email' => 'farmer2@example.com',
            'phone' => '123',
            'password' => bcrypt('secret123'),
        ]);

        $owner = Consumer::create([
            'name' => 'Owner',
            'email' => 'owner@example.com',
            'phone' => '111',
            'password' => bcrypt('secret123'),
        ]);

        $intruder = Consumer::create([
            'name' => 'Intruder',
            'email' => 'intruder@example.com',
            'phone' => '222',
            'password' => bcrypt('secret123'),
        ]);

        $product = Product::create([
            'farmer_id' => $farmer->id,
            'name' => 'Wheat',
            'description' => 'Organic wheat',
            'price' => 45.00,
            'quantity' => 20,
        ]);

        $order = Order::create([
            'consumer_id' => $owner->id,
            'product_id' => $product->id,
            'status' => 'pending',
        ]);

        $this->withSession(['consumer_id' => $intruder->id])
            ->get(route('consumer.track', $order->id))
            ->assertForbidden();
    }
}
