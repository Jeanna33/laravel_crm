<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-semibold">Счета</h2>
    </x-slot>

    <div class="p-6">

        <a href="{{ route('accounts.create') }}"
           class="bg-green-500 px-4 py-2 rounded" style="border: 1px solid black">
            ➕ Добавить счет
        </a>

        <table class="w-full mt-4 border" style="background-color: white">

            <tr>
                <th class="p-2">Название</th>
                <th class="p-2">Баланс</th>
                <th class="p-2">Действия</th>
            </tr>

            @foreach($accounts as $account)

                <tr class="border-t">
                    <td class="p-2">{{ $account->name }}</td>
                    <td class="p-2">{{ $account->balance }}</td>

                    <td class="p-2">

                        <a href="{{ route('accounts.edit',$account) }}"
                           class="bg-blue-500 text-white px-2 py-1 rounded">
                            ✏
                        </a>

                        <a href="{{ route('accounts.view',$account) }}"
                           class="bg-gray-500 text-white px-2 py-1 rounded">
                            👁
                        </a>

                        <form action="{{ route('accounts.destroy',$account) }}"
                              method="POST"
                              class="inline">
                            @csrf
                            @method('DELETE')

                            <button class="bg-red-500 text-white px-2 py-1 rounded">
                                🗑
                            </button>
                        </form>

                    </td>
                </tr>

            @endforeach

        </table>

    </div>

</x-app-layout>
