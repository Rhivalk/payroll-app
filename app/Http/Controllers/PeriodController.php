<?php

namespace App\Http\Controllers;

use App\Models\Period;
use Illuminate\Http\Request;

class PeriodController extends Controller
{
    public function index()
    {
        $periods = Period::with('threshold')->orderBy('year', 'desc')->orderBy('month', 'desc')->get();
        return view('period.index', compact('periods'));
    }

    public function create()
    {
        return view('period.form', ['period' => null]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'month' => 'required|integer|between:1,12',
            'year'  => 'required|integer|min:2020|max:2100',
        ]);

        $exists = Period::where('month', $validated['month'])->where('year', $validated['year'])->exists();
        if ($exists) {
            return redirect()->back()->withInput()->with('error', 'Periode bulan/tahun ini sudah ada.');
        }

        $start  = \Carbon\Carbon::create($validated['year'], $validated['month'], 1);
        $end    = $start->copy()->endOfMonth();
        $pay    = $start->copy()->addMonth()->setDay(20);

        Period::create([
            'month'      => $validated['month'],
            'year'       => $validated['year'],
            'start_date' => $start->toDateString(),
            'end_date'   => $end->toDateString(),
            'pay_date'   => $pay->toDateString(),
            'status'     => 'draft',
        ]);

        return redirect()->route('period.index')->with('success', 'Periode berhasil ditambahkan.');
    }

    public function edit(Period $period)
    {
        if ($period->status === 'closed') {
            return redirect()->route('period.index')->with('error', 'Periode sudah ditutup, tidak bisa diedit.');
        }
        return view('period.form', ['period' => $period]);
    }

    public function update(Request $request, Period $period)
    {
        if ($period->status === 'closed') {
            return redirect()->route('period.index')->with('error', 'Periode sudah ditutup.');
        }

        $validated = $request->validate([
            'month' => 'required|integer|between:1,12',
            'year'  => 'required|integer|min:2020|max:2100',
        ]);

        $start = \Carbon\Carbon::create($validated['year'], $validated['month'], 1);
        $end   = $start->copy()->endOfMonth();
        $pay   = $start->copy()->addMonth()->setDay(20);

        $period->update([
            'month'      => $validated['month'],
            'year'       => $validated['year'],
            'start_date' => $start->toDateString(),
            'end_date'   => $end->toDateString(),
            'pay_date'   => $pay->toDateString(),
        ]);

        return redirect()->route('period.index')->with('success', 'Periode berhasil diupdate.');
    }
}
