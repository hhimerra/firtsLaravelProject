<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight">Редактировать заявку #{{ $companyRequest->id }}</h2>
            <a href="{{ route('requests.index') }}" class="btn-secondary btn-sm">← Назад</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="card p-6">
                <form method="POST" action="{{ route('requests.update', $companyRequest) }}">
                    @csrf @method('PATCH')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="company_id" :value="__('Компания')" />
                            <select id="company_id" name="company_id" class="mt-1 block w-full border-gray-600 bg-gray-700 text-gray-100 focus:border-orange-500 focus:ring-orange-500 rounded-lg shadow-sm">
                                @foreach($companies ?? [] as $id => $name)
                                    <option value="{{ $id }}" @selected($companyRequest->company_id == $id)>{{ $name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('company_id')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="address_id" :value="__('Адрес')" />
                            <select id="address_id" name="address_id" class="mt-1 block w-full border-gray-600 bg-gray-700 text-gray-100 focus:border-orange-500 focus:ring-orange-500 rounded-lg shadow-sm">
                                @foreach($addresses ?? [] as $id => $address)
                                    <option value="{{ $id }}" @selected($companyRequest->address_id == $id)>{{ $address }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('address_id')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="entrance" :value="__('Парадная')" />
                            <x-text-input id="entrance" class="mt-1 block w-full" type="text" name="entrance" :value="old('entrance', $companyRequest->entrance)" />
                            <x-input-error :messages="$errors->get('entrance')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="apartment" :value="__('Квартира')" />
                            <x-text-input id="apartment" class="mt-1 block w-full" type="text" name="apartment" :value="old('apartment', $companyRequest->apartment)" />
                            <x-input-error :messages="$errors->get('apartment')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="date" :value="__('Дата')" />
                            <x-text-input id="date" class="mt-1 block w-full" type="date" name="date" :value="old('date', $companyRequest->date)" required />
                            <x-input-error :messages="$errors->get('date')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="time" :value="__('Время')" />
                            <x-text-input id="time" class="mt-1 block w-full" type="time" name="time" :value="old('time', $companyRequest->time)" />
                            <x-input-error :messages="$errors->get('time')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="employee_name" :value="__('ФИО')" />
                            <x-text-input id="employee_name" class="mt-1 block w-full" type="text" name="employee_name" :value="old('employee_name', $companyRequest->employee_name)" />
                            <x-input-error :messages="$errors->get('employee_name')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="work_type" :value="__('Вид работы')" />
                            <x-text-input id="work_type" class="mt-1 block w-full" type="text" name="work_type" :value="old('work_type', $companyRequest->work_type)" />
                            <x-input-error :messages="$errors->get('work_type')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="project_number" :value="__('№ проекта')" />
                            <x-text-input id="project_number" class="mt-1 block w-full" type="text" name="project_number" :value="old('project_number', $companyRequest->project_number)" />
                            <x-input-error :messages="$errors->get('project_number')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="status" :value="__('Статус')" />
                            <select id="status" name="status" class="mt-1 block w-full border-gray-600 bg-gray-700 text-gray-100 focus:border-orange-500 focus:ring-orange-500 rounded-lg shadow-sm">
                                <option value="new" @selected($companyRequest->status === 'new')>New</option>
                                <option value="completed" @selected($companyRequest->status === 'completed')>Completed</option>
                                <option value="cancelled" @selected($companyRequest->status === 'cancelled')>Cancelled</option>
                            </select>
                            <x-input-error :messages="$errors->get('status')" class="mt-2" />
                        </div>

                        <div class="flex items-center gap-2">
                            <input id="is_emergency" type="checkbox" name="is_emergency" value="1" class="rounded border-gray-600 bg-gray-700 text-orange-600 shadow-sm focus:ring-orange-500" @checked($companyRequest->is_emergency) />
                            <x-input-label for="is_emergency" :value="__('Аварийная')" />
                        </div>

                        <div class="sm:col-span-2">
                            <x-input-label for="comment" :value="__('Комментарий')" />
                            <textarea id="comment" name="comment" rows="3" class="mt-1 block w-full border-gray-600 bg-gray-700 text-gray-100 focus:border-orange-500 focus:ring-orange-500 rounded-lg shadow-sm">{{ old('comment', $companyRequest->comment) }}</textarea>
                            <x-input-error :messages="$errors->get('comment')" class="mt-2" />
                        </div>
                    </div>

                    <div class="flex items-center justify-end mt-6 pt-4 border-t border-gray-700">
                        <x-primary-button>{{ __('Сохранить') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>