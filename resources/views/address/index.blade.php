<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Адреса
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 px-4 py-2 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-4 flex gap-2">
                <a href="{{ route('addresses.create') }}" class="inline-block px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                    Добавить адрес
                </a>
                <a href="{{ route('addresses.viewimport') }}" class="inline-block px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">
                    Импорт из Excel
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Адрес</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Компания</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Создан</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Действия</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($companyAddresses as $a)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $a->id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $a->address }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $a->company_id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $a->created_at }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <a href="{{ route('addresses.edit', $a) }}" class="text-blue-600 hover:underline mr-2">Редактировать</a>
                                <form method="POST" action="{{ route('addresses.destroy', $a) }}" class="inline" onsubmit="return confirm('Удалить адрес?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Удалить</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $companyAddresses->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
