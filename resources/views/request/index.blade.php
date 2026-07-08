<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Все заявки
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 px-4 py-2 bg-green-100 dark:bg-green-900 border border-green-400 dark:border-green-600 text-green-700 dark:text-green-400 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-4">
                <a href="{{ route('requests.create') }}" class="inline-block px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 dark:hover:bg-blue-700">
                    Новая заявка
                </a>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Компания</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Адрес</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Парадная</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Дата</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Время</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">ФИО</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Вид работы</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Статус</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Действия</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($companyRequests as $r)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $r->id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $r->company_id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $r->address_id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $r->entrance }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $r->date }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $r->time }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $r->employee_name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $r->work_type }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $r->status }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <a href="{{ route('requests.edit', $r) }}" class="text-blue-600 dark:text-blue-400 hover:underline mr-2">Редактировать</a>
                                <form method="POST" action="{{ route('requests.destroy', $r) }}" class="inline" onsubmit="return confirm('Удалить заявку?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Удалить</button>
                                </form>
                                @if($r->status === 'new')
                                    <form method="POST" action="{{ route('requests.update', $r) }}" class="inline ml-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" class="text-sm border rounded">
                                            <option value="">Сменить статус</option>
                                            <option value="completed">Completed</option>
                                            <option value="cancelled">Cancelled</option>
                                        </select>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $companyRequests->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
