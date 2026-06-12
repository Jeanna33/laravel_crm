<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-semibold">Добавить контакт</h2>
    </x-slot>

    <div class="p-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('clients.store') }}"  class="bg-white p-6 rounded shadow">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Название</label>
                    <input type="text" name="name"
                           placeholder="Название"
                           class="border p-2 w-full mb-3">
                    <br/>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Электронная почта</label>
                    <input type="text" name="email"
                           class="border p-2 w-full mb-3">
                    <br/>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Номер телефона</label>
                    <input type="text" name="phone"
                           class="border p-2 w-full mb-3">
                    <br/>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Примечание</label>
                    <textarea name="notes"  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"></textarea>
                </div>
                <div class="mb-4">
                    <button type="submit" class="bg-green-500 px-4 py-2 rounded" style="border: 1px solid black">
                        Сохранить
                    </button>
                </div>

            </form>
        </div>

    </div>

</x-app-layout>
