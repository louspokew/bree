<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-semibold text-gray-800">Панель администратора</h1>
            <form method="GET" class="flex gap-2">
                <select name="status" class="border-gray-300 text-sm">
                    <option value="">Все статусы</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected($activeStatus === $status)>{{ $status }}</option>
                    @endforeach
                </select>
                <button class="border px-3 py-1 text-sm">Фильтр</button>
            </form>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-5xl px-4">
            @if (session('success'))
                <div class="mb-4 border border-green-300 bg-green-50 p-3 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-x-auto border bg-white">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="border-b bg-gray-100">
                            <th class="px-3 py-2 text-left">Пользователь</th>
                            <th class="px-3 py-2 text-left">Курс</th>
                            <th class="px-3 py-2 text-left">Дата</th>
                            <th class="px-3 py-2 text-left">Оплата</th>
                            <th class="px-3 py-2 text-left">Статус</th>
                            <th class="px-3 py-2 text-left">Отзыв</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($requests as $item)
                            <tr class="border-b">
                                <td class="px-3 py-2">
                                    {{ $item->user->fio }}<br>
                                    <span class="text-gray-600">{{ $item->user->phone }}</span>
                                </td>
                                <td class="px-3 py-2">{{ $item->course->title }}</td>
                                <td class="px-3 py-2">{{ $item->start_date->format('d.m.Y') }}</td>
                                <td class="px-3 py-2">{{ $item->payment_method }}</td>
                                <td class="px-3 py-2">
                                    <form method="POST" action="{{ route('admin.status', $item->id) }}" class="flex gap-2">
                                        @csrf
                                        <select name="status" class="border-gray-300 text-sm">
                                            @foreach ($statuses as $status)
                                                <option value="{{ $status }}" @selected($item->status === $status)>{{ $status }}</option>
                                            @endforeach
                                        </select>
                                        <button class="border px-2 py-1 text-sm">OK</button>
                                    </form>
                                </td>
                                <td class="px-3 py-2">{{ $item->review?->review ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-3 py-4 text-center">Заявок пока нет.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $requests->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
