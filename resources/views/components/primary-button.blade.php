<button {{ $attributes->merge(['type' => 'submit', 'class' => 'border bg-gray-700 px-4 py-2 text-sm font-semibold text-white']) }}>
    {{ $slot }}
</button>
