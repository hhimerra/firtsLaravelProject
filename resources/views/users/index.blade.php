<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight">Пользователи</h2>
            <a href="{{ route('users.create') }}" class="btn-primary btn-sm">Новый пользователь</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 px-4 py-3 bg-green-900/50 border border-green-700 text-green-300 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-700">
                        <thead class="bg-gray-800">
                            <tr>
                                <th class="table-header">ID</th>
                                <th class="table-header">Логин</th>
                                <th class="table-header">Email</th>
                                <th class="table-header">Роль</th>
                                <th class="table-header">Компания</th>
                                <th class="table-header">Создан</th>
                                <th class="table-header">Действия</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            @forelse($User as $user)
                            <tr class="hover:bg-gray-700/50 transition-colors">
                                <td class="table-cell">{{ $user->id }}</td>
                                <td class="table-cell font-medium">{{ $user->login }}</td>
                                <td class="table-cell text-gray-400">{{ $user->email }}</td>
                                <td class="table-cell">
                                    <span class="badge {{ $user->role === 'ROLE_ADMIN' ? 'bg-purple-900 text-purple-200' : 'bg-gray-700 text-gray-300' }}">
                                        {{ $user->role === 'ROLE_ADMIN' ? 'Admin' : 'Client' }}
                                    </span>
                                </td>
                                <td class="table-cell">{{ $user->company_id ?? '—' }}</td>
                                <td class="table-cell text-gray-400">{{ $user->created_at }}</td>
                                <td class="table-cell-actions">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('users.show', $user) }}" class="text-orange-400 hover:text-orange-300 transition-colors" title="Просмотр">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </a>
                                        <a href="{{ route('users.edit', $user) }}" class="text-orange-400 hover:text-orange-300 transition-colors" title="Редактировать">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>
                                        <form method="POST" action="{{ route('users.destroy', $user) }}" class="inline" onsubmit="return confirm('Удалить пользователя?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-400 hover:text-red-300 transition-colors" title="Удалить">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="table-cell text-center text-gray-500 py-12">Нет пользователей</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>