<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    public function index()
    {
        $agents = Agent::latest()->get();
        return view('agent.index', compact('agents'));
    }

    public function create()
    {
        return view('agent.form', ['agent' => null]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'no_rek' => 'nullable|string|max:50',
        ]);

        Agent::create($validated);
        return redirect()->route('agent.index')->with('success', 'Agent berhasil ditambahkan.');
    }

    public function edit(Agent $agent)
    {
        return view('agent.form', ['agent' => $agent]);
    }

    public function update(Request $request, Agent $agent)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'no_rek' => 'nullable|string|max:50',
        ]);

        $agent->update($validated);
        return redirect()->route('agent.index')->with('success', 'Agent berhasil diupdate.');
    }

    public function destroy(Agent $agent)
    {
        $agent->delete();
        return redirect()->route('agent.index')->with('success', 'Agent berhasil dihapus.');
    }
}
