<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Create Item') }}
        </h2>
    </x-slot>

    <div class="py-5">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-100 dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{-- Form Invoice --}}
                    <form wire:submit="save">
                        @csrf
                        {{-- Item info --}}
                        <div class="flex space-x-5">
                            <div class="relative z-0 w-full mb-5 group">
                                <input type="name" wire:model="name"
                                    class="block py-2.5 w-full text-black bg-transparent border-0 border-b-2 border-black appearance-none dark:text-white
                                    dark:border-gray-300 dark:focus:border-gray-500 focus:outline-none focus:ring-0 focus:border-black/40 peer"
                                    placeholder=" " required />
                                <label for="name"
                                    class="absolute text-sm text-black dark:text-white duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-black/50 peer-focus:dark:text-gray-300
                                    peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Item
                                    Name</label>
                            </div>
                            <div class="relative z-0 w-full mb-5 group">
                                <input type="price" wire:model="price"
                                    class="block py-2.5 w-full text-black bg-transparent border-0 border-b-2 border-black appearance-none dark:text-white
                                    dark:border-gray-300 dark:focus:border-gray-500 focus:outline-none focus:ring-0 focus:border-black/40 peer"
                                    placeholder=" " required />
                                <label for="price"
                                    class="absolute text-sm text-black dark:text-white duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-black/50 peer-focus:dark:text-gray-300
                                    peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Price</label>
                            </div>
                        </div>
                        {{-- ---------------------------------------------- --}}

                        {{-- Buttons - Creat and Cancel --}}
                        <div class="flex justify-center pt-5">
                            <button type="submit"
                                class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-[400px]
                                px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Create</button>
                        </div>
                        {{-- ---------------------------------------------- --}}
                    </form>
                    {{-- ---------------------------------------------- --}}
                </div>
            </div>
        </div>
    </div>
</div>
