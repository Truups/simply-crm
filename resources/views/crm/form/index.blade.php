@extends('layouts.pagelead')

@section('content')
<div class="w-full px-4 py-6 sm:px-6 lg:px-8">
    <div class="mb-4">
        <a href="{{ url('/leads') }}"
            class="inline-flex items-center text-gray-900 bg-white border border-gray-300 hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 font-medium rounded-lg text-sm px-4 py-2 shadow-xs">
            &larr;&nbsp;Back to Leads Page
        </a>
    </div>

    <div class="w-full bg-white border border-gray-200 rounded-lg shadow-xs">
        <div class="px-6 py-4 text-lg font-semibold text-gray-900 border-b border-gray-200">
            {{ $title }}
        </div>

        <div class="p-6">
            @include('crm.form.form')
        </div>
    </div>
</div>
@endsection