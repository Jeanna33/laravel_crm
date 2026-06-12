<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use App\Models\Income;
use App\Models\IncomeCategory;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::where('user_id', auth()->id());

        // 🔹 Поиск по названию
        if ($request->search) {
            $query->where('title', 'like', '%'.$request->search.'%');
        }
        // 🔹 фильтр по статусу
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // 🔹 фильтр по клиенту
        if ($request->client_id) {
            $query->where('client_id', $request->client_id);
        }

        // 🔹 фильтр по дедлайну
        if ($request->deadline) {
            if ($request->deadline === 'today') {
                $query->whereDate('due_date', now()->toDateString());
            }

            if ($request->deadline === 'overdue') {
                $query->whereDate('due_date', '<', now())
                    ->where('status', '!=', 'done');
            }

            if ($request->deadline === 'future') {
                $query->whereDate('due_date', '>', now());
            }
        }

        if ($request->sort == 'due_asc') {
            $query->orderBy('due_date', 'asc');
        } elseif ($request->sort == 'due_desc') {
            $query->orderBy('due_date', 'desc');
        } else {
            $query->latest(); // по умолчанию
        }

        $tasks = $query->paginate(5)->withQueryString();

        $clients = \App\Models\Client::where('user_id', auth()->id())->get();
        $statuses = Task::STATUSES;

        return view('tasks.index', compact('tasks', 'clients', 'statuses'));
    }

    public function create()
    {
        $statuses = Task::STATUSES;
        $clients = \App\Models\Client::where('user_id', auth()->id())->get();

        return view('tasks.create',compact('statuses','clients'));
    }

    public function store(Request $request)
    {
        Task::create([
            'user_id' => auth()->id(),
            'client_id' => $request->client_id,
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
            'due_date' => $request->due_date,
            'price' => $request->price,
            'payment_status' => 1
        ]);

        return redirect()->route('tasks.index');
    }

    public function paid(Task $task,Request $request)
    {
        $accounts = \App\Models\Account::where('user_id', auth()->id())->get();
        $categories = IncomeCategory::all();
        if($request->payed == 1)
        {
            if($request->amount > 0)
            {
                Income::create([
                    'user_id' => auth()->id(),
                    'amount' => $request->amount,
                    'date' => $request->date,
                    'category_id' => $request->category_id,
                    'description' => $request->description,
                    'account_id' => $request->account_id,
                    'task_id' => $task->id
                ]);
            }

            $task->update(['payment_status' => 2]);

            $tasks = Task::where('user_id', auth()->id())->get();
            $statuses = Task::STATUSES;

            return view('tasks.index', compact('tasks','statuses'));
        }

        return view('tasks.paid', compact('task','accounts','categories'));
    }

    public function edit(Task $task)
    {
        $statuses = Task::STATUSES;
        $clients = \App\Models\Client::where('user_id', auth()->id())->get();
        return view('tasks.edit', compact('task','statuses','clients'));
    }

    public function update(Request $request, Task $task)
    {
        $task->update([
            'client_id' => $request->client_id,
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
            'due_date' => $request->due_date,
            'price' => $request->price
        ]);


        return redirect()->route('tasks.index');
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index');
    }
}
