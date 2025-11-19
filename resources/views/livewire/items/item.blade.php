<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Items') }}
        </h2>
    </x-slot>

    {{-- Table Items --}}
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg overflow-x-auto">
                <table class="w-full text-left rtl:text-right text-gray-200 dark:text-gray-400">
                    <thead class="text-md text-black uppercase bg-gray-400 dark:bg-gray-800 dark:text-gray-300">
                        <tr>
                            <th scope="col" class="px-6 py-3">
                                ID
                            </th>
                            <th scope="col" class="px-6 py-3">
                                NAME
                            </th>
                            <th scope="col" class="px-6 py-3">
                                PRICE
                            </th>
                            <th scope="col" class="px-6 py-3 text-center">
                                EDIT
                            </th>
                            <th scope="col" class="px-6 py-3 text-center">
                                DELETE
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr class="bg-gray-300 text-black/80 dark:text-white/80 border-b text-lg dark:bg-slate-900 hover:bg-gray-300/65 dark:hover:bg-slate-900/20 dark:border-gray-700"
                                wire:key="item-{{ $item->id }}">
                                <th scope="row"
                                    class="px-6 py-4 font-medium text-black whitespace-nowrap dark:text-white">
                                    {{ $item->id }}
                                </th>
                                <td class="px-6 py-4">
                                    {{ $item->name }}
                                </td>
                                <td class="px-6 py-4">
                                    $ {{ $item->price }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <button wire:click="edit({{ $item->id }})"><img src="{{ url('img/edit.svg') }}"
                                            alt=""></button>
                                    {{-- {{ route('pdf.invoice', ['id' => $item->id]) }} --}}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <button wire:click="confirmDeletion({{ $item->id }})"><img
                                            src="{{ url('img/close.svg') }}" alt=""></button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    {{-- --------------- --}}

    {{-- Modal Edit Item --}}
    <x-dialog-modal wire:model="open">
        <x-slot name="title">
            Update Item
        </x-slot>
        <x-slot name="content">
            <form wire:submit="update">
                @csrf
                {{-- Item info --}}
                <div class="flex space-x-5">
                    <div class="relative z-0 w-full mb-5 group">
                        <input type="name" wire:model="itemEdit.name"
                            class="block py-2.5 w-full text-gray-900 bg-transparent border-0 border-b-2
                            border-black appearance-none dark:text-white
                        dark:border-gray-300 dark:focus:border-gray-500 focus:outline-none focus:ring-0
                        focus:border-black/50 peer"
                            placeholder=" " required />
                        <label for="name"
                            class="absolute text-sm text-black dark:text-white duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-black/50 peer-focus:dark:text-gray-300
                        peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Item
                            Name</label>
                    </div>
                    <div class="relative z-0 w-full mb-5 group">
                        <input type="price" wire:model="itemEdit.price"
                            class="block py-2.5 w-full text-gray-900 bg-transparent border-0 border-b-2 border-black appearance-none dark:text-white
                        dark:border-gray-300 dark:focus:border-gray-500 focus:outline-none focus:ring-0
                        focus:border-black/50 peer"
                            placeholder=" " required />
                        <label for="price"
                            class="absolute text-sm text-black dark:text-white duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-black/50 peer-focus:dark:text-gray-300
                        peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Price</label>
                    </div>
                </div>
                {{-- ---------------------------------------------- --}}
                {{-- Buttons - Creat and Cancel --}}
                <div class="flex justify-center pt-5 space-x-5">
                    <button type="submit"
                        class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-[200px]
                    px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700
                    dark:focus:ring-blue-800">Update</button>
                    <a wire:click="$set('open', false)"
                        class="text-white bg-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none
                        focus:ring-red-300 font-medium rounded-lg text-sm w-[100px] cursor-pointer
                        px-5 py-2.5 text-center dark:bg-red-600 dark:hover:bg-red-700
                        dark:focus:ring-red-800">Cancel</a>
                </div>
                {{-- ---------------------------------------------- --}}
            </form>
        </x-slot>
        <x-slot name="footer">

        </x-slot>
    </x-dialog-modal>
    {{-- ----------------- --}}


</div>
