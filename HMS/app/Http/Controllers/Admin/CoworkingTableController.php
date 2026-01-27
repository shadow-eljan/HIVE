<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CoworkingTable;
use Illuminate\Http\Request;

class CoworkingTableController extends Controller
{
    public function index()
    {
        $tables = CoworkingTable::with('seats')->get();

        return view('admin.tables', compact('tables'));
    }

    public function create()
    {
        return view('admin.tables.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'table_number' => ['required', 'string', 'max:50', 'unique:coworking_tables,table_number'],
        ]);

        $table = CoworkingTable::create($data);

        for ($i = 1; $i <= 6; $i++) {
            $table->seats()->create(['seat_number' => $i]);
        }

        return redirect()->route('admin.tables')->with('success', 'Table created.');
    }

    public function edit(CoworkingTable $coworkingTable)
    {
        return view('admin.tables.edit', ['table' => $coworkingTable]);
    }

    public function update(Request $request, CoworkingTable $coworkingTable)
    {
        $data = $request->validate([
            'table_number' => ['required', 'string', 'max:50', 'unique:coworking_tables,table_number,' . $coworkingTable->id],
        ]);

        $coworkingTable->update($data);

        return redirect()->route('admin.tables')->with('success', 'Table updated.');
    }

    public function destroy(CoworkingTable $coworkingTable)
    {
        $coworkingTable->delete();

        return redirect()->route('admin.tables')->with('success', 'Table deleted.');
    }

    public function toggleSeat(\App\Models\Seat $seat)
    {
        $seat->update(['is_booked' => !$seat->is_booked]);
        return back()->with('success', 'Station status synchronized successfully.');
    }

    public function unlockAllSeats(CoworkingTable $coworkingTable)
    {
        \Log::info('Unlocking all seats for table: ' . $coworkingTable->id);
        // Get all seat IDs for this table
        $seatIds = $coworkingTable->seats()->pluck('id');
        
        // Cancel any active bookings for these seats
        \App\Models\Booking::where('bookable_type', 'App\\Models\\Seat')
            ->whereIn('bookable_id', $seatIds)
            ->whereIn('status', ['pending', 'approved'])
            ->update(['status' => 'rejected']);
        
        // Unlock all seats
        $coworkingTable->seats()->update(['is_booked' => false]);
        
        return back()->with('success', 'All stations in Cluster H' . $coworkingTable->table_number . ' have been unlocked and bookings cancelled.');
    }

    public function flagMaintenance(CoworkingTable $coworkingTable)
    {
        \Log::info('Toggling maintenance for table: ' . $coworkingTable->id);
        // Toggle is_active status for the table
        $newStatus = !($coworkingTable->is_active ?? true);
        $coworkingTable->update(['is_active' => $newStatus]);
        
        $message = $newStatus 
            ? 'Cluster H' . $coworkingTable->table_number . ' is now operational.'
            : 'Cluster H' . $coworkingTable->table_number . ' has been flagged for maintenance.';
        
        return back()->with('success', $message);
    }
}

