@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border border-gray-200 dark:border-white/15 bg-white dark:bg-[#0f1613] text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:border-[#2C7A2C] dark:focus:border-emerald-400 focus:ring-[#2C7A2C] dark:focus:ring-emerald-400/30 rounded-xl shadow-sm text-sm px-3.5 py-2.5']) !!}>
