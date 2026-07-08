<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight">Пользователь {{ $User->login }}</h2>
            <a href="{{ route('users.index') }}" class="btn-secondary btn-sm">← Назад</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="card p-6">
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">ID</dt>
                        <dd class="mt-1 text-sm text-gray-100">{{ $User->id }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Логин</dt>
                        <dd class="mt-1 text-sm text-gray-100 font-medium">{{ $User->login }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Email</dt>
                        <dd class="mt-1 text-sm text-gray-100">{{ $User->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Роль</dt>
                        <dd class="mt-1">
                            <span class="badge {{ $User->role === 'ROLE_ADMIN' ? 'bg-purple-900 text-purple-200' : 'bg-gray-700 text-gray-300' }}">
                                {{ $User->role === 'ROLE_ADMIN' ? 'Admin' : 'Client' }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Компания</dt>
                        <dd class="mt-1 text-sm text-gray-100">{{ $User->company_id ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Создан</dt>
                        <dd class="mt-1 text-sm text-gray-400">{{ $User->created_at }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Обновлен</dt>
                        <dd class="mt-1 text-sm text-gray-400">{{ $User->updated_at }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</x-app-layout>