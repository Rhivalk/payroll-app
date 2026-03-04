<?php

namespace App\Http\Controllers;

use App\Models\Period;
use App\Models\ThresholdSetting;
use Illuminate\Http\Request;

class ThresholdSettingController extends Controller
{
    protected array $rules = [
        'min_hours'            => 'required|integer|min:0',
        'min_apm'              => 'required|numeric|min:0',
        'min_tpa'              => 'required|numeric|min:0',
        'min_rlv'              => 'required|numeric|min:0',
        'max_mst'              => 'required|numeric|min:0',
        'max_rate'             => 'required|integer|min:0',
        'min_rate'             => 'required|integer|min:0',
        'penalty_per_category' => 'required|integer|min:0',
    ];

    public function globalIndex()
    {
        $threshold = ThresholdSetting::whereNull('period_id')->first();
        return view('threshold.global', compact('threshold'));
    }

    public function globalStore(Request $request)
    {
        $validated = $request->validate($this->rules);

        ThresholdSetting::updateOrCreate(
            ['period_id' => null],
            $validated
        );

        return back()->with('success', 'Threshold global berhasil disimpan.');
    }

    public function index(Period $period)
    {
        $threshold = ThresholdSetting::where('period_id', $period->id)->first();
        return view('threshold.index', compact('period', 'threshold'));
    }

    public function store(Request $request, Period $period)
    {
        $validated = $request->validate($this->rules);

        ThresholdSetting::updateOrCreate(
            ['period_id' => $period->id],
            $validated
        );

        return redirect()->route('period.dashboard', $period->id)->with('success', 'Threshold berhasil diupdate.');
    }
}
