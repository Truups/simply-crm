@extends('layouts.layout')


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
                    <button type="button" id="add-employee-btn" class="bg-indigo-400 rounded-xl px-4 py-1 text-white">
                        + Add Employee
                    </button>
                </div>
                <div class="overflow-x-auto rounded-xl">
                    <table class="w-full text-left text-sm text-gray-600">
                        <thead class="border-b uppercase border-gray-200 bg-gray-50 text-xs font-medium text-gray-500">
                            <tr>
                                <th scope="col" class="px-2 py-1 w-30">Employee Id</th>
                                <th scope="col" class="px-6 py-3">Name</th>
                                <th scope="col" class="px-6 py-3">Roles</th>
                                <th scope="col" class="px-6 py-3">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse ($index as $datauser)
                                <tr class="transition-colors odd:bg-white even:bg-gray-50/60 hover:bg-indigo-50">
                                    <td class="w-1 text-center font-medium text-gray-500">
                                        {{ $datauser->id }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 font-medium text-gray-900">
                                        <h5>{{ $datauser->name }}</h5>
                                        <p class="text-sm text-slate-400 font-normal">{{ $datauser->email }}</p>
                                    </td>
                                    @php
                                        $isAdmin = $datauser->role === \App\Enums\Role::ADMIN;
                                        $adminColor = $isAdmin
                                            ? 'bg-yellow-200 text-yellow-400 rounded-xl px-2 py-1'
                                            : 'bg-blue-200 text-blue-400 rounded-xl px-2 py-1';
                                    @endphp
                                    <td class="px-6 py-4">
                                        <span class="{{ $adminColor }}">{{ $datauser->role?->label() }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <button type="button" class="btn-edit" data-id="{{ $datauser->id }}"
                                            data-name="{{ $datauser->name }}" data-username="{{ $datauser->username }}"
                                            data-email="{{ $datauser->email }}" data-role="{{ $datauser->role?->value }}">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        <form action="{{ route('user.destroy', $datauser) }}" method="POST"
                                            class="delete-form inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete" data-name="{{ $datauser->name }}">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-2xl text-gray-400">
                                        No Data.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{-- Pagination thing --}}
                    <div class="mt-4">
                        {{ $index->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('modal-content')
    <div id="default-modal-form" data-update-url="{{ route('user.update', ':id') }}" aria-hidden="true"
        class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto p-4">

        <!-- Backdrop (klik untuk menutup) -->
        <div class="js-close-modal absolute inset-0 bg-white/50 backdrop-blur-xs"></div>
        <!-- Konten modal -->
        <div class="relative w-full max-w-2xl rounded-lg bg-white p-4 shadow-lg md:p-6">

            <!-- Header -->
            <div class="flex items-center justify-between border-b border-gray-200 pb-4 md:pb-5">
                <h3 id="modal-title" class="text-lg font-medium text-gray-900">Add New Employee</h3>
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
                <form id="user-form" action="{{ route('user.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="_method" id="field-method" value="POST" disabled>
                    <div class="mb-2">
                        <label for="name" class="label-class">Name</label>
                        <input id="field-name" type="text" name="name" class="form-field" required>
                    </div>
                    <div class="mb-2">
                        <label for="username" class="label-class">Username</label>
                        <input id="field-username" type="text" name="username" class="form-field" required>
                    </div>
                    <div class="mb-2">
                        <label for="email" class="label-class">Email</label>
                        <input id="field-email" type="email" name="email" class="form-field" required>
                    </div>
                    <div class="mb-2">
                        <label id="password-label" for="password" class="label-class">Password</label>
                        <input id="field-password" type="password" name="password" class="form-field" required>
                    </div>
                    <div class="mb-2">
                        <label for="role" class="label-class">Role</label>
                        <select class="form-field" name="role" id="field-role" required>
                            <option value="employee">Employee</option>
                            <option value="admin">Admin</option>
                        </select>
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
                <h3 id="delete-modal-title" class="text-lg font-medium text-gray-900">Delete employee permanently ?</h3>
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
                    This action will delete user <span id="delete-name"></span>. This action cannot be undone.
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
