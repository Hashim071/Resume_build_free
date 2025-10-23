@extends('layouts.public_layout')

@section('content')
    <div class="page-wrapper">

        <!-- Region Selection Section -->
        <section class="main-hero-area pt-120 pb-80 rel z-1">
            <div class="container text-center">
                <h2 class="wow fadeInUp delay-0-2s">
                    🌍 <span>Select Your Region</span>
                </h2>
                <p class="lead mb-5 wow fadeInUp delay-0-3s">
                    BuildFreeCV customizes your resume based on where you are applying.
                    Choose your region to get started.
                </p>

                <div class="row g-4 justify-content-center">
                    @foreach ($regions as $region)
                        <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                            <a href="{{ route('resume.templates', $region->id) }}" class="region-card">
                                <div class="card-body">
                                    <div class="icon-wrap">
                                        @if ($region->image)
                                            <img src="{{ asset($region->image) }}" alt="{{ $region->name }}"
                                                class="region-icon">
                                        @else
                                            <div class="no-img">No Image</div>
                                        @endif


                                    </div>

                                    <h3>{{ $region->name }}</h3>
                                    @if ($region->description)
                                        <p>{{ $region->description }}</p>
                                    @endif
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-lines">
                <span></span><span></span><span></span>
                <span></span><span></span><span></span>
            </div>
        </section>
    </div>

    {{-- CSS for Region Cards --}}
    <style>
        .region-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            text-align: center;
            background: #fff;
            border-radius: 12px;
            text-decoration: none;
            color: #121417;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            aspect-ratio: 1 / 1;
            max-width: 200px;
            max-height: 200px;
            margin: 0 auto;
            padding: 10px;
            overflow: hidden;
        }

        .region-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            border: 2px solid #5BA69C;
        }

        .region-card .icon-wrap {
            margin-bottom: 5px;
            width: 100%;
            display: flex;
            justify-content: center;
        }

        .region-card .region-icon {
            width: 100%;
            height: 80px;
            border-radius: 8px;
            object-fit: cover;
        }

        .no-img {
            width: 100%;
            height: 80px;
            background: #f3f3f3;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            font-size: 12px;
            border: 1px solid #ddd;
        }

        .region-card h3 {
            font-weight: bold;
            margin-bottom: 2px;
            font-size: 15px;
            line-height: 1.2;
        }

        .region-card p {
            margin: 0;
            font-size: 12px;
            color: #666;
        }
    </style>
@endsection
