<x-guest-layout>
    <div class="pt-4 pb-10 px-4 bg-gray-100 dark:bg-[#0a0f0d] transition-colors duration-200">
        <div class="min-h-screen flex flex-col items-center pt-6 sm:pt-0">
            <div>
                <x-authentication-card-logo />
            </div>

            <div class="w-full sm:max-w-2xl mt-6 p-6 bg-white dark:bg-[#121916] border border-gray-200/80 dark:border-white/[0.08] shadow-md dark:shadow-black/40 overflow-hidden sm:rounded-lg prose dark:prose-invert">
                {!! $policy !!}
            </div>
        </div>
    </div>
</x-guest-layout>
