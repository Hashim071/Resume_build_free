@extends('layouts.admin_layout')

@section('content')
    <div class="dashboard_applied scrollbar_custom w-full bg-surface">
        <div class="container h-fit lg:pt-15 lg:pb-30 max-lg:py-12 max-sm:py-8">

            <div class="flex items-center justify-between">
                <h4 class="heading4 max-lg:mt-3">All Resume Templates</h4>
                <!-- Add -->
                <a href="{{ route('templates.create') }}" class="button-main bg-white text-black">
                    Add New Template
                </a>
            </div>

            <div class="applied_block mt-7.5 rounded-lg bg-white p-7.5">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($templates as $template)
                        <div class="template-card">

                            <!-- Template Image -->
                            @if ($template->image)
                                <img src="{{ asset($template->image) }}" alt="Template" class="template-img">
                            @else
                                <div class="no-img">No Image</div>
                            @endif


                            <!-- Region + Actions Row -->
                            <div class="mt-3 flex items-center justify-between">
                                <!-- Region Name -->
                                <span class="region-badge">
                                    {{ $template->region ? $template->region->name : 'N/A' }}
                                </span>

                                <!-- Actions -->
                                <div class="flex gap-2">
                                    <!-- Edit -->
                                    <a href="{{ route('templates.edit', $template->id) }}"
                                        class="btn_action w-10 h-10 rounded border border-line flex items-center justify-center hover:bg-primary hover:text-white transition">
                                        <span class="ph ph-pencil-simple text-lg"></span>
                                    </a>

                                    <!-- Delete -->
                                    <form action="{{ route('templates.destroy', $template->id) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this template?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="btn_action w-10 h-10 rounded border border-line flex items-center justify-center hover:bg-red-500 hover:text-white transition">
                                            <span class="ph ph-trash text-lg"></span>
                                        </button>
                                    </form>

                                    <!-- Toggle Status -->
                                    <form action="{{ route('templates.changeStatus', $template->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="btn_action w-10 h-10 rounded border border-line flex items-center justify-center hover:bg-yellow-500 hover:text-white transition"
                                            title="Toggle Status">
                                            @if ($template->status === 'active')
                                                <span class="ph ph-eye-slash text-lg"></span>
                                            @else
                                                <span class="ph ph-eye text-lg"></span>
                                            @endif
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-5">
                    {{ $templates->links() }}
                </div>
            </div>

        </div>
    </div>
@endsection

@push('scripts')
    <style>
        .template-card {
            background: #fff;
            border-radius: 12px;
            text-align: center;
            padding: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            height: 100%;
            max-width: 280px;
            margin: auto;
        }

        .template-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            border: 2px solid #5BA69C;
        }

        .template-img {
            width: 100%;
            height: 380px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .no-img {
            width: 100%;
            height: 380px;
            background: #f3f3f3;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            font-size: 14px;
            border: 1px solid #ddd;
        }

        /* Region badge */
        .region-badge {
            background: #5BA69C;
            color: #fff;
            font-size: 13px;
            font-weight: 500;
            padding: 6px 12px;
            border-radius: 20px;
        }

        .theme-btn {
            background: #5BA69C;
            color: #fff;
            border-radius: 6px;
            font-weight: 500;
            font-size: 13px;
            padding: 6px 14px;
            transition: 0.3s;
        }

        .theme-btn:hover {
            background: #4a8c83;
        }
    </style>
@endpush
