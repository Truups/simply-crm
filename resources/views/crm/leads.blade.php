@extends('layouts.pagelead')

@section('content')
    <div>
        <div class="w-full">
            <div class="pt-10 pr-6 pl-6 pb-6">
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

                <div class="mb-6 flex items-center justify-between">
                    <h3 class="text-2xl font-semibold text-gray-800">
                        {{ $title }}
                    </h3>
                    <a href="{{ route('leads.create') }}" id="add-employee-btn"
                        class="bg-indigo-400 rounded-xl px-4 py-1 text-white">
                        + Create Leads
                    </a>
                </div>
                <div class="overflow-x-auto rounded-xl">
                    <table class="w-full text-left text-sm text-gray-600">
                        <thead class="border-b uppercase border-gray-200 bg-gray-50 text-xs font-medium text-gray-500">
                            <tr>
                                <th scope="col" class="px-2 py-1 w-30">Lead Id</th>
                                <th scope="col" class="px-6 py-3">Lead Name</th>
                                <th scope="col" class="px-6 py-3">Customer Name</th>
                                <th scope="col" class="px-6 py-3">Company Name</th>
                                <th scope="col" class="px-6 py-3">Email</th>
                                <th scope="col" class="px-6 py-3">Phone</th>
                                <th scope="col" class="px-6 py-3">Source</th>
                                <th scope="col" class="px-6 py-3">Status</th>
                                <th scope="col" class="px-6 py-3">Assigned To</th>
                                <th scope="col" class="px-6 py-3">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse ($data as $dataleads)
                                <tr class="transition-colors odd:bg-white even:bg-gray-50/60 hover:bg-indigo-50">
                                    <td class="px-4 py-2">
                                        {{ $dataleads->id }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <h5>{{ $dataleads->lead ?? '-' }}</h5>
                                    </td>
                                    <td class="px-6 py-4">
                                        <h5>{{ $dataleads->customerLeads->customer_name ?? '-' }}</h5>
                                    </td>
                                    <td class="px-6 py-4">
                                        <h5>{{ $dataleads->company_name ?? '-' }}</h5>
                                    </td>
                                    <td class="px-6 py-4">
                                        <h5>{{ $dataleads->email ?? '-' }}</h5>
                                    </td>
                                    <td class="px-6 py-4">
                                        <h5>{{ $dataleads->phone ?? '-' }}</h5>
                                    </td>
                                    <td class="px-6 py-4">
                                        <h5>{{ $dataleads->source?->label() }}</h5>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2 rounded-lg bg-gray-100/45 px-3 py-2">
                                            <span
                                                class="w-2 h-2 rounded-full {{ $dataleads->status?->dotStatus() }}"></span>
                                            <h5>{{ $dataleads->status?->label() }}</h5>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <h5>{{ $dataleads->assignedTo?->name ?? '-' }}</h5>
                                    </td>
                                    <td class="px-6 py-4 relative">
                                        <button type="button" class="js-overflow-menu rounded-md p-2 hover:bg-gray-300">
                                            <i class="fa-solid fa-ellipsis"></i>
                                        </button>
                                        <div
                                            class="absolute right-0 top-full z-10 mt-2 hidden items-center gap-2 rounded-md bg-white px-3 py-2 shadow-md js-menu-container">
                                            <form action="{{ route('leads.delete', $dataleads) }}" method="POST"
                                                class="delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-delete rounded-lg p-2 hover:bg-gray-300"
                                                    data-name="{{ $dataleads->lead }}">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </form>

                                            <a href="{{ route('leads.edit', $dataleads) }}" class="btn-edit-lead rounded-lg p-2 hover:bg-gray-300">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="px-6 py-10 text-center text-2xl text-gray-400">
                                        No Data.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{-- Pagination thing --}}
                    <div class="mt-4">
                        {{ $data->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('modal-delete')
    <div id="delete-modal" aria-hidden="true"
        class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto p-4">

        <!-- Backdrop (klik untuk menutup) -->
        <div class="js-close-delete absolute inset-0 bg-white/50 backdrop-blur-xs"></div>
        <!-- Konten modal -->
        <div class="relative w-full max-w-2xl rounded-lg bg-white p-4 shadow-lg md:p-6" role="dialog" aria-modal="true"
            aria-labelledby="delete-modal-title">

            <!-- Header -->
            <div class="flex items-center justify-between border-b border-gray-200 pb-4 md:pb-5">
                <h3 id="delete-modal-title" class="text-lg font-medium text-gray-900">Delete Leads Data permanently ?</h3>
                <button type="button"
                    class="js-close-delete ms-auto inline-flex h-9 w-9 items-center justify-center rounded-lg text-gray-600 hover:bg-gray-100 hover:text-gray-900">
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
                <p class="text-sm text-gray-600">
                    This action will delete Leads <span id="delete-name" class="font-semibold text-gray-900"></span>
                    permanently. This action cannot be undone.
                </p>
                <div class="flex items-center space-x-4 pt-4 md:pt-5">
                    <button type="button" id="confirm-delete"
                        class="rounded-lg bg-red-500 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-red-700 focus:outline-none focus:ring-4 focus:ring-red-200">
                        Delete
                    </button>
                    <button type="button"
                        class="js-close-delete rounded-lg border border-gray-300 bg-gray-100 px-4 py-2.5 text-sm font-medium text-gray-600 shadow-sm hover:bg-gray-200 hover:text-gray-900 focus:outline-none focus:ring-4 focus:ring-gray-200">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
