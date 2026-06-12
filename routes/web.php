<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\CategoryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class,'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');

    Route::get('/expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');
    Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');

    Route::get('/expenses/{expense}/edit', [ExpenseController::class, 'edit'])->name('expenses.edit');

    Route::put('/expenses/{expense}', [ExpenseController::class, 'update'])->name('expenses.update');

    Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');

    Route::get('/expenses/category/{category}',
        [ExpenseController::class,'byCategory']
    )->name('expenses.byCategory');

    Route::get('/incomes', [IncomeController::class, 'index'])->name('incomes.index');
    Route::get('/incomes/create', [IncomeController::class, 'create'])->name('incomes.create');
    Route::post('/incomes', [IncomeController::class, 'store'])->name('incomes.store');

    Route::get('/incomes/{income}/edit', [IncomeController::class, 'edit'])->name('incomes.edit');
    Route::put('/incomes/{income}', [IncomeController::class, 'update'])->name('incomes.update');
    Route::delete('/incomes/{income}', [IncomeController::class, 'destroy'])->name('incomes.destroy');

    Route::get('/accounts', [AccountController::class, 'index'])->name('accounts.index');
    Route::get('/accounts/create', [AccountController::class, 'create'])->name('accounts.create');
    Route::post('/accounts', [AccountController::class, 'store'])->name('accounts.store');

    Route::get('/accounts/{account}/edit', [AccountController::class, 'edit'])->name('accounts.edit');
    Route::get('/accounts/{account}/view', [AccountController::class, 'view'])->name('accounts.view');
    Route::put('/accounts/{account}', [AccountController::class, 'update'])->name('accounts.update');
    Route::delete('/accounts/{account}', [AccountController::class, 'destroy'])->name('accounts.destroy');


    Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
    Route::get('/clients/create', [ClientController::class, 'create'])->name('clients.create');
    Route::post('/clients', [ClientController::class, 'store'])->name('clients.store');

    Route::get('/clients/{client}/edit', [ClientController::class, 'edit'])->name('clients.edit');
    Route::get('/clients/{client}/view', [ClientController::class, 'view'])->name('clients.view');
    Route::put('/clients/{client}', [ClientController::class, 'update'])->name('clients.update');
    Route::delete('/clients/{client}', [ClientController::class, 'destroy'])->name('clients.destroy');

    //TaskController
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');

    Route::get('/tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');
    Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
    Route::get('/tasks/{task}/paid', [TaskController::class, 'paid'])->name('tasks.paid');
    Route::post('/tasks/{task}/paid', [TaskController::class, 'paid'])->name('tasks.paid');

    Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');

    Route::get('/category', [CategoryController::class, 'index'])->name('category.index');
    Route::get('/categories/expense/create', [CategoryController::class, 'createExpenseCategory'])
        ->name('categories.expense.create');

    Route::get('/categories/income/create', [CategoryController::class, 'createIncomeCategory'])
        ->name('categories.income.create');

    Route::post('/categories/income/store', [CategoryController::class, 'storeIncomeCategory'])
        ->name('categories.income.store');

    Route::post('/categories/expense/store', [CategoryController::class, 'storeExpenseCategory'])
        ->name('categories.expense.store');

    Route::get('/categories/income/{income_category}/edit', [CategoryController::class, 'editIncomeCategory'])->name('categories.income.edit');

   //Route::get('/categories/expense/{expense_category}/edit', [CategoryController::class, 'editExpenseCategory'])->name('categories.expense.edit');

    Route::put('/categories/income/{income_category}', [CategoryController::class, 'updateIncomeCategory'])->name('categories.income.update');

   // Route::put('/categories/expense/{expense_category}', [CategoryController::class, 'updateExpenseCategory'])->name('categories.expense.update');

    Route::get(
        '/categories/expense/{expensesCategory}/edit',
        [CategoryController::class, 'editExpenseCategory']
    )->name('categories.expense.edit');

    Route::put(
        '/categories/expense/{expensesCategory}',
        [CategoryController::class, 'updateExpenseCategory']
    )->name('categories.expense.update');

    Route::delete('/categories/income/{income_category}', [CategoryController::class, 'destroyIncomeCategory'])->name('categories.income.destroy');

    Route::delete('/categories/expense/{expensesCategory}', [CategoryController::class, 'destroyExpenseCategory'])->name('categories.expense.destroy');


});

Route::get('/register', [RegisteredUserController::class, 'create'])->middleware('guest');
Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('guest');

// вход
Route::get('/login', [AuthenticatedSessionController::class, 'create'])->middleware('guest');
Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('guest');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth');

require __DIR__.'/auth.php';
