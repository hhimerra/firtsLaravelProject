<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight">Новая заявка</h2>
            <a href="{{ route('requests.index') }}" class="btn-secondary btn-sm">← Назад</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="card p-6">
                @if($blocked)
                <div class="mb-4 p-4 bg-yellow-900/50 border border-yellow-700 text-yellow-300 rounded-lg text-sm">
                    Обычные заявки принимаются с 9:00 до 15:00 Пн–Пт.
                    Сейчас вы можете создать только аварийную заявку.
                </div>
                @endif

                <form method="POST" action="{{ route('requests.store') }}" id="request-form">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="company_id" :value="__('Компания')" />
                            <select id="company_id" name="company_id" required class="mt-1 block w-full border-gray-600 bg-gray-700 text-gray-100 focus:border-blue-500 focus:ring-blue-500 rounded-lg shadow-sm">
                                <option value="">—</option>
                                @foreach($companies as $id => $name)
                                    <option value="{{ $id }}" @selected(old('company_id') == $id)>{{ $name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('company_id')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="address_id" :value="__('Адрес')" />
                            <select id="address_id" name="address_id" required class="mt-1 block w-full border-gray-600 bg-gray-700 text-gray-100 focus:border-blue-500 focus:ring-blue-500 rounded-lg shadow-sm">
                                <option value="">—</option>
                                @foreach($addresses as $id => $address)
                                    <option value="{{ $id }}" @selected(old('address_id') == $id)>{{ $address }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('address_id')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="entrance" :value="__('Парадная')" />
                            <x-text-input id="entrance" class="mt-1 block w-full" type="number" name="entrance" :value="old('entrance')" min="1" max="5000" required />
                            <p class="text-xs text-gray-500 mt-1">от 1 до 5000</p>
                            <x-input-error :messages="$errors->get('entrance')" class="mt-2" />
                        </div>

                        <div id="apartment-field" style="display: none;">
                            <x-input-label for="apartment" :value="__('Квартира')" />
                            <x-text-input id="apartment" class="mt-1 block w-full" type="text" name="apartment" :value="old('apartment')" />
                            <p class="text-xs text-gray-500 mt-1">Обязательно для подключения абонента</p>
                            <x-input-error :messages="$errors->get('apartment')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="date" :value="__('Дата')" />
                            <input id="date" class="mt-1 block w-full border-gray-600 bg-gray-700 text-gray-100 focus:border-blue-500 focus:ring-blue-500 rounded-lg shadow-sm" type="date" name="date" value="{{ old('date') }}" min="{{ $minDate }}" required>
                            <p class="text-xs text-gray-500 mt-1" id="date-hint">Ближайшая доступная дата: {{ $minDate }}</p>
                            <x-input-error :messages="$errors->get('date')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="time" :value="__('Время')" />
                            <select id="time" name="time" required class="mt-1 block w-full border-gray-600 bg-gray-700 text-gray-100 focus:border-blue-500 focus:ring-blue-500 rounded-lg shadow-sm">
                                @foreach(range(9, 17) as $hour)
                                    <option value="{{ sprintf('%02d:00', $hour) }}" @selected(old('time') == sprintf('%02d:00', $hour))>{{ sprintf('%02d:00', $hour) }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('time')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="employee_name" :value="__('ФИО сотрудника')" />
                            <x-text-input id="employee_name" class="mt-1 block w-full" type="text" name="employee_name" :value="old('employee_name')" required />
                            <x-input-error :messages="$errors->get('employee_name')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="work_type" :value="__('Вид работы')" />
                            <select id="work_type" name="work_type" required class="mt-1 block w-full border-gray-600 bg-gray-700 text-gray-100 focus:border-blue-500 focus:ring-blue-500 rounded-lg shadow-sm">
                                <option value="cleaning" @selected(old('work_type') == 'cleaning')>Cleaning</option>
                                <option value="repair" @selected(old('work_type') == 'repair')>Repair</option>
                                <option value="installation" @selected(old('work_type') == 'installation')>Installation</option>
                                <option value="new_construction" @selected(old('work_type') == 'new_construction')>New Construction</option>
                                <option value="subscriber_connection" @selected(old('work_type') == 'subscriber_connection')>Subscriber Connection</option>
                            </select>
                            <x-input-error :messages="$errors->get('work_type')" class="mt-2" />
                        </div>

                        <div id="project-field" style="display: none;">
                            <x-input-label for="project_number" :value="__('№ согласованного проекта')" />
                            <x-text-input id="project_number" class="mt-1 block w-full" type="text" name="project_number" :value="old('project_number')" />
                            <x-input-error :messages="$errors->get('project_number')" class="mt-2" />
                        </div>

                        <div class="flex items-center gap-2">
                            <input id="is_emergency" type="checkbox" name="is_emergency" value="1" @checked(old('is_emergency')) class="rounded border-gray-600 bg-gray-700 text-blue-600 shadow-sm focus:ring-blue-500" />
                            <x-input-label for="is_emergency" :value="__('Аварийная заявка')" />
                        </div>
                    </div>

                    <div class="flex items-center justify-end mt-6 pt-4 border-t border-gray-700">
                        <x-primary-button>{{ __('Создать') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div x-data="{ open: true }" x-show="open"
        class="fixed inset-0 z-50 flex items-center justify-center" style="display: none;">
        <div class="fixed inset-0 bg-gray-900/75" @click="open = false"></div>
        <div class="relative bg-gray-800 rounded-lg shadow-xl max-w-md w-full mx-4 p-6 text-center">
            <div class="mx-auto w-12 h-12 bg-green-900/50 rounded-full flex items-center justify-center mb-4">
                <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h3 class="text-lg font-semibold text-white mb-2">Заявка принята</h3>
            <p class="text-sm text-gray-400 mb-6">{{ session('success') }}</p>
            <button @click="open = false; window.location.href='{{ route('requests.index') }}'" class="btn-primary w-full justify-center">Закрыть</button>
        </div>
    </div>
    @endif

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const workType = document.getElementById('work_type');
        const projectField = document.getElementById('project-field');
        const apartmentField = document.getElementById('apartment-field');
        const apartmentInput = document.getElementById('apartment');
        const projectInput = document.getElementById('project_number');
        const form = document.getElementById('request-form');

        function toggleFields() {
            const val = workType.value;
            projectField.style.display = val === 'new_construction' ? '' : 'none';
            apartmentField.style.display = val === 'subscriber_connection' ? '' : 'none';
        }

        toggleFields();
        workType.addEventListener('change', toggleFields);

        form.addEventListener('submit', function() {
            if (workType.value !== 'subscriber_connection' && !apartmentInput.value.trim()) {
                apartmentInput.value = 'N/A';
            }
            if (workType.value !== 'new_construction' && !projectInput.value.trim()) {
                projectInput.value = 'N/A';
            }
        });
    });
    </script>
</x-app-layout>