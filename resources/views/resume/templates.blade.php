@extends('layouts.public_layout')

@section('content')
    <div class="page-wrapper">
        <!-- Templates Section -->
        <section class="main-hero-area pt-120 pb-80 rel z-1">
            <div class="container text-center">
                <h2 class="wow fadeInUp delay-0-2s">
                    📝 <span>Select Your Resume Template</span>
                </h2>
                <p class="lead mb-5 wow fadeInUp delay-0-3s">
                    Choose a professional template below. Once selected, you can start editing in the builder.
                </p>

                <div class="row g-4 justify-content-center mt-4">
                    @forelse ($templates as $template)
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="template-card">
                                <!-- Template Image -->
                                @if ($template->image)
                                    <img src="{{ asset($template->image) }}" alt="Template {{ $template->id }}"
                                        class="template-img">
                                @else
                                    <div class="no-img">No Image</div>
                                @endif


                                <!-- Title -->
                                <h5 class="mt-3">Template #{{ $template->id }}</h5>

                                <!-- 🔹 Region Name Badge -->
                                <span class="badge badge-region">
                                    {{ $region->name }}
                                </span>

                                <!-- Action Button -->
                                <div class="mt-3">
                                    <<a href="{{ route('resume.builder', [$region->id, $template->id]) }}"
                                        class="theme-btn">
                                        Use This Template
                                        </a>

                                </div>
                            </div>
                        </div>
                    @empty
                        <p>No templates available for this region.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-lines">
                <span></span><span></span><span></span>
                <span></span><span></span><span></span>
            </div>
        </section>
    </div>

    {{-- CSS for Template Cards --}}
    <style>
        .template-card {
            background: #fff;
            border-radius: 12px;
            text-align: center;
            padding: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .template-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            border: 2px solid #5BA69C;
        }

        .template-img {
            width: 100%;
            height: 350px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .no-img {
            width: 100%;
            height: 350px;
            background: #f3f3f3;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            font-size: 14px;
            border: 1px solid #ddd;
        }

        .badge-region {
            display: inline-block;
            background: #5BA69C;
            color: #fff;
            font-weight: 500;
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 12px;
            margin-top: 8px;
        }
    </style>
@endsection
