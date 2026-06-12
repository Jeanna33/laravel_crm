<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpensesCategory;
use App\Models\Account;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $query = Expense::where('user_id', auth()->id());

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
        $expenses =$query->paginate(5)->withQueryString();

        return view('expenses.index', compact('expenses'));
    }

    public function create()
    {
        $categories = ExpensesCategory::where('user_id', auth()->id())->get();
        $accounts = \App\Models\Account::where('user_id', auth()->id())->get();

        if(count($categories) == 0 || count($accounts) == 0)
        {
            return redirect()
                ->route('expenses.index')
                ->with('error', 'Сперва добавьте категории расходов и хотя бы один счёт');
        }


        return view('expenses.create', compact('categories','accounts'));
    }

    public function store(Request $request)
    {
        Expense::create([
            'amount' => $request->amount,
            'date' => $request->date,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'account_id' => $request->account_id,
            'user_id' => auth()->id()
        ]);

        return redirect()->route('expenses.index');
    }

    public function edit(Expense $expense)
    {
        $categories = Category::all();
        $accounts = \App\Models\Account::where('user_id', auth()->id())->get();

        return view('expenses.edit', compact('expense','categories','accounts'));
    }

    public function update(Request $request, Expense $expense)
    {
        $expense->update([
            'amount' => $request->amount,
            'date' => $request->date,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'account_id' => $request->account_id
        ]);


        return redirect()->route('expenses.index');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();

        return redirect()->route('expenses.index');
    }

    public function byCategory($category)
    {
        $expenses = \App\Models\Expense::with('category')
            ->where('user_id', auth()->id())
            ->whereHas('expenses_categories', function ($q) use ($category) {
                $q->where('name', $category);
            })
            ->get();

        return view('expenses.by-category', compact('expenses','category'));
    }
}
