@extends('layouts.admin_layout')

@section('content')
<div class="dashboard_applied scrollbar_custom w-full bg-surface">
    <div class="container h-fit lg:pt-15 lg:pb-30 max-lg:py-12 max-sm:py-8">
        <h4 class="heading4 max-lg:mt-3 mb-5">Edit Region</h4>

        <div class="applied_block rounded-lg bg-white p-7.5">
            <form action="{{ route('regions.update', $region->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Name -->
                <div class="mb-4">
                    <label class="label caption1">Name <span class="text-red">*</span></label>
                    <input type="text" name="name" value="{{ $region->name }}"
                        class="w-full mt-2 px-4 py-3 border border-line rounded" required>
                </div>

                <!-- Upload Image -->
                <div class="mb-4">
                    <label class="label caption1">Upload Image</label>
                    <input type="file" name="image" class="w-full mt-2 px-4 py-3 border border-line rounded">

                    @if ($region->image)
                        <div class="mt-3">
                            <p class="text-sm text-secondary mb-1">Current Image:</p>
                            <img src="{{ asset('storage/' . $region->image) }}" alt="Region Image"
                                 class="w-24 h-24 object-cover rounded border">
                        </div>
                    @endif
                </div>

                <!-- Description -->
                <div class="mb-4">
                    <label class="label caption1">Description</label>
                    <textarea name="description"
                        class="w-full mt-2 px-4 py-3 border border-line rounded">{{ $region->description }}</textarea>
                </div>

                <!-- Status -->
                <div class="mb-4">
                    <label class="label caption1">Status</label>
                    <select name="status" class="w-full mt-2 px-4 py-3 border border-line rounded">
                        <option value="active" {{ $region->status == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $region->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <!-- Actions -->
                <div class="flex items-center gap-3">
                    <button type="submit" class="button-main bg-primary">Update</button>
                    <a href="{{ route('regions.index') }}" class="button-main -border">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
