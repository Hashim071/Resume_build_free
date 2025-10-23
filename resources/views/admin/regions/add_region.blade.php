@extends('layouts.admin_layout')

@section('content')
<div class="dashboard_applied scrollbar_custom w-full bg-surface">
    <div class="container h-fit lg:pt-15 lg:pb-30 max-lg:py-12 max-sm:py-8">
        <h4 class="heading4 max-lg:mt-3 mb-5">Add Region</h4>

        <div class="applied_block rounded-lg bg-white p-7.5">
            <form action="{{ route('regions.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="label caption1">Name <span class="text-red">*</span></label>
                    <input type="text" name="name" class="w-full mt-2 px-4 py-3 border border-line rounded" required>
                </div>

                <div class="mb-4">
                    <label class="label caption1">Upload Image</label>
                    <input type="file" name="image" class="w-full mt-2 px-4 py-3 border border-line rounded">
                </div>

                <div class="mb-4">
                    <label class="label caption1">Description</label>
                    <textarea name="description" class="w-full mt-2 px-4 py-3 border border-line rounded"></textarea>
                </div>

                <div class="mb-4">
                    <label class="label caption1">Status</label>
                    <select name="status" class="w-full mt-2 px-4 py-3 border border-line rounded">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <div class="flex items-center gap-3">
                    <button type="submit" class="button-main bg-primary">Save</button>
                    <a href="{{ route('regions.index') }}" class="button-main -border">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
