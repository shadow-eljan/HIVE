<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CoworkingTable;
use App\Models\PlatformSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CoworkingTableController extends Controller
{
    public function index(Request $request)
    {
        $tables = CoworkingTable::with('seats')->paginate(15);
        $isWorkspaceLocked = PlatformSetting::get('workspace_lockdown', false);

        return view('admin.tables', compact('tables', 'isWorkspaceLocked'));
    }

    public function create()
    {
        return view('admin.tables.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'table_number' => ['required', 'string', 'max:50', 'unique:coworking_tables,table_number'],
            'seat_count' => ['required', 'integer', 'min:1', 'max:6'],
        ]);

        $table = CoworkingTable::create(['table_number' => $data['table_number']]);

        for ($i = 1; $i <= $data['seat_count']; $i++) {
            $table->seats()->create(['seat_number' => $i,'is_booked' => false]);
        }

        return redirect()->route('admin.tables', ['selected_table' => $table->id])->with('success', 'Table created with ' . $data['seat_count'] . ' seats.');
    }

    public function edit(CoworkingTable $coworkingTable)
    {
        return view('admin.tables.edit', ['table' => $coworkingTable]);
    }

    public function update(Request $request, CoworkingTable $coworkingTable)
    {
        $data = $request->validate([
            'table_number' => ['required', 'string', 'max:50', 'unique:coworking_tables,table_number,' . $coworkingTable->id],
            'seat_count' => ['required', 'integer', 'min:1', 'max:6'],
        ]);

        $coworkingTable->update(['table_number' => $data['table_number']]);

        $currentCount = $coworkingTable->seats()->count();
        $newCount = (int)$data['seat_count'];

        if ($newCount > $currentCount) {
            for ($i = $currentCount + 1; $i <= $newCount; $i++) {
                $coworkingTable->seats()->create(['seat_number' => $i,'is_booked' => false]);
            }
        } elseif ($newCount < $currentCount) {
            // Delete seats from the end
            $toDelete = $coworkingTable->seats()
                ->orderBy('seat_number', 'desc')
                ->take($currentCount - $newCount)
                ->get();
            
            foreach ($toDelete as $seat) {
                // Check if seat has active bookings? 
                // For simplicity, we delete them, but ideally we'd check.
                $seat->delete();
            }
        }

        return redirect()->route('admin.tables', ['selected_table' => $coworkingTable->id])->with('success', 'Table updated with ' . $newCount . ' seats.');
    }

    public function destroy(CoworkingTable $coworkingTable)
    {
        $coworkingTable->delete();

        return redirect()->route('admin.tables')->with('success', 'Table deleted.');
    }

    public function toggleSeat(\App\Models\Seat $seat)
    {
        $seat->update(['is_booked' => !$seat->is_booked]);

        return response()->json([
            'status'    => 'success',
            'message'   => 'Station status synchronized successfully.',
            'is_booked' => $seat->is_booked,
        ]);
    }

    public function setSeatStatus(\App\Models\Seat $seat)
    {
        // Use request()->boolean() rather than validate(['required','boolean']).
        // Laravel's `required` rule treats JSON false as "empty" and rejects it,
        // which silently breaks the Mark Vacant button (status: false).
        $targetStatus = request()->boolean('status');

        $seat->update(['is_booked' => $targetStatus]);

        return response()->json([
            'status'    => 'success',
            'message'   => $targetStatus ? 'Seat marked as occupied.' : 'Seat marked as vacant.',
            'is_booked' => $seat->is_booked,
        ]);
    }

    public function unlockAllSeats(CoworkingTable $coworkingTable)
    {
        $coworkingTable->update(['is_active' => true]);

        $seatIds = $coworkingTable->seats()->pluck('id');

        \App\Models\Booking::where('bookable_type', 'App\\Models\\Seat')
            ->whereIn('bookable_id', $seatIds)
            ->whereIn('status', ['pending', 'approved'])
            ->update(['status' => 'rejected']);

        $coworkingTable->seats()->update(['is_booked' => false]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Table ' . $coworkingTable->table_number . ' is now fully AVAILABLE.',
        ]);
    }

    public function flagMaintenance(CoworkingTable $coworkingTable)
    {
        $coworkingTable->update(['is_active' => false]);

        $seatIds = $coworkingTable->seats()->pluck('id');

        \App\Models\Booking::where('bookable_type', 'App\\Models\\Seat')
            ->whereIn('bookable_id', $seatIds)
            ->whereIn('status', ['pending', 'approved'])
            ->update(['status' => 'rejected']);

        $coworkingTable->seats()->update(['is_booked' => true]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Table ' . $coworkingTable->table_number . ' is now marked as BUSY.',
        ]);
    }

    public function toggleLockdown(Request $request)
    {
        $currentState = PlatformSetting::get('workspace_lockdown', false);
        $newState = !$currentState;
        
        PlatformSetting::set('workspace_lockdown', $newState);
        
        $statusMessage = $newState ? 'LOCKED (Emergency Mode)' : 'OPEN (Normal Operations)';
        \Log::info("Workspace status changed to: " . $statusMessage);
        
        if (request()->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Workspace is now ' . ($newState ? 'CLOSED' : 'OPEN') . ' for reservation.',
                'is_locked' => $newState
            ]);
        }

        return redirect()->back()->with('success', "Workspace is now " . ($newState ? 'CLOSED for emergency/events.' : 'OPEN for reservations.'));
    }
}

