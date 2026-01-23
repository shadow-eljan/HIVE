<?php

namespace App\Http\Controllers;

use App\Models\CoworkingTable;

class SeatBrowseController extends Controller
{
    public function index()
    {
        $tables = CoworkingTable::with('seats')->get();

        return view('member.seats.index', compact('tables'));
    }
}

