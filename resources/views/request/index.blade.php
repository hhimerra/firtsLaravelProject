<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight">Все заявки</h2>
            <a href="{{ route('requests.create') }}" class="btn-primary btn-sm">Новая заявка</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div x-data="{ open: true }" x-init="open = true" x-show="open"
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
                                <th class="table-header">Компания</th>
                                <th class="table-header">Адрес</th>
                                <th class="table-header">Парадная</th>
                                <th class="table-header">Дата</th>
                                <th class="table-header">Время</th>
                                <th class="table-header">ФИО</th>
                                <th class="table-header">Вид работы</th>
                                <th class="table-header">Комментарий</th>
                                <th class="table-header">Статус</th>
                                <th class="table-header">Действия</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            @forelse($companyRequests as $r)
                            <tr class="hover:bg-gray-700/50 transition-colors">
                                <td class="table-cell">{{ $r->id }}</td>
                                <td class="table-cell">{{ $r->company_id }}</td>
                                <td class="table-cell">{{ $r->address_id }}</td>
                                <td class="table-cell">{{ $r->entrance }}</td>
                                <td class="table-cell">{{ $r->date }}</td>
                                <td class="table-cell">{{ $r->time }}</td>
                                <td class="table-cell">{{ $r->employee_name }}</td>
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
                                        $isFinal = in_array($r->status, ['completed', 'cancelled']);
                                    @endphp
                                    <span class="badge {{ $badge }}">{{ $r->status }}</span>
                                </td>
                                <td class="table-cell-actions">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('requests.show', $r) }}" class="text-orange-400 hover:text-orange-300 transition-colors" title="Просмотр">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </a>
                                        <a href="{{ route('requests.edit', $r) }}" class="text-orange-400 hover:text-orange-300 transition-colors" title="Редактировать">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>
                                        <form method="POST" action="{{ route('requests.destroy', $r) }}" class="inline" onsubmit="return confirm('Удалить заявку?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-400 hover:text-red-300 transition-colors" title="Удалить">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                        @if(!$isFinal)
                                            <form method="POST" action="{{ route('requests.update', $r) }}" class="inline flex items-center">
                                                @csrf @method('PATCH')
                                                <select name="status" onchange="this.form.submit()" class="text-xs border border-gray-600 rounded bg-gray-700 text-gray-200 px-2 py-1 focus:ring-orange-500 focus:border-orange-500">
                                                    <option value="new" @selected($r->status === 'new')>Новая</option>
                                                    <option value="completed" @selected($r->status === 'completed')>Выполнена</option>
                                                    <option value="cancelled" @selected($r->status === 'cancelled')>Отменена</option>
                                                </select>
                                            </form>
                                        @else
                                            <span class="text-xs text-gray-500">Завершена</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="11" class="table-cell text-center text-gray-500 py-12">Нет заявок</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4">
                {{ $companyRequests->links() }}
            </div>
        </div>
    </div>
</x-app-layout>