<x-app-layout>

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Мои задачи
            </h2>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-2 text-sm text-gray-600">
                Найдено задач: {{ $tasks->total() }}
            </div>
            <form method="GET" class="mb-4 flex gap-4">
                {{-- Поиск по названию --}}
                <input
                    type="text"
                    name="search"
                    placeholder="Поиск по названию"
                    value="{{ request('search') }}"
                    class="border rounded p-2"
                >
                {{-- Статус --}}
                <select name="status" class="border rounded p-2">
                    <option value="">Все статусы</option>
                    @foreach($statuses as $value => $label)
                        <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>

                {{-- Клиент --}}
                <select name="client_id" class="border rounded p-2">
                    <option value="">Все клиенты</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" {{ request('client_id') == $client->id ? 'selected' : '' }}>
                            {{ $client->name }}
                        </option>
                    @endforeach
                </select>

                {{-- Дедлайн --}}
                <select name="deadline" class="border rounded p-2">
                    <option value="">Все даты</option>
                    <option value="today" {{ request('deadline') == 'today' ? 'selected' : '' }}>Сегодня</option>
                    <option value="overdue" {{ request('deadline') == 'overdue' ? 'selected' : '' }}>Просрочено</option>
                    <option value="future" {{ request('deadline') == 'future' ? 'selected' : '' }}>Будущие</option>
                </select>

                <select name="sort" class="border rounded p-2">
                    <option value="">Сортировка</option>
                    <option value="due_asc" {{ request('sort') == 'due_asc' ? 'selected' : '' }}>
                        Сначала ближайшие
                    </option>
                    <option value="due_desc" {{ request('sort') == 'due_desc' ? 'selected' : '' }}>
                        Сначала дальние
                    </option>
                </select>

                <button class="bg-blue-500 text-white px-4 py-2 rounded">
                    Фильтр
                </button>

                <a href="{{ route('tasks.index') }}" class="px-4 py-2 border rounded">
                    Сброс
                </a>

            </form>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <a href="{{ route('tasks.create') }}"
                   class="bg-blue-600 hover:bg-blue-700 font-semibold py-2 px-5 rounded-lg shadow">
                    ➕ Добавить задачу
                </a>
                @if($tasks->count() == 0)

                    <p class="text-gray-500">Задач пока нет</p>

                @else

                    <table class="mt-4 w-full border">

                        <thead>
                        <tr>
                            <th class="border p-2">Заголовок</th>
                            <th class="border p-2">Статус</th>
                            <th class="border p-2">Описание</th>
                            <th class="border p-2">Клиент</th>
                            <th class="border p-2">Стоимость</th>
                            <th class="border p-2">Оплата</th>
                            <th class="border p-2">Дата окончания работы (дедлайн)</th>
                        </tr>
                        </thead>

                        <tbody>

                        @foreach($tasks as $task)

                            <tr class="border-t">

                                <td class="border p-2">
                                    {{ $task->title }}
                                </td>

                                <td class="border p-2">
                                    @foreach($statuses as $name=>$label)
                                    {{ ($task->status==$name)? $label : '' }}
                                    @endforeach
                                </td>

                                <td class="border p-2">
                                    {{ $task->description }}
                                </td>
                                <td class="border p-2">
                                    {{ $task->client?->name ?? '-' }}
                                </td>
                                <td class="border p-2">
                                    {{ $task->price }}
                                </td>
                                <td class="border p-2">
                                    {{$task->payment_status == 1 ? 'Не оплачено' : 'Оплачено'}}
                                    @if($task->payment_status == 1)
                                        <br/>
                                        <a href="{{ route('tasks.paid', $task->id) }}"
                                           class="bg-yellow-500 hover:bg-yellow-600 px-3 py-1 rounded" style="border: 1px solid black;">
                                        Поменять статус
                                        </a>
                                    @endif
                                </td>
                                <td class="border p-2
    {{ $task->due_date && $task->due_date->isPast() ? 'bg-red-200 text-red-800' : '' }}">

                                    {{ $task->due_date?->format('Y-m-d') }}
                                </td>

                                <td class="border p-2">

                                    <a href="{{ route('tasks.edit', $task->id) }}"
                                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                                        ✏
                                    </a>

                                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST"
                                          onsubmit="return confirm('Удалить эту задачу?')">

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
                      {{ $tasks->links() }}
                    </div>

                @endif

            </div>
        </div>
    </div>

</x-app-layout>
