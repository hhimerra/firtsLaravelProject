<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Импорт адресов из Excel
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 px-4 py-2 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
                @if(session('added') || session('skipped'))
                    <div class="mb-4 px-4 py-2 bg-blue-100 border border-blue-400 text-blue-700 rounded">
                        Импортировано: {{ session('added') }}, Пропущено (дубликаты): {{ session('skipped') }}
                    </div>
                @endif
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('addresses.import') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label for="file" class="block text-sm font-medium text-gray-700">Файл (.xlsx / .xls)</label>
                        <input type="file" name="file" id="file" accept=".xlsx,.xls" class="mt-1 block w-full">
                        @if($errors->get('file'))
                            <p class="text-red-500 text-sm mt-1">{{ $errors->first('file') }}</p>
                        @endif
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">Импортировать</button>
                        <a href="{{ route('addresses.index') }}" class="text-sm text-gray-600 hover:underline">Отмена</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
