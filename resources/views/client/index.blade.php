<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight">Мои заявки</h2>
            <a href="{{ route('client.create') }}" class="btn-primary btn-sm">Новая заявка</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div x-data="{ open: true }" x-show="open"
                    class="fixed inset-0 z-50 flex items-center justify-center" style="display: none;">
                    <div class="fixed inset-0 bg-gray-900/75" @click="open = false"></div>
                    <div class="relative bg-gray-800 rounded-lg shadow-xl max-w-md w-full mx-4 p-6 text-center">
                        <div class="mx-auto w-12 h-12 bg-green-900/50 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <h3 class="text-lg font-semibold text-white mb-2">Заявка принята</h3>
                        <p class="text-sm text-gray-400 mb-6">{{ session('success') }}</p>
                        <button @click="open = false" class="btn-primary w-full justify-center">Закрыть</button>
                    </div>
                </div>
            @endif

            <div class="card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-700">
                        <thead class="bg-gray-800">
                            <tr>
                                <th class="table-header">ID</th>
                                <th class="table-header">Адрес</th>
                                <th class="table-header">Парадная</th>
                                <th class="table-header">Дата</th>
                                <th class="table-header">Время</th>
                                <th class="table-header">Вид работы</th>
                                <th class="table-header">Комментарий</th>
                                <th class="table-header">Статус</th>
                                <th class="table-header">Создана</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            @forelse($requests as $r)
                            <tr class="hover:bg-gray-700/50 transition-colors">
                                <td class="table-cell">{{ $r->id }}</td>
                                <td class="table-cell font-medium">{{ $r->address_id }}</td>
                                <td class="table-cell">{{ $r->entrance }}</td>
                                <td class="table-cell">{{ $r->date }}</td>
                                <td class="table-cell">{{ $r->time }}</td>
                                <td class="table-cell">{{ $r->work_type }}</td>
                                <td class="table-cell">{{ $r->comment }}</td>
                                <td class="table-cell">
                                    @php
                                        $badge = match($r->status) {
                                            'new' => 'badge-new',
                                            'completed' => 'badge-completed',
                                            'cancelled' => 'badge-cancelled',
                                            default => 'bg-gray-700 text-gray-300',
                                        };
                                    @endphp
                                    <span class="badge {{ $badge }}">{{ $r->status }}</span>
                                </td>
                                <td class="table-cell text-gray-400">{{ $r->created_at }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="table-cell text-center text-gray-500 py-12">У вас пока нет заявок</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>