<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="FreelanHub - Job Board & Freelance Marketplace" />
    <title>FreelanHub - Job Board & Freelance Marketplace</title>

    <link rel="shortcut icon" href="{{ asset('admin/assets/images/fav.png') }}" type="image/x-icon" />

    <link rel="stylesheet" href="{{ asset('admin/assets/css/swiper-bundle.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/assets/css/leaflet.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/assets/css/slick.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/assets/css/style.css') }}" />

    <link rel="stylesheet" href="{{ asset('admin/dist/output-tailwind.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/dist/output-scss.css') }}" />
</head>


<body>


    <!-- Breadcrumb -->
    <section class="breadcrumb">
        <div class="breadcrumb_inner relative sm:mt-20 mt-16 lg:py-20 py-14">
            <div class="breadcrumb_bg absolute top-0 left-0 w-full h-full">
                <img src="{{ asset('assets/images/components/breadcrumb_candidate.webp') }}" alt="breadcrumb_candidate"
                    class="w-full h-full object-cover" />
            </div>
            <div class="container relative h-full">
                <div
                    class="breadcrumb_content flex flex-col items-start justify-center xl:w-[1000px] lg:w-[848px] md:w-5/6 w-full h-full">
                    <div class="list_breadcrumb flex items-center gap-2">
                        <a href="{{ url('/') }}" class="caption1 text-white">Home</a>
                        <span class="caption1 text-white opacity-40">/</span>
                        <span class="caption1 text-white">Pages</span>
                        <span class="caption1 text-white opacity-40">/</span>
                        <span class="caption1 text-white opacity-60">Login</span>
                    </div>
                    <h3 class="heading3 text-white mt-2">Login</h3>
                </div>
            </div>
        </div>
    </section>

    <!-- Form Login -->
    <section class="form_login lg:py-20 sm:py-14 py-10">
        <div class="container flex items-center justify-center">
            <div class="content sm:w-[448px] w-full">
                <h3 class="heading3 text-center">Log In</h3>

                {{-- Error Messages --}}
                @if (session('error'))
                    <div class="bg-red-100 text-red-700 p-2 rounded mb-3">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Validation Errors --}}
                @if ($errors->any())
                    <div class="bg-red-100 text-red-700 p-2 rounded mb-3">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form class="form mt-6" method="POST" action="{{ route('login.submit') }}">
                    @csrf
                    <div class="form-group">
                        <label for="email">Email address*</label>
                        <input id="email" type="email" name="email"
                            class="form-control w-full mt-3 border border-line px-4 h-[50px] rounded-lg"
                            placeholder="Email address*" required />
                    </div>

                    <div class="form-group mt-6">
                        <label for="password">Password*</label>
                        <input id="password" type="password" name="password"
                            class="form-control w-full mt-3 border border-line px-4 h-[50px] rounded-lg"
                            placeholder="Password*" required />
                    </div>

                    <div class="block-button mt-6">
                        <button type="submit" class="button-main bg-primary w-full text-center">Login</button>
                    </div>

                    <div class="navigate flex items-center justify-center gap-2 mt-6">
                        <span class="text-surface1">Not registered yet?</span>
                        <a class="text-button hover:underline" href="">Sign Up</a>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Scroll to top -->
    <button class="scroll-to-top-btn"><span class="ph-bold ph-caret-up"></span></button>



    <script src="{{ asset('admin/assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/phosphor-icons.js') }}"></script>
    <script src="{{ asset('admin/assets/js/slick.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/leaflet.js') }}"></script>
    <script src="{{ asset('admin/assets/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/main.js') }}"></script>

</body>

</html>
