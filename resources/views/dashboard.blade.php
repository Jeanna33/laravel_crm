<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Счета
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-3 gap-6">
                <div class="bg-green-100 p-6 rounded shadow">
                    <h3 class="text-lg font-semibold">Категории</h3>
                    <p class="text-2xl font-bold">

                    </p>
                    <br/>
                    <a href="{{ route('category.index') }}"
                       class="bg-green-500 px-4 py-2 rounded" style="border: 1px solid black;">
                        Просмотр категорий
                    </a>
                </div>
                <div class="bg-green-100 p-6 rounded shadow">
                    <h3 class="text-lg font-semibold">Счета</h3>
                    <p class="text-2xl font-bold">

                    </p>
                    <br/>
                    <a href="{{ route('accounts.index') }}"
                       class="bg-green-500 px-4 py-2 rounded" style="border: 1px solid black;">
                        Просмотр счетов
                    </a>
                </div>
                <div class="bg-green-100 p-6 rounded shadow">
                    <h3 class="text-lg font-semibold">Доходы</h3>
                    <p class="text-2xl font-bold">
                        {{ $totalIncome }} ₽
                    </p>
                    <br/>
                    <a href="{{ route('incomes.index') }}"
                       class="bg-green-500 px-4 py-2 rounded">
                       Просмотр доходов
                    </a>
                </div>

                <div class="bg-red-100 p-6 rounded shadow">
                    <h3 class="text-lg font-semibold">Расходы</h3>
                    <p class="text-2xl font-bold">
                        {{ $totalExpense }} ₽
                    </p>
                    <br/>
                    <a href="{{ route('expenses.index') }}"
                       class="bg-green-500 px-4 py-2 rounded">
                        Просмотр расходов
                    </a>
                </div>

                <div class="bg-blue-100 p-6 rounded shadow">
                    <h3 class="text-lg font-semibold">Баланс</h3>
                    <p class="text-2xl font-bold">
                        {{ $balance }} ₽
                    </p>
                </div>

            </div>
                <form method="GET" action="{{ route('dashboard') }}" class="mb-6 flex gap-4">
                <div>
                    <label>От</label>
                    <input type="date"
                           name="date_from"
                           value="{{ request('date_from') }}"
                           class="border rounded p-1">
                </div>

                <div>
                    <label>До</label>
                    <input type="date"
                           name="date_to"
                           value="{{ request('date_to') }}"
                           class="border rounded p-1">
                </div>

                <button class="bg-blue-500 px-4 py-1 rounded" style="background-color: blue">
                    Фильтр
                </button>

                <a href="{{ route('dashboard') }}"
                   class="bg-gray-300 px-4 py-1 rounded" style="background-color: gray">
                    Сброс
                </a>
            </form>
            <div class="bg-white p-6 rounded shadow">

                <h3 class="text-lg font-semibold mb-4">
                    🔥 Топ категорий расходов
                </h3>

                <table class="w-full">

                    @foreach($topCategories as $category)

                        <tr class="border-b">
                            <td class="py-2">
                                {{ $category->name }}
                            </td>

                            <td class="text-right font-semibold">
                                {{ $category->total }} ₽
                            </td>
                        </tr>

                    @endforeach

                </table>

            </div>
            <br/>

            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div class="bg-white p-6 rounded shadow">
                    <h3 class="text-lg font-semibold mb-4">
                        Доходы и расходы
                    </h3>

                    <div class="h-[300px]" style="height: 300px;">
                        <canvas id="financeChart" style="height: 300px;"></canvas>
                    </div>
                </div>

                <div class="bg-white p-6 rounded shadow">
                    <h3 class="text-lg font-semibold mb-4">
                        Расходы по категориям
                    </h3>

                    <div class="h-[300px]" style="height: 300px;">
                        <canvas id="categoryChart" style="height: 300px;"></canvas>
                    </div>
                </div>

            </div>

        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</x-app-layout>
<script>

    const incomeData = @json($incomeData);
    const expenseData = @json($expenseData);

    const labels = [
        'Jan','Feb','Mar','Apr','May','Jun',
        'Jul','Aug','Sep','Oct','Nov','Dec'
    ];

    new Chart(document.getElementById('financeChart'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Доходы',
                    data: incomeData,
                },
                {
                    label: 'Расходы',
                    data: expenseData,
                }
            ]
        }
    });

    const categoryLabels = @json($categoryLabels);
    const categoryData = @json($categoryData);

    const chart = new Chart(document.getElementById('categoryChart'), {

        type: 'doughnut',

        data: {
            labels: categoryLabels,
            datasets: [{
                data: categoryData
            }]
        },

        options: {

            onClick: (event, elements) => {

                if(elements.length > 0){

                    const index = elements[0].index;
                    const category = categoryLabels[index];

                    window.location =
                        "/expenses/category/" + encodeURIComponent(category);

                }

            }

        }

    });
</script>
