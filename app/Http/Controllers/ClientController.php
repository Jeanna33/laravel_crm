<?php
namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Task;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = Client::where('user_id', auth()->id());

        if ($request->search) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }
        $clients= $query->latest()->get();

        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        Client::create([
            'name' => $request->name,
            'user_id' => auth()->id(),
            'email' => $request->email,
            'phone' => $request->phone,
            'notes' =>$request->notes,
        ]);

        return redirect()->route('clients.index');
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function view(Client $client)
    {
        if ($client->user_id !== auth()->id()) {
            abort(403);
        }

        return view('clients.view', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $client->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'notes' => $request->notes,
        ]);


        return redirect()->route('clients.index');
    }


    public function destroy(Client $client)
    {
        $hasTasks = Task::where('client_id', $client->id)->exists();

        if ($hasTasks) {
            return redirect()
                ->route('clients.index')
                ->with('error', 'Нельзя удалить клиента, так как у него есть задачи.');
        }

        $client->delete();

        return redirect()->route('clients.index');
    }
}
