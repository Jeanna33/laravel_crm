<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-semibold">Добавить расход</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg p-6">

                <form method="POST" action="{{ route('expenses.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block">Сумма</label>
                        <input type="number" name="amount"
                               class="border rounded w-full p-2">
                    </div>

                    <div class="mb-4">
                        <label class="block">Дата</label>
                        <input type="date" name="date"
                               class="border rounded w-full p-2">
                    </div>

                    <div class="mb-4">
                        <label class="block">Описание</label>
                        <textarea name="description"
                                  class="border rounded w-full p-2"></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block">Категория</label>

                        <select name="category_id" class="border rounded w-full p-2">

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>

                    </div>
                    <div class="mb-4">
                        <label class="block">Счёт</label>
                        <select name="account_id" class="border rounded w-full p-2">

                            @foreach($accounts as $account)
                                <option value="{{ $account->id }}">
                                    {{ $account->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <button class="bg-blue-600 px-4 py-2 border rounded">
                        Сохранить
                    </button>

                </form>

            </div>
        </div>
    </div>

</x-app-layout>
