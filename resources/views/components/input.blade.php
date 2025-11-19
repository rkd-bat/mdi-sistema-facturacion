@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-gray-500 dark:focus:border-slate-400 focus:ring-gray-500 dark:focus:ring-slate-400 rounded-md shadow-sm']) !!}>
