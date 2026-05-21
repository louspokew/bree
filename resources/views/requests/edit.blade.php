<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold text-gray-800">Редактирование заявки</h1>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-xl px-4">
            <form method="POST" action="{{ route('requests.update', $requestItem->id) }}" class="border bg-white p-4">
                @csrf
                @method('PUT')

                <div>
                    <x-input-label for="course_id" value="Курс" />
                    <select id="course_id" name="course_id" class="mt-1 block w-full border-gray-300" required>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}" @selected((int) old('course_id', $requestItem->course_id) === $course->id)>
                                {{ $course->title }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('course_id')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="start_date" value="Дата начала" />
                    <x-text-input id="start_date" class="mt-1 block w-full" type="date" name="start_date" :value="old('start_date', $requestItem->start_date->format('Y-m-d'))" required />
                    <x-input-error :messages="$errors->get('start_date')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="payment_method" value="Способ оплаты" />
                    <select id="payment_method" name="payment_method" class="mt-1 block w-full border-gray-300" required>
                        @foreach ($paymentMethods as $paymentMethod)
                            <option value="{{ $paymentMethod }}" @selected(old('payment_method', $requestItem->payment_method) === $paymentMethod)>
                                {{ $paymentMethod }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('payment_method')" class="mt-2" />
                </div>

                <div class="mt-5">
                    <x-primary-button>Сохранить</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
