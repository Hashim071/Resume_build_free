@extends('layouts.admin_layout')

@section('content')
    <div class="dashboard_applied scrollbar_custom w-full bg-surface">
        <div class="container h-fit lg:pt-15 lg:pb-30 max-lg:py-12 max-sm:py-8">

            <h4 class="heading4 max-lg:mt-3 mb-5">Edit Template</h4>

            <div class="applied_block rounded-lg bg-white p-7.5">
                <form action="{{ route('templates.update', $template->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Row with Region, Upload Image and Status -->
                    <div class="mb-4 flex items-center gap-6">
                        <!-- Select Region -->
                        <div class="flex-1 flex flex-col">
                            <label class="label caption1">Region <span class="text-red">*</span></label>
                            <select name="region_id" class="mt-2 px-4 py-3 border border-line rounded" required>
                                <option value="">-- Select Region --</option>
                                @foreach ($regions as $region)
                                    <option value="{{ $region->id }}"
                                        {{ $template->region_id == $region->id ? 'selected' : '' }}>
                                        {{ $region->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Upload Image -->
                        <div class="flex-1 flex flex-col">
                            <label class="label caption1">Upload Preview Image</label>
                            <input type="file" name="image" class="mt-2 px-4 py-3 border border-line rounded">
                            @if ($template->image)
                                <img src="{{ asset('storage/' . $template->image) }}" alt="Preview"
                                    class="mt-3 h-16 rounded border">
                            @endif
                        </div>

                        <!-- Status -->
                        <div class="flex-1 flex flex-col">
                            <label class="label caption1">Status</label>
                            <select name="status" class="mt-2 px-4 py-3 border border-line rounded">
                                <option value="active" {{ $template->status == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ $template->status == 'inactive' ? 'selected' : '' }}>Inactive
                                </option>
                            </select>
                        </div>
                    </div>

                    <!-- HTML -->
                    <div class="mb-4">
                        <label class="label caption1">HTML Code</label>
                        <textarea id="htmlCode" name="html" rows="5" class="w-full mt-2 px-4 py-3 border border-line rounded">{!! old('html', $template->html) !!}</textarea>
                    </div>

                    <!-- CSS -->
                    <div class="mb-4">
                        <label class="label caption1">CSS Code</label>
                        <textarea id="cssCode" name="css" rows="5" class="w-full mt-2 px-4 py-3 border border-line rounded">{!! old('css', $template->css) !!}</textarea>
                    </div>


                    <!-- Save Button -->
                    <div class="flex justify-end mb-6 mt-2">
                        <button type="submit" class="button-main">Update Template</button>
                    </div>
                </form>
            </div>

            <!-- 🔹 Live Preview Section -->
            <div class="applied_block rounded-lg bg-white p-7.5 mt-8">
                <h5 class="heading5 mb-4">Live Preview</h5>
                <iframe id="previewFrame" class="w-full h-96 border rounded"></iframe>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const htmlField = document.getElementById('htmlCode');
            const cssField = document.getElementById('cssCode');
            const previewFrame = document.getElementById('previewFrame');

            function updatePreview() {
                const html = htmlField.value || "";
                const css = `<style>${cssField.value || ""}</style>`;
                previewFrame.srcdoc = css + html;
            }

            // 🔥 real-time update
            htmlField.addEventListener('input', updatePreview);
            cssField.addEventListener('input', updatePreview);
            htmlField.addEventListener('paste', () => setTimeout(updatePreview, 50));
            cssField.addEventListener('paste', () => setTimeout(updatePreview, 50));

            // ✅ Page load pe bhi preview render ho
            updatePreview();
        });
    </script>
@endsection
