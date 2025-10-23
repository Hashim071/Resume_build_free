<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="FreelanHub - Job Board & Freelance Marketplace" />
    <title>BuildFreeCV - Job Board & Freelance Marketplace</title>


    <link rel="shortcut icon" href="{{ asset('admin/assets/images/fav.png') }}" type="image/x-icon" />
    <link rel="stylesheet" href="{{ asset('admin/assets/css/swiper-bundle.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/assets/css/leaflet.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/assets/css/slick.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/assets/css/apexcharts.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/assets/css/style.css') }}" />

    <link rel="stylesheet" href="{{ asset('admin/dist/output-tailwind.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/dist/output-scss.css') }}" />


</head>

<body class="lg:overflow-hidden">
    <!-- Header -->
    <header id="header" class="header -style-white relative">
        <div
            class="header_inner absolute flex items-center justify-between top-0 left-0 right-0 z-[1] w-full sm:h-20 h-16 min-[1600px]:px-15 lg:px-9 px-4 border-b border-line">
            <div class="left flex items-center gap-15 h-full max-[1600px]:gap-6">
                <h1>
                    <a href="index.html">
                        <img src="./assets/images/logo-white.png" alt="logo-white"
                            class="logo-white md:h-[42px] h-8 w-auto" />
                        <img src="./assets/images/logo.png" alt="logo"
                            class="logo-black md:h-[42px] h-8 w-auto hidden" />
                    </a>
                </h1>

            </div>

            <div class="list_action flex items-center gap-5">

                <div class="notification_block relative max-sm:hidden">
                    <button class="relative block">
                        <span class="ph ph-bell text-white text-2xl block"></span>
                        <span class="absolute -top-0.5 right-0.5 w-2 h-2 bg-primary rounded-full"></span>
                    </button>
                    <div class="notification_submenu absolute w-[400px] p-5 top-[3.25rem] -left-9 bg-white rounded-xl">
                        <h6 class="heading6 pb-3">Notifications</h6>
                        <ul class="list_notification w-full">
                            <li
                                class="notification_item w-full py-3 border-t border-line duration-300 hover:bg-background">
                                <a href="#!" class="flex gap-3 w-full">
                                    <span
                                        class="ic_noti flex flex-shrink-0 items-center justify-center w-8 h-8 rounded-full bg-surface">
                                        <span class="ph-fill ph-bell text-lg text-secondary"></span>
                                    </span>
                                    <div class="notification_detail">
                                        <p class="notification_desc text-secondary">The application is rejected on your
                                            job <span class="text-black">UI Designer</span> by <span
                                                class="text-black">Employer</span>.</p>
                                        <span class="notification_time caption2 text-placehover">25 mins ago</span>
                                    </div>
                                </a>
                            </li>

                        </ul>
                    </div>
                </div>
                <a href="become-seller.html" class="button-main bg-white text-black max-sm:hidden">Become A Seller</a>
                <div class="user_block relative max-sm:hidden">
                    <button class="user_infor flex items-center gap-2 text-white">
                        <img src="./assets/images/avatar/IMG-7.webp" alt="IMG-7"
                            class="user_avatar flex-shrink-0 w-9 h-9 rounded-full" />
                        <strong class="user_name text-title">Employer</strong>
                        <span class="ph ph-caret-down"></span>
                    </button>
                    <ul class="list_action_user absolute w-[240px] p-3 top-14 right-0 bg-white rounded-lg">
                        <li class="action_item">
                            <a href="employers-dashboard.html"
                                class="link flex items-center gap-3 w-full py-3 px-6 rounded-lg duration-300 hover:bg-background">
                                <span class="ph ph-squares-four text-2xl text-secondary"></span>
                                <strong class="text-title">Dashboard</strong>
                            </a>
                        </li>
                        <li class="action_item">
                            <a href="employers-profile.html"
                                class="link flex items-center gap-3 w-full py-3 px-6 rounded-lg duration-300 hover:bg-background">
                                <span class="ph ph-user-circle text-2xl text-secondary"></span>
                                <strong class="text-title">My Profile</strong>
                            </a>
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" class="w-full">
                                @csrf
                                <button type="submit"
                                    class="link flex items-center gap-3 w-full py-3 px-6 rounded-lg duration-300 hover:bg-background text-left">
                                    <span class="ph-duotone ph-sign-out text-2xl text-secondary"></span>
                                    <strong class="text-title">Log Out</strong>
                                </button>
                            </form>
                        </li>

                    </ul>
                </div>
                <button class="humburger_btn min-[1400px]:hidden">
                    <span class="ph-bold ph-list text-white text-2xl block"></span>
                </button>
            </div>
        </div>
    </header>


    {{-- Sidebar --}}
    <div class="dashboard_main overflow-hidden lg:w-screen lg:h-screen flex sm:pt-20 pt-16">
        <div
            class="menu_dashboard overflow-hidden flex-shrink-0 min-[320px]:w-[280px] w-[80vw] h-full bg-white relative z-[2] max-lg:hidden">
            <div class="inner scrollbar_custom max-h-full py-6 px-3">
                <div class="area">
                    <span class="px-6 text-xs font-semibold text-secondary uppercase">Overviews</span>
                    <ul class="list_link flex flex-col gap-2 mt-2">
                        <li>
                            <a href="{{ route('admin.dashboard') }}"
                                class="link flex items-center gap-3 w-full py-3 px-6 rounded-lg duration-300 hover:bg-background
                                {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                <span class="ph-duotone ph-squares-four text-2xl text-secondary"></span>
                                <strong class="text-title">Dashboard</strong>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('regions.index') }}"
                                class="link flex items-center gap-3 w-full py-3 px-6 rounded-lg duration-300 hover:bg-background
                                {{ request()->routeIs('regions.*') ? 'active' : '' }}">
                              <span class="ph-duotone ph-chats text-2xl text-secondary"></span>
                                <strong class="text-title">Regions</strong>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('templates.index') }}"
                                class="link flex items-center gap-3 w-full py-3 px-6 rounded-lg duration-300 hover:bg-background
                                {{ request()->routeIs('templates.*') ? 'active' : '' }}">
                                <span class="ph-duotone ph-chats text-2xl text-secondary"></span>
                                <strong class="text-title">Resume Templates</strong>
                            </a>
                        </li>
                    </ul>

                </div>

                <div class="area mt-6">
                    <span class="px-6 text-xs font-semibold text-secondary uppercase">User</span>
                    <ul class="list_link flex flex-col gap-2 mt-2">
                        <li>
                            <a href=""
                                class="link flex items-center gap-3 w-full py-3 px-6 rounded-lg duration-300 hover:bg-background">
                                <span class="ph-duotone ph-user-circle text-2xl text-secondary"></span>
                                <strong class="text-title">My Profile</strong>
                            </a>
                        </li>

                        <li>
                            <form method="POST" action="{{ route('logout') }}" class="w-full">
                                @csrf
                                <button type="submit"
                                    class="link flex items-center gap-3 w-full py-3 px-6 rounded-lg duration-300 hover:bg-background text-left">
                                    <span class="ph-duotone ph-sign-out text-2xl text-secondary"></span>
                                    <strong class="text-title">Log Out</strong>
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>

            </div>
        </div>

        @yield('content')
        <div
            class="lg:fixed bottom-0 left-0 z-[1] lg:pl-[280px] flex items-center justify-center w-full h-15 bg-white duration-300 shadow-md">
            <span class="copyright caption1 text-secondary">©2024 FreelanHub. All Rights Reserved</span>
        </div>
    </div>

    {{-- 👇 yeh line zaroori hai --}}
    @stack('scripts')
    <script src="{{ asset('admin/assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/phosphor-icons.js') }}"></script>
    <script src="{{ asset('admin/assets/js/slick.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/leaflet.js') }}"></script>
    <script src="{{ asset('admin/assets/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/main.js') }}"></script>

</body>

</html>
