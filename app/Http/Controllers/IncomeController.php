<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Income;
use App\Models\IncomeCategory;
use App\Models\Account;

class IncomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Income::where('user_id', auth()->id())->with('category');
        if ($request->date_from) {
            $query->whereDate('date', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $query->whereDate('date', '<=', $request->date_to);
        }
        if ($request->sort == 'date_asc') {
            $query->orderBy('date', 'asc');
        } elseif ($request->sort == 'date_desc') {
            $query->orderBy('date', 'desc');
        } else {
            $query->latest(); // по умолчанию
        }
        $incomes =$query->paginate(5)->withQueryString();

        return view('incomes.index', compact('incomes'));
    }

    public function create()
    {
        $categories = IncomeCategory::where('user_id', auth()->id())->get();
        $accounts = \App\Models\Account::where('user_id', auth()->id())->get();

        if(count($categories) == 0 || count($accounts) == 0)
        {
            return redirect()
                ->route('incomes.index')
                ->with('error', 'Сперва добавьте категории доходов и хотя бы один счёт');
        }


        return view('incomes.create', compact('categories','accounts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'date' => 'required|date',
            'category_id' => 'required|exists:income_categories,id', // проверка для income_categories
            'description' => 'nullable|string',
        ]);

        Income::create([
            'user_id' => auth()->id(),
            'amount' => $request->amount,
            'date' => $request->date,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'account_id' => $request->account_id,
            'task_id' => 0
        ]);

        return redirect()->route('incomes.index')->with('success', 'Доход добавлен!');
    }

    public function edit(Income $income)
    {
        $categories = IncomeCategory::all();
        $accounts = \App\Models\Account::where('user_id', auth()->id())->get();

        return view('incomes.edit', compact('income', 'categories','accounts'));
    }

    public function update(Request $request, Income $income)
    {

        $request->validate([
            'amount' => 'required|numeric',
            'date' => 'required|date',
            'category_id' => 'required|exists:income_categories,id',
            'description' => 'nullable|string',
        ]);

        $income->update([
            'amount' => $request->amount,
            'date' => $request->date,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'account_id' => $request->account_id
        ]);

        return redirect()->route('incomes.index')->with('success', 'Доход обновлён!');
    }

    public function destroy(Income $income)
    {
        $income->delete();

        return redirect()->route('incomes.index')->with('success', 'Доход удалён!');
    }
}
