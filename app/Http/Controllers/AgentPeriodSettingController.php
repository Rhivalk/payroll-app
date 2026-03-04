<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\AgentPeriodSetting;
use App\Models\Period;
use Illuminate\Http\Request;

class AgentPeriodSettingController extends Controller
{
    public function index(Period $period)
    {
        if ($period->status === 'closed') {
            return redirect()->route('period.index')->with('error', 'Periode sudah ditutup.');
        }

        $agents = Agent::orderBy('name')->get();
        $settings = AgentPeriodSetting::where('period_id', $period->id)->get()->keyBy('agent_id');

        return view('settings.index', compact('period', 'agents', 'settings'));
    }

    public function store(Request $request, Period $period)
    {
        if ($period->status === 'closed') {
            return redirect()->back()->with('error', 'Periode sudah ditutup.');
        }

        $validated = $request->validate([
            'agent_id' => 'required|exists:agents,id',
            'koperasi' => 'nullable|integer|min:0',
            'olahraga' => 'nullable|integer|min:0',
            'telat' => 'nullable|integer|min:0',
            'off' => 'nullable|integer|min:0',
            'tanpa_keterangan' => 'nullable|integer|min:0',
        ]);

        AgentPeriodSetting::updateOrCreate(
            [
                'agent_id' => $validated['agent_id'],
                'period_id' => $period->id,
            ],
            [
                'koperasi' => $validated['koperasi'] ?? 0,
                'olahraga' => $validated['olahraga'] ?? 0,
                'telat' => $validated['telat'] ?? 0,
                'off' => $validated['off'] ?? 0,
                'tanpa_keterangan' => $validated['tanpa_keterangan'] ?? 0,
            ]
        );

        return redirect()->back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}
