<nav class="border-b bg-white">
    <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-3 px-4 py-3">
        <div class="font-bold">Корочки.есть</div>

        <div class="flex flex-wrap items-center gap-3 text-sm">
            <a href="{{ route('requests.index') }}">Мои заявки</a>
            <a href="{{ route('requests.create') }}">Новая заявка</a>

            @if (Auth::user()->is_admin)
                <a href="{{ route('admin.index') }}">Админка</a>
            @endif

            <span>{{ Auth::user()->fio }}</span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="border px-2 py-1">Выход</button>
            </form>
        </div>
    </div>
</nav>
