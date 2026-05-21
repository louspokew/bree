<x-guest-layout>
    <h1 class="mb-4 text-xl font-semibold">Регистрация</h1>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <x-input-label for="fio" value="ФИО" />
            <x-text-input id="fio" class="mt-1 block w-full" type="text" name="fio" :value="old('fio')" required autofocus />
            <x-input-error :messages="$errors->get('fio')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="login" value="Логин" />
            <x-text-input id="login" class="mt-1 block w-full" type="text" name="login" :value="old('login')" required />
            <x-input-error :messages="$errors->get('login')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="phone" value="Телефон" />
            <x-text-input id="phone" class="mt-1 block w-full" type="text" name="phone" :value="old('phone')" required placeholder="8(999)123-45-67" />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Пароль" />
            <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Повторите пароль" />
            <x-text-input id="password_confirmation" class="mt-1 block w-full" type="password" name="password_confirmation" required />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-5 flex items-center justify-between">
            <a class="text-sm underline" href="{{ route('login') }}">Войти</a>
            <x-primary-button>Создать</x-primary-button>
        </div>
    </form>
</x-guest-layout>
