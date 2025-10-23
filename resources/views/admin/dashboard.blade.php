@extends('layouts.admin_layout')
@section('content')

    <div class="content_dashboard scrollbar_custom max-h-full w-full h-fit bg-surface">
        <div class="container h-full lg:py-15 sm:py-12 py-8">
            <button class="btn_open_popup btn_menu_dashboard flex items-center gap-2 lg:hidden" data-type="menu_dashboard">
                <span class="ph ph-squares-four text-xl"></span>
                <strong class="text-button">Menu</strong>
            </button>
            <h4 class="heading4 max-lg:mt-3">Admin Dashboard</h4>
            <ul class="list_counter grid 2xl:grid-cols-4 grid-cols-2 sm:gap-7.5 gap-5 mt-7.5 w-full">
                <li
                    class="counter_item applied_job flex items-center justify-between sm:gap-4 gap-3 sm:p-6 p-5 rounded-lg bg-white">
                    <div class="counter_content">
                        <span class="text-secondary">Applied Jobs</span>
                        <h4 class="number heading4 mt-1">5672</h4>
                    </div>
                    <div
                        class="counter_icon flex flex-shrink-0 items-center justify-center sm:w-[72px] w-12 sm:h-[72px] h-12 rounded-full bg-gradient">
                        <span class="ph-fill ph-briefcase sm:text-3xl text-2xl text-white"></span>
                    </div>
                </li>
                <li
                    class="counter_item services_offered flex items-center justify-between sm:gap-4 gap-3 sm:p-6 p-5 rounded-lg bg-white">
                    <div class="counter_content">
                        <span class="text-secondary">Services Offered</span>
                        <h4 class="number heading4 mt-1">4212</h4>
                    </div>
                    <div
                        class="counter_icon flex flex-shrink-0 items-center justify-center sm:w-[72px] w-12 sm:h-[72px] h-12 rounded-full bg-gradient">
                        <span class="ph-fill ph-notepad sm:text-3xl text-2xl text-white"></span>
                    </div>
                </li>
                <li
                    class="counter_item views_profile flex items-center justify-between sm:gap-4 gap-3 sm:p-6 p-5 rounded-lg bg-white">
                    <div class="counter_content">
                        <span class="text-secondary">Views Profile</span>
                        <h4 class="number heading4 mt-1">5342</h4>
                    </div>
                    <div
                        class="counter_icon flex flex-shrink-0 items-center justify-center sm:w-[72px] w-12 sm:h-[72px] h-12 rounded-full bg-gradient">
                        <span class="ph-fill ph-eye sm:text-3xl text-2xl text-white"></span>
                    </div>
                </li>
                <li
                    class="counter_item total_reviews flex items-center justify-between sm:gap-4 gap-3 sm:p-6 p-5 rounded-lg bg-white">
                    <div class="counter_content">
                        <span class="text-secondary">Total Reviews</span>
                        <h4 class="number heading4 mt-1">4214</h4>
                    </div>
                    <div
                        class="counter_icon flex flex-shrink-0 items-center justify-center sm:w-[72px] w-12 sm:h-[72px] h-12 rounded-full bg-gradient">
                        <span class="ph-fill ph-thumbs-up sm:text-3xl text-2xl text-white"></span>
                    </div>
                </li>
            </ul>

            <div class="active_work p-6 mt-7.5 rounded-lg bg-white">
                <h5 class="heading5">Active Work</h5>
                <div class="list overflow-x-auto w-full p-5 rounded-xl">
                    <table class="w-full max-[1400px]:w-[1200px] max-md:w-[1000px]">
                        <thead class="border-b border-line">
                            <tr>
                                <th scope="col"
                                    class="px-5 py-4 text-left text-sm font-bold uppercase text-secondary whitespace-nowrap">
                                    title</th>
                                <th scope="col"
                                    class="px-5 py-4 text-left text-sm font-bold uppercase text-secondary whitespace-nowrap">
                                    Type</th>
                                <th scope="col"
                                    class="px-5 py-4 text-left text-sm font-bold uppercase text-secondary whitespace-nowrap">
                                    Pricing</th>
                                <th scope="col"
                                    class="px-5 py-4 text-left text-sm font-bold uppercase text-secondary whitespace-nowrap">
                                    Due in</th>
                                <th scope="col"
                                    class="px-5 py-4 text-left text-sm font-bold uppercase text-secondary whitespace-nowrap">
                                    Status</th>
                                <th scope="col"
                                    class="px-5 py-4 text-right text-sm font-bold uppercase text-secondary whitespace-nowrap">
                                    Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="item duration-300 hover:bg-background">
                                <th scope="row" class="p-5 text-left">
                                    <div class="info">
                                        <a href="jobs-detail1.html" class="title heading6 duration-300 hover:underline">Full
                                            Stack
                                            Developer</a>
                                        <div class="flex flex-wrap items-center gap-4 mt-2">
                                            <a href="employers-detail1.html"
                                                class="employers flex items-center gap-2 text-secondary duration-300 hover:text-primary">
                                                <img src="./assets/images/company/1.png" alt="company/1"
                                                    class="flex-shrink-0 w-5 h-5" />
                                                <span class="employers_name font-normal">PrimeEdge
                                                    Solutions</span>
                                            </a>
                                            <div class="line flex-shrink-0 w-px h-4 bg-line"></div>
                                            <div class="address flex items-center gap-2 text-secondary">
                                                <span class="ph ph-map-pin text-xl"></span>
                                                <span class="employers_address font-normal">Las Vegas, USA</span>
                                            </div>
                                        </div>
                                    </div>
                                </th>
                                <td class="p-5">Job</td>
                                <td class="p-5">$410</td>
                                <td class="p-5 whitespace-nowrap">Mar 12, 2024</td>
                                <td class="p-5">
                                    <span class="tag bg-opacity-10 bg-features text-features text-button">Doing</span>
                                </td>
                                <td class="p-5">
                                    <div class="flex justify-end gap-2">
                                        <button
                                            class="btn_action btn_open_popup btn_view flex items-center justify-center relative w-10 h-10 rounded border border-line duration-300 hover:bg-primary hover:text-white"
                                            data-type="modal_view_job">
                                            <span class="ph ph-eye text-xl"></span>
                                            <span
                                                class="flag absolute -top-10 left-1/2 py-0.5 px-1.5 rounded border border-line bg-white caption1 capitalize text-black whitespace-nowrap">View
                                                Work</span>
                                        </button>
                                        <button
                                            class="btn_action btn_open_popup btn_chat flex items-center justify-center relative w-10 h-10 rounded border border-line duration-300 hover:bg-primary hover:text-white"
                                            data-type="modal_chat">
                                            <span class="ph ph-chats text-xl"></span>
                                            <span
                                                class="flag absolute -top-10 left-1/2 py-0.5 px-1.5 rounded border border-line bg-white caption1 capitalize text-black whitespace-nowrap">Send
                                                Message</span>
                                        </button>
                                        <button
                                            class="btn_action btn_open_popup btn_submit flex items-center justify-center relative w-10 h-10 rounded border border-line duration-300 hover:bg-primary hover:text-white"
                                            data-type="modal_apply">
                                            <span class="ph ph-file-arrow-up text-xl"></span>
                                            <span
                                                class="flag absolute -top-10 left-1/2 py-0.5 px-1.5 rounded border border-line bg-white caption1 capitalize text-black whitespace-nowrap">Submit
                                                Work</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr class="item duration-300 hover:bg-background">
                                <th scope="row" class="p-5 text-left">
                                    <div class="info">
                                        <a href="jobs-detail1.html"
                                            class="title heading6 duration-300 hover:underline">Senior DevOps
                                            Engineer</a>
                                        <div class="flex flex-wrap items-center gap-4 mt-2">
                                            <a href="employers-detail1.html"
                                                class="employers flex items-center gap-2 text-secondary duration-300 hover:text-primary">
                                                <img src="./assets/images/company/2.png" alt="company/2"
                                                    class="flex-shrink-0 w-5 h-5" />
                                                <span class="employers_name font-normal">Bright Future</span>
                                            </a>
                                            <div class="line flex-shrink-0 w-px h-4 bg-line"></div>
                                            <div class="address flex items-center gap-2 text-secondary">
                                                <span class="ph ph-map-pin text-xl"></span>
                                                <span class="employers_address font-normal">Las Vegas, USA</span>
                                            </div>
                                        </div>
                                    </div>
                                </th>
                                <td class="p-5">Job</td>
                                <td class="p-5">$410</td>
                                <td class="p-5 whitespace-nowrap">Mar 12, 2024</td>
                                <td class="p-5">
                                    <span class="tag bg-opacity-10 bg-yellow text-yellow text-button">submitted</span>
                                </td>
                                <td class="p-5">
                                    <div class="flex justify-end gap-2">
                                        <button
                                            class="btn_action btn_open_popup btn_view flex items-center justify-center relative w-10 h-10 rounded border border-line duration-300 hover:bg-primary hover:text-white"
                                            data-type="modal_view_job">
                                            <span class="ph ph-eye text-xl"></span>
                                            <span
                                                class="flag absolute -top-10 left-1/2 py-0.5 px-1.5 rounded border border-line bg-white caption1 capitalize text-black whitespace-nowrap">View
                                                Work</span>
                                        </button>
                                        <button
                                            class="btn_action btn_open_popup btn_chat flex items-center justify-center relative w-10 h-10 rounded border border-line duration-300 hover:bg-primary hover:text-white"
                                            data-type="modal_chat">
                                            <span class="ph ph-chats text-xl"></span>
                                            <span
                                                class="flag absolute -top-10 left-1/2 py-0.5 px-1.5 rounded border border-line bg-white caption1 capitalize text-black whitespace-nowrap">Send
                                                Message</span>
                                        </button>
                                        <button
                                            class="btn_action btn_open_popup btn_submit flex items-center justify-center relative w-10 h-10 rounded border border-line duration-300 hover:bg-primary hover:text-white"
                                            data-type="modal_apply">
                                            <span class="ph ph-file-arrow-up text-xl"></span>
                                            <span
                                                class="flag absolute -top-10 left-1/2 py-0.5 px-1.5 rounded border border-line bg-white caption1 capitalize text-black whitespace-nowrap">Submit
                                                Work</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>
            </div>

        </div>
        <div class="flex items-center justify-center w-full h-15 bg-white duration-300 shadow-md">
            <span class="copyright caption1 text-secondary">©2024 FreelanHub. All Rights Reserved</span>
        </div>
    </div>
@endsection
