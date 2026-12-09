<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TimetableEntry;

class TimetableEntryController extends Controller
{
    public function index()
    {
        $entries = TimetableEntry::orderBy('day', 'asc')
            ->orderBy('period', 'asc')
            ->get();
        
        return view('entries.index', compact('entries'));
    }

    public function create()
    {
        return view('entries.create');
    }

    public function store(Request $request)
    {
        TimetableEntry::create($request->only(['day', 'period', 'title', 'room']));

        return redirect('/entries');
    }
}
