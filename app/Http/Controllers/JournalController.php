<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use Illuminate\Http\Request;

class JournalController extends Controller
{
    public function index()
    {
        $journals = Journal::latest()->paginate(10);
        return view('journals.index', compact('journals'));
    }

    public function create()
    {
        return view('journals.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'author' => 'nullable|max:100',
        ]);

        Journal::create($data);

        return redirect()->route('journals.index')->with('success', 'Entri jurnal berhasil disimpan.');
    }

    public function show(Journal $journal)
    {
        return view('journals.show', compact('journal'));
    }
}
