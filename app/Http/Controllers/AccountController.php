<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index()
    {
        $accounts = Account::where('user_id', auth()->id())->get();

        return view('accounts.index', compact('accounts'));
    }

    public function create()
    {
        return view('accounts.create');
    }

    public function store(Request $request)
    {
        Account::create([
            'name' => $request->name,
            'user_id' => auth()->id()
        ]);

        return redirect()->route('accounts.index');
    }

    public function edit(Account $account)
    {
        return view('accounts.edit', compact('account'));
    }

    public function view(Account $account)
    {
        if ($account->user_id !== auth()->id()) {
            abort(403);
        }

        $expenses = $account->expenses()
            ->with('category')
            ->get()
            ->map(function ($item) {
                $item->type = 'expense';
                return $item;
            });

        $incomes = $account->incomes()
            ->with('category')
            ->get()
            ->map(function ($item) {
                $item->type = 'income';
                return $item;
            });

        $transactions = $expenses
            ->merge($incomes)
            ->sortByDesc('date')
            ->values();

        return view('accounts.view', compact('account', 'transactions'));
    }

    public function update(Request $request, Account $account)
    {
        $account->update([
            'name' => $request->name,
        ]);

        return redirect()->route('accounts.index');
    }

    public function destroy(Account $account)
    {
        $account->delete();

        return redirect()->route('accounts.index');
    }
}
