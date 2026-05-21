<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold text-gray-800">Создание заявки</h1>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-xl px-4">
            <form method="POST" action="{{ route('requests.store') }}" class="border bg-white p-4">
                @csrf

                <div>
                    <x-input-label for="course_id" value="Курс" />
                    <select id="course_id" name="course_id" class="mt-1 block w-full border-gray-300" required>
                        <option value="">Выберите курс</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}" @selected((int) old('course_id') === $course->id)>
                                {{ $course->title }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('course_id')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="start_date" value="Дата начала" />
                    <x-text-input id="start_date" class="mt-1 block w-full" type="date" name="start_date" :value="old('start_date')" required />
                    <x-input-error :messages="$errors->get('start_date')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="payment_method" value="Способ оплаты" />
                    <select id="payment_method" name="payment_method" class="mt-1 block w-full border-gray-300" required>
                        <option value="">Выберите способ</option>
                        @foreach ($paymentMethods as $paymentMethod)
                            <option value="{{ $paymentMethod }}" @selected(old('payment_method') === $paymentMethod)>
                                {{ $paymentMethod }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('payment_method')" class="mt-2" />
                </div>

                <div class="mt-5">
                    <x-primary-button>Отправить</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
