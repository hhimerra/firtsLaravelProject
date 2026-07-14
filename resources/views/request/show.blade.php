<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight">Заявка #{{ $companyRequest->id }}</h2>
            <a href="{{ route('requests.index') }}" class="btn-secondary btn-sm">← Назад</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="card p-6">
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">ID</dt>
                        <dd class="mt-1 text-sm text-gray-100">{{ $companyRequest->id }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Компания</dt>
                        <dd class="mt-1 text-sm text-gray-100">{{ $companyRequest->company_id }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Адрес</dt>
                        <dd class="mt-1 text-sm text-gray-100">{{ $companyRequest->address_id }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Парадная</dt>
                        <dd class="mt-1 text-sm text-gray-100">{{ $companyRequest->entrance }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Дата</dt>
                        <dd class="mt-1 text-sm text-gray-100">{{ $companyRequest->date }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Время</dt>
                        <dd class="mt-1 text-sm text-gray-100">{{ $companyRequest->time }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">ФИО</dt>
                        <dd class="mt-1 text-sm text-gray-100">{{ $companyRequest->employee_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Вид работы</dt>
                        <dd class="mt-1 text-sm text-gray-100">{{ $companyRequest->work_type }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Статус</dt>
                        <dd class="mt-1">
                            @php
                                $badge = match($companyRequest->status) {
                                    'new' => 'badge-new',
                                    'completed' => 'badge-completed',
                                    'cancelled' => 'badge-cancelled',
                                    default => 'bg-gray-700 text-gray-300',
                                };
                            @endphp
                            <span class="badge {{ $badge }}">{{ $companyRequest->status }}</span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Аварийная</dt>
                        <dd class="mt-1 text-sm text-gray-100">{{ $companyRequest->is_emergency ? 'Да' : 'Нет' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">№ проекта</dt>
                        <dd class="mt-1 text-sm text-gray-100">{{ $companyRequest->project_number ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Квартира</dt>
                        <dd class="mt-1 text-sm text-gray-100">{{ $companyRequest->apartment ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Комментарий</dt>
                        <dd class="mt-1 text-sm text-gray-100">{{ $companyRequest->comment ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Создана</dt>
                        <dd class="mt-1 text-sm text-gray-100">{{ $companyRequest->created_at }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Обновлена</dt>
                        <dd class="mt-1 text-sm text-gray-100">{{ $companyRequest->updated_at }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</x-app-layout>