<?php
namespace App\Http\Controllers;

use App\Models\IncomeCategory;
use App\Models\ExpensesCategory;
use App\Models\Expense;
use App\Models\Income;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $income = IncomeCategory::where('user_id', auth()->id())->get();
        $expense = ExpensesCategory::where('user_id', auth()->id())->get();

        return view('category.index', compact('income','expense'));
    }

    public function createExpenseCategory()
    {
        $count = ExpensesCategory::where('user_id', auth()->id())->count();

        if ($count >= 10) {
            return redirect()
                ->route('category.index')
                ->with('error', 'Нельзя создать больше 10 категорий.');
        }

        return view('category.expense.create');
    }

    public function createIncomeCategory()
    {
        $count = IncomeCategory::where('user_id', auth()->id())->count();

        if ($count >= 10) {
            return redirect()
                ->route('category.index')
                ->with('error', 'Нельзя создать больше 10 категорий.');
        }

        return view('category.income.create');
    }

    public function storeIncomeCategory(Request $request)
    {
        $count = IncomeCategory::where('user_id', auth()->id())->count();

        if ($count >= 10) {
            return redirect()
                ->route('category.index')
                ->with('error', 'Нельзя создать больше 10 категорий.');
        }

        IncomeCategory::create([
            'name' => $request->name,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('category.index');
    }

    public function storeExpenseCategory(Request $request)
    {
        $count = ExpensesCategory::where('user_id', auth()->id())->count();

        if ($count >= 10) {
            return redirect()
                ->route('category.index')
                ->with('error', 'Нельзя создать больше 10 категорий.');
        }

        ExpensesCategory::create([
            'name' => $request->name,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('category.index');
    }

    public function editExpenseCategory(ExpensesCategory $expensesCategory)
    {
        return view('category.expense.edit', compact('expensesCategory'));
    }

    public function editIncomeCategory(IncomeCategory $incomeCategory)
    {
        return view('category.income.edit', compact('incomeCategory'));
    }

    public function updateIncomeCategory(Request $request, IncomeCategory $incomeCategory)
    {
        $incomeCategory->update([
            'name' => $request->name,
        ]);

        return redirect()->route('category.index');
    }

    public function updateExpenseCategory(Request $request, ExpensesCategory $expensesCategory)
    {
        $expensesCategory->update([
            'name' => $request->name,
        ]);

        return redirect()->route('category.index');
    }

    public function destroyIncomeCategory(IncomeCategory $incomeCategory)
    {
        $hasTasks = Income::where('category_id', $incomeCategory->id)->exists();

        if ($hasTasks) {
            return redirect()
                ->route('category.index')
                ->with('error', 'Нельзя удалить категорию, которая указана в доходах');
        }

        $incomeCategory->delete();

        return redirect()->route('category.index');
    }

    public function destroyExpenseCategory(ExpensesCategory $expensesCategory)
    {
        $hasTasks = Expense::where('category_id', $expensesCategory->id)->exists();

        if ($hasTasks) {
            return redirect()
                ->route('category.index')
                ->with('error', 'Нельзя удалить категорию, которая указана в расходах');
        }

        $expensesCategory->delete();

        return redirect()->route('category.index');
    }



}