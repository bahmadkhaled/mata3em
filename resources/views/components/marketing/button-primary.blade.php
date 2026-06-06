<a {{ $attributes->merge(['class' => 'inline-flex items-center justify-center px-6 py-3 bg-orange-500 text-white font-semibold rounded-lg hover:bg-orange-600 transition-all duration-200 shadow-[0_4px_14px_rgba(249,115,22,0.3)] hover:shadow-[0_4px_20px_rgba(249,115,22,0.5)] hover:-translate-y-px']) }}>
    {{ $slot }}
</a>
