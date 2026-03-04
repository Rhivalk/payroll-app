<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index()
    {
        $accounts = Account::latest()->get();
        return view('account.index', compact('accounts'));
    }

    public function create()
    {
        return view('account.form', ['account' => null]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'account_name' => 'required|string|max:255',
        ]);

        Account::create(array_merge($validated, ['is_active' => true]));
        return redirect()->route('account.index')->with('success', 'Akun berhasil ditambahkan.');
    }

    public function edit(Account $account)
    {
        return view('account.form', ['account' => $account]);
    }

    public function update(Request $request, Account $account)
    {
        $validated = $request->validate([
            'account_name' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        $account->update(array_merge($validated, [
            'is_active' => $request->boolean('is_active'),
        ]));
        return redirect()->route('account.index')->with('success', 'Akun berhasil diupdate.');
    }

    public function destroy(Account $account)
    {
        $account->delete();
        return redirect()->route('account.index')->with('success', 'Akun berhasil dihapus.');
    }
}
