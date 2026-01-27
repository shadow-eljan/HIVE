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

        return redirect()->route('admin.tables.index')->with('success', 'Table created.');
    }

    public function edit(CoworkingTable $table)
    {
        return view('admin.tables.edit', compact('table'));
    }

    public function update(Request $request, CoworkingTable $table)
    {
        $data = $request->validate([
            'table_number' => ['required', 'string', 'max:50', 'unique:coworking_tables,table_number,' . $table->id],
        ]);

        $table->update($data);

        return redirect()->route('admin.tables.index')->with('success', 'Table updated.');
    }

    public function destroy(CoworkingTable $table)
    {
        $table->delete();

        return redirect()->route('admin.tables.index')->with('success', 'Table deleted.');
    }

    public function toggleSeat(\App\Models\Seat $seat)
    {
        $seat->update(['is_booked' => !$seat->is_booked]);
        return back()->with('success', 'Seat status updated successfully.');
    }
}

