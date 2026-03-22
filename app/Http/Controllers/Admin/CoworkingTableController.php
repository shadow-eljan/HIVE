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
            'seat_count' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $table = CoworkingTable::create(['table_number' => $data['table_number']]);

        for ($i = 1; $i <= $data['seat_count']; $i++) {
            $table->seats()->create(['seat_number' => $i]);
        }

        return redirect()->route('admin.tables', ['selected_hub' => $table->id])->with('success', 'Table created with ' . $data['seat_count'] . ' seats.');
    }

    public function edit(CoworkingTable $coworkingTable)
    {
        return view('admin.tables.edit', ['table' => $coworkingTable]);
    }

    public function update(Request $request, CoworkingTable $coworkingTable)
    {
        $data = $request->validate([
            'table_number' => ['required', 'string', 'max:50', 'unique:coworking_tables,table_number,' . $coworkingTable->id],
            'seat_count' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $coworkingTable->update(['table_number' => $data['table_number']]);

        $currentCount = $coworkingTable->seats()->count();
        $newCount = (int)$data['seat_count'];

        if ($newCount > $currentCount) {
            for ($i = $currentCount + 1; $i <= $newCount; $i++) {
                $coworkingTable->seats()->create(['seat_number' => $i]);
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

        return redirect()->route('admin.tables', ['selected_hub' => $coworkingTable->id])->with('success', 'Table updated with ' . $newCount . ' seats.');
    }

    public function destroy(CoworkingTable $coworkingTable)
    {
        $coworkingTable->delete();

        return redirect()->route('admin.tables')->with('success', 'Table deleted.');
    }

    public function toggleSeat(\App\Models\Seat $seat)
    {
        $seat->update(['is_booked' => !$seat->is_booked]);

        if (request()->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Station status synchronized successfully.',
                'is_booked' => $seat->is_booked
            ]);
        }

        return redirect()->route('admin.tables', ['selected_hub' => $seat->coworking_table_id])->with('success', 'Station status synchronized successfully.');
    }

    public function unlockAllSeats(CoworkingTable $coworkingTable)
    {
        \Log::info('Setting Cluster H' . $coworkingTable->table_number . ' to ALL AVAILABLE');
        
        // Ensure the table is active
        $coworkingTable->update(['is_active' => true]);

        // Get all seat IDs for this table
        $seatIds = $coworkingTable->seats()->pluck('id');
        
        // Cancel any active bookings for these seats
        \App\Models\Booking::where('bookable_type', 'App\\Models\\Seat')
            ->whereIn('bookable_id', $seatIds)
            ->whereIn('status', ['pending', 'approved'])
            ->update(['status' => 'rejected']);
        
        // Unlock all seats (set is_booked to false)
        $coworkingTable->seats()->update(['is_booked' => false]);
        
        if (request()->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Cluster T' . $coworkingTable->table_number . ' is now fully AVAILABLE.'
            ]);
        }

        return redirect()->route('admin.tables', ['selected_hub' => $coworkingTable->id])->with('success', 'Cluster T' . $coworkingTable->table_number . ' is now fully AVAILABLE.');
    }

    public function flagMaintenance(CoworkingTable $coworkingTable)
    {
        \Log::info('Setting Cluster H' . $coworkingTable->table_number . ' to ALL UNAVAILABLE');
        
        // Mark the table as inactive
        $coworkingTable->update(['is_active' => false]);

        // Get all seat IDs for this table
        $seatIds = $coworkingTable->seats()->pluck('id');
        
        // Cancel any active bookings for these seats
        \App\Models\Booking::where('bookable_type', 'App\\Models\\Seat')
            ->whereIn('bookable_id', $seatIds)
            ->whereIn('status', ['pending', 'approved'])
            ->update(['status' => 'rejected']);
        
        // Mark all seats as booked (unavailable/occupied)
        $coworkingTable->seats()->update(['is_booked' => true]);
        
        if (request()->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Cluster T' . $coworkingTable->table_number . ' is now marked as BUSY.'
            ]);
        }

        return redirect()->route('admin.tables', ['selected_hub' => $coworkingTable->id])->with('success', 'Cluster T' . $coworkingTable->table_number . ' has been set to UNAVAILABLE. All stations are now marked as OCCUPIED.');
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

