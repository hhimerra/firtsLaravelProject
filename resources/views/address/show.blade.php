<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Адрес #{{ $companyAddress->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">ID</dt>
                        <dd class="text-sm text-gray-900">{{ $companyAddress->id }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Адрес</dt>
                        <dd class="text-sm text-gray-900">{{ $companyAddress->address }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Компания</dt>
                        <dd class="text-sm text-gray-900">{{ $companyAddress->company_id }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Создан</dt>
                        <dd class="text-sm text-gray-900">{{ $companyAddress->created_at }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Обновлён</dt>
                        <dd class="text-sm text-gray-900">{{ $companyAddress->updated_at }}</dd>
                    </div>
                </dl>

                <div class="mt-6">
                    <a href="{{ route('addresses.index') }}" class="text-sm text-blue-600 hover:underline">← Назад к списку</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
