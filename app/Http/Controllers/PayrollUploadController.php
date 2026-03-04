<?php

namespace App\Http\Controllers;

use App\Models\Period;
use App\Imports\PayrollRecapImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class PayrollUploadController extends Controller
{
    public function index(Period $period)
    {
        if ($period->status === 'closed') {
            return redirect()->route('period.index')->with('error', 'Periode sudah ditutup.');
        }

        return view('payroll.upload', compact('period'));
    }

    public function store(Request $request, Period $period)
    {
        if ($period->status === 'closed') {
            return redirect()->back()->with('error', 'Periode sudah ditutup.');
        }

        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            Excel::import(new PayrollRecapImport($period->id), $request->file('file'));

            $period->status = 'processed';
            $period->save();

            return redirect()->route('period.dashboard', $period->id)
                ->with('success', 'Rekapan Excel berhasil diupload dan diproses.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memproses file: ' . $e->getMessage())
                ->withInput();
        }
    }
}
