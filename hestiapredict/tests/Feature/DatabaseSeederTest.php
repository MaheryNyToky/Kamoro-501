<?php

namespace Tests\Feature;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_only_rooms_from_official_tariffs_without_demo_reservations(): void
    {
        Artisan::call('db:seed', ['--force' => true]);

        $this->assertSame([
            '01A', '01B', '02A', '02B', '11A', '11B', '12A', '12B',
            '21', '22', '23', '24', '31',
        ], Room::query()->orderBy('room_number')->pluck('room_number')->all());
        $this->assertSame(85000, Room::where('room_number', '01A')->value('base_price_ariary'));
        $this->assertSame(80000, Room::where('room_number', '01B')->value('base_price_ariary'));
        $this->assertSame(140000, Room::where('room_number', '31')->value('base_price_ariary'));
        $this->assertSame(0, Reservation::query()->count());
    }

    public function test_database_seeder_does_not_reset_an_existing_superadmin_password(): void
    {
        $passwordHash = Hash::make('ancien-mot-de-passe');
        User::create([
            'name' => 'Superadmin existant',
            'email' => 'superadmin@kamorohotel.com',
            'password' => $passwordHash,
            'role' => 'superadmin',
            'is_blacklisted' => false,
        ]);

        Artisan::call('db:seed', ['--force' => true]);

        $user = User::where('email', 'superadmin@kamorohotel.com')->firstOrFail();
        $this->assertTrue(Hash::check('ancien-mot-de-passe', $user->password));
    }
}
