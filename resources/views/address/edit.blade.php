<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Редактировать адрес
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('addresses.update', $companyAddress) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="company_id" class="block text-sm font-medium text-gray-700">Компания</label>
                        <select name="company_id" id="company_id" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                            <option value="">— Без компании —</option>
                            @foreach($companies as $id => $login)
                                <option value="{{ $id }}" {{ old('company_id', $companyAddress->company_id) == $id ? 'selected' : '' }}>{{ $login }}</option>
                            @endforeach
                        </select>
                        @if($errors->get('company_id'))
                            <p class="text-red-500 text-sm mt-1">{{ $errors->first('company_id') }}</p>
                        @endif
                    </div>

                    <div class="mb-4">
                        <label for="address" class="block text-sm font-medium text-gray-700">Адрес</label>
                        <input type="text" name="address" id="address" value="{{ old('address', $companyAddress->address) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                        @if($errors->get('address'))
                            <p class="text-red-500 text-sm mt-1">{{ $errors->first('address') }}</p>
                        @endif
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Сохранить</button>
                        <a href="{{ route('addresses.index') }}" class="text-sm text-gray-600 hover:underline">Отмена</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
