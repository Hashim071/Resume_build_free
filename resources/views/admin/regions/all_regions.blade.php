@extends('layouts.admin_layout')
@section('content')
    <div class="dashboard_applied scrollbar_custom w-full bg-surface">
        <div class="container h-fit lg:pt-15 lg:pb-30 max-lg:py-12 max-sm:py-8">
            <div class="flex items-center justify-between">
                <h4 class="heading4 max-lg:mt-3">All Regions</h4>
                <!-- Add -->
                <a href="{{ route('regions.create') }}" class="button-main bg-white text-black">
                    Add New Region
                </a>
            </div>

            <div class="applied_block mt-7.5 rounded-lg bg-white">
                <div class="list overflow-x-auto w-full py-5 px-6 rounded-xl">
                    <table class="w-full">
                        <thead class="border-b border-line">
                            <tr>
                                <th class="px-5 py-4 text-left">Image</th>
                                <th class="px-5 py-4 text-left">Name</th>
                                <th class="px-5 py-4 text-left">Description</th>
                                <th class="px-5 py-4 text-left">Status</th>
                                <th class="px-5 py-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($regions as $region)
                                <tr class="hover:bg-background">
                                    <td class="p-5">
                                        @if ($region->image)
                                            <img src="{{ asset($region->image) }}" alt="{{ $region->name }}"
                                                class="w-12 h-12 rounded">
                                        @else
                                            <span class="text-secondary">No Image</span>
                                        @endif


                                    </td>
                                    <td class="p-5">{{ $region->name }}</td>
                                    <td class="p-5">{{ $region->description }}</td>
                                    <td class="p-5">
                                        @if ($region->status === 'active')
                                            <span
                                                class="tag bg-opacity-10 bg-features text-features text-button">Active</span>
                                        @else
                                            <span class="tag bg-opacity-10 bg-red text-red text-button">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="p-5 text-right flex justify-end gap-2">
                                        <!-- Edit -->
                                        <a href="{{ route('regions.edit', $region->id) }}"
                                            class="btn_action w-10 h-10 rounded border border-line hover:bg-primary hover:text-white flex items-center justify-center">
                                            <span class="ph ph-pencil-simple text-xl"></span>
                                        </a>

                                        <!-- Delete -->
                                        <form action="{{ route('regions.destroy', $region->id) }}" method="POST"
                                            class="inline-block"
                                            onsubmit="return confirm('Are you sure you want to delete this region?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="btn_action w-10 h-10 rounded border border-line hover:bg-primary hover:text-white flex items-center justify-center">
                                                <span class="ph ph-trash text-xl"></span>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
