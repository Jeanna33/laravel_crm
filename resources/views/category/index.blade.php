<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Категории
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Категории расходов --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold">
                            Категории расходов
                        </h3>

                        <a href="{{ route('categories.expense.create') }}"
                           class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Добавить
                        </a>
                    </div>

                    <table class="min-w-full border border-gray-300">
                        <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 border text-left">
                                Название
                            </th>
                            <th></th>
                        </tr>
                        </thead>

                        <tbody>
                        @forelse($expense as $category)
                            <tr>
                                <td class="px-4 py-2 border">
                                    {{ $category->name }}
                                </td>
                                <td class="px-4 py-2 border">
                                    <a href="{{ route('categories.expense.edit', $category->id) }}"
                                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                                        ✏
                                    </a>
                                    <form action="{{ route('categories.expense.destroy', $category->id) }}" method="POST"
                                          onsubmit="return confirm('Удалить эту категорию?')">

                                        @csrf
                                        @method('DELETE')

                                        <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">
                                            🗑
                                        </button>

                                    </form>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td class="px-4 py-2 border text-gray-500">
                                    Категории отсутствуют
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Категории доходов --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold">
                            Категории доходов
                        </h3>

                        <a href="{{ route('categories.income.create') }}"
                           class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                            Добавить
                        </a>
                    </div>

                    <table class="min-w-full border border-gray-300">
                        <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 border text-left">
                                Название
                            </th>
                            <th></th>
                        </tr>
                        </thead>

                        <tbody>
                        @forelse($income as $category)
                            <tr>
                                <td class="px-4 py-2 border">
                                    {{ $category->name }}
                                </td>
                                <td class="px-4 py-2 border">
                                    <a href="{{ route('categories.income.edit', $category->id) }}"
                                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                                        ✏
                                    </a>
                                    <form action="{{ route('categories.income.destroy', $category->id) }}" method="POST"
                                          onsubmit="return confirm('Удалить эту категорию?')">

                                        @csrf
                                        @method('DELETE')

                                        <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">
                                            🗑
                                        </button>

                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-4 py-2 border text-gray-500">
                                    Категории отсутствуют
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>