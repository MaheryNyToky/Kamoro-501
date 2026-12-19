<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $officialRoomNumbers = [
            '01A', '01B', '02A', '02B', '11A', '11B', '12A', '12B',
            '21', '22', '23', '24', '31',
        ];

        DB::transaction(function () use ($officialRoomNumbers): void {
            $extraRoomIds = DB::table('rooms')
                ->whereNotIn('room_number', $officialRoomNumbers)
                ->pluck('id');

            if ($extraRoomIds->isNotEmpty()) {
                $reservationIds = DB::table('booking_room')
                    ->whereIn('room_id', $extraRoomIds)
                    ->pluck('reservation_id')
                    ->unique();

                // Les réservations de démonstration attachées aux anciennes
                // chambres sont supprimées avec leurs factures et historiques.
                DB::table('reservations')->whereIn('id', $reservationIds)->delete();
                DB::table('rooms')->whereIn('id', $extraRoomIds)->delete();
            }
        });
    }

    public function down(): void
    {
        // Les chambres et réservations supprimées ne peuvent pas être restaurées.
    }
};
