@extends('layouts.public_layout')
@section('content')
    <div class="page-wrapper">

        <!-- Preloader -->
        <div class="preloader"></div>


        <!--Form Back Drop-->
        <div class="form-back-drop"></div>


        <!-- Hero Section Start -->
        <section id="home" class="main-hero-area pt-150 pb-80 rel z-1">
            <div class="container container-1620">
                <div class="row align-items-center">
                    <!-- Left Content -->
                    <div class="col-lg-4 col-sm-7">
                        <div class="hero-content rmb-55 wow fadeInUp delay-0-2s">
                            <span class="h2">Welcome to</span>

                            <h1>
                                <b id="changing-text">BuildFreeCV Resume Builder</b>
                            </h1>
                            <p id="changing-subtext">
                                Create a professional resume tailored for your region.
                            </p>

                            <div class="hero-btns mt-3">
                                <a href="{{ route('resume.region') }}" class="theme-btn">
                                    Get Started <i class="far fa-angle-right"></i>
                                </a>
                            </div>

                        </div>
                    </div>


                    <!-- Right Counters -->
                    <div class="col-lg-3 col-sm-5 order-lg-3">
                        <div class="hero-counter-wrap ms-lg-auto rmb-55 wow fadeInUp delay-0-4s">
                            <div class="counter-item counter-text-wrap">
                                <span class="count-text plus" data-speed="3000" data-stop="5">0</span>
                                <span class="counter-title">Regions Supported</span>
                            </div>
                            <div class="counter-item counter-text-wrap">
                                <span class="count-text k-plus" data-speed="3000" data-stop="1000">0</span>
                                <span class="counter-title">Resumes Built</span>
                            </div>
                            <div class="counter-item counter-text-wrap">
                                <span class="count-text percent" data-speed="3000" data-stop="100">0</span>
                                <span class="counter-title">Free to Use</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Image -->
                    <div class="col-lg-5">
                        <div class="author-image-part wow fadeIn delay-0-3s">
                            <div class="bg-circle"></div>
                            <img src="{{ asset('assets/images/hero/resume-hero.webp') }}" alt="BuildFreeCV">
                            <div class="progress-shape">
                                <img src="{{ asset('assets/images/hero/progress-shape.png') }}" alt="Progress">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-lines">
                <span></span><span></span>
                <span></span><span></span>
                <span></span><span></span>
                <span></span><span></span>
                <span></span><span></span>
            </div>
        </section>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const texts = [{
                        title: "Flutter Development"
                    },
                    {
                        title: "Web Development"
                    },
                    {
                        title: "Digital Marketing"
                    },
                    {
                        title: "Content Writing"
                    },
                    {
                        title: "Graphic Design"
                    },
                    {
                        title: "SEO Optimization"
                    },
                    {
                        title: "UI/UX Design"
                    }
                ];


                let index = 0;
                const titleEl = document.getElementById("changing-text");
                const subEl = document.getElementById("changing-subtext");

                setInterval(() => {
                    index = (index + 1) % texts.length;
                    titleEl.innerText = texts[index].title;
                    // subEl.innerText = texts[index].sub;
                }, 3000); // 3 seconds per change
            });
        </script>
        <!-- Hero Section End -->


        <!-- About Area start -->
        <section id="about" class="about-area rel z-1">
            <div class="for-bgc-black py-130 rpy-100">
                <div class="container">
                    <div class="row gap-100 align-items-center">
                        <!-- Left Content -->
                        <div class="col-lg-7">
                            <div class="about-content-part rel z-2 rmb-55">
                                <div class="section-title mb-35 wow fadeInUp delay-0-2s">
                                    <span class="sub-title mb-15">About BuildFreeCV</span>
                                    <h2>
                                        Free & <span>Region-Smart</span> Resume Builder
                                    </h2>
                                    <p>
                                        BuildFreeCV is a free platform that helps job seekers create
                                        professional resumes tailored to global standards.
                                        Whether you’re applying in the USA, Europe, Asia,
                                        Middle East, or Australia/NZ—our system dynamically
                                        adjusts the sections and format according to your region.
                                    </p>
                                </div>
                                <ul class="list-style-one two-column wow fadeInUp delay-0-2s">
                                    <li>Region-specific resume templates</li>
                                    <li>Step-by-step guided form</li>
                                    <li>Dynamic section customization</li>
                                    <li>Export to PDF & DOCX</li>
                                </ul>
                                <div class="about-info-box mt-25 wow fadeInUp delay-0-2s">
                                    <div class="info-box-item">
                                        <i class="far fa-envelope"></i>
                                        <div class="content">
                                            <span>Email Support</span><br>
                                            <a href="mailto:help@buildfreecv.com">help@buildfreecv.com</a>
                                        </div>
                                    </div>
                                    <div class="info-box-item">
                                        <i class="far fa-phone"></i>
                                        <div class="content">
                                            <span>Contact Us</span><br>
                                            <a href="tel:+923001234567">+92 300 1234567</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Right Image -->
                        <div class="col-lg-5">
                            <div class="about-image-part wow fadeInUp delay-0-3s">
                                <img src="{{ asset('assets/images/about/resume-about.png') }}" alt="About BuildFreeCV">
                                <div class="about-btn btn-one wow fadeInRight delay-0-4s">
                                    <img src="{{ asset('assets/images/about/btn-image1.png') }}" alt="Image">
                                    <h6>100% Free Forever</h6>
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                                <div class="about-btn btn-two wow fadeInRight delay-0-5s">
                                    <img src="{{ asset('assets/images/about/btn-image2.png') }}" alt="Image">
                                    <h6>5 Regions Supported</h6>
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                                <div class="dot-shape">
                                    <img src="{{ asset('assets/images/shape/about-dot.png') }}" alt="Shape">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-lines">
                <span></span><span></span>
                <span></span><span></span>
                <span></span><span></span>
                <span></span><span></span>
                <span></span><span></span>
            </div>
        </section>

        <!-- About Area end -->


        <!-- Resume Area start -->
        <section id="resume" class="resume-area pt-130 rpt-100 rel z-1">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3">
                        <div class="big-icon mt-85 rmt-0 rmb-55 wow fadeInUp delay-0-2s">
                            <i class="flaticon-asterisk-1"></i>
                        </div>
                    </div>
                    <div class="col-lg-9">
                        <div class="row">
                            <div class="col-xl-8 col-lg-9">
                                <div class="section-title mb-60 wow fadeInUp delay-0-2s">
                                    <span class="sub-title mb-15">BuildFreeCV Flow</span>
                                    <h2>
                                        Create Your <span>Region-Smart</span> Resume in Steps
                                    </h2>
                                </div>
                            </div>
                        </div>

                        <div class="resume-items-wrap">
                            <div class="row justify-content-between">
                                <!-- Step 1 -->
                                <div class="col-xl-5 col-md-6">
                                    <div class="resume-item wow fadeInUp delay-0-3s">
                                        <div class="icon">
                                            <i class="far fa-arrow-right"></i>
                                        </div>
                                        <div class="content">
                                            <span class="years">Step 1</span>
                                            <h4>Select Your Region</h4>
                                            <span class="company">USA, Europe, Asia, Middle East, Australia/NZ</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Step 2 -->
                                <div class="col-xl-5 col-md-6">
                                    <div class="resume-item wow fadeInUp delay-0-4s">
                                        <div class="icon">
                                            <i class="far fa-arrow-right"></i>
                                        </div>
                                        <div class="content">
                                            <span class="years">Step 2</span>
                                            <h4>Choose Resume Sections</h4>
                                            <span class="company">Core + Optional, region-specific rules applied</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Step 3 -->
                                <div class="col-xl-5 col-md-6">
                                    <div class="resume-item wow fadeInUp delay-0-2s">
                                        <div class="icon">
                                            <i class="far fa-arrow-right"></i>
                                        </div>
                                        <div class="content">
                                            <span class="years">Step 3</span>
                                            <h4>Fill Guided Form</h4>
                                            <span class="company">Step-by-step data input with smart tips</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Step 4 -->
                                <div class="col-xl-5 col-md-6">
                                    <div class="resume-item wow fadeInUp delay-0-4s">
                                        <div class="icon">
                                            <i class="far fa-arrow-right"></i>
                                        </div>
                                        <div class="content">
                                            <span class="years">Step 4</span>
                                            <h4>Preview & Export</h4>
                                            <span class="company">Auto-arranged in correct regional order → PDF/DOCX</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div><!-- resume-items-wrap -->
                    </div>
                </div>
            </div>

            <div class="bg-lines">
                <span></span><span></span>
                <span></span><span></span>
                <span></span><span></span>
                <span></span><span></span>
                <span></span><span></span>
            </div>
        </section>
        <!-- Resume Area end -->


        <!-- Services Area start -->
        <section id="services" class="services-area pt-130 rpt-100 pb-100 rpb-70 rel z-1">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-6 col-lg-8">
                        <div class="section-title text-center mb-60 wow fadeInUp delay-0-2s">
                            <span class="sub-title mb-15">Our Features</span>
                            <h2>
                                Why Choose <span>BuildFreeCV</span> for Your Resume
                            </h2>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Service 1 -->
                    <div class="col-lg-6">
                        <div class="service-item wow fadeInUp delay-0-2s">
                            <div class="number">01.</div>
                            <div class="content">
                                <h4>Region-Specific Customization</h4>
                                <p>Automatically adapts resume format for USA, Europe, Asia, Middle East, and Australia/NZ.
                                </p>
                            </div>
                            <a href="#resume" class="details-btn"><i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>

                    <!-- Service 2 -->
                    <div class="col-lg-6">
                        <div class="service-item wow fadeInUp delay-0-4s">
                            <div class="number">02.</div>
                            <div class="content">
                                <h4>Step-by-Step Guided Form</h4>
                                <p>Fill details one step at a time with clear guidance for every section.</p>
                            </div>
                            <a href="#resume" class="details-btn"><i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>

                    <!-- Service 3 -->
                    <div class="col-lg-6">
                        <div class="service-item wow fadeInUp delay-0-2s">
                            <div class="number">03.</div>
                            <div class="content">
                                <h4>Dynamic Section Selection</h4>
                                <p>Choose only the sections that matter—core + optional, customized per region.</p>
                            </div>
                            <a href="#resume" class="details-btn"><i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>

                    <!-- Service 4 -->
                    <div class="col-lg-6">
                        <div class="service-item wow fadeInUp delay-0-4s">
                            <div class="number">04.</div>
                            <div class="content">
                                <h4>Live Resume Preview</h4>
                                <p>See your resume update in real-time with correct formatting and section order.</p>
                            </div>
                            <a href="#resume" class="details-btn"><i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>

                    <!-- Service 5 -->
                    <div class="col-lg-6">
                        <div class="service-item wow fadeInUp delay-0-2s">
                            <div class="number">05.</div>
                            <div class="content">
                                <h4>Export in PDF & DOCX</h4>
                                <p>Download your resume instantly in professional formats ready to share.</p>
                            </div>
                            <a href="#resume" class="details-btn"><i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>

                    <!-- Service 6 -->
                    <div class="col-lg-6">
                        <div class="service-item wow fadeInUp delay-0-4s">
                            <div class="number">06.</div>
                            <div class="content">
                                <h4>100% Free to Use</h4>
                                <p>No hidden charges—BuildFreeCV is completely free for everyone.</p>
                            </div>
                            <a href="#resume" class="details-btn"><i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-lines">
                <span></span><span></span>
                <span></span><span></span>
                <span></span><span></span>
                <span></span><span></span>
                <span></span><span></span>
            </div>
        </section>
        <!-- Services Area end -->

        <!-- Testimonial Area start -->
        <section class="testimonials-area rel z-1">
            <div class="for-bgc-black py-130 rpy-100">
                <div class="container">
                    <div class="row gap-90">
                        <div class="col-lg-4">
                            <div class="testimonials-content-part rel z-2 rmb-55 wow fadeInUp delay-0-2s">
                                <div class="section-title mb-40">
                                    <span class="sub-title mb-15">User Testimonials</span>
                                    <h2>What <span>Job Seekers</span> Say</h2>
                                    <p>Thousands of users have already built professional, region-specific resumes for free
                                        using BuildFreeCV.</p>
                                </div>
                                <div class="slider-arrows">
                                    <button class="testimonial-prev"><i class="fal fa-arrow-left"></i></button>
                                    <button class="testimonial-next"><i class="fal fa-arrow-right"></i></button>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-8">
                            <div class="testimonials-wrap">
                                <!-- Testimonial 1 -->
                                <div class="testimonial-item wow fadeInUp delay-0-3s">
                                    <div class="author">
                                        <img src="{{ asset('assets/images/testimonials/author1.webp') }}" alt="Author">
                                    </div>
                                    <div class="text">
                                        “I applied for jobs in the USA, and BuildFreeCV automatically removed photo and DOB.
                                        My resume looked professional and ATS-friendly.”
                                    </div>
                                    <div class="testi-des">
                                        <h5>Sarah Williams</h5>
                                        <span>Marketing Graduate – USA</span>
                                    </div>
                                </div>

                                <!-- Testimonial 2 -->
                                <div class="testimonial-item wow fadeInUp delay-0-4s">
                                    <div class="author">
                                        <img src="{{ asset('assets/images/testimonials/author2.webp') }}" alt="Author">
                                    </div>
                                    <div class="text">
                                        “In the Middle East, recruiters always ask for photo and visa details.
                                        BuildFreeCV made it so easy to generate the right format instantly.”
                                    </div>
                                    <div class="testi-des">
                                        <h5>Ahmed Khan</h5>
                                        <span>Engineer – UAE</span>
                                    </div>
                                </div>

                                <!-- Testimonial 3 -->
                                <div class="testimonial-item wow fadeInUp delay-0-2s">
                                    <div class="author">
                                        <img src="{{ asset('assets/images/testimonials/author1.webp') }}" alt="Author">
                                    </div>
                                    <div class="text">
                                        “I loved how it highlighted languages for Europe. My CV finally matched what
                                        recruiters expect here.”
                                    </div>
                                    <div class="testi-des">
                                        <h5>Maria Gonzalez</h5>
                                        <span>Translator – Spain</span>
                                    </div>
                                </div>

                                <!-- Testimonial 4 -->
                                <div class="testimonial-item wow fadeInUp delay-0-2s">
                                    <div class="author">
                                        <img src="{{ asset('assets/images/testimonials/author2.webp') }}" alt="Author">
                                    </div>
                                    <div class="text">
                                        “Most resume builders are paid, but BuildFreeCV is 100% free. It helped me create a
                                        polished resume in minutes.”
                                    </div>
                                    <div class="testi-des">
                                        <h5>James Carter</h5>
                                        <span>IT Specialist – Australia</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-lines">
                <span></span><span></span>
                <span></span><span></span>
                <span></span><span></span>
                <span></span><span></span>
                <span></span><span></span>
            </div>
        </section>
        <!-- Testimonial Area end -->


        <!-- Contact Area start -->
        <section id="contact" class="contact-area pt-95 pb-130 rpt-70 rpb-100 rel z-1">
            <div class="container">
                <div class="row">
                    <!-- Left Content -->
                    <div class="col-lg-4">
                        <div class="contact-content-part pt-5 rpt-0 rmb-55 wow fadeInUp delay-0-2s">
                            <div class="section-title mb-40">
                                <span class="sub-title mb-15">Get Support</span>
                                <h2>Contact <span>BuildFreeCV</span> Team</h2>
                                <p>
                                    Have questions about creating your resume or need technical help?
                                    Our support team is here to assist you anytime.
                                </p>
                            </div>
                            <ul class="list-style-two">
                                <li>Free Resume Builder Support</li>
                                <li>Region-specific Resume Guidance</li>
                                <li>Feedback & Suggestions</li>
                                <li>Technical Assistance</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Contact Form -->
                    <div class="col-lg-8">
                        <div class="contact-form contact-form-wrap form-style-one wow fadeInUp delay-0-4s">
                            <form id="contactForm" class="contactForm" name="contactForm" action=""
                                method="post">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name">Full Name</label>
                                            <input type="text" id="name" name="name" class="form-control"
                                                placeholder="Enter your name" required>
                                            <label for="name" class="for-icon"><i class="far fa-user"></i></label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="email">Email Address</label>
                                            <input type="email" id="email" name="email" class="form-control"
                                                placeholder="you@example.com" required>
                                            <label for="email" class="for-icon"><i
                                                    class="far fa-envelope"></i></label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="phone_number">Phone Number (optional)</label>
                                            <input type="text" id="phone_number" name="phone_number"
                                                class="form-control" placeholder="+92 300 1234567">
                                            <label for="phone_number" class="for-icon"><i
                                                    class="far fa-phone"></i></label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="subject">Subject</label>
                                            <input type="text" id="subject" name="subject" class="form-control"
                                                placeholder="e.g. Resume guidance" required>
                                            <label for="subject" class="for-icon"><i class="far fa-comment"></i></label>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="message">Message</label>
                                            <textarea name="message" id="message" class="form-control" rows="4"
                                                placeholder="Write your message here..." required></textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group mb-0">
                                            <button type="submit" class="theme-btn">
                                                Send Message <i class="far fa-angle-right"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-lines">
                <span></span><span></span>
                <span></span><span></span>
                <span></span><span></span>
                <span></span><span></span>
                <span></span><span></span>
            </div>
        </section>
        <!-- Contact Area end -->




    </div>
    <!--End pagewrapper-->
@endsection
