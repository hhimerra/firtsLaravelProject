<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Редактирование заявки #{{ $companyRequest->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('requests.update', $companyRequest) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="company_id" class="block text-sm font-medium text-gray-700">Компания</label>
                        <select name="company_id" id="company_id" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                            @foreach($companies ?? [] as $id => $login)
                                <option value="{{ $id }}" {{ old('company_id', $companyRequest->company_id) == $id ? 'selected' : '' }}>{{ $login }}</option>
                            @endforeach
                        </select>
                        @if($errors->get('company_id'))
                            <p class="text-red-500 text-sm mt-1">{{ $errors->first('company_id') }}</p>
                        @endif
                    </div>

                    <div class="mb-4">
                        <label for="address_id" class="block text-sm font-medium text-gray-700">Адрес</label>
                        <select name="address_id" id="address_id" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                            @foreach($addresses ?? [] as $id => $address)
                                <option value="{{ $id }}" {{ old('address_id', $companyRequest->address_id) == $id ? 'selected' : '' }}>{{ $address }}</option>
                            @endforeach
                        </select>
                        @if($errors->get('address_id'))
                            <p class="text-red-500 text-sm mt-1">{{ $errors->first('address_id') }}</p>
                        @endif
                    </div>

                    <div class="mb-4">
                        <label for="entrance" class="block text-sm font-medium text-gray-700">Парадная</label>
                        <input type="number" name="entrance" id="entrance" value="{{ old('entrance', $companyRequest->entrance) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                        @if($errors->get('entrance'))
                            <p class="text-red-500 text-sm mt-1">{{ $errors->first('entrance') }}</p>
                        @endif
                    </div>

                    <div class="mb-4">
                        <label for="date" class="block text-sm font-medium text-gray-700">Дата</label>
                        <input type="date" name="date" id="date" value="{{ old('date', $companyRequest->date) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                        @if($errors->get('date'))
                            <p class="text-red-500 text-sm mt-1">{{ $errors->first('date') }}</p>
                        @endif
                    </div>

                    <div class="mb-4">
                        <label for="time" class="block text-sm font-medium text-gray-700">Время</label>
                        <select name="time" id="time" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                            @foreach(range(9, 17) as $hour)
                                <option value="{{ sprintf('%02d:00', $hour) }}" {{ old('time', $companyRequest->time) == sprintf('%02d:00', $hour) ? 'selected' : '' }}>{{ sprintf('%02d:00', $hour) }}</option>
                            @endforeach
                        </select>
                        @if($errors->get('time'))
                            <p class="text-red-500 text-sm mt-1">{{ $errors->first('time') }}</p>
                        @endif
                    </div>

                    <div class="mb-4">
                        <label for="employee_name" class="block text-sm font-medium text-gray-700">ФИО</label>
                        <input type="text" name="employee_name" id="employee_name" value="{{ old('employee_name', $companyRequest->employee_name) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                        @if($errors->get('employee_name'))
                            <p class="text-red-500 text-sm mt-1">{{ $errors->first('employee_name') }}</p>
                        @endif
                    </div>

                    <div class="mb-4">
                        <label for="work_type" class="block text-sm font-medium text-gray-700">Вид работы</label>
                        <select name="work_type" id="work_type" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                            <option value="cleaning" {{ old('work_type', $companyRequest->work_type) == 'cleaning' ? 'selected' : '' }}>Cleaning</option>
                            <option value="repair" {{ old('work_type', $companyRequest->work_type) == 'repair' ? 'selected' : '' }}>Repair</option>
                            <option value="installation" {{ old('work_type', $companyRequest->work_type) == 'installation' ? 'selected' : '' }}>Installation</option>
                            <option value="new_construction" {{ old('work_type', $companyRequest->work_type) == 'new_construction' ? 'selected' : '' }}>New Construction</option>
                            <option value="subscriber_connection" {{ old('work_type', $companyRequest->work_type) == 'subscriber_connection' ? 'selected' : '' }}>Subscriber Connection</option>
                        </select>
                        @if($errors->get('work_type'))
                            <p class="text-red-500 text-sm mt-1">{{ $errors->first('work_type') }}</p>
                        @endif
                    </div>

                    <div class="mb-4">
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="is_emergency" value="1" {{ old('is_emergency', $companyRequest->is_emergency) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm">
                            <span class="ml-2 text-sm text-gray-600">Аварийная</span>
                        </label>
                    </div>

                    <div class="mb-4">
                        <label for="project_number" class="block text-sm font-medium text-gray-700">№ проекта</label>
                        <input type="text" name="project_number" id="project_number" value="{{ old('project_number', $companyRequest->project_number) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                        @if($errors->get('project_number'))
                            <p class="text-red-500 text-sm mt-1">{{ $errors->first('project_number') }}</p>
                        @endif
                    </div>

                    <div class="mb-4">
                        <label for="apartment" class="block text-sm font-medium text-gray-700">Квартира</label>
                        <input type="text" name="apartment" id="apartment" value="{{ old('apartment', $companyRequest->apartment) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                        @if($errors->get('apartment'))
                            <p class="text-red-500 text-sm mt-1">{{ $errors->first('apartment') }}</p>
                        @endif
                    </div>

                    <div class="mb-4">
                        <label for="status" class="block text-sm font-medium text-gray-700">Статус</label>
                        <select name="status" id="status" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                            <option value="new" {{ old('status', $companyRequest->status) == 'new' ? 'selected' : '' }}>New</option>
                            <option value="completed" {{ old('status', $companyRequest->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ old('status', $companyRequest->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        @if($errors->get('status'))
                            <p class="text-red-500 text-sm mt-1">{{ $errors->first('status') }}</p>
                        @endif
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Сохранить</button>
                        <a href="{{ route('requests.index') }}" class="text-sm text-gray-600 hover:underline">Отмена</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
