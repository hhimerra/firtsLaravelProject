<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Редактировать пользователя
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('users.update', $user) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="login" class="block text-sm font-medium text-gray-700">Логин</label>
                        <input type="text" name="login" id="login" value="{{ old('login', $user->login) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                        @if($errors->get('login'))
                            <p class="text-red-500 text-sm mt-1">{{ $errors->first('login') }}</p>
                        @endif
                    </div>

                    <div class="mb-4">
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                        @if($errors->get('email'))
                            <p class="text-red-500 text-sm mt-1">{{ $errors->first('email') }}</p>
                        @endif
                    </div>

                    <div class="mb-4">
                        <label for="password" class="block text-sm font-medium text-gray-700">Пароль (оставьте пустым, чтобы не менять)</label>
                        <input type="password" name="password" id="password" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                        @if($errors->get('password'))
                            <p class="text-red-500 text-sm mt-1">{{ $errors->first('password') }}</p>
                        @endif
                    </div>

                    <div class="mb-4">
                        <label for="role" class="block text-sm font-medium text-gray-700">Роль</label>
                        <select name="role" id="role" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                            <option value="ROLE_USER" {{ old('role', $user->role) == 'ROLE_USER' ? 'selected' : '' }}>ROLE_USER</option>
                            <option value="ROLE_ADMIN" {{ old('role', $user->role) == 'ROLE_ADMIN' ? 'selected' : '' }}>ROLE_ADMIN</option>
                        </select>
                        @if($errors->get('role'))
                            <p class="text-red-500 text-sm mt-1">{{ $errors->first('role') }}</p>
                        @endif
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Сохранить</button>
                        <a href="{{ route('users.index') }}" class="text-sm text-gray-600 hover:underline">Отмена</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
