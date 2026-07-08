<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight">Адрес #{{ $address->id }}</h2>
            <a href="{{ route('addresses.index') }}" class="btn-secondary btn-sm">← Назад</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="card p-6">
                <dl class="grid grid-cols-1 gap-4">
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">ID</dt>
                        <dd class="mt-1 text-sm text-gray-100">{{ $address->id }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Адрес</dt>
                        <dd class="mt-1 text-sm text-gray-100 font-medium">{{ $address->address }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Компания</dt>
                        <dd class="mt-1 text-sm text-gray-100">{{ $address->company_id }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Создан</dt>
                        <dd class="mt-1 text-sm text-gray-400">{{ $address->created_at }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Обновлен</dt>
                        <dd class="mt-1 text-sm text-gray-400">{{ $address->updated_at }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</x-app-layout>