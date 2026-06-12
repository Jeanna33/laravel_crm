<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Расходы: {{ $category }}
        </h2>
    </x-slot>

    <div class="p-6">

        <table class="w-full border">

            <tr class="bg-gray-100" style="background-color: lightgrey">
                <th class="p-2">Дата</th>
                <th class="p-2">Категория</th>
                <th class="p-2">Сумма</th>
                <th class="p-2">Описание</th>
            </tr>

            @foreach($expenses as $expense)

                <tr style="background-color: white">
                    <td class="p-2">{{ $expense->date }}</td>
                    <td class="p-2">{{ $expense->category->name }}</td>
                    <td class="p-2">{{ $expense->amount }}</td>
                    <td class="p-2">{{ $expense->description }}</td>
                </tr>

            @endforeach

        </table>

    </div>

</x-app-layout>
