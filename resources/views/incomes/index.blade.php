<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Доходы
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-2 text-sm text-gray-600">
                Найдено доходов: {{ $incomes->total() }}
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
                <a href="{{ route('incomes.index') }}" class="px-4 py-2 border rounded">
                    Сброс
                </a>
            </form>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <a href="{{ route('incomes.create') }}"
               class="bg-green-500 px-4 py-2 rounded">
                ➕ Добавить доход
            </a>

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
                @foreach($incomes as $income)
                    <tr>

                        <td class="border p-2">{{ $income->amount }}</td>
                        <td class="border p-2">{{ $income->date }}</td>
                        <td class="border p-2">{{ $income->category->name ?? '-' }}</td>
                        <td class="border p-2">{{ $income->account->name ?? '-' }}</td>
                        <td class="border p-2">{{ $income->description }}</td>

                        <td class="border p-2">

                            <a href="{{ route('incomes.edit',$income) }}"
                               class="bg-blue-500 hover:bg-blue-600 px-2 py-1 rounded">
                                Редактировать
                            </a>

                            <form action="{{ route('incomes.destroy',$income) }}"
                                  method="POST"
                                  class="inline"
                                  onsubmit="return confirm('Удалить этот доход?')">
                                @csrf
                                @method('DELETE')

                                <button
                                    class="bg-red-500 text-white px-2 py-1 rounded">
                                    Удалить
                                </button>

                            </form>

                        </td>

                    </tr>
                @endforeach
                </tbody>

            </table>
                <div class="mt-4">
                    {{ $incomes->links() }}
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
