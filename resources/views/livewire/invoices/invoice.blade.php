<div>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Invoices') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-xl sm:rounded-lg overflow-x-auto">
                <table class="w-full text-left rtl:text-right text-gray-700 dark:text-gray-400">
                    <thead class="text-md text-black uppercase bg-gray-400 dark:bg-gray-800 dark:text-gray-300">
                        <tr>
                            <th scope="col" class="px-6 py-3">
                                Id
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Client
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Email
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Total
                            </th>
                            <th scope="col" class="px-6 py-3 text-center">
                                Export
                            </th>
                            <th scope="col" class="px-6 py-3 text-center">
                                Delete
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($invoices as $invoice)
                            <tr
                                class="bg-gray-300 border-b text-black/80 dark:text-white/80 text-lg dark:bg-slate-900 dark:border-gray-700 hover:bg-gray-300/65
                                dark:hover:bg-slate-900/20">
                                <th scope="row"
                                    class="px-6 py-4 font-medium text-black whitespace-nowrap dark:text-white">
                                    {{ $invoice->id }}
                                </th>
                                <td class="px-6 py-4">
                                    {{ $invoice->client }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $invoice->email }}
                                </td>
                                <td class="px-6 py-4">
                                    ${{ $invoice->grandTotal }}
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('invoice.pdf', $invoice->id) }}" target="_blank"
                                        class="flex justify-center"><img src="{{ url('img/share.svg') }}"
                                            alt=""></a>
                                    {{-- {{ route('pdf.invoice', ['id' => $invoice->id]) }} --}}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <button wire:click="confirmDeletion({{ $invoice->id }})"><img
                                            src="{{ url('img/close.svg') }}" alt=""></button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>


</div>
