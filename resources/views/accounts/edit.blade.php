<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-semibold">Редактировать счет</h2>
    </x-slot>

    <div class="p-6">

        <form method="POST" action="{{ route('accounts.update',$account) }}">
            @csrf
            @method('PUT')

            <input type="text" name="name"
                   value="{{ $account->name }}"
                   class="border p-2 w-full mb-3">
            <br/>
            <button class="bg-blue-500 px-4 py-2 rounded" style="border: 1px solid black">
                Обновить
            </button>

        </form>

    </div>

</x-app-layout>
