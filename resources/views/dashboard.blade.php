<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-100 leading-tight">{{ __('Dashboard') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 px-4 py-3 bg-green-900/50 border border-green-700 text-green-300 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(auth()->user()->role === 'ROLE_ADMIN')
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
                    <div class="card p-6">
                        <div class="flex items-center gap-4">
                            <div class="p-3 bg-orange-900/50 rounded-lg">
                                <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-400">Всего заявок</p>
                                <p class="text-2xl font-bold text-white">{{ \App\Models\CompanyRequest::count() }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="card p-6">
                        <div class="flex items-center gap-4">
                            <div class="p-3 bg-green-900/50 rounded-lg">
                                <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-400">Выполнено</p>
                                <p class="text-2xl font-bold text-white">{{ \App\Models\CompanyRequest::where('status', 'completed')->count() }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="card p-6">
                        <div class="flex items-center gap-4">
                            <div class="p-3 bg-yellow-900/50 rounded-lg">
                                <svg class="w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-400">Новых</p>
                                <p class="text-2xl font-bold text-white">{{ \App\Models\CompanyRequest::where('status', 'new')->count() }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card p-6">
                    <h3 class="text-lg font-semibold text-white mb-4">Быстрые ссылки</h3>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('requests.index') }}" class="btn-primary">Все заявки</a>
                        <a href="{{ route('requests.create') }}" class="btn-primary">Новая заявка</a>
                        <a href="{{ route('addresses.index') }}" class="btn-secondary">Адреса</a>
                        <a href="{{ route('users.index') }}" class="btn-secondary">Пользователи</a>
                    </div>
                </div>
            @else
                <div class="card p-6">
                    <p class="text-gray-300 mb-4">Добро пожаловать в личный кабинет.</p>
                    <a href="{{ route('client.index') }}" class="btn-primary">Мои заявки</a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>