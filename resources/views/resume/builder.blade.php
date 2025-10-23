@extends('layouts.public_layout')

@section('content')
    <div class="page-wrapper">

        <!-- Builder Hero -->
        <section class="main-hero-area pt-120 pb-60 rel z-1">
            <div class="container text-center">
                <h2 class="wow fadeInUp delay-0-2s">
                    Resume Builder –
                    <span id="resume-region">
                        {{ $region->name ?? 'Select Region' }}
                    </span>
                </h2>
                <p class="lead wow fadeInUp delay-0-3s">
                    Fill the guided form below. Sections are arranged based on <b></b> standards.
                </p>
            </div>
        </section>

        <!-- Builder Form + Preview -->
        <section class="resume-builder py-100 rel z-1">
            <div class="container">
                <div class="row">

                    <!-- Left Form -->
                    <div class="col-lg-7">
                        <form id="resume-builder-form" class="resume-form">
                            @csrf

                            {{-- ================= HEADER / PERSONAL INFO ================= --}}
                            @if (in_array('header', $sections))
                                <div class="form-section">
                                    <h5 class="section-title">Personal Information</h5>
                                    <div class="row g-3">

                                        {{-- Profile Photo --}}
                                        @if (!in_array($region->name, ['USA & Canada', 'Australia & NZ']))
                                            <div class="col-12 form-field">
                                                <label class="form-label d-flex justify-content-between align-items-center">
                                                    Profile Photo
                                                    <i class="fas fa-eye-slash toggle-visibility"
                                                        data-preview-id="preview-photo" style="cursor:pointer;"></i>
                                                </label>
                                                <input type="file" class="form-control" id="photo-upload"
                                                    accept="image/*">
                                                <small class="text-muted">Upload a square image (e.g. 120×120px)</small>
                                            </div>
                                        @endif

                                        {{-- Full Name --}}
                                        <div class="col-md-6 form-field">
                                            <label class="form-label d-flex justify-content-between align-items-center">
                                                Full Name
                                                <i class="fas fa-eye-slash toggle-visibility" data-preview-id="preview-name"
                                                    style="cursor:pointer;"></i>
                                            </label>
                                            <input type="text" class="form-control preview-input" data-preview="name"
                                                placeholder="Richard Sanchez" required>
                                        </div>

                                        {{-- Job Title --}}
                                        <div class="col-md-6 form-field">
                                            <label class="form-label d-flex justify-content-between align-items-center">
                                                Job Title
                                                <i class="fas fa-eye-slash toggle-visibility"
                                                    data-preview-id="preview-title" style="cursor:pointer;"></i>
                                            </label>
                                            <input type="text" class="form-control preview-input" data-preview="title"
                                                placeholder="Marketing Manager">
                                        </div>

                                        {{-- Email --}}
                                        <div class="col-md-6 form-field">
                                            <label class="form-label d-flex justify-content-between align-items-center">
                                                Email
                                                <i class="fas fa-eye-slash toggle-visibility"
                                                    data-preview-id="preview-email" style="cursor:pointer;"></i>
                                            </label>
                                            <input type="email" class="form-control preview-input" data-preview="email"
                                                placeholder="you@example.com" required>
                                        </div>

                                        {{-- Phone --}}
                                        <div class="col-md-6 form-field">
                                            <label class="form-label d-flex justify-content-between align-items-center">
                                                Phone
                                                <i class="fas fa-eye-slash toggle-visibility"
                                                    data-preview-id="preview-phone" style="cursor:pointer;"></i>
                                            </label>
                                            <input type="text" class="form-control preview-input" data-preview="phone"
                                                placeholder="+123 456 7890">
                                        </div>

                                        {{-- Address --}}
                                        <div class="col-12 form-field">
                                            <label class="form-label d-flex justify-content-between align-items-center">
                                                Address
                                                <i class="fas fa-eye-slash toggle-visibility"
                                                    data-preview-id="preview-address" style="cursor:pointer;"></i>
                                            </label>
                                            <input type="text" class="form-control preview-input" data-preview="address"
                                                placeholder="123 Anywhere St., Any City">
                                        </div>

                                    </div>
                                </div>
                            @endif


                            {{-- ================= OBJECTIVE ================= --}}
                            @if (in_array('objective', $sections))
                                <div class="form-section form-field" id="objective-section"
                                    data-preview-id="preview-objective">
                                    <h5 class="section-title d-flex justify-content-between align-items-center">
                                        Career Objective
                                        <i class="fas fa-eye-slash toggle-visibility" data-preview-id="preview-objective"
                                            style="cursor:pointer;"></i>
                                    </h5>

                                    <div class="objective-item mb-3">
                                        <label class="form-label">Write your Career Objective</label>
                                        <textarea class="form-control objective-input" rows="3" placeholder="Write your career objective"></textarea>
                                    </div>
                                </div>
                            @endif


                            {{-- ================= EDUCATION ================= --}}
                            @if (in_array('education', $sections))
                                <div class="form-section form-field" id="education-section">
                                    <h5 class="section-title d-flex justify-content-between align-items-center">
                                        Education
                                        <i class="fas fa-eye-slash toggle-visibility" data-preview-id="preview-education"
                                            style="cursor:pointer;"></i>
                                    </h5>

                                    <div class="edu-item mb-3">
                                        <label class="form-label">Degree & Institute</label>
                                        <input type="text" class="form-control edu-input"
                                            placeholder="e.g. B.Sc Computer Science – Univ of ABC">

                                        <label class="form-label mt-2">Year</label>
                                        <input type="text" class="form-control edu-input" placeholder="e.g. 2018 – 2022">

                                        <label class="form-label mt-2">Description</label>
                                        <textarea class="form-control edu-input" rows="3" placeholder="Mention achievements/courses..."></textarea>
                                    </div>

                                    <button type="button" class="btn btn-sm btn-outline-primary mt-2 add-more"
                                        data-section="education">
                                        + Add More
                                    </button>
                                </div>
                            @endif

                            {{-- ================= SUMMARY ================= --}}
                            @if (in_array('summary', $sections))
                                <div class="form-section form-field" id="summary-section"
                                    data-preview-id="preview-summary">
                                    <h5 class="section-title d-flex justify-content-between align-items-center">
                                        Professional Summary
                                        <i class="fas fa-eye-slash toggle-visibility" data-preview-id="preview-summary"
                                            style="cursor:pointer;"></i>
                                    </h5>

                                    <div class="summary-item mb-3">
                                        <label class="form-label">Write your Professional Summary</label>
                                        <textarea class="form-control summary-input" rows="4" placeholder="Write a short professional summary"></textarea>
                                    </div>
                                </div>
                            @endif



                            {{-- ================= WORK EXPERIENCE ================= --}}
                            @if (in_array('experience', $sections))
                                <div class="form-section form-field" id="experience-section"
                                    data-preview-id="preview-experience">
                                    <h5 class="section-title d-flex justify-content-between align-items-center">
                                        Work Experience
                                        <i class="fas fa-eye-slash toggle-visibility" data-preview-id="preview-experience"
                                            style="cursor:pointer;"></i>
                                    </h5>

                                    <div class="experience-item mb-3">
                                        <label class="form-label">Job Title & Company</label>
                                        <input type="text" class="form-control preview-input exp-input"
                                            data-preview="experience-title"
                                            placeholder="e.g. Senior Software Engineer – ABC Tech">

                                        <label class="form-label mt-2">Duration</label>
                                        <input type="text" class="form-control preview-input exp-input"
                                            data-preview="experience-duration" placeholder="e.g. 2020 – Present">

                                        <label class="form-label mt-2">Description</label>
                                        <textarea class="form-control preview-input exp-input" data-preview="experience-description" rows="3"
                                            placeholder="Describe your work here..."></textarea>
                                    </div>

                                    <button type="button" class="btn btn-sm btn-outline-primary mt-2 add-more"
                                        data-section="experience">
                                        + Add More
                                    </button>

                                </div>
                            @endif


                            {{-- ================= SKILLS ================= --}}
                            @if (in_array('skills', $sections))
                                <div class="form-section form-field" id="skills-section"
                                    data-preview-id="preview-skills">
                                    <h5 class="section-title d-flex justify-content-between align-items-center">
                                        Skills
                                        <i class="fas fa-eye-slash toggle-visibility" data-preview-id="preview-skills"
                                            style="cursor:pointer;"></i>
                                    </h5>

                                    <div class="skill-item mb-3">
                                        <label class="form-label">Enter Skills (comma separated)</label>
                                        <input type="text" class="form-control skill-input"
                                            placeholder="e.g. Project Management, Teamwork, Leadership">
                                    </div>
                                </div>
                            @endif



                            {{-- ================= PROJECTS ================= --}}
                            @if (in_array('projects', $sections))
                                <div class="form-section form-field" id="projects-section"
                                    data-preview-id="preview-projects">
                                    <h5 class="section-title d-flex justify-content-between align-items-center">
                                        Projects
                                        <i class="fas fa-eye-slash toggle-visibility" data-preview-id="preview-projects"
                                            style="cursor:pointer;"></i>
                                    </h5>

                                    <div class="project-item mb-3">
                                        <label class="form-label">Project Title</label>
                                        <input type="text" class="form-control project-input"
                                            placeholder="e.g. Inventory Management System">

                                        <label class="form-label mt-2">Details</label>
                                        <textarea class="form-control project-input" rows="3" placeholder="Describe your project..."></textarea>
                                    </div>

                                    <button type="button" class="btn btn-sm btn-outline-primary mt-2 add-more"
                                        data-section="projects">
                                        + Add More
                                    </button>
                                </div>
                            @endif



                            {{-- ================= CERTIFICATIONS ================= --}}
                            @if (in_array('certifications', $sections))
                                <div class="form-section form-field" id="certifications-section"
                                    data-preview-id="preview-certifications">
                                    <h5 class="section-title d-flex justify-content-between align-items-center">
                                        Certifications
                                        <i class="fas fa-eye-slash toggle-visibility"
                                            data-preview-id="preview-certifications" style="cursor:pointer;"></i>
                                    </h5>

                                    <div class="cert-item mb-3">
                                        <label class="form-label">Certificate Title</label>
                                        <input type="text" class="form-control cert-input"
                                            placeholder="e.g. AWS Solutions Architect">

                                        <label class="form-label mt-2">Year</label>
                                        <input type="text" class="form-control cert-input" placeholder="e.g. 2021">

                                        <label class="form-label mt-2">Issuer</label>
                                        <input type="text" class="form-control cert-input"
                                            placeholder="e.g. Amazon Web Services">
                                    </div>

                                    <button type="button" class="btn btn-sm btn-outline-primary mt-2 add-more"
                                        data-section="certifications">
                                        + Add More
                                    </button>
                                </div>
                            @endif



                            {{-- ================= AWARDS ================= --}}
                            @if (in_array('awards', $sections))
                                <div class="form-section form-field" id="awards-section"
                                    data-preview-id="preview-awards">
                                    <h5 class="section-title d-flex justify-content-between align-items-center">
                                        Awards
                                        <i class="fas fa-eye-slash toggle-visibility" data-preview-id="preview-awards"
                                            style="cursor:pointer;"></i>
                                    </h5>

                                    <div class="award-item mb-3">
                                        <label class="form-label">Title</label>
                                        <input type="text" class="form-control award-input"
                                            placeholder="e.g. Employee of the Year">

                                        <label class="form-label mt-2">Year</label>
                                        <input type="text" class="form-control award-input" placeholder="e.g. 2022">

                                        <label class="form-label mt-2">Description</label>
                                        <textarea class="form-control award-input" rows="2" placeholder="Details..."></textarea>
                                    </div>

                                    <button type="button" class="btn btn-sm btn-outline-primary mt-2 add-more"
                                        data-section="awards">
                                        + Add More
                                    </button>
                                </div>
                            @endif


                            {{-- ================= INTERNSHIPS ================= --}}
                            @if (in_array('internships', $sections))
                                <div class="form-section form-field" id="internships-section"
                                    data-preview-id="preview-internships">
                                    <h5 class="section-title d-flex justify-content-between align-items-center">
                                        Internships
                                        <i class="fas fa-eye-slash toggle-visibility"
                                            data-preview-id="preview-internships" style="cursor:pointer;"></i>
                                    </h5>

                                    <div class="internship-item mb-3">
                                        <label class="form-label">Company & Role</label>
                                        <input type="text" class="form-control internship-input"
                                            placeholder="e.g. ABC Ltd – Intern">

                                        <label class="form-label mt-2">Duration</label>
                                        <input type="text" class="form-control internship-input"
                                            placeholder="e.g. Summer 2023">

                                        <label class="form-label mt-2">Description</label>
                                        <textarea class="form-control internship-input" rows="3" placeholder="Work done / learning..."></textarea>
                                    </div>

                                    <button type="button" class="btn btn-sm btn-outline-primary mt-2 add-more"
                                        data-section="internships">
                                        + Add More
                                    </button>
                                </div>
                            @endif




                            {{-- ================= VOLUNTEER ================= --}}
                            @if (in_array('volunteer', $sections))
                                <div class="form-section form-field" id="volunteer-section"
                                    data-preview-id="preview-volunteer">
                                    <h5 class="section-title d-flex justify-content-between align-items-center">
                                        Volunteer Work
                                        <i class="fas fa-eye-slash toggle-visibility" data-preview-id="preview-volunteer"
                                            style="cursor:pointer;"></i>
                                    </h5>

                                    <div class="volunteer-item mb-3">
                                        <label class="form-label">Organization & Role</label>
                                        <input type="text" class="form-control volunteer-input"
                                            placeholder="e.g. Code for Europe – Mentor">

                                        <label class="form-label mt-2">Duration</label>
                                        <input type="text" class="form-control volunteer-input"
                                            placeholder="e.g. 2018 – Present">

                                        <label class="form-label mt-2">Description</label>
                                        <textarea class="form-control volunteer-input" rows="3" placeholder="Describe your volunteer work..."></textarea>
                                    </div>

                                    <button type="button" class="btn btn-sm btn-outline-primary mt-2 add-more"
                                        data-section="volunteer">
                                        + Add More
                                    </button>
                                </div>
                            @endif



                            {{-- ================= EXTRACURRICULAR ================= --}}
                            @if (in_array('extracurricular', $sections))
                                <div class="form-section form-field" data-preview-id="preview-extracurricular">
                                    <h5 class="section-title d-flex justify-content-between align-items-center">
                                        Extracurricular / Leadership
                                        <i class="fas fa-eye-slash toggle-visibility"
                                            data-preview-id="preview-extracurricular" style="cursor:pointer;"></i>
                                    </h5>
                                    <textarea class="form-control preview-input" data-preview="extracurricular" rows="3"
                                        placeholder="List leadership roles, extracurricular activities"></textarea>
                                </div>
                            @endif


                            {{-- ================= PUBLICATIONS ================= --}}
                            @if (in_array('publications', $sections))
                                <div class="form-section form-field" id="publications-section"
                                    data-preview-id="preview-publications">
                                    <h5 class="section-title d-flex justify-content-between align-items-center">
                                        Publications
                                        <i class="fas fa-eye-slash toggle-visibility"
                                            data-preview-id="preview-publications" style="cursor:pointer;"></i>
                                    </h5>

                                    <div class="publication-item mb-3">
                                        <label class="form-label">Publication Title</label>
                                        <input type="text" class="form-control publication-input"
                                            placeholder="e.g. AI in Healthcare">

                                        <label class="form-label mt-2">Year</label>
                                        <input type="text" class="form-control publication-input"
                                            placeholder="e.g. 2020">

                                        <label class="form-label mt-2">Details / Publisher</label>
                                        <textarea class="form-control publication-input" rows="3" placeholder="e.g. Published in Data Science Journal"></textarea>
                                    </div>

                                    <button type="button" class="btn btn-sm btn-outline-primary mt-2 add-more"
                                        data-section="publications">
                                        + Add More
                                    </button>
                                </div>
                            @endif



                            {{-- ================= AFFILIATIONS ================= --}}
                            @if (in_array('affiliations', $sections))
                                <div class="form-section form-field" id="affiliations-section"
                                    data-preview-id="preview-affiliations">
                                    <h5 class="section-title d-flex justify-content-between align-items-center">
                                        Affiliations
                                        <i class="fas fa-eye-slash toggle-visibility"
                                            data-preview-id="preview-affiliations" style="cursor:pointer;"></i>
                                    </h5>

                                    <div class="affiliation-item mb-3">
                                        <label class="form-label">Organization / Association</label>
                                        <input type="text" class="form-control affiliation-input"
                                            placeholder="e.g. IEEE – Member">

                                        <label class="form-label mt-2">Duration</label>
                                        <input type="text" class="form-control affiliation-input"
                                            placeholder="e.g. 2019 – Present">

                                        <label class="form-label mt-2">Role / Details</label>
                                        <textarea class="form-control affiliation-input" rows="3"
                                            placeholder="e.g. Active member, attended annual conferences"></textarea>
                                    </div>

                                    <button type="button" class="btn btn-sm btn-outline-primary mt-2 add-more"
                                        data-section="affiliations">
                                        + Add More
                                    </button>
                                </div>
                            @endif



                            {{-- ================= HOBBIES ================= --}}
                            @if (in_array('hobbies', $sections))
                                <div class="form-section form-field" id="hobbies-section"
                                    data-preview-id="preview-hobbies">
                                    <h5 class="section-title d-flex justify-content-between align-items-center">
                                        Hobbies & Interests
                                        <i class="fas fa-eye-slash toggle-visibility" data-preview-id="preview-hobbies"
                                            style="cursor:pointer;"></i>
                                    </h5>

                                    <div class="hobby-item mb-3">
                                        <label class="form-label">Enter Hobbies (comma separated)</label>
                                        <input type="text" class="form-control hobby-input"
                                            placeholder="e.g. Cricket, Reading, Traveling">
                                    </div>
                                </div>
                            @endif



                            {{-- ================= LANGUAGES ================= --}}
                            @if (in_array('languages', $sections))
                                <div class="form-section form-field" id="languages-section"
                                    data-preview-id="preview-languages">
                                    <h5 class="section-title d-flex justify-content-between align-items-center">
                                        Languages
                                        <i class="fas fa-eye-slash toggle-visibility" data-preview-id="preview-languages"
                                            style="cursor:pointer;"></i>
                                    </h5>

                                    <div class="language-item mb-3">
                                        <label class="form-label">Enter Languages (comma separated)</label>
                                        <input type="text" class="form-control language-input"
                                            placeholder="e.g. English (Fluent), German (Intermediate), French (Basic)">
                                    </div>
                                </div>
                            @endif


                            {{-- ====  Extracurricular / Leadership Activities ========= --}}
                            @if (in_array('extracurricular', $sections))
                                <div class="form-section form-field" id="extracurricular-section"
                                    data-preview-id="preview-extracurricular">
                                    <h5 class="section-title d-flex justify-content-between align-items-center">
                                        Extracurricular / Leadership Activities
                                        <i class="fas fa-eye-slash toggle-visibility"
                                            data-preview-id="preview-extracurricular" style="cursor:pointer;"></i>
                                    </h5>

                                    <div class="extracurricular-item mb-3">
                                        <label class="form-label">Write your Extracurricular / Leadership
                                            Activities</label>
                                        <textarea class="form-control extracurricular-input" rows="3"
                                            placeholder="List leadership roles, extracurricular activities"></textarea>
                                    </div>
                                </div>
                            @endif


                            {{-- ================= PERSONAL DETAILS ================= --}}
                            @if (in_array('personal', $sections))
                                <div class="form-section form-field" data-preview-id="preview-personal">
                                    <h5 class="section-title d-flex justify-content-between align-items-center">
                                        Personal Details
                                        <i class="fas fa-eye-slash toggle-visibility" data-preview-id="preview-personal"
                                            style="cursor:pointer;"></i>
                                    </h5>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Date of Birth</label>
                                            <input type="text" class="form-control preview-input" data-preview="dob"
                                                placeholder="DD/MM/YYYY">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Gender</label>
                                            <input type="text" class="form-control preview-input"
                                                data-preview="gender" placeholder="Male/Female">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Nationality</label>
                                            <input type="text" class="form-control preview-input"
                                                data-preview="nationality" placeholder="Pakistani">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Marital Status</label>
                                            <input type="text" class="form-control preview-input"
                                                data-preview="marital" placeholder="Single/Married">
                                        </div>

                                    </div>
                                </div>
                            @endif

                            {{-- ================= ACHIEVEMENTS ================= --}}
                            @if (in_array('achievements', $sections))
                                <div class="form-section form-field" id="achievements-section"
                                    data-preview-id="preview-awards">
                                    <h5 class="section-title d-flex justify-content-between align-items-center">
                                        Achievements
                                        <i class="fas fa-eye-slash toggle-visibility" data-preview-id="preview-awards"
                                            style="cursor:pointer;"></i>
                                    </h5>

                                    <div class="achievement-item mb-3">
                                        <label class="form-label">Achievement</label>
                                        <input type="text" class="form-control achievement-input"
                                            placeholder="e.g. Awarded ‘Marketer of the Year’ in 2021">
                                    </div>

                                    <button type="button" class="btn btn-sm btn-secondary add-more"
                                        data-section="achievements">+ Add More</button>
                                </div>
                            @endif


                            {{-- ================= REFERENCES ================= --}}
                            @if (in_array('references', $sections))
                                <div class="form-section form-field" id="references-section"
                                    data-preview-id="preview-references">
                                    <h5 class="section-title d-flex justify-content-between align-items-center">
                                        References
                                        <i class="fas fa-eye-slash toggle-visibility" data-preview-id="preview-references"
                                            style="cursor:pointer;"></i>
                                    </h5>

                                    <div class="reference-item mb-3">
                                        <label class="form-label">Reference Description</label>
                                        <textarea class="form-control reference-input" rows="3"
                                            placeholder="e.g. Available upon request or Referee details here..."></textarea>
                                    </div>

                                    <button type="button" class="btn btn-sm btn-outline-primary mt-2 add-more"
                                        data-section="references">
                                        + Add More
                                    </button>
                                </div>
                            @endif





                            <div class="text-center mt-4">
                                <button type="button" class="theme-btn">
                                    Preview Resume <i class="far fa-angle-right"></i>
                                </button>
                            </div>
                        </form>
                    </div>


                    {{-- Resume Print Pages Script --}}
                    <script>
                        function paginateResume(originalSelector, containerSelector, maxHeight = 1120) {
                            const original = document.querySelector(originalSelector);
                            const container = document.querySelector(containerSelector);
                            if (!original || !container) return;

                            container.innerHTML = ""; // purane pages clear

                            let currentPage = createPage();
                            container.appendChild(currentPage);

                            [...original.children[0].children].forEach(section => {
                                // section clone
                                let clone = section.cloneNode(true);
                                currentPage.appendChild(clone);

                                // Agar height exceed ho gaya to new page banao
                                if (currentPage.scrollHeight > maxHeight) {
                                    currentPage.removeChild(clone); // last hatao
                                    currentPage = createPage();
                                    currentPage.appendChild(clone);
                                    container.appendChild(currentPage);
                                }
                            });

                            // ✅ Fix: agar last page chhota hai, usko bhi full height do
                            Array.from(container.children).forEach(page => {
                                page.style.minHeight = maxHeight + "px";
                            });

                            // Helper fn
                            function createPage() {
                                const page = document.createElement("div");
                                page.classList.add("resume-page");
                                page.style.pageBreakAfter = "always";
                                page.style.boxSizing = "border-box";
                                page.style.background = "#fff";
                                page.style.marginBottom = "20px";
                                page.style.padding = "20px";
                                page.style.overflow = "hidden";
                                page.style.minHeight = maxHeight + "px"; // 🔥 fix applied
                                return page;
                            }
                        }

                        // Run on load
                        paginateResume("#resume-original", "#resume-pages");

                        // Rerun when user edits inputs
                        document.addEventListener("input", () => {
                            paginateResume("#resume-original", "#resume-pages");
                        });
                    </script>

                    {{-- CSS for Resume Printing --}}
                    <style>
                        /* Print ke liye har page A4 size fix */
                        .resume-page {
                            width: 100%;
                            min-height: 1120px;
                            /* A4 approx */
                        }

                        @media print {
                            .resume-page {
                                page-break-after: always;
                                height: 1120px !important;
                                /* force A4 height */
                            }
                        }
                    </style>


                    {{-- Adjust Text Color Script --}}
                    <script>
                        function adjustTextColors() {
                            const sections = document.querySelectorAll('#resume-preview *');

                            sections.forEach(el => {
                                const bgColor = window.getComputedStyle(el).backgroundColor;

                                if (bgColor && bgColor !== 'rgba(0, 0, 0, 0)') {
                                    // calculate brightness
                                    const rgb = bgColor.match(/\d+/g).map(Number);
                                    const brightness = (rgb[0] * 299 + rgb[1] * 587 + rgb[2] * 114) / 1000;

                                    if (brightness < 128) {
                                        el.style.color = '#fff'; // dark background → white text
                                    } else {
                                        el.style.color = '#000'; // light background → black text
                                    }
                                }
                            });
                        }

                        // Run once at load + on input
                        document.addEventListener("DOMContentLoaded", adjustTextColors);
                        document.addEventListener("input", adjustTextColors);
                    </script>



                    <script>
                        document.querySelectorAll(".preview-input").forEach(input => {
                            input.addEventListener("input", function() {
                                const previewId = "preview-" + this.dataset.preview;
                                const previewEl = document.getElementById(previewId);

                                if (previewEl) {
                                    // sirf text replace hoga, tag (h1, h4 etc.) preserve rahega
                                    previewEl.textContent = this.value || previewEl.dataset.default || "";
                                }
                            });
                        });
                    </script>

                    {{-- ==== SCRIPT HANDLING ALL DETAILS OF LEFT FORM & HTML CODE SEEDER ==== --}}
                    <script>
                        document.addEventListener("DOMContentLoaded", function() {

                            // ---------- File Upload (Profile Photo) ----------
                            const photoInput = document.getElementById("photo-upload");
                            const previewWrapper = document.getElementById("preview-photo");

                            if (photoInput && previewWrapper) {
                                const previewImg = previewWrapper.querySelector("img");

                                photoInput.addEventListener("change", function() {
                                    const file = this.files[0];
                                    if (file) {
                                        const reader = new FileReader();
                                        reader.onload = function(e) {
                                            previewImg.src = e.target.result;
                                        };
                                        reader.readAsDataURL(file);
                                    }
                                });
                            }


                            function attachPreview(sectionSelector, itemSelector, previewId, templateFn, addTemplate) {
                                const section = document.querySelector(sectionSelector);
                                const previewSection = document.getElementById(previewId);
                                if (!section || !previewSection) return;

                                // Strict: only use .preview-content
                                let contentWrapper = previewSection.querySelector(".preview-content");
                                if (!contentWrapper) {
                                    // Agar missing hai to ek bana do (heading ke baad append karo)
                                    contentWrapper = document.createElement("div");
                                    contentWrapper.classList.add("preview-content");
                                    previewSection.appendChild(contentWrapper);
                                }

                                function updatePreview() {
                                    contentWrapper.innerHTML = "";
                                    let hasContent = false;

                                    const items = itemSelector ? section.querySelectorAll(itemSelector) : [section];
                                    items.forEach(item => {
                                        const html = templateFn(item);
                                        if (html && html.trim() !== "") {
                                            contentWrapper.innerHTML += html;
                                            hasContent = true;
                                        }
                                    });

                                    if (!hasContent) {
                                        const label = previewId.replace("preview-", "").replace("-", " ");
                                        contentWrapper.innerHTML =
                                            `<p style="font-size:13px;color:#777;">Add your ${label} here...</p>`;
                                    }
                                }

                                section.addEventListener("input", updatePreview);

                                section.querySelectorAll(".add-more").forEach(btn => {
                                    btn.addEventListener("click", function() {
                                        let newItem = document.createElement("div");
                                        newItem.classList.add("mb-3");
                                        newItem.innerHTML = addTemplate(this.dataset.section);
                                        this.parentNode.insertBefore(newItem, this);
                                        updatePreview();
                                    });
                                });

                                updatePreview();
                            }




                            // Education
                            attachPreview("#education-section", ".edu-item", "preview-education", (item) => {
                                const inputs = item.querySelectorAll(".edu-input");
                                return `
                                    <div style="margin-bottom:10px;">
                                        <p style="margin:0;font-size:13px;font-weight:bold;">${inputs[0]?.value || ""}</p>
                                        <span style="font-size:12px;">${inputs[1]?.value || ""}</span>
                                        <p style="font-size:13px;margin:4px 0;">${inputs[2]?.value || ""}</p>
                                    </div>`;
                            }, () => `
                                    <div class="edu-item mb-3">
                                        <label>Degree & Institute</label>
                                        <input type="text" class="form-control edu-input" placeholder="B.Sc Computer Science – Univ of ABC">
                                        <label class="mt-2">Year</label>
                                        <input type="text" class="form-control edu-input" placeholder="2018 – 2022">
                                        <label class="mt-2">Description</label>
                                        <textarea class="form-control edu-input" rows="3" placeholder="Achievements/courses..."></textarea>
                                    </div>`);


                            // Experience
                            attachPreview("#experience-section", ".experience-item", "preview-experience", (item) => {
                                const inputs = item.querySelectorAll(".exp-input");
                                return `
                            <div style="margin-bottom:10px;">
                                <h4 style="font-size:13px;margin:0;font-weight:bold;color:#000;">${inputs[0]?.value || ""}</h4>
                                <span style="font-size:12px;color:#000;">${inputs[1]?.value || ""}</span>
                                <p style="font-size:13px;margin:4px 0;color:#000;">${inputs[2]?.value || ""}</p>
                            </div>`;
                            }, () => `
                            <div class="experience-item mb-3">
                                <label>Job Title & Company</label>
                                <input type="text" class="form-control exp-input" placeholder="Senior Software Engineer – ABC Tech">
                                <label class="mt-2">Duration</label>
                                <input type="text" class="form-control exp-input" placeholder="2020 – Present">
                                <label class="mt-2">Description</label>
                                <textarea class="form-control exp-input" rows="3" placeholder="Describe your work..."></textarea>
                            </div>`);


                            // Projects
                            attachPreview("#projects-section", ".project-item", "preview-projects", (item) => {
                                const inputs = item.querySelectorAll(".project-input");
                                return `
                                    <div style="margin-bottom:10px;">
                                        <p style="font-size:13px;margin:0;font-weight:bold;">
                                            ${inputs[0]?.value || ""}
                                        </p>
                                        <p style="font-size:13px;margin:4px 0;">
                                            ${inputs[1]?.value || ""}
                                        </p>
                                    </div>`;
                            }, () => `
                                <div class="project-item mb-3">
                                    <label class="form-label">Project Title</label>
                                    <input type="text" class="form-control project-input"
                                        placeholder="e.g. Inventory Management System">
                                    <label class="form-label mt-2">Details</label>
                                    <textarea class="form-control project-input" rows="3"
                                            placeholder="Describe your project..."></textarea>
                                </div>`);


                            // Certifications
                            attachPreview("#certifications-section", ".cert-item", "preview-certifications", (item) => {
                                const inputs = item.querySelectorAll(".cert-input");
                                return `
                                <div style="margin-bottom:10px;">
                                    <p style="font-size:13px;margin:0;font-weight:bold;">
                                        ${inputs[0]?.value || ""}
                                    </p>
                                    <span style="font-size:12px;">${inputs[1]?.value || ""}</span>
                                    <p style="font-size:13px;margin:4px 0;">
                                        ${inputs[2]?.value || ""}
                                    </p>
                                </div>`;
                            }, () => `
                            <div class="cert-item mb-3">
                                <label class="form-label">Certificate Title</label>
                                <input type="text" class="form-control cert-input" placeholder="">
                                <label class="form-label mt-2">Year</label>
                                <input type="text" class="form-control cert-input" placeholder="e.g. 2021">
                                <label class="form-label mt-2">Issuer</label>
                                <input type="text" class="form-control cert-input" placeholder="e.g. Amazon Web Services">
                            </div>`);


                            // Awards
                            attachPreview("#awards-section", ".award-item", "preview-awards", (item) => {
                                const inputs = item.querySelectorAll(".award-input");
                                return `
                                    <div style="margin-bottom:10px;">
                                        <p style="font-size:13px;margin:0;font-weight:bold;">
                                            ${inputs[0]?.value || ""}
                                        </p>
                                        <span style="font-size:12px;">${inputs[1]?.value || ""}</span>
                                        <p style="font-size:13px;margin:4px 0;">
                                            ${inputs[2]?.value || ""}
                                        </p>
                                    </div>`;
                            }, () => `
                                <div class="award-item mb-3">
                                    <label class="form-label">Title</label>
                                    <input type="text" class="form-control award-input" placeholder="">
                                    <label class="form-label mt-2">Year</label>
                                    <input type="text" class="form-control award-input" placeholder="e.g. 2022">
                                    <label class="form-label mt-2">Description</label>
                                    <textarea class="form-control award-input" rows="2" placeholder="Details..."></textarea>
                                </div>`);


                            // Internships
                            attachPreview("#internships-section", ".internship-item", "preview-internships", (item) => {
                                const inputs = item.querySelectorAll(".internship-input");
                                return `
                                    <div style="margin-bottom:10px;">
                                        <p style="font-size:13px;margin:0;font-weight:bold;">
                                            ${inputs[0]?.value || ""}
                                        </p>
                                        <span style="font-size:12px;">${inputs[1]?.value || ""}</span>
                                        <p style="font-size:13px;margin:4px 0;">
                                            ${inputs[2]?.value || ""}
                                        </p>
                                    </div>`;
                            }, () => `
                                <div class="internship-item mb-3">
                                    <label class="form-label">Company & Role</label>
                                    <input type="text" class="form-control internship-input" placeholder="e.g. ABC Ltd – Intern">
                                    <label class="form-label mt-2">Duration</label>
                                    <input type="text" class="form-control internship-input" placeholder="e.g. Summer 2023">
                                    <label class="form-label mt-2">Description</label>
                                    <textarea class="form-control internship-input" rows="3" placeholder="Work done / learning..."></textarea>
                                </div>`);



                            // Volunteer Work
                            attachPreview("#volunteer-section", ".volunteer-item", "preview-volunteer", (item) => {
                                const inputs = item.querySelectorAll(".volunteer-input");
                                return `
                                    <div style="margin-bottom:10px;">
                                        <p style="font-size:13px;margin:0;font-weight:bold;">
                                            ${inputs[0]?.value || ""}
                                        </p>
                                        <span style="font-size:12px;">${inputs[1]?.value || ""}</span>
                                        <p style="font-size:13px;margin:4px 0;">
                                            ${inputs[2]?.value || ""}
                                        </p>
                                    </div>`;
                            }, () => `
                                <div class="volunteer-item mb-3">
                                    <label class="form-label">Organization & Role</label>
                                    <input type="text" class="form-control volunteer-input" placeholder="e.g. Code for Europe – Mentor">
                                    <label class="form-label mt-2">Duration</label>
                                    <input type="text" class="form-control volunteer-input" placeholder="e.g. 2018 – Present">
                                    <label class="form-label mt-2">Description</label>
                                    <textarea class="form-control volunteer-input" rows="3" placeholder="Describe your volunteer work..."></textarea>
                                </div>`);


                            // Publications
                            attachPreview("#publications-section", ".publication-item", "preview-publications", (item) => {
                                const inputs = item.querySelectorAll(".publication-input");
                                return `
                                <div style="margin-bottom:10px;">
                                    <p style="font-size:13px;margin:0;font-weight:bold;">
                                        ${inputs[0]?.value || ""}
                                    </p>
                                    <span style="font-size:12px;">${inputs[1]?.value || ""}</span>
                                    <p style="font-size:13px;margin:4px 0;">
                                        ${inputs[2]?.value || ""}
                                    </p>
                                </div>`;
                            }, () => `
                            <div class="publication-item mb-3">
                                <label class="form-label">Publication Title</label>
                                <input type="text" class="form-control publication-input" placeholder="e.g. AI in Healthcare">
                                <label class="form-label mt-2">Year</label>
                                <input type="text" class="form-control publication-input" placeholder="e.g. 2020">
                                <label class="form-label mt-2">Details / Publisher</label>
                                <textarea class="form-control publication-input" rows="3" placeholder="e.g. Published in Data Science Journal"></textarea>
                            </div>`);



                            // Affiliations
                            attachPreview("#affiliations-section", ".affiliation-item", "preview-affiliations", (item) => {
                                const inputs = item.querySelectorAll(".affiliation-input");
                                return `
                                <div style="margin-bottom:10px;">
                                    <p style="font-size:13px;margin:0;font-weight:bold;">
                                        ${inputs[0]?.value || ""}
                                    </p>
                                    <span style="font-size:12px;">${inputs[1]?.value || ""}</span>
                                    <p style="font-size:13px;margin:4px 0;">
                                        ${inputs[2]?.value || ""}
                                    </p>
                                </div>`;
                            }, () => `
                            <div class="affiliation-item mb-3">
                                <label class="form-label">Organization / Association</label>
                                <input type="text" class="form-control affiliation-input" placeholder="e.g. IEEE – Member">
                                <label class="form-label mt-2">Duration</label>
                                <input type="text" class="form-control affiliation-input" placeholder="e.g. 2019 – Present">
                                <label class="form-label mt-2">Role / Details</label>
                                <textarea class="form-control affiliation-input" rows="3" placeholder="e.g. Active member, attended annual conferences"></textarea>
                            </div>`);


                            // Attach Achievements to Preview
                            attachPreview(
                                "#achievements-section", // Section container
                                ".achievement-item", // Item selector
                                "preview-awards", // Preview ID
                                (item) => { // Template for each item
                                    const input = item.querySelector(".achievement-input");
                                    if (!input || !input.value.trim()) return "";
                                    return `<li>${input.value}</li>`;
                                },
                                () => `                          // Template for new item
                                <div class="achievement-item mb-3">
                                    <label class="form-label">Achievement</label>
                                    <input type="text" class="form-control achievement-input"
                                        placeholder="e.g. Successfully led a project saving 20% budget">
                                </div>`
                            );


                            // References
                            attachPreview("#references-section", ".reference-item", "preview-references", (item) => {
                                const input = item.querySelector(".reference-input");
                                return `
                                    <div style="margin-bottom:10px;">
                                        <p style="font-size:13px;margin:0;">
                                            ${input?.value || ""}
                                        </p>
                                    </div>`;
                            }, () => `
                                <div class="reference-item mb-3">
                                    <label class="form-label">Reference Description</label>
                                    <textarea class="form-control reference-input" rows="3"
                                        placeholder="e.g. Available upon request or Referee details here..."></textarea>
                                </div>`);


                            // Skills
                            attachPreview("#skills-section", ".skill-item", "preview-skills", (item) => {
                                const input = item.querySelector(".skill-input");
                                if (!input || !input.value.trim()) return "";
                                const skills = input.value.split(",").map(s => s.trim()).filter(Boolean);
                                return `
                                    <ul style="font-size:13px;margin:0;padding-left:18px;">
                                        ${skills.map(skill => `<li>${skill}</li>`).join("")}
                                    </ul>`;
                            }, () => `
                                <div class="skill-item mb-3">
                                    <label class="form-label">Enter Skills (comma separated)</label>
                                    <input type="text" class="form-control skill-input" placeholder="e.g. Project Management, Teamwork, Leadership">
                                </div>`);


                            // Languages
                            attachPreview("#languages-section", ".language-item", "preview-languages", (item) => {
                                const input = item.querySelector(".language-input");
                                if (!input || !input.value.trim()) return "";
                                const langs = input.value.split(",").map(l => l.trim()).filter(Boolean);
                                return `
                                    <ul style="font-size:13px;margin:0;padding-left:18px;">
                                        ${langs.map(lang => `<li>${lang}</li>`).join("")}
                                    </ul>`;
                            }, () => `
                                <div class="language-item mb-3">
                                    <label class="form-label">Enter Languages (comma separated)</label>
                                    <input type="text" class="form-control language-input" placeholder="e.g. English (Fluent), German (Intermediate), French (Basic)">
                                </div>`);


                            // Personal Info
                            // DOB
                            attachPreview("input[data-preview='dob']", null, "preview-dob", (item) => {
                                return `DOB: ${item.value}`;
                            }, () => ``);

                            // Gender
                            attachPreview("input[data-preview='gender']", null, "preview-gender", (item) => {
                                return `Gender: ${item.value}`;
                            }, () => ``);

                            // Nationality
                            attachPreview("input[data-preview='nationality']", null, "preview-nationality", (item) => {
                                return `Nationality: ${item.value}`;
                            }, () => ``);

                            // Marital Status
                            attachPreview("input[data-preview='marital']", null, "preview-marital", (item) => {
                                return `Marital Status: ${item.value}`;
                            }, () => ``);


                            // Hobbies
                            attachPreview("#hobbies-section", ".hobby-item", "preview-hobbies", (item) => {
                                const input = item.querySelector(".hobby-input");
                                if (!input || !input.value.trim()) return "";
                                const hobbies = input.value.split(",").map(h => h.trim()).filter(Boolean);
                                return `
                                    <ul style="font-size:13px;margin:0;padding-left:18px;">
                                        ${hobbies.map(hobby => `<li>${hobby}</li>`).join("")}
                                    </ul>`;
                            }, () => `
                                <div class="hobby-item mb-3">
                                    <label class="form-label">Enter Hobbies (comma separated)</label>
                                    <input type="text" class="form-control hobby-input" placeholder="e.g. Cricket, Reading, Traveling">
                                </div>`);


                            // Professional Summary
                            attachPreview("#summary-section", ".summary-item", "preview-summary", (item) => {
                                const input = item.querySelector(".summary-input");
                                if (!input || !input.value.trim()) return "";
                                return `
                                    <p style="font-size:13px;margin:4px 0;">
                                        ${input.value}
                                    </p>`;
                            }, () => `
                                <div class="summary-item mb-3">
                                    <label class="form-label">Write your Professional Summary</label>
                                    <textarea class="form-control summary-input" rows="4" placeholder="Write a short professional summary"></textarea>
                                </div>`);



                            // Career Objective
                            attachPreview("#objective-section", ".objective-item", "preview-objective", (item) => {
                                const input = item.querySelector(".objective-input");
                                if (!input || !input.value.trim()) return "";
                                return `
                                <p style="font-size:13px;margin:4px 0;">
                                    ${input.value}
                                </p>`;
                            }, () => `
                            <div class="objective-item mb-3">
                                <label class="form-label">Write your Career Objective</label>
                                <textarea class="form-control objective-input" rows="3"
                                        placeholder="Write your career objective"></textarea>
                            </div>`);


                            // Extracurricular / Leadership Activities
                            attachPreview("#extracurricular-section", ".extracurricular-item", "preview-extracurricular", (
                                item) => {
                                const input = item.querySelector(".extracurricular-input");
                                if (!input || !input.value.trim()) return "";
                                return `
                                    <p style="font-size:13px;margin:4px 0;">
                                        ${input.value}
                                    </p>`;
                            }, () => `
                                <div class="extracurricular-item mb-3">
                                    <label class="form-label">Write your Extracurricular / Leadership Activities</label>
                                    <textarea class="form-control extracurricular-input" rows="3"
                                            placeholder="List leadership roles, extracurricular activities"></textarea>
                                </div>`);

                        });
                    </script>


                    {{-- Hide Icon Script --}}
                    <script>
                        document.addEventListener("DOMContentLoaded", function() {
                            // ✅ For header fields: preserve h1, h4
                            document.querySelectorAll(".preview-input").forEach(input => {
                                input.addEventListener("input", function() {
                                    const previewId = "preview-" + this.dataset.preview;
                                    const previewEl = document.getElementById(previewId);
                                    if (previewEl) {
                                        previewEl.textContent = this.value || previewEl.dataset.default || "";
                                    }
                                });
                            });

                            // ✅ For sections like email, phone, address (non-header)
                            function updatePreview(section) {
                                const previewSection = document.getElementById("preview-" + section);
                                if (previewSection) {
                                    const inputs = document.querySelectorAll('[data-preview="' + section + '"]');
                                    let combined = "";
                                    inputs.forEach(el => {
                                        if (el.value.trim() !== "") {
                                            combined += `<p style="font-size:13px;margin:4px 0;">${el.value}</p>`;
                                        }
                                    });
                                    if (combined) {
                                        previewSection.innerHTML = combined;
                                    }
                                }
                            }

                            document.querySelectorAll(".preview-input").forEach(input => {
                                input.addEventListener("input", function() {
                                    // non-header fields ke liye hi call karo
                                    if (!["name", "title"].includes(this.dataset.preview)) {
                                        updatePreview(this.dataset.preview);
                                    }
                                });
                            });

                            // Toggle visibility (same as before)
                            document.querySelectorAll(".toggle-visibility").forEach(icon => {
                                icon.addEventListener("click", function() {
                                    const previewId = this.dataset.previewId;
                                    const previewEl = document.getElementById(previewId);
                                    if (previewEl && previewEl.style.display !== "none") {
                                        previewEl.style.display = "none";
                                        this.classList.remove("fa-eye-slash");
                                        this.classList.add("fa-eye");
                                    } else if (previewEl) {
                                        previewEl.style.display = "block";
                                        this.classList.remove("fa-eye");
                                        this.classList.add("fa-eye-slash");
                                    }
                                });
                            });
                        });
                    </script>


                    {{-- Photo Upload Script --}}
                    <script>
                        document.getElementById('photo-upload').addEventListener('change', function(event) {
                            const file = event.target.files[0];
                            if (file) {
                                const reader = new FileReader();
                                reader.onload = function(e) {
                                    document.getElementById('preview-photo').src = e.target.result;
                                };
                                reader.readAsDataURL(file);
                            }
                        });
                    </script>


                    <!-- Right Preview -->
                    <div class="col-lg-5 mt-4 mt-lg-0">
                        <div id="resume-preview" class="resume-template shadow-lg rounded overflow-hidden">

                            {{-- Inject CSS from DB --}}
                            @if ($template->css)
                                <style>
                                    {!! $template->css !!}
                                </style>
                            @endif

                            {{-- Inject HTML from DB --}}
                            @if ($template->html)
                                {!! $template->html !!}
                            @else
                                <div class="p-3">
                                    <p>No preview available for this template.</p>
                                </div>
                            @endif
                        </div>

                        <div class="text-center mt-4">
                            <button type="button" class="theme-btn" onclick="printResume()">
                                Print Resume <i class="far fa-angle-right"></i>
                            </button>
                        </div>
                    </div>


                    {{-- ✅ Final Print Script --}}
                    <script>
                        function printResume() {
                            var resumeDiv = document.getElementById('resume-preview');
                            var printWindow = window.open('', '_blank', 'width=900,height=800');

                            // Copy global styles (links + <style>)
                            printWindow.document.write('<html><head>');
                            document.querySelectorAll('link[rel="stylesheet"], style').forEach(node => {
                                printWindow.document.write(node.outerHTML);
                            });
                            printWindow.document.write('</head><body>');

                            // ✅ Copy full resume (with inline template CSS)
                            printWindow.document.write(resumeDiv.outerHTML);

                            printWindow.document.write('</body></html>');
                            printWindow.document.close();

                            // Print after load
                            printWindow.onload = function() {
                                printWindow.focus();
                                printWindow.print();
                                printWindow.close();
                            };
                        }
                    </script>

                    {{-- ✅ Print CSS - force background & colors --}}
                    <style>
                        @media print {
                            body {
                                -webkit-print-color-adjust: exact !important;
                                print-color-adjust: exact !important;
                                color-adjust: exact !important;
                            }

                            #resume-preview,
                            #resume-preview * {
                                -webkit-print-color-adjust: exact !important;
                                print-color-adjust: exact !important;
                                color-adjust: exact !important;
                            }
                        }
                    </style>


                    {{-- Photo Upload Script --}}
                    <script>
                        document.getElementById('photo-upload')?.addEventListener('change', function(event) {
                            const file = event.target.files[0];
                            if (file) {
                                const reader = new FileReader();
                                reader.onload = function(e) {
                                    document.getElementById('preview-photo').src = e.target.result;
                                };
                                reader.readAsDataURL(file);
                            }
                        });
                    </script>



                </div>
            </div>
        </section>

    </div>

    {{-- CSS for Left Form --}}
    <style>
        .resume-form .form-section {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.06);
            margin-bottom: 20px;
        }

        .resume-form .section-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #1c2d3c;
            border-left: 4px solid #5ba69c;
            padding-left: 10px;
        }

        .resume-form .form-label {
            font-weight: 500;
            font-size: 13px;
            color: #333;
        }

        .resume-form .form-control {
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 14px;
            background: #fff;
            color: #000;
            /* 🔥 Text hamesha black dikhai dega */
        }


        .resume-form .form-control:focus {
            border-color: #5ba69c;
            box-shadow: 0 0 0 2px rgba(91, 166, 156, 0.2);
        }
    </style>

@endsection
