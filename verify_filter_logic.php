<?php

use App\Models\Booking;
use App\Models\CoworkingTable;
use App\Models\Seat;
use App\Models\User;
use Illuminate\Support\Collection;

// Bootstrap Laravel
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

function testFilterRedundantSeats() {
    echo "Starting Redundant Seat Filter Test...\n";

    $user = User::first() ?: User::factory()->create();
    $table = CoworkingTable::first() ?: CoworkingTable::create(['table_number' => 'FilterTest']);
    $seat1 = $table->seats()->first() ?: $table->seats()->create(['seat_number' => 1]);
    
    $startTime = now()->addDays(5);
    $endTime = (clone $startTime)->addHours(2);

    // Create a Table booking
    $tableBooking = new Booking([
        'user_id' => $user->id,
        'bookable_type' => CoworkingTable::class,
        'bookable_id' => $table->id,
        'status' => 'approved',
        'start_time' => $startTime,
        'end_time' => $endTime,
    ]);
    $tableBooking->id = 1001;
    $tableBooking->setRelation('bookable', $table);

    // Create a Seat booking (redundant)
    $seatBooking = new Booking([
        'user_id' => $user->id,
        'bookable_type' => Seat::class,
        'bookable_id' => $seat1->id,
        'status' => 'approved',
        'start_time' => $startTime,
        'end_time' => $endTime,
    ]);
    $seatBooking->id = 2001;
    $seatBooking->setRelation('bookable', $seat1);

    // Create an independent Seat booking (NOT redundant)
    $independentSeatBooking = new Booking([
        'user_id' => $user->id,
        'bookable_type' => Seat::class,
        'bookable_id' => $seat1->id,
        'status' => 'approved',
        'start_time' => $startTime->copy()->addDays(1),
        'end_time' => $startTime->copy()->addDays(1)->addHours(2),
    ]);
    $independentSeatBooking->id = 3001;
    $independentSeatBooking->setRelation('bookable', $seat1);

    $bookings = collect([$tableBooking, $seatBooking, $independentSeatBooking]);

    // The filter logic from requests.blade.php
    $filterRedundantSeats = function ($collection) {
        $tableBookings = $collection->filter(fn($b) => $b->bookable_type === CoworkingTable::class);
        return $collection->filter(function($b) use ($tableBookings) {
            if ($b->bookable_type !== Seat::class) return true;
            
            $hasParentTable = $tableBookings->contains(function($tbl) use ($b) {
                return $tbl->bookable_id === ($b->bookable->coworking_table_id ?? null) &&
                       $tbl->user_id === $b->user_id &&
                       $tbl->start_time->eq($b->start_time) &&
                       $tbl->end_time->eq($b->end_time);
            });
            return !$hasParentTable;
        });
    };

    $filtered = $filterRedundantSeats($bookings);

    echo "Original count: " . $bookings->count() . "\n";
    echo "Filtered count: " . $filtered->count() . "\n";

    $hasTable = $filtered->contains('id', 1001);
    $hasRedundantSeat = $filtered->contains('id', 2001);
    $hasIndependentSeat = $filtered->contains('id', 3001);

    if ($hasTable && !$hasRedundantSeat && $hasIndependentSeat) {
        echo "SUCCESS: Redundant seat filtered out, others kept.\n";
    } else {
        echo "FAILURE: Filter logic did not work as expected.\n";
        echo "Has Table: " . ($hasTable ? 'Yes' : 'No') . "\n";
        echo "Has Redundant Seat: " . ($hasRedundantSeat ? 'Yes' : 'No') . "\n";
        echo "Has Independent Seat: " . ($hasIndependentSeat ? 'Yes' : 'No') . "\n";
    }
}

testFilterRedundantSeats();
