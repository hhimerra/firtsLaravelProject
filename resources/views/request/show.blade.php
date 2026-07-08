<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Заявка #{{ $companyRequest->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">ID</dt>
                        <dd class="text-sm text-gray-900">{{ $companyRequest->id }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Компания</dt>
                        <dd class="text-sm text-gray-900">{{ $companyRequest->company_id }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Адрес</dt>
                        <dd class="text-sm text-gray-900">{{ $companyRequest->address_id }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Парадная</dt>
                        <dd class="text-sm text-gray-900">{{ $companyRequest->entrance }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Дата</dt>
                        <dd class="text-sm text-gray-900">{{ $companyRequest->date }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Время</dt>
                        <dd class="text-sm text-gray-900">{{ $companyRequest->time }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">ФИО</dt>
                        <dd class="text-sm text-gray-900">{{ $companyRequest->employee_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Вид работы</dt>
                        <dd class="text-sm text-gray-900">{{ $companyRequest->work_type }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Статус</dt>
                        <dd class="text-sm text-gray-900">{{ $companyRequest->status }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Аварийная</dt>
                        <dd class="text-sm text-gray-900">{{ $companyRequest->is_emergency ? 'Да' : 'Нет' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">№ проекта</dt>
                        <dd class="text-sm text-gray-900">{{ $companyRequest->project_number }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Квартира</dt>
                        <dd class="text-sm text-gray-900">{{ $companyRequest->apartment }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Создана</dt>
                        <dd class="text-sm text-gray-900">{{ $companyRequest->created_at }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Обновлена</dt>
                        <dd class="text-sm text-gray-900">{{ $companyRequest->updated_at }}</dd>
                    </div>
                </dl>

                <div class="mt-6">
                    <a href="{{ route('requests.index') }}" class="text-sm text-blue-600 hover:underline">← Назад к списку</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
