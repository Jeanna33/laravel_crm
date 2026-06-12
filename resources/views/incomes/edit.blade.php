<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Редактировать доход
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <form action="{{ route('incomes.update', $income) }}" method="POST" class="bg-white p-6 rounded shadow">

                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Сумма</label>

                    <input
                        type="number"
                        step="0.01"
                        name="amount"
                        value="{{ old('amount', $income->amount) }}"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                        required
                    >

                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Дата</label>

                    <input
                        type="date"
                        name="date"
                        value="{{ old('date', $income->date) }}"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                        required
                    >

                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Категория</label>

                    <select name="category_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">

                        @foreach($categories as $category)

                            <option
                                value="{{ $category->id }}"
                                @if(old('category_id', $income->category_id) == $category->id) selected @endif
                            >

                                {{ $category->name }}

                            </option>

                        @endforeach

                    </select>

                </div>
                <div class="mb-4">
                    <label class="block">Счёт</label>
                    <select name="account_id" class="border rounded w-full p-2">

                        @foreach($accounts as $account)
                            <option value="{{ $account->id }}"
                                {{ $income->category_id == $account->id ? 'selected' : '' }}>
                                {{ $account->name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Описание</label>

                    <textarea
                        name="description"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                    >

{{ old('description', $income->description) }}

</textarea>

                </div>

                <button
                    type="submit"
                    class="bg-blue-500 px-4 py-2 rounded"
                >

                    Обновить

                </button>

                <a
                    href="{{ route('incomes.index') }}"
                    class="ml-2 text-gray-600"
                >

                    Отмена

                </a>

            </form>

        </div>
    </div>

</x-app-layout>
