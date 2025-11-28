@extends('layouts.tenantApp')

@section('title', 'Found Items')
@section('page-title', 'Found Items')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h3 class="text-lg font-semibold">Found Items</h3>

    <!-- Search & Filter Form -->
    <form action="{{ route('tenant.found-items.index') }}" method="GET" class="flex space-x-2">
        <!-- Status Filter -->
        <select name="status" class="px-3 py-1 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500"
                onchange="this.form.submit()">
            <option value="">All Items</option>
            <option value="claimed" {{ request('status') === 'claimed' ? 'selected' : '' }}>Claimed</option>
            <option value="unclaimed" {{ request('status') === 'unclaimed' ? 'selected' : '' }}>Unclaimed</option>
        </select>

        <input type="text" name="search" placeholder="Search by keywords..."
               value="{{ request('search') }}"
               class="px-3 py-1 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-1 rounded-md text-sm font-medium">
            Search
        </button>
    </form>

    <div class="flex space-x-2">
        <a href="{{ route('tenant.found-items.print') }}" 
           class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium shadow-sm hover:shadow-md transition-shadow"
           title="Download PDF of unclaimed found items for bulletin board">
            <i class="fas fa-file-pdf mr-1"></i> Download PDF
        </a>
        <a href="{{ route('tenant.found-items.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm font-medium shadow-sm hover:shadow-md transition-shadow">
            <i class="fas fa-plus mr-1"></i> Add New Found Item
        </a>
    </div>
</div>

@if(session('success'))
<div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
    <p class="font-bold">Success</p>
    <p>{{ session('success') }}</p>
</div>
@endif

@if(session('error'))
<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
    <p class="font-bold">Error</p>
    <p>{{ session('error') }}</p>
</div>
@endif

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    @if(isset($foundItems) && count($foundItems) > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 120px;">Item #</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 180px;">Picture</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 200px;">Title</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Location</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date Found</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Posted By</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 140px;">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($foundItems as $item)
                    <tr>
                        <!-- Item Number -->
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 font-medium">
                            {{ $item->item_number ?? '-' }}
                        </td>

                        <!-- Image -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($item->image_url)
                                <img src="{{ $item->image_url }}" 
                                     alt="{{ $item->title }}" 
                                     class="h-24 w-24 object-cover rounded-md border border-gray-200 shadow-sm">
                            @else
                                <div class="h-24 w-24 flex items-center justify-center bg-gray-200 text-gray-400 rounded-md border border-gray-200 text-sm">
                                    No Image
                                </div>
                            @endif
                        </td>

                        <!-- Title -->
                        <td class="px-6 py-4 text-sm font-medium text-gray-900" style="max-width: 200px; word-wrap: break-word;">
                            {{ $item->title }}
                        </td>

                        <!-- Category -->
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $item->category ?? 'N/A' }}
                        </td>

                        <!-- Location -->
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $item->location ?? 'N/A' }}
                        </td>

                        <!-- Date Found -->
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $item->date_found ? $item->date_found->format('F d, Y') : 'N/A' }}
                        </td>

                        <!-- Status -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($item->status === 'claimed')
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-1"></i> CLAIMED
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800">
                                    <i class="fas fa-inbox mr-1"></i> UNCLAIMED
                                </span>
                            @endif
                        </td>

                        <!-- Posted By -->
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            {{ $item->user?->first_name }} {{ $item->user?->last_name }}
                        </td>

                        <!-- Actions -->
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium" style="min-width: 140px;">
                            <a href="{{ route('tenant.found-items.manage', $item->id) }}" 
                               class="inline-flex items-center bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm font-medium shadow-sm hover:shadow-md transition-shadow whitespace-nowrap">
                                <i class="fas fa-cogs mr-1"></i> Manage
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>

        <div class="px-6 py-4">
            {{ $foundItems->links() }}
        </div>
    @else
        <div class="px-6 py-4 text-center text-gray-500">
            No found items recorded.
        </div>
    @endif
</div>
@endsection
