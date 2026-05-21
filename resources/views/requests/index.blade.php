<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-semibold text-gray-800">Мои заявки</h1>
            <a href="{{ route('requests.create') }}" class="rounded bg-gray-700 px-3 py-2 text-sm text-white">
                Новая заявка
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-4xl px-4">
            @if (session('success'))
                <div class="mb-4 border border-green-300 bg-green-50 p-3 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @forelse ($requests as $item)
                <div class="mb-4 border bg-white p-4">
                    <h2 class="font-semibold">{{ $item->course->title }}</h2>
                    <p class="mt-1 text-sm">Дата начала: {{ $item->start_date->format('d.m.Y') }}</p>
                    <p class="mt-1 text-sm">Оплата: {{ $item->payment_method }}</p>
                    <p class="mt-1 text-sm">Статус: {{ $item->status }}</p>

                    <div class="mt-3 flex gap-2">
                        <a href="{{ route('requests.edit', $item->id) }}" class="border px-3 py-1 text-sm">
                            Изменить
                        </a>
                        <form method="POST" action="{{ route('requests.destroy', $item->id) }}">
                            @csrf
                            @method('DELETE')
                            <button class="border px-3 py-1 text-sm" type="submit">Удалить</button>
                        </form>
                    </div>

                    @if ($item->status === 'Обучение завершено')
                        <form method="POST" action="{{ route('requests.review', $item->id) }}" class="mt-4">
                            @csrf
                            <x-input-label for="review-{{ $item->id }}" value="Отзыв" />
                            <textarea id="review-{{ $item->id }}" name="review" rows="3" class="mt-1 block w-full border-gray-300">{{ old('review', $item->review?->review) }}</textarea>
                            <x-input-error :messages="$errors->get('review')" class="mt-2" />
                            <x-primary-button class="mt-3">Сохранить отзыв</x-primary-button>
                        </form>
                    @elseif ($item->review)
                        <p class="mt-3 text-sm">Отзыв: {{ $item->review->review }}</p>
                    @endif
                </div>
            @empty
                <div class="border bg-white p-4">
                    Заявок пока нет.
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
