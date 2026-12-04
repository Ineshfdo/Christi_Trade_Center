@props(['for'])

@error($for)
    <p {{ $attributes->merge(['class' => 'text-sm text-red-600 dark:text-rose-400']) }}>{{ $message }}</p>
@enderror
