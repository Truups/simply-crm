<form class="w-full" method="POST" action="{{ $action }}">
    @method($method)
    @csrf
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        {{-- Leads Name --}}
        <div>
            <label for="lead" class="block mb-2.5 text-sm font-medium text-gray-900">Leads Name</label>
            <input type="text" id="lead" name="lead" value="{{ old('lead', $lead->lead ?? '') }}"
                class="bg-gray-50 border text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full px-3 py-2.5 shadow-xs placeholder:text-gray-400 {{ $errors->has('lead') ? 'border-red-500' : 'border-gray-300' }}"
                required />
            @error('lead')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Customer Name --}}
        @php
            $selectId = old('customer_code', $lead->customer_code ?? '');
            $selectCustomer = $selectId ? \App\Models\Customer::find($selectId) : null;
        @endphp
        <div>
            <label for="name" class="block mb-2.5 text-sm font-medium text-gray-900">Customer Name</label>
            <select name="customer-id" id="customer-id" data-search-url="{{ route('customer.search') }}"
                class="bg-gray-50 border text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full px-3 py-2.5 shadow-xs placeholder:text-gray-400 {{ $errors->has('name') ? 'border-red-500' : 'border-gray-300' }}"
                required>
                <option value="" data-placeholder="true"></option>
                @if ($selectId)
                    <option value="{{ $selectCustomer->id }}" selected>{{ $selectCustomer->customer_name }}</option>
                @endif
            </select>
            @error('name')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Company Name --}}
        <div>
            <label for="company_name" class="block mb-2.5 text-sm font-medium text-gray-900">Company Name</label>
            <input type="text" id="company_name" name="company_name"
                value="{{ old('company_name', $lead->company_name ?? '') }}"
                class="bg-gray-50 border text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full px-3 py-2.5 shadow-xs placeholder:text-gray-400 {{ $errors->has('company_name') ? 'border-red-500' : 'border-gray-300' }}"
                placeholder="PT Contoh Sejahtera" required />
            @error('company_name')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="block mb-2.5 text-sm font-medium text-gray-900">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $lead->email ?? '') }}"
                class="bg-gray-50 border text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full px-3 py-2.5 shadow-xs placeholder:text-gray-400 {{ $errors->has('email') ? 'border-red-500' : 'border-gray-300' }}"
                placeholder="name@company.com" required />
            @error('email')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Phone --}}
        <div>
            <label for="phone" class="block mb-2.5 text-sm font-medium text-gray-900">Phone</label>
            <input type="tel" id="phone" name="phone" value="{{ old('phone', $lead->phone ?? '') }}"
                inputmode="numeric"
                class="bg-gray-50 border text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full px-3 py-2.5 shadow-xs placeholder:text-gray-400 {{ $errors->has('phone') ? 'border-red-500' : 'border-gray-300' }}"
                placeholder="081234567890" required />
            @error('phone')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Source --}}
        @php
            $selectSource = old('source', $lead->source?->value ?? '');
            $selectStatus = old('status', $lead->status?->value ?? '');
        @endphp
        <div>
            <label for="source" class="block mb-2.5 text-sm font-medium text-gray-900">Source</label>
            <select id="source" name="source"
                class="block w-full px-3 py-2.5 bg-gray-50 border text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 shadow-xs {{ $errors->has('source') ? 'border-red-500' : 'border-gray-300' }}"
                required>
                <option value="" disabled {{ old('source') ? '' : 'selected' }}>-- Select Source --</option>
                <option value="website" @selected($selectSource === 'website')>Website</option>
                <option value="ads" @selected($selectSource === 'ads')>Ads</option>
                <option value="social_media" @selected($selectSource === 'social_media')>Social Media
                </option>
                <option value="referral" @selected($selectSource === 'referral')>Referral</option>
            </select>
            @error('source')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Status --}}
        <div>
            <label for="status" class="block mb-2.5 text-sm font-medium text-gray-900">Status</label>
            <select id="status" name="status"
                class="block w-full px-3 py-2.5 bg-gray-50 border text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 shadow-xs {{ $errors->has('status') ? 'border-red-500' : 'border-gray-300' }}"
                required>
                <option value="" disabled>-- Lead Status --</option>
                <option value="new" @selected($selectStatus === 'new')>New</option>
                <option value="contacted" @selected($selectStatus === 'contacted')>Contacted</option>
                <option value="qualified" @selected($selectStatus === 'qualified')>Qualified</option>
                <option value="proposal" @selected($selectStatus === 'proposal')>Proposal</option>
                <option value="negotiation" @selected($selectStatus === 'negotiation')>Negotiation</option>
                <option value="converted" @selected($selectStatus === 'converted')>Converted</option>
                <option value="lost" @selected($selectStatus === 'lost')>Lost</option>
            </select>
            @error('status')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Responsible Person --}}
        @php
            $userId = old('assigned_to', $lead->assigned_to ?? '');
            $selectUser = $userId ? \App\Models\User::find($userId) : null;
        @endphp
        <div>
            <label for="assigned_to" class="block mb-2.5 text-sm font-medium text-gray-900">Assigned To</label>
            <select name="assigned_to" id="assigned_to" data-search-url="{{ route('user.search') }}"
                class="bg-gray-50 border text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full px-3 py-2.5 shadow-xs placeholder:text-gray-400 {{ $errors->has('assigned_to') ? 'border-red-500' : 'border-gray-300' }}"
                required>
                <option value="" data-placeholder="true"></option>
                @if ($userId)
                    <option value="{{ $selectUser->id }}" selected>{{ $selectUser->assigned_to }}</option>
                @endif
            </select>
            @error('assigned_to')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Description --}}
    <div>
        <label for="description" class="block mb-2.5 mt-2 text-sm font-medium text-gray-900">Description</label>
        <textarea id="description" name="description"
            class="bg-gray-50 border text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full px-3 py-2.5 shadow-xs placeholder:text-gray-400 {{ $errors->has('company_name') ? 'border-red-500' : 'border-gray-300' }}"
            placeholder="Optional Description">{{ old('description', $lead->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex justify-end mt-8">
        <button type="submit"
            class="text-white bg-indigo-700 hover:bg-indigo-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-6 py-2.5 text-center shadow-xs">
            Submit
        </button>
    </div>
</form>
