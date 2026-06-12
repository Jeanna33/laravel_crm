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
            <div class="mb-2 text-sm text-gray-600">
                Найдено расходов: {{ $expenses->total() }}
            </div>
            <form method="GET" class="mb-4 flex gap-4">
                <select name="sort" class="border rounded p-2">
                    <option value="">Сортировка</option>
                    <option value="date_asc" {{ request('sort') == 'date_asc' ? 'selected' : '' }}>
                        Сначала ближайшие
                    </option>
                    <option value="date_desc" {{ request('sort') == 'date_desc' ? 'selected' : '' }}>
                        Сначала дальние
                    </option>
                </select>
                <label>С:</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}">

                <label>По:</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}">
                <button class="bg-blue-500 text-white px-4 py-2 rounded">
                    Фильтр
                </button>
                <a href="{{ route('expenses.index') }}" class="px-4 py-2 border rounded">
                    Сброс
                </a>
            </form>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <a href="{{ route('expenses.create') }}"
                   class="bg-green-500 px-4 py-2 rounded">
                    ➕ Добавить расход
                </a>
                @if($expenses->count() == 0)

                    <p class="text-gray-500">Расходов пока нет.</p>

                @else

                    <table class="mt-4 w-full border">

                        <thead>
                        <tr>
                            <th class="border p-2">Сумма</th>
                            <th class="border p-2">Дата</th>
                            <th class="border p-2">Категория</th>
                            <th class="border p-2">Счёт</th>
                            <th class="border p-2">Описание</th>
                            <th class="border p-2">Действия</th>
                        </tr>
                        </thead>

                        <tbody>

                        @foreach($expenses as $expense)

                            <tr class="border-t">

                                <td class="border p-2">
                                    {{ $expense->date }}
                                </td>

                                <td class="border p-2">
                                    {{ $expense->category->name ?? '-' }}
                                </td>

                                <td class="border p-2">
                                    {{ $expense->amount }}
                                </td>

                                <td class="border p-2">
                                    {{ $expense->account->name ?? '-' }}
                                </td>

                                <td class="border p-2">
                                    {{ $expense->description }}
                                </td>

                                <td class="border p-2">

                                    <a href="{{ route('expenses.edit', $expense->id) }}"
                                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                                        ✏
                                    </a>

                                    <form action="{{ route('expenses.destroy', $expense->id) }}" method="POST"
                                          onsubmit="return confirm('Удалить этот расход?')">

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
                    <div class="mt-4">
                        {{ $expenses->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>

</x-app-layout>
