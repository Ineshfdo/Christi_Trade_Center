<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-5 py-2.5 bg-[#2C7A2C] border border-transparent rounded-xl font-semibold text-xs sm:text-sm text-white tracking-wide hover:brightness-95 active:scale-[0.99] focus:outline-none focus:ring-2 focus:ring-[#2C7A2C] dark:focus:ring-emerald-400 focus:ring-offset-2 dark:focus:ring-offset-[#121916] disabled:opacity-50 transition-all duration-150 shadow-sm']) }}>
    {{ $slot }}
</button>
