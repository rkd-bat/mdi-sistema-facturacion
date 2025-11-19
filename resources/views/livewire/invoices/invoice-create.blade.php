<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Create Invoice') }}
        </h2>
    </x-slot>

    <div class="py-5">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-100 dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{-- Form Invoice --}}
                    <form wire:submit="save">
                        @csrf
                        {{-- Personal info --}}
                        <div class="flex space-x-10">
                            <div class="relative z-0 w-full mb-5 group">
                                <input type="client" wire:model="client"
                                    class="block py-1.5 sm:py-2.5 w-full text-[15px] sm:text-lg text-black bg-transparent border-0 border-b-2 border-black appearance-none dark:text-white
                                    dark:border-gray-300 dark:focus:border-gray-500 focus:outline-none focus:ring-0 focus:border-black/40 peer"
                                    placeholder=" " required />
                                <label for="client"
                                    class="absolute text-sm text-black dark:text-white duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-black/50 peer-focus:dark:text-gray-300
                                    peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Client</label>
                            </div>

                            <div class="relative z-0 w-full mb-5 group">
                                <input type="email" wire:model="email"
                                    class="block px-0 py-1.5 sm:py-2.5 w-full text-[15px] sm:text-lg text-gray-900 bg-transparent border-0 border-b-2 border-black appearance-none dark:text-white
                                    dark:border-gray-300 dark:focus:border-gray-500 focus:outline-none focus:ring-0 focus:border-black/50 peer"
                                    placeholder=" " required />
                                <label for="email"
                                    class="absolute text-sm text-black dark:text-white duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-black/50 peer-focus:dark:text-gray-300
                                    peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Email</label>
                            </div>

                            <div class="relative z-0 w-full mb-5 group">
                                <input type="tel" pattern="[0-9]{3}-[0-9]{3}-[0-9]{4}" wire:model="tel"
                                    class="block px-0 py-1.5 sm:py-2.5 w-full text-[10px] sm:text-lg text-gray-900 bg-transparent border-0 border-b-2 border-black appearance-none dark:text-white
                                    dark:border-gray-300 dark:focus:border-gray-500 focus:outline-none focus:ring-0 focus:border-black/50 peer"
                                    placeholder=" " required />
                                <label for="tel"
                                    class="absolute text-[8px] sm:text-sm text-black dark:text-white duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0
                                    rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-black/50 peer-focus:dark:text-gray-300
                                    peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Phone
                                    number (123-456-7890)</label>
                            </div>
                        </div>
                        {{-- ---------------------------------------------- --}}

                        {{-- Address --}}
                        <div class="flex space-x-10">
                            <div class="relative z-0 w-full mb-5 group">
                                <input type="address" wire:model="address"
                                    class="block py-1.5 sm:py-2.5 w-full text-gray-900 bg-transparent border-0 border-b-2 border-black appearance-none dark:text-white
                                    dark:border-gray-300 dark:focus:border-gray-500 focus:outline-none focus:ring-0 focus:border-black/50 peer"
                                    placeholder=" " required />
                                <label for="address"
                                    class="absolute text-sm text-black dark:text-white duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-black/50 peer-focus:dark:text-gray-300
                                    peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Address</label>
                            </div>

                            <div class="relative z-0 w-full mb-5 group">
                                <input type="city" wire:model="city"
                                    class="block py-1.5 sm:py-2.5 w-full text-gray-900 bg-transparent border-0 border-b-2 border-black appearance-none dark:text-white
                                    dark:border-gray-300 dark:focus:border-gray-500 focus:outline-none focus:ring-0 focus:border-black/50 peer"
                                    placeholder=" " required />
                                <label for="city"
                                    class="absolute text-sm text-black dark:text-white duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-black/50 peer-focus:dark:text-gray-300
                                    peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">City</label>
                            </div>

                            <div class="relative z-0 w-full mb-5 group">
                                <input type="zip" pattern="[0-9]{}" wire:model="zip"
                                    class="block py-1.5 sm:py-2.5 w-full text-gray-900 bg-transparent border-0 border-b-2 border-black appearance-none dark:text-white
                                    dark:border-gray-300 dark:focus:border-gray-500 focus:outline-none focus:ring-0 focus:border-black/50 peer"
                                    placeholder=" " required />
                                <label for="zip"
                                    class="absolute text-sm text-black dark:text-white duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-black/50 peer-focus:dark:text-gray-300
                                    peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Zip-Code</label>
                            </div>
                        </div>
                        {{-- ---------------------------------------------- --}}

                        {{-- Items --}}
                        <div class="flex flex-col sm:flex-row my-5 sm:my-14 space-y-10 sm:space-y-0 sm:space-x-10">
                            <div class="sm:w-[60%]">
                                <label for="items"
                                    class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">Items</label>
                                <select wire:model.live="id_item" required
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:border-gray-400 block w-full p-2.5
                                    dark:bg-gray-600 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-gray-600 dark:focus:border-gray-600">

                                    <option value="" disabled>Select an item</option>

                                    @foreach ($items as $item)
                                        <option value="{{ $item->id }}">{{ $item['name'] }}</option>
                                    @endforeach

                                </select>
                                {{-- <button type="submit"
                                    class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 mt-5">Add
                                    Item</button> --}}
                            </div>
                            <div class="sm:w-[40%] flex space-x-10">
                                <div class="w-[30%] flex flex-col">
                                    <label for="unitPrice" class="font-bold">Unit Price</label>
                                    <input type="text" disabled wire:model.live="formattedUnitPrice" name="unitPrice" id="unitPrice"
                                        class="block px-0 py-2.5 w-full text-gray-900 bg-transparent border-0 border-b-2 border-black appearance-none dark:text-white
                                        dark:border-gray-300 dark:focus:border-gray-500 focus:outline-none focus:ring-0 focus:border-black/50 peer"
                                        placeholder="" required />
                                </div>
                                <div class="w-[30%] flex flex-col">
                                    <label for="qty" class="font-bold">Qty</label>
                                    <input type="number" wire:model.live="qty" name="qty" id="qty"
                                        class="block px-0 py-2.5 w-full text-gray-900 bg-transparent border-0 border-b-2 border-black appearance-none dark:text-white
                                        dark:border-gray-300 dark:focus:border-gray-500 focus:outline-none focus:ring-0 focus:border-black/50 peer"
                                        placeholder=" " required />
                                </div>
                                <div class="w-[40%] flex flex-col">
                                    <label for="total" class="font-bold">Total</label>
                                    <input step="0.01" disabled type="text" wire:model="formattedTotal" name="total" id="total"
                                        class="block px-0 py-2.5 w-full text-gray-900 bg-transparent border-0 border-b-2 border-black appearance-none dark:text-white
                                        dark:border-gray-300 dark:focus:border-gray-500 focus:outline-none focus:ring-0 focus:border-black/50 peer"
                                        placeholder="" required />
                                </div>
                            </div>
                        </div>
                        {{-- ---------------------------------------------- --}}

                        {{-- Grand Total --}}
                        <div class="flex items-end justify-end flex-col">
                            <label for="grandTotal" class="font-bold">Grand Total</label>
                            <input readonly disabled step="0.01" type="text" wire:model="formattedGrandTotal"
                                class="block px-0 py-2.5 text-gray-900 bg-transparent border-0 border-b-2 border-black appearance-none dark:text-white
                                dark:border-gray-300 dark:focus:border-gray-500 focus:outline-none focus:ring-0 focus:border-black/50 peer"
                                placeholder="" required />
                        </div>
                        {{-- ---------------------------------------------- --}}

                        {{-- Buttons - Creat and Cancel --}}
                        <div class="flex justify-center pt-20">
                            <button type="submit"
                                class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-[400px]  px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Create</button>
                        </div>
                        {{-- ---------------------------------------------- --}}
                    </form>
                    {{-- ---------------------------------------------- --}}
                </div>
            </div>
        </div>
    </div>
</div>
