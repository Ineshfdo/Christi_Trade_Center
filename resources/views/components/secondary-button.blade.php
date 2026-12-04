<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2 bg-white dark:bg-[#19221e] border border-gray-300 dark:border-white/15 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-200 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-[#222e29] focus:outline-none focus:ring-2 focus:ring-[#2C7A2C] dark:focus:ring-emerald-400 focus:ring-offset-2 dark:focus:ring-offset-[#121916] disabled:opacity-25 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
