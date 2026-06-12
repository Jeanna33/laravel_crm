<x-app-layout>

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Мои расходы
            </h2>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form method="GET" class="mb-4 flex gap-4">
                <input
                    type="text"
                    name="search"
                    placeholder="Поиск по названию"
                    value="{{ request('search') }}"
                    class="border rounded p-2"
                >
                <button class="bg-blue-500 text-white px-4 py-2 rounded">
                    Фильтр
                </button>

                <a href="{{ route('tasks.index') }}" class="px-4 py-2 border rounded">
                    Сброс
                </a>
            </form>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <a href="{{ route('clients.create') }}"
                   class="bg-blue-600 hover:bg-blue-700 font-semibold py-2 px-5 rounded-lg shadow">
                    ➕ Добавить контакт
                </a>
                @if($clients->count() == 0)

                    <p class="text-gray-500">Контактных лиц пока нет</p>

                @else

                    <table class="mt-4 w-full border">

                        <thead>
                        <tr>
                            <th class="border p-2">Название</th>
                            <th class="border p-2">Контактные данные</th>
                            <th class="border p-2">Заметки</th>
                        </tr>
                        </thead>

                        <tbody>

                        @foreach($clients as $client)

                            <tr class="border-t">

                                <td class="border p-2">
                                    {{ $client->name }}
                                </td>

                                <td class="border p-2">
                                   Телефон: {{ $client->phone }}  Email: {{ $client->email }}
                                </td>

                                <td class="border p-2">
                                    {{ $client->notes }}
                                </td>

                                <td class="border p-2">

                                    <a href="{{ route('clients.edit', $client->id) }}"
                                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                                        ✏
                                    </a>

                                    <form action="{{ route('clients.destroy', $client->id) }}" method="POST"
                                          onsubmit="return confirm('Удалить это контактное лицо?')">

                                        @csrf
                                        @method('DELETE')

                                        <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">
                                            🗑
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @endforeach

                        </tbody>

                    </table>

                @endif

            </div>
        </div>
    </div>

</x-app-layout>
