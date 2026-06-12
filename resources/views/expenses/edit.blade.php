<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-semibold">Редактировать расход</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto">

            <form method="POST" action="{{ route('expenses.update', $expense->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label>Сумма</label>
                    <input type="number" name="amount" value="{{ $expense->amount }}" class="border p-2 w-full">
                </div>

                <div class="mb-4">
                    <label>Дата</label>
                    <input type="date"
                           name="date"
                           value="{{ old('date', $expense->date?->format('Y-m-d')) }}"
                           class="border p-2 w-full">
                </div>

                <div class="mb-4">
                    <label>Категория</label>

                    <select name="category_id" class="border p-2 w-full">
                        @foreach($categories as $category)

                            <option value="{{ $category->id }}"
                                {{ $expense->category_id == $category->id ? 'selected' : '' }}>

                                {{ $category->name }}

                            </option>

                        @endforeach

                    </select>

                </div>
                <div class="mb-4">
                    <label class="block">Счёт</label>
                    <select name="account_id" class="border rounded w-full p-2">
                        <option value=""></option>
                        @foreach($accounts as $account)
                            <option value="{{ $account->id }}"
                                {{ $expense->account_id == $account->id ? 'selected' : '' }}>
                                {{ $account->name }}
                            </option>
                        @endforeach

                    </select>
                </div>
                <div class="mb-4">
                    <label>Описание</label>
                    <textarea name="description" class="border p-2 w-full">{{ $expense->description }}</textarea>
                </div>

                <button class="bg-blue-600 px-4 py-2 rounded">
                    Сохранить
                </button>

            </form>

        </div>
    </div>

</x-app-layout>
