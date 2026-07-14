<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight">Редактировать адрес</h2>
            <a href="{{ route('addresses.index') }}" class="btn-secondary btn-sm">← Назад</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="card p-6">
                <form method="POST" action="{{ route('addresses.update', $companyAddress) }}">
                    @csrf @method('PATCH')

                    <div class="mb-4">
                        <x-input-label for="address" :value="__('Адрес')" />
                        <x-text-input id="address" class="mt-1 block w-full" type="text" name="address" :value="old('address', $companyAddress->address)" required />
                        <x-input-error :messages="$errors->get('address')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="company_id" :value="__('Компания')" />
                        <select id="company_id" name="company_id" class="mt-1 block w-full border-gray-600 bg-gray-700 text-gray-100 focus:border-orange-500 focus:ring-orange-500 rounded-lg shadow-sm">
                            <option value="">—</option>
                            @foreach($companies as $id => $name)
                                <option value="{{ $id }}" @selected($companyAddress->company_id == $id)>{{ $name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('company_id')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end pt-4 border-t border-gray-700">
                        <x-primary-button>{{ __('Сохранить') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>