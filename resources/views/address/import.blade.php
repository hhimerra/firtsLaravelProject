<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight">Импорт адресов из Excel</h2>
            <a href="{{ route('addresses.index') }}" class="btn-secondary btn-sm">← Назад</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 px-4 py-3 bg-green-900/50 border border-green-700 text-green-300 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
                @if(session('added') || session('skipped'))
                    <div class="mb-4 px-4 py-3 bg-orange-900/50 border border-orange-700 text-orange-300 rounded-lg text-sm">
                        Импортировано: {{ session('added') }}, Пропущено: {{ session('skipped') }}
                    </div>
                @endif
            @endif

            @if($errors->any())
                <div class="mb-4 px-4 py-3 bg-red-900/50 border border-red-700 text-red-300 rounded-lg text-sm">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card p-6">
                <form method="POST" action="{{ route('addresses.import') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <x-input-label for="file" :value="__('Файл (.xlsx / .xls)')" />
                        <input type="file" name="file" id="file" accept=".xlsx,.xls"
                            class="mt-2 block w-full text-sm text-gray-300
                                file:me-4 file:py-2 file:px-4
                                file:rounded-lg file:border-0
                                file:text-sm file:font-semibold
                                file:bg-orange-900 file:text-orange-200
                                hover:file:bg-orange-800
                                focus:outline-none focus:ring-2 focus:ring-orange-500">
                    </div>

                    <div class="mb-4 p-3 bg-gray-700/50 rounded-lg text-sm text-gray-400">
                        <p>Файл должен содержать столбец <code class="text-orange-400">Адрес</code> с адресами.</p>
                        <p class="mt-1">Заголовок ожидается в 1-й строке.</p>
                    </div>

                    <div class="flex items-center gap-4 pt-4 border-t border-gray-700">
                        <button type="submit" class="btn-primary">Импортировать</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>