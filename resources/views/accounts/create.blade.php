<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-semibold">Добавить счет</h2>
    </x-slot>

    <div class="p-6">

        <form method="POST" action="{{ route('accounts.store') }}">
            @csrf

            <input type="text" name="name"
                   placeholder="Название"
                   class="border p-2 w-full mb-3">
            <br/>
            <button class="bg-green-500 px-4 py-2 rounded" style="border: 1px solid black">
                Сохранить
            </button>

        </form>

    </div>

</x-app-layout>
