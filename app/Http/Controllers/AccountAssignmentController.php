<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Agent;
use App\Models\AgentAccountAssignment;
use Illuminate\Http\Request;

class AccountAssignmentController extends Controller
{
    public function index()
    {
        $assignments = AgentAccountAssignment::with('agent', 'account')
            ->get()
            ->groupBy('agent_id');

        $agents   = Agent::orderBy('name')->get();
        $accounts = Account::active()->orderBy('account_name')->get();

        return view('assignment.index', compact('assignments', 'agents', 'accounts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'agent_id'   => 'required|exists:agents,id',
            'account_id' => 'required|exists:accounts,id',
        ]);

        $agentId   = $validated['agent_id'];
        $accountId = $validated['account_id'];

        $count = AgentAccountAssignment::where('agent_id', $agentId)->count();
        if ($count >= 2) {
            return redirect()->back()->with('error', 'Satu agent maksimal 2 akun.');
        }

        $exists = AgentAccountAssignment::where('account_id', $accountId)->exists();
        if ($exists) {
            return redirect()->back()->with('error', 'Akun ini sudah dipakai agent lain.');
        }

        AgentAccountAssignment::create([
            'agent_id'   => $agentId,
            'account_id' => $accountId,
        ]);

        return redirect()->back()->with('success', 'Pembagian akun berhasil ditambahkan.');
    }

    public function destroy(AgentAccountAssignment $assignment)
    {
        $assignment->delete();
        return redirect()->back()->with('success', 'Pembagian akun berhasil dihapus.');
    }
}
