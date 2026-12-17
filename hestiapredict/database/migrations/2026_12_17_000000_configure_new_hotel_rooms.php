<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Nettoie les chambres insérées par d'anciennes migrations (ex. 02 et 25)
        // qui ne font pas partie de la nouvelle grille tarifaire, si elles ne sont pas liées.
        DB::table('rooms')
            ->whereIn('room_number', ['02', '25'])
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('booking_room')
                    ->whereColumn('booking_room.room_id', 'rooms.id');
            })
            ->delete();
    }

    public function down(): void
    {
        // No-op
    }
};
