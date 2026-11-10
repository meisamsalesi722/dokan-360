<?php

namespace Tests\Feature;

use App\Models\Market\Adress;
use App\Models\Market\City;
use App\Models\Market\Delivery;
use App\Models\Province;
use Tests\Concerns\CreatesCompleteUsers;
use Tests\TestCase;

class AddressTest extends TestCase
{
    use CreatesCompleteUsers;

    private function createAddress(int $userId): Adress
    {
        $province = Province::firstOrCreate(['name' => 'Tehran']);
        $city = City::firstOrCreate(['name' => 'Tehran', 'province_id' => $province->id]);

        return Adress::create([
            'user_id' => $userId,
            'province_id' => $province->id,
            'city_id' => $city->id,
            'postal_code' => '3456789013',
            'adress' => 'Original street',
            'no' => '1',
            'unit' => '2',
        ]);
    }

    public function test_user_cannot_update_another_users_address()
    {
        $owner = $this->createCompleteUser();
        $other = $this->createCompleteUser();
        $address = $this->createAddress($owner->id);

        $this->actingAs($other)
            ->put(route('customer.sales-process.update-address', $address), $this->validPayload($address))
            ->assertForbidden();

        $this->assertDatabaseHas('adresses', ['id' => $address->id, 'adress' => 'Original street']);
    }

    public function test_user_can_update_their_own_address()
    {
        $owner = $this->createCompleteUser();
        $address = $this->createAddress($owner->id);

        $this->actingAs($owner)
            ->put(route('customer.sales-process.update-address', $address), $this->validPayload($address, 'New street'))
            ->assertRedirect();

        $this->assertDatabaseHas('adresses', ['id' => $address->id, 'adress' => 'New street']);
    }

    public function test_address_update_rejects_invalid_city()
    {
        $owner = $this->createCompleteUser();
        $address = $this->createAddress($owner->id);

        $payload = $this->validPayload($address);
        $payload['city_id'] = 999999;

        $this->actingAs($owner)
            ->put(route('customer.sales-process.update-address', $address), $payload)
            ->assertSessionHasErrors('city_id');
    }

    public function test_user_cannot_choose_another_users_address_for_checkout()
    {
        $owner = $this->createCompleteUser();
        $other = $this->createCompleteUser();
        $address = $this->createAddress($owner->id);
        $delivery = Delivery::create(['name' => 'Express', 'amount' => 1000, 'status' => 1]);

        $this->actingAs($other)
            ->post(route('customer.sales-process.choose-address-and-delivery'), [
                'address_id' => $address->id,
                'delivery_id' => $delivery->id,
            ])
            ->assertNotFound();
    }

    private function validPayload(Adress $address, string $street = 'Original street'): array
    {
        return [
            'province_id' => $address->province_id,
            'city_id' => $address->city_id,
            'address' => $street,
            'postal_code' => '3456789013',
            'no' => '1',
            'unit' => '2',
        ];
    }
}
