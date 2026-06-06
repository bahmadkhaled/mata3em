<a {{ $attributes->merge(['class' => 'inline-flex items-center justify-center px-6 py-3 border border-gray-300 text-gray-700 font-semibold rounded-lg hover:border-orange-500 hover:text-orange-500 transition-all duration-200 hover:-translate-y-px']) }}>
    {{ $slot }}
</a>
