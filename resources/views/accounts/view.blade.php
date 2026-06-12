<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-semibold">
            Счёт: {{ $account->name }}
        </h2>
    </x-slot>

    <div class="p-6 space-y-6">

        {{-- Баланс --}}
        <div class="bg-blue-100 p-4 rounded shadow">
            <h3 class="text-sm text-gray-600">Баланс</h3>
            <p class="text-2xl font-bold">
                {{ number_format($account->balance, 2, '.', ' ') }} ₽
            </p>
        </div>

        {{-- Фильтр операций (по желанию можно добавить) --}}
        {{-- <form method="GET" class="flex gap-4 mb-4">
            <input type="date" name="date_from" class="border rounded p-2" value="{{ request('date_from') }}">
            <input type="date" name="date_to" class="border rounded p-2" value="{{ request('date_to') }}">
            <button class="bg-blue-500 text-white px-4 py-2 rounded">Фильтр</button>
        </form> --}}

        {{-- История операций --}}
        <div class="bg-white rounded shadow p-4">

            <h3 class="text-lg font-semibold mb-4">
                История операций
            </h3>

            @if($transactions->isEmpty())
                <p class="text-gray-500">Операций пока нет</p>
            @else
                <div class="space-y-2">
                    @foreach($transactions as $t)
                        <div class="flex justify-between items-center border-b py-2">

                            <div class="space-y-1">
                                {{-- Дата --}}
                                <div class="text-sm text-gray-500">
                                    {{ \Carbon\Carbon::parse($t->date)->format('d.m.Y') }}
                                </div>

                                {{-- Категория --}}
                                <div class="font-semibold">
                                    {{ $t->category?->name ?? '-' }}
                                </div>

                                {{-- Описание --}}
                                <div class="text-sm text-gray-400">
                                    {{ $t->description ?? '-' }}
                                </div>
                            </div>

                            {{-- Сумма --}}
                            <div class="text-lg font-bold {{ $t->type === 'expense' ? 'text-red-500' : 'text-green-500' }}">
                                {{ $t->type === 'expense' ? '-' : '+' }}
                                {{ number_format($t->amount, 2, '.', ' ') }} ₽
                            </div>

                        </div>
                    @endforeach
                </div>
            @endif

        </div>

    </div>

</x-app-layout>
