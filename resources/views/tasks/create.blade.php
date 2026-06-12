<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Добавить задачу
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <form action="{{ route('tasks.store') }}" method="POST" class="bg-white p-6 rounded shadow">
                @csrf

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Заголовок</label>
                    <input
                        type="text"
                        name="title"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                        required
                    >
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Описание задачи</label>
                    <textarea name="description" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"></textarea>
                </div>
                <div class="mb-4">
                    <label class="block">Cтатус</label>
                    <select name="status" class="border rounded w-full p-2">

                        @foreach($statuses as $value => $label)
                            <option value="{{ $value }}">
                                {{ $label }}
                            </option>
                        @endforeach

                    </select>
                </div>
                <div class="mb-4">
                    <label class="block">Клиент</label>
                    <select name="client_id" class="border rounded w-full p-2">
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}">
                                {{ $client->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Оплата</label>
                    <input
                        type="number"
                        name="price"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                        required
                    >
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Срок сдачи (дедлайн)</label>
                    <input
                        type="date"
                        name="due_date"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                        required
                    >
                </div>
                <div class="mb-4">
                    <button
                        type="submit"
                        class="bg-green-500 px-4 py-2 rounded"
                        style="border: 1px solid black"
                    >
                        Сохранить
                    </button>
                </div>

            </form>

        </div>
    </div>

</x-app-layout>
