@extends('layouts.customer')

@section('content')
    <div>
        <div class="w-full">
            <div class="pt-10 pr-6 pl-6 pb-6">
                {{-- Alert --}}
                @if ($errors->any())
                    <div class="alert-card p-4 mb-6 text-sm rounded-sm bg-red-200">
                        <ul>
                            @foreach ($errors->all() as $errmsg)
                                <span class="font-medium text-red-400">{{ $errmsg }}</span>
                            @endforeach
                        </ul>
                    </div>
                @elseif (session()->has('success'))
                    <div class="alert-card p-4 mb-6 text-sm rounded-sm bg-green-200">
                        <ul>
                            <span class="font-medium text-green-400">{{ session()->get('success') }}</span>
                        </ul>
                    </div>
                @endif

                {{-- Button and Title --}}
                <div class="mb-6 flex items-center justify-between">
                    <h3 class="text-2xl font-semibold text-gray-800">{{ $title }}</h3>
                    <button type="button" id="add-customer-btn" class="bg-indigo-400 rounded-xl px-4 py-1 text-white">
                        + Add Customer
                    </button>
                </div>

                <div class="overflow-x-auto rounded-xl">
                    <table class="w-full text-left text-sm text-gray-600">
                        <thead class="border-b uppercase border-gray-200 bg-gray-50 text-xs font-medium text-gray-500">
                            <tr>
                                <th scope="col" class="px-2 py-1 w-30">Customer Code</th>
                                <th scope="col" class="px-6 py-3">Customer Name</th>
                                <th scope="col" class="px-6 py-3">Company Name</th>
                                <th scope="col" class="px-6 py-3">Email</th>
                                <th scope="col" class="px-6 py-3">Phone</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($data as $dataCustomer)
                                <tr class="transition-colors odd:bg-white even:bg-gray-50/60 hover:bg-indigo-50">
                                    <td class="w-1 text-center font-medium text-gray-500">
                                        {{ $dataCustomer->id }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <h5>{{ $dataCustomer->customer_name }}</h5>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <h5>{{ $dataCustomer->company_name }}</h5>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <h5>{{ $dataCustomer->customer_email }}</h5>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <h5>{{ $dataCustomer->phone }}</h5>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-2xl text-gray-400">
                                        No Data.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $data->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('modal-content')
    <div id="default-modal-form" data-update-url="{{ route('customer.update', ':id') }}" aria-hidden="true"
        class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto p-4">

        <!-- Backdrop (klik untuk menutup) -->
        <div class="js-close-modal absolute inset-0 bg-white/50 backdrop-blur-xs"></div>
        <!-- Konten modal -->
        <div class="relative w-full max-w-2xl rounded-lg bg-white p-4 shadow-lg md:p-6">

            <!-- Header -->
            <div class="flex items-center justify-between border-b border-gray-200 pb-4 md:pb-5">
                <h3 id="modal-title" class="text-lg font-medium text-gray-900">Add New Customer</h3>
                <button type="button"
                    class="js-close-modal ms-auto inline-flex h-9 w-9 items-center justify-center rounded-lg text-gray-600 hover:bg-gray-100 hover:text-gray-900">
                    <svg class="h-5 w-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18 17.94 6M18 18 6.06 6" />
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>

            <!-- Body -->
            <div class="space-y-4 py-4 md:space-y-6 md:py-6">
                <form id="user-form" action="{{ route('customer.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="_method" id="field-method" value="POST" disabled>
                    <div class="mb-2">
                        <label for="customer_name" class="label-class">Customer Name</label>
                        <input id="field-customer-name" type="text" name="customer_name" class="form-field" required>
                    </div>
                    <div class="mb-2">
                        <label for="company_name" class="label-class">Company Name</label>
                        <input id="field-company-name" type="text" name="company_name" class="form-field" required>
                    </div>
                    <div class="mb-2">
                        <label for="customer_email" class="label-class">Email</label>
                        <input id="field-email-customer" type="email" name="customer_email" class="form-field" required>
                    </div>
                    <div class="mb-2">
                        <label for="phone" class="label-class">Phone</label>
                        <input id="field-phone" type="tel" name="phone" class="form-field" required>
                    </div>
                    <div class="flex items-center space-x-4 pt-4 md:pt-5">
                        <button id="button-save" type="submit" class="save-button">Save</button>
                        <button type="button" class="js-close-modal cancel-button">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
