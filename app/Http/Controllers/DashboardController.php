<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\Income;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();

        $incomeQuery = Income::where('incomes.user_id', $userId);
        $expenseQuery = Expense::where('expenses.user_id', $userId);

        if ($request->date_from) {
            $incomeQuery->whereDate('date', '>=', $request->date_from);
            $expenseQuery->whereDate('date', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $incomeQuery->whereDate('date', '<=', $request->date_to);
            $expenseQuery->whereDate('date', '<=', $request->date_to);
        }

        $totalIncome = $incomeQuery->sum('amount');
        $totalExpense = $expenseQuery->sum('amount');
        $balance = $totalIncome - $totalExpense;

        $incomeRaw = $incomeQuery
            ->select(
                DB::raw('MONTH(date) as month'),
                DB::raw('SUM(amount) as total')
            )
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $expenseRaw = $expenseQuery
            ->select(
                DB::raw('MONTH(date) as month'),
                DB::raw('SUM(amount) as total')
            )
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $incomeData = [];
        $expenseData = [];

        for ($i = 1; $i <= 12; $i++) {
            $incomeData[] = $incomeRaw[$i] ?? 0;
            $expenseData[] = $expenseRaw[$i] ?? 0;
        }

        $categoryQuery = Expense::select(
            'expenses_categories.name',
            DB::raw('SUM(expenses.amount) as total')
        )
            ->join('expenses_categories', 'expenses.category_id', '=', 'expenses_categories.id')
            ->where('expenses.user_id', $userId)
            ->where('expenses_categories.user_id', $userId);


        if ($request->date_from) {
            $categoryQuery->whereDate('expenses.date','>=',$request->date_from);
        }

        if ($request->date_to) {
            $categoryQuery->whereDate('expenses.date','<=',$request->date_to);
        }

        $categoryExpenses = $categoryQuery
            ->groupBy('expenses_categories.name')
            ->get();

        $categoryLabels = $categoryExpenses->pluck('name');
        $categoryData = $categoryExpenses->pluck('total');

        $topCategories = \App\Models\Expense::selectRaw(
            'expenses_categories.name, SUM(expenses.amount) as total'
        )
            ->join('expenses_categories','expenses.category_id','=','expenses_categories.id')
            ->where('expenses_categories.user_id', $userId);

        if ($request->date_from) {
            $topCategories->whereDate('expenses.date','>=',$request->date_from);
        }

        if ($request->date_to) {
            $topCategories->whereDate('expenses.date','<=',$request->date_to);
        }

        $topCategories = $topCategories
            ->groupBy('expenses_categories.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalIncome',
            'totalExpense',
            'balance',
            'incomeData',
            'expenseData',
            'categoryLabels',
            'categoryData',
            'topCategories'
        ));
    }
}
