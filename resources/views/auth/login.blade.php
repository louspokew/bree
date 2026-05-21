<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <h1 class="mb-4 text-xl font-semibold">Вход</h1>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="login" value="Логин" />
            <x-text-input id="login" class="mt-1 block w-full" type="text" name="login" :value="old('login')" required autofocus />
            <x-input-error :messages="$errors->get('login')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Пароль" />
            <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <label class="inline-flex items-center text-sm">
                <input id="remember_me" type="checkbox" class="border-gray-400" name="remember">
                <span class="ms-2">Запомнить меня</span>
            </label>
        </div>

        <div class="mt-5 flex items-center justify-between">
            <a class="text-sm underline" href="{{ route('register') }}">Регистрация</a>
            <x-primary-button>Войти</x-primary-button>
        </div>

        <p class="mt-4 text-sm text-gray-600">Админ: Admin / KorokNET</p>
    </form>
</x-guest-layout>
