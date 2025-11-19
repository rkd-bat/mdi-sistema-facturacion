<div class="relative z-0 w-full mb-5 group">
    <input type="name" {!! $attributes->merge([
        'class' => 'block py-2.5 w-full text-gray-900 bg-transparent border-b-2 border-black dark:text-white
                dark:border-gray-400 dark:focus:border-gray-500 focus:outline-none focus:border-black/50 peer',
    ]) !!} placeholder=" " required />
    <label>Item Name</label>
</div>
