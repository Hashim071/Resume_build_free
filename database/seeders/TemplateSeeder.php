<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Region;
use App\Models\Template;

class TemplateSeeder extends Seeder
{
    public function run(): void
    {
        // ========== USA & Canada ==========
        $usa = Region::where('name', 'USA & Canada')->first();
        if ($usa) {
            // First Template
            Template::create([
                'region_id' => $usa->id,
                'image' => 'admin/assets/images/regions/us-cv1.png',
                'html'      => '<div class="resume-wrapper" style="max-width:950px;margin:auto;border:1px solid #ddd;font-family:Arial, sans-serif;background:#fff;color:#000;">

    <!-- Header -->
    <header style="padding:20px;border-bottom:2px solid #444;text-align:center;">
        <h1 id="preview-name" style="margin:0;font-size:24px;font-weight:bold;color:#222;">JOHN DOE</h1>
        <h4 id="preview-title" style="margin:5px 0;font-size:14px;font-weight:normal;color:#666;">Software Engineer</h4>
        <p id="preview-contact" style="margin:8px 0 0;font-size:13px;color:#444;">
            <span id="preview-email">john.doe@example.com</span>
            <span id="preview-phone">+1 (123) 456-7890</span>
            <span id="preview-address">New York, USA</span>
        </p>
    </header>

    <main style="padding:20px;">

        <!-- Summary / Objective -->
        <section id="preview-summary" style="margin-bottom:18px;">
            <h3 style="font-size:14px;margin:0 0 6px;color:#222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                Professional Summary
            </h3>
            <div class="preview-content" style="font-size:13px;color:#333;">
                <!-- JS Injected -->
            </div>
        </section>

        <!-- Work Experience -->
        <section id="preview-experience" style="margin-bottom:18px;">
            <h3 style="font-size:14px;margin:0 0 6px;color:#222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                Work Experience
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Education -->
        <section id="preview-education" style="margin-bottom:18px;">
            <h3 style="font-size:14px;margin:0 0 6px;color:#222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                Education
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Skills -->
        <section id="preview-skills" style="margin-bottom:18px;">
            <h3 style="font-size:14px;margin:0 0 6px;color:#222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                Skills
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Projects -->
        <section id="preview-projects" style="margin-bottom:18px;">
            <h3 style="font-size:14px;margin:0 0 6px;color:#222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                Projects
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Certifications -->
        <section id="preview-certifications" style="margin-bottom:18px;">
            <h3 style="font-size:14px;margin:0 0 6px;color:#222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                Certifications & Licenses
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Awards -->
        <section id="preview-awards" style="margin-bottom:18px;">
            <h3 style="font-size:14px;margin:0 0 6px;color:#222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                Awards & Achievements
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Volunteer -->
        <section id="preview-volunteer" style="margin-bottom:18px;">
            <h3 style="font-size:14px;margin:0 0 6px;color:#222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                Volunteer Experience
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Internships -->
        <section id="preview-internships" style="margin-bottom:18px;">
            <h3 style="font-size:14px;margin:0 0 6px;color:#222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                Internships
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Languages (Optional) -->
        <section id="preview-languages" style="margin-bottom:18px;">
            <h3 style="font-size:14px;margin:0 0 6px;color:#222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                Languages
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Affiliations (Optional) -->
        <section id="preview-affiliations" style="margin-bottom:18px;">
            <h3 style="font-size:14px;margin:0 0 6px;color:#222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                Professional Affiliations
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- References (Optional) -->
        <section id="preview-references" style="margin-bottom:18px;">
            <h3 style="font-size:14px;margin:0 0 6px;color:#222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                References
            </h3>
            <div class="preview-content" style="font-size:13px;color:#555;">
                Available upon request
            </div>
        </section>

    </main>
</div>
',
                'css'       => 'h1{font-size:22px;} h3{font-size:14px;}',
                'status'    => 'active',
            ]);

            // Second Template for USA & Canada
            Template::create([
                'region_id' => $usa->id,
                'image'     => 'admin/assets/images/regions/us-cv2.png',
                'html'      => '<div class="resume-wrapper" style="display:flex;max-width:1000px;margin:auto;border:1px solid #ccc;font-family:Arial, sans-serif;background:#fff;color:#000;">

    <!-- Sidebar (Left) -->
    <aside style="width:30%;background:#f7f7f7;padding:20px;border-right:1px solid #ddd;">

        <!-- Contact -->
        <section id="preview-contact" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 6px;color:#222;border-bottom:1px solid #aaa;text-transform:uppercase;">
                Contact
            </h3>
            <p id="preview-email" style="font-size:13px;margin:4px 0;color:#444;">john.doe@example.com</p>
            <p id="preview-phone" style="font-size:13px;margin:4px 0;color:#444;">+1 (123) 456-7890</p>
            <p id="preview-address" style="font-size:13px;margin:4px 0;color:#444;">San Francisco, CA</p>
        </section>

        <!-- Skills -->
        <section id="preview-skills" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 6px;color:#222;border-bottom:1px solid #aaa;text-transform:uppercase;">
                Skills
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Languages -->
        <section id="preview-languages" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 6px;color:#222;border-bottom:1px solid #aaa;text-transform:uppercase;">
                Languages
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Affiliations -->
        <section id="preview-affiliations" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 6px;color:#222;border-bottom:1px solid #aaa;text-transform:uppercase;">
                Professional Affiliations
            </h3>
            <div class="preview-content"></div>
        </section>

    </aside>

    <!-- Main Content -->
    <main style="width:70%;padding:25px;">

        <!-- Header -->
        <header id="preview-header" style="margin-bottom:20px;">
            <h1 id="preview-name" style="margin:0;font-size:22px;font-weight:bold;color:#111;">JOHN DOE</h1>
            <h4 id="preview-title" style="margin:4px 0 0;font-size:14px;font-weight:normal;color:#555;">Software Engineer</h4>
        </header>

        <!-- Summary -->
        <section id="preview-summary" style="margin-bottom:18px;">
            <h3 style="font-size:14px;margin:0 0 6px;color:#222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                Professional Summary
            </h3>
            <div class="preview-content" style="font-size:13px;color:#333;"></div>
        </section>

        <!-- Work Experience -->
        <section id="preview-experience" style="margin-bottom:18px;">
            <h3 style="font-size:14px;margin:0 0 6px;color:#222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                Work Experience
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Education -->
        <section id="preview-education" style="margin-bottom:18px;">
            <h3 style="font-size:14px;margin:0 0 6px;color:#222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                Education
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Projects -->
        <section id="preview-projects" style="margin-bottom:18px;">
            <h3 style="font-size:14px;margin:0 0 6px;color:#222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                Projects
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Certifications -->
        <section id="preview-certifications" style="margin-bottom:18px;">
            <h3 style="font-size:14px;margin:0 0 6px;color:#222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                Certifications & Licenses
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Awards -->
        <section id="preview-awards" style="margin-bottom:18px;">
            <h3 style="font-size:14px;margin:0 0 6px;color:#222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                Awards & Achievements
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Volunteer -->
        <section id="preview-volunteer" style="margin-bottom:18px;">
            <h3 style="font-size:14px;margin:0 0 6px;color:#222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                Volunteer Experience
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Internships -->
        <section id="preview-internships" style="margin-bottom:18px;">
            <h3 style="font-size:14px;margin:0 0 6px;color:#222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                Internships
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- References -->
        <section id="preview-references" style="margin-bottom:18px;">
            <h3 style="font-size:14px;margin:0 0 6px;color:#222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                References
            </h3>
            <div class="preview-content" style="font-size:13px;color:#555;">
                Available upon request
            </div>
        </section>

    </main>
</div>
',
                'css'       => 'h1{font-size:24px;} h3{font-size:16px;}',
                'status'    => 'active',
            ]);

            // Third Template for USA & Canada
            Template::create([
                'region_id' => $usa->id,
                'image'     => 'admin/assets/images/regions/us-cv3.png',
                'html'      => '<div class="resume-wrapper" style="max-width:1000px;margin:auto;border:1px solid #ddd;font-family:Arial, sans-serif;background:#fff;color:#000;">

    <!-- Top Header -->
            <header style="background:#b22222;color:#fff;padding:20px;">
        <h1 id="preview-name" data-default="JOHN DOE"
            style="margin:0;font-size:26px;font-weight:bold;">
            JOHN DOE
        </h1>
                <h4 id="preview-title" data-default="Software Engineer"
            style="margin:5px 0 0;font-size:18px;font-weight:normal;color:#f1c40f;">
            Software Engineer
        </h4>
        <p id="preview-contact" style="margin:8px 0 0;font-size:13px;color:#f1f1f1;">
            <span id="preview-email">john.doe@example.com</span>
            <span id="preview-phone">+1 (123) 456-7890</span>
            <span id="preview-address">San Francisco, CA</span>
        </p>
    </header>

    <!-- Body Content -->
    <div style="display:flex;">

        <!-- Left Column (Main Content) -->
        <main style="width:70%;padding:20px;">

            <!-- Summary -->
            <section id="preview-summary" style="margin-bottom:20px;">
                <h3 style="font-size:14px;margin:0 0 6px;color:#b22222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                    Professional Summary
                </h3>
                <div class="preview-content"></div>
            </section>

            <!-- Work Experience -->
            <section id="preview-experience" style="margin-bottom:20px;">
                <h3 style="font-size:14px;margin:0 0 6px;color:#b22222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                    Work Experience
                </h3>
                <div class="preview-content"></div>
            </section>

            <!-- Education -->
            <section id="preview-education" style="margin-bottom:20px;">
                <h3 style="font-size:14px;margin:0 0 6px;color:#b22222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                    Education
                </h3>
                <div class="preview-content"></div>
            </section>

            <!-- Projects -->
            <section id="preview-projects" style="margin-bottom:20px;">
                <h3 style="font-size:14px;margin:0 0 6px;color:#b22222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                    Projects
                </h3>
                <div class="preview-content"></div>
            </section>

            <!-- Certifications -->
            <section id="preview-certifications" style="margin-bottom:20px;">
                <h3 style="font-size:14px;margin:0 0 6px;color:#b22222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                    Certifications & Licenses
                </h3>
                <div class="preview-content"></div>
            </section>

            <!-- Awards -->
            <section id="preview-awards" style="margin-bottom:20px;">
                <h3 style="font-size:14px;margin:0 0 6px;color:#b22222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                    Awards & Achievements
                </h3>
                <div class="preview-content"></div>
            </section>

            <!-- Volunteer -->
            <section id="preview-volunteer" style="margin-bottom:20px;">
                <h3 style="font-size:14px;margin:0 0 6px;color:#b22222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                    Volunteer Experience
                </h3>
                <div class="preview-content"></div>
            </section>

            <!-- Internships -->
            <section id="preview-internships" style="margin-bottom:20px;">
                <h3 style="font-size:14px;margin:0 0 6px;color:#b22222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                    Internships
                </h3>
                <div class="preview-content"></div>
            </section>

            <!-- References -->
            <section id="preview-references" style="margin-bottom:20px;">
                <h3 style="font-size:14px;margin:0 0 6px;color:#b22222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                    References
                </h3>
                <div class="preview-content" style="font-size:13px;color:#555;">
                    Available upon request
                </div>
            </section>
        </main>

        <!-- Right Column (Sidebar) -->
        <aside style="width:30%;background:#fafafa;padding:20px;border-left:1px solid #ddd;">

            <!-- Skills -->
            <section id="preview-skills" style="margin-bottom:20px;">
                <h3 style="font-size:14px;margin:0 0 6px;color:#b22222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                    Skills
                </h3>
                <div class="preview-content"></div>
            </section>

            <!-- Languages -->
            <section id="preview-languages" style="margin-bottom:20px;">
                <h3 style="font-size:14px;margin:0 0 6px;color:#b22222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                    Languages
                </h3>
                <div class="preview-content"></div>
            </section>

            <!-- Affiliations -->
            <section id="preview-affiliations" style="margin-bottom:20px;">
                <h3 style="font-size:14px;margin:0 0 6px;color:#b22222;border-bottom:1px solid #ccc;text-transform:uppercase;">
                    Professional Affiliations
                </h3>
                <div class="preview-content"></div>
            </section>
        </aside>
    </div>
</div>
',
                'css'       => '',
                'status'    => 'active',
            ]);

            // Fourth Template for USA & Canada
            Template::create([
                'region_id' => $usa->id,
                'image'     => 'admin/assets/images/regions/us-cv4.png',
                'html'      => '<div class="resume-wrapper" style="max-width:1000px;margin:auto;border:1px solid #ddd;font-family:Arial, sans-serif;background:#fff;color:#000;">

    <!-- Header -->
    <header style="display:flex;justify-content:space-between;background:#2c2c2c;color:#fff;padding:20px;">
        <div>
            <h1 id="preview-name" data-default="JOHN DOE"
                style="margin:0;font-size:28px;font-weight:bold;color:#fff;">
                JOHN DOE
            </h1>
            <h3 id="preview-title" data-default="Software Engineer"
                style="margin:5px 0 0;font-size:16px;font-weight:normal;color:#00a0b0;">
                Software Engineer
            </h3>
        </div>
        <div style="text-align:right;font-size:13px;line-height:1.6;">
            <p id="preview-email" style="margin:0;">you@example.com</p>
            <p id="preview-phone" style="margin:0;">+1 (123) 456-7890</p>
            <p id="preview-address" style="margin:0;">San Francisco, CA</p>
        </div>
    </header>

    <!-- Body -->
    <div style="display:flex;">
        <!-- Left Column -->
        <main style="width:65%;padding:20px;">

            <!-- Summary -->
            <section id="preview-summary" style="margin-bottom:20px;">
                <h3 style="background:#00a0b0;color:#fff;padding:5px 10px;font-size:14px;text-transform:uppercase;margin:0 0 10px;">
                    Professional Summary
                </h3>
                <div class="preview-content" style="font-size:13px;color:#333;"></div>
            </section>

            <!-- Work Experience -->
            <section id="preview-experience" style="margin-bottom:20px;">
                <h3 style="background:#00a0b0;color:#fff;padding:5px 10px;font-size:14px;text-transform:uppercase;margin:0 0 10px;">
                    Work Experience
                </h3>
                <div class="preview-content" style="font-size:13px;color:#333;"></div>
            </section>

            <!-- Projects -->
            <section id="preview-projects" style="margin-bottom:20px;">
                <h3 style="background:#00a0b0;color:#fff;padding:5px 10px;font-size:14px;text-transform:uppercase;margin:0 0 10px;">
                    Projects
                </h3>
                <div class="preview-content"></div>
            </section>

            <!-- Education -->
            <section id="preview-education" style="margin-bottom:20px;">
                <h3 style="background:#00a0b0;color:#fff;padding:5px 10px;font-size:14px;text-transform:uppercase;margin:0 0 10px;">
                    Education
                </h3>
                <div class="preview-content"></div>
            </section>

            <!-- Certifications -->
            <section id="preview-certifications" style="margin-bottom:20px;">
                <h3 style="background:#00a0b0;color:#fff;padding:5px 10px;font-size:14px;text-transform:uppercase;margin:0 0 10px;">
                    Certifications & Licenses
                </h3>
                <div class="preview-content"></div>
            </section>

            <!-- Awards -->
            <section id="preview-awards" style="margin-bottom:20px;">
                <h3 style="background:#00a0b0;color:#fff;padding:5px 10px;font-size:14px;text-transform:uppercase;margin:0 0 10px;">
                    Awards & Achievements
                </h3>
                <div class="preview-content"></div>
            </section>

            <!-- Volunteer -->
            <section id="preview-volunteer" style="margin-bottom:20px;">
                <h3 style="background:#00a0b0;color:#fff;padding:5px 10px;font-size:14px;text-transform:uppercase;margin:0 0 10px;">
                    Volunteer Experience
                </h3>
                <div class="preview-content"></div>
            </section>

            <!-- Internships -->
            <section id="preview-internships" style="margin-bottom:20px;">
                <h3 style="background:#00a0b0;color:#fff;padding:5px 10px;font-size:14px;text-transform:uppercase;margin:0 0 10px;">
                    Internships
                </h3>
                <div class="preview-content"></div>
            </section>
        </main>

        <!-- Right Column (Sidebar) -->
        <aside style="width:35%;background:#f7f7f7;padding:20px;border-left:1px solid #ddd;">

            <!-- Skills -->
            <section id="preview-skills" style="margin-bottom:20px;">
                <h3 style="font-size:14px;margin:0 0 6px;color:#2c2c2c;border-bottom:1px solid #ccc;text-transform:uppercase;">
                    Skills
                </h3>
                <div class="preview-content"></div>
            </section>

            <!-- Languages -->
            <section id="preview-languages" style="margin-bottom:20px;">
                <h3 style="font-size:14px;margin:0 0 6px;color:#2c2c2c;border-bottom:1px solid #ccc;text-transform:uppercase;">
                    Languages
                </h3>
                <div class="preview-content"></div>
            </section>

            <!-- Affiliations -->
            <section id="preview-affiliations" style="margin-bottom:20px;">
                <h3 style="font-size:14px;margin:0 0 6px;color:#2c2c2c;border-bottom:1px solid #ccc;text-transform:uppercase;">
                    Professional Affiliations
                </h3>
                <div class="preview-content"></div>
            </section>

            <!-- References -->
            <section id="preview-references" style="margin-bottom:20px;">
                <h3 style="font-size:14px;margin:0 0 6px;color:#2c2c2c;border-bottom:1px solid #ccc;text-transform:uppercase;">
                    References
                </h3>
                <div class="preview-content" style="font-size:13px;color:#555;">
                    Available upon request
                </div>
            </section>
        </aside>
    </div>
</div>
',
                'css'       => '',
                'status'    => 'active',
            ]);

            // Fifth Template for USA & Canada
            Template::create([
                'region_id' => $usa->id,
                'image'     => 'admin/assets/images/regions/us-cv5.png',
                'html'      => '<div class="resume-wrapper" style="max-width:1000px;margin:auto;border:1px solid #ddd;font-family:Georgia, serif;background:#fff;color:#000;line-height:1.5;">

    <!-- Header -->
    <header style="text-align:center;padding:25px 20px;border-bottom:2px solid #000000ff;">
        <h1 id="preview-name" data-default="JOHN DOE"
            style="margin:0;font-size:32px;font-weight:bold;letter-spacing:2px;color:#000;">
            JOHN DOE
        </h1>

        <h3 id="preview-title" data-default="Software Engineer"
                style="margin:5px 0 0;font-size:16px;font-weight:normal;color:#00a0b0;">
                Software Engineer
            </h3>

        <p style="margin:8px 0 0;font-size:13px;color:#555;">
            <span id="preview-phone">+1 (123) 456-7890</span>
            <span id="preview-address">San Francisco</span>
            <span id="preview-email">john.doe@example.com</span>
        </p>
    </header>

    <!-- Body -->
    <div style="display:flex;">

        <!-- Left Sidebar -->
        <aside style="width:32%;padding:25px 20px;border-right:1px solid #ddd;background:#fafafa;">

            <!-- Skills -->
            <section id="preview-skills" style="margin-bottom:25px;">
                <h3 style="font-size:13px;margin:0 0 10px;font-weight:bold;letter-spacing:1px;color:#333;text-transform:uppercase;">
                    Skills
                </h3>
                <ul style="font-size:13px;margin:0;padding-left:18px;color:#444;">

                </ul>
            </section>

            <!-- Languages -->
            <section id="preview-languages" style="margin-bottom:25px;">
                <h3 style="font-size:13px;margin:0 0 10px;font-weight:bold;letter-spacing:1px;color:#333;text-transform:uppercase;">
                    Languages
                </h3>
                <ul style="font-size:13px;margin:0;padding-left:18px;color:#444;">

                </ul>
            </section>

            <!-- Professional Affiliations -->
            <section id="preview-affiliations" style="margin-bottom:25px;">
                <h3 style="font-size:13px;margin:0 0 10px;font-weight:bold;letter-spacing:1px;color:#333;text-transform:uppercase;">
                    Professional Affiliations
                </h3>
                <div class="preview-content" style="font-size:13px;color:#444;">
                    <p>Member, IEEE</p>
                </div>
            </section>
        </aside>

        <!-- Main Content -->
        <main style="width:68%;padding:25px 25px;">

            <!-- Summary / Objective -->
            <section id="preview-summary" style="margin-bottom:25px;">
                <h3 style="font-size:13px;margin:0 0 10px;font-weight:bold;letter-spacing:1px;color:#333;text-transform:uppercase;">
                    Professional Summary
                </h3>
                <div class="preview-content" style="font-size:13px;color:#444;">
                    Motivated professional with strong analytical and leadership skills.
                </div>
            </section>

            <!-- Work Experience -->
            <section id="preview-experience" style="margin-bottom:25px;">
                <h3 style="font-size:13px;margin:0 0 10px;font-weight:bold;letter-spacing:1px;color:#333;text-transform:uppercase;">
                    Work Experience
                </h3>
                <div class="preview-content" style="font-size:13px;color:#444;">
                    <p><strong>Company Name</strong> – Job Title (20XX – Present)</p>
                    <p>• Description of responsibilities and achievements.</p>
                </div>
            </section>

            <!-- Education -->
            <section id="preview-education" style="margin-bottom:25px;">
                <h3 style="font-size:13px;margin:0 0 10px;font-weight:bold;letter-spacing:1px;color:#333;text-transform:uppercase;">
                    Education
                </h3>
                <div class="preview-content" style="font-size:13px;color:#444;">
                    <p><strong>University Name</strong> – Degree (20XX – 20XX)</p>
                </div>
            </section>

            <!-- Projects -->
            <section id="preview-projects" style="margin-bottom:25px;">
                <h3 style="font-size:13px;margin:0 0 10px;font-weight:bold;letter-spacing:1px;color:#333;text-transform:uppercase;">
                    Projects
                </h3>
                <div class="preview-content" style="font-size:13px;color:#444;">
                    <p><strong>Project Title</strong> – Short description of the project and outcome.</p>
                </div>
            </section>

            <!-- Certifications -->
            <section id="preview-certifications" style="margin-bottom:25px;">
                <h3 style="font-size:13px;margin:0 0 10px;font-weight:bold;letter-spacing:1px;color:#333;text-transform:uppercase;">
                    Certifications & Licenses
                </h3>
                <div class="preview-content" style="font-size:13px;color:#444;">
                    <p>AWS Certified Solutions Architect – 2022</p>
                </div>
            </section>

            <!-- Awards -->
            <section id="preview-awards" style="margin-bottom:25px;">
                <h3 style="font-size:13px;margin:0 0 10px;font-weight:bold;letter-spacing:1px;color:#333;text-transform:uppercase;">
                    Awards & Achievements
                </h3>
                <div class="preview-content" style="font-size:13px;color:#444;">
                    <p>Employee of the Year – 2021</p>
                </div>
            </section>

            <!-- Volunteer -->
            <section id="preview-volunteer" style="margin-bottom:25px;">
                <h3 style="font-size:13px;margin:0 0 10px;font-weight:bold;letter-spacing:1px;color:#333;text-transform:uppercase;">
                    Volunteer Experience
                </h3>
                <div class="preview-content" style="font-size:13px;color:#444;">
                    <p>Community Volunteer – Local NGO (20XX – Present)</p>
                </div>
            </section>

            <!-- Internships -->
            <section id="preview-internships" style="margin-bottom:25px;">
                <h3 style="font-size:13px;margin:0 0 10px;font-weight:bold;letter-spacing:1px;color:#333;text-transform:uppercase;">
                    Internships
                </h3>
                <div class="preview-content" style="font-size:13px;color:#444;">
                    <p>Software Intern – ABC Company (20XX)</p>
                </div>
            </section>

            <!-- References -->
            <section id="preview-references" style="margin-bottom:10px;">
                <h3 style="font-size:13px;margin:0 0 10px;font-weight:bold;letter-spacing:1px;color:#333;text-transform:uppercase;">
                    References
                </h3>
                <p style="font-size:13px;color:#666;">Available upon request</p>
            </section>
        </main>
    </div>
</div>
',
                'css'       => '',
                'status'    => 'active',
            ]);


            // Sixth Template for USA & Canada
            Template::create([
                'region_id' => $usa->id,
                'image'     => 'admin/assets/images/regions/us-cv6.png',
                'html'      => '<div class="resume-wrapper" style="max-width:1000px;margin:auto;border:1px solid #ddd;font-family:Georgia, serif;background:#fff;color:#000;line-height:1.5;">

    <div style="display:flex;">

        <!-- Left Sidebar -->
        <aside style="width:35%;background:#e8f0ec;padding:30px 20px;">

            <!-- Header -->
            <header style="margin-bottom:30px;">
                <h1 id="preview-name" data-default="JOHN DOE"
                    style="margin:0;font-size:32px;font-weight:bold;color:#1a7b65;line-height:1.2;">
                    JOHN<br>DOE
                </h1>
                <p id="preview-title" style="margin:5px 0 0;font-size:15px;font-weight:normal;color:#333;">
                    Software Engineer
                </p>
            </header>

            <!-- Objective -->
            <section id="preview-summary" style="margin-bottom:25px;">
                <h3 style="font-size:13px;font-weight:bold;color:#1a7b65;text-transform:uppercase;margin:0 0 8px;">
                    Objective
                </h3>
                <div class="preview-content" style="font-size:13px;color:#444;">
                    Passionate professional aiming to contribute skills and knowledge to achieve organizational goals.
                </div>
            </section>

            <!-- Skills -->
            <section id="preview-skills" style="margin-bottom:25px;">
                <h3 style="font-size:13px;font-weight:bold;color:#1a7b65;text-transform:uppercase;margin:0 0 8px;">
                    Skills
                </h3>
                <ul style="font-size:13px;margin:0;padding-left:18px;color:#444;">

                </ul>
            </section>

            <!-- Languages -->
            <section id="preview-languages" style="margin-bottom:25px;">
                <h3 style="font-size:13px;font-weight:bold;color:#1a7b65;text-transform:uppercase;margin:0 0 8px;">
                    Languages
                </h3>
                <ul style="font-size:13px;margin:0;padding-left:18px;color:#444;">

                </ul>
            </section>

            <!-- Professional Affiliations -->
            <section id="preview-affiliations" style="margin-bottom:25px;">
                <h3 style="font-size:13px;font-weight:bold;color:#1a7b65;text-transform:uppercase;margin:0 0 8px;">
                    Professional Affiliations
                </h3>
                <div class="preview-content" style="font-size:13px;color:#444;">
                    Member, IEEE
                </div>
            </section>

            <!-- References -->
            <section id="preview-references">
                <h3 style="font-size:13px;font-weight:bold;color:#1a7b65;text-transform:uppercase;margin:0 0 8px;">
                    References
                </h3>
                <p style="font-size:13px;color:#666;"></p>
            </section>
        </aside>

        <!-- Right Main -->
        <main style="width:65%;padding:30px 25px;">

            <!-- Contact Info -->
            <section id="preview-contact" style="margin-bottom:25px;">
                <p style="font-size:13px;margin:0;color:#444;">
                    <span id="preview-phone">+1 (123) 456-7890</span>
                    <span id="preview-email">john.doe@example.com</span>
                    <span id="preview-website">www.johndoe.com</span>
                </p>
                <p style="font-size:13px;margin:5px 0 0;color:#444;">
                    <span id="preview-address">123 Anywhere St, Toronto, ON</span>
                </p>
            </section>

            <!-- Work Experience -->
            <section id="preview-experience" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;color:#1a7b65;text-transform:uppercase;margin:0 0 8px;border-bottom:1px solid #ccc;">
                    Work Experience
                </h3>
                <div class="preview-content" style="font-size:13px;color:#444;">
                    <p><strong>Company Name</strong> – Job Title (20XX – Present)</p>
                    <p>• Description of responsibilities and achievements.</p>
                </div>
            </section>

            <!-- Education -->
            <section id="preview-education" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;color:#1a7b65;text-transform:uppercase;margin:0 0 8px;border-bottom:1px solid #ccc;">
                    Education
                </h3>
                <div class="preview-content" style="font-size:13px;color:#444;">
                    <p><strong>University Name</strong> – Degree (20XX – 20XX)</p>
                </div>
            </section>

            <!-- Projects -->
            <section id="preview-projects" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;color:#1a7b65;text-transform:uppercase;margin:0 0 8px;border-bottom:1px solid #ccc;">
                    Projects
                </h3>
                <div class="preview-content" style="font-size:13px;color:#444;">
                    <p><strong>Project Title</strong> – Short description of the project and outcome.</p>
                </div>
            </section>

            <!-- Certifications -->
            <section id="preview-certifications" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;color:#1a7b65;text-transform:uppercase;margin:0 0 8px;border-bottom:1px solid #ccc;">
                    Certifications & Licenses
                </h3>
                <div class="preview-content" style="font-size:13px;color:#444;">
                    <p>AWS Certified Solutions Architect – 2022</p>
                </div>
            </section>

            <!-- Awards -->
            <section id="preview-awards" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;color:#1a7b65;text-transform:uppercase;margin:0 0 8px;border-bottom:1px solid #ccc;">
                    Awards & Achievements
                </h3>
                <div class="preview-content" style="font-size:13px;color:#444;">
                    <p>Employee of the Year – 2021</p>
                </div>
            </section>

            <!-- Volunteer -->
            <section id="preview-volunteer" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;color:#1a7b65;text-transform:uppercase;margin:0 0 8px;border-bottom:1px solid #ccc;">
                    Volunteer Experience
                </h3>
                <div class="preview-content" style="font-size:13px;color:#444;">
                    <p>Community Volunteer – Local NGO (20XX – Present)</p>
                </div>
            </section>

            <!-- Internships -->
            <section id="preview-internships" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;color:#1a7b65;text-transform:uppercase;margin:0 0 8px;border-bottom:1px solid #ccc;">
                    Internships
                </h3>
                <div class="preview-content" style="font-size:13px;color:#444;">
                    <p>Software Intern – ABC Company (20XX)</p>
                </div>
            </section>
        </main>
    </div>
</div>
',
                'css'       => '',
                'status'    => 'active',
            ]);


            // Seventh Template for USA & Canada
            Template::create([
                'region_id' => $usa->id,
                'image'     => 'admin/assets/images/regions/us-cv7.png',
                'html'      => '<div class="resume-wrapper" style="max-width:1000px;margin:auto;border:1px solid #ddd;font-family:Arial, sans-serif;background:#fff;color:#000;line-height:1.6;">

    <!-- Header -->
    <header style="display:flex;align-items:center;border-bottom:2px solid #e74c3c;">
        <!-- Red Sidebar Strip -->
        <div style="width:12px;background:#e74c3c;height:100%;"></div>

        <!-- Name & Contact -->
        <div style="flex:1;padding:20px;">
            <h1 id="preview-name" data-default="JOHN DOE"
                style="margin:0;font-size:32px;font-weight:bold;letter-spacing:1px;color:#000;">
                JOHN DOE
            </h1>
            <p id="preview-title" style="margin:5px 0 0;font-size:15px;font-weight:normal;color:#333;">
                    Software Engineer
                </p>
            <p style="margin:8px 0 0;font-size:13px;color:#444;">
                <span id="preview-address">123 Main Street, Toronto, ON</span>
                <span id="preview-phone">+1 (123) 456-7890</span>
                <span id="preview-email">john.doe@example.com</span>
                <span id="preview-website">www.johndoe.com</span>
            </p>
        </div>
    </header>

    <!-- Body -->
    <div style="padding:25px;">

        <!-- Summary / Objective -->
        <section id="preview-summary" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;color:#e74c3c;text-transform:uppercase;margin:0 0 8px;">
                Summary / Objective
            </h3>
            <div class="preview-content" style="font-size:13px;color:#333;">
                Motivated professional with strong analytical and leadership skills.
            </div>
        </section>

        <!-- Work Experience -->
        <section id="preview-experience" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;color:#e74c3c;text-transform:uppercase;margin:0 0 8px;">
                Work Experience
            </h3>
            <div class="preview-content" style="font-size:13px;color:#333;">
                <p><strong>Company Name</strong> – Job Title (20XX – Present)</p>
                <p>• Description of responsibilities and achievements.</p>
            </div>
        </section>

        <!-- Education -->
        <section id="preview-education" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;color:#e74c3c;text-transform:uppercase;margin:0 0 8px;">
                Education
            </h3>
            <div class="preview-content" style="font-size:13px;color:#333;">
                <p><strong>University Name</strong> – Degree (20XX – 20XX)</p>
            </div>
        </section>

        <!-- Skills -->
        <section id="preview-skills" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;color:#e74c3c;text-transform:uppercase;margin:0 0 8px;">
                Skills
            </h3>
            <ul style="font-size:13px;margin:0;padding-left:18px;color:#333;">

            </ul>
        </section>

        <!-- Projects -->
        <section id="preview-projects" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;color:#e74c3c;text-transform:uppercase;margin:0 0 8px;">
                Projects
            </h3>
            <div class="preview-content" style="font-size:13px;color:#333;">
                <p><strong>Project Title</strong> – Short description of the project and outcome.</p>
            </div>
        </section>

        <!-- Certifications -->
        <section id="preview-certifications" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;color:#e74c3c;text-transform:uppercase;margin:0 0 8px;">
                Certifications & Licenses
            </h3>
            <div class="preview-content" style="font-size:13px;color:#333;">
                <p>AWS Certified Solutions Architect – 2022</p>
            </div>
        </section>

        <!-- Awards -->
        <section id="preview-awards" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;color:#e74c3c;text-transform:uppercase;margin:0 0 8px;">
                Awards & Achievements
            </h3>
            <div class="preview-content" style="font-size:13px;color:#333;">
                <p>Employee of the Year – 2021</p>
            </div>
        </section>

        <!-- Volunteer -->
        <section id="preview-volunteer" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;color:#e74c3c;text-transform:uppercase;margin:0 0 8px;">
                Volunteer Experience
            </h3>
            <div class="preview-content" style="font-size:13px;color:#333;">
                <p>Community Volunteer – Local NGO (20XX – Present)</p>
            </div>
        </section>

        <!-- Internships -->
        <section id="preview-internships" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;color:#e74c3c;text-transform:uppercase;margin:0 0 8px;">
                Internships
            </h3>
            <div class="preview-content" style="font-size:13px;color:#333;">
                <p>Software Intern – ABC Company (20XX)</p>
            </div>
        </section>

        <!-- Languages -->
        <section id="preview-languages" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;color:#e74c3c;text-transform:uppercase;margin:0 0 8px;">
                Languages
            </h3>
            <ul style="font-size:13px;margin:0;padding-left:18px;color:#333;">

            </ul>
        </section>

        <!-- Professional Affiliations -->
        <section id="preview-affiliations" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;color:#e74c3c;text-transform:uppercase;margin:0 0 8px;">
                Professional Affiliations
            </h3>
            <div class="preview-content" style="font-size:13px;color:#333;">
                <p>Member, IEEE</p>
            </div>
        </section>

        <!-- References -->
        <section id="preview-references" style="margin-bottom:10px;">
            <h3 style="font-size:14px;font-weight:bold;color:#e74c3c;text-transform:uppercase;margin:0 0 8px;">
                References
            </h3>
            <p style="font-size:13px;color:#666;"></p>
        </section>
    </div>
</div>
',
                'css'       => '',
                'status'    => 'active',
            ]);


            // Eighth Template for USA & Canada
            Template::create([
                'region_id' => $usa->id,
                'image'     => 'admin/assets/images/regions/us-cv8.png',
                'html'      => '<div class="resume-wrapper" style="max-width:1000px;margin:auto;border:1px solid #ddd;font-family:Georgia, serif;background:#fff;color:#000;line-height:1.6;">

    <!-- Header -->
    <header style="text-align:center;padding:30px 20px;border-bottom:2px solid #ccc;">
        <h1 id="preview-name" data-default="JOHN DOE"
            style="margin:0;font-size:34px;font-weight:bold;letter-spacing:2px;color:#000;">
            JOHN DOE
        </h1>
        <p id="preview-title" style="margin:5px 0 0;font-size:15px;font-weight:normal;color:#666;">
            Software Engineer
        </p>
    </header>

    <!-- Body -->
    <div style="display:flex;">

        <!-- Left Sidebar -->
        <aside style="width:35%;background:#f4f1ec;padding:25px 20px;border-right:1px solid #ddd;">

            <!-- Contact -->
            <section id="preview-contact" style="margin-bottom:25px;">
                <h3 style="font-size:13px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#000;">
                    Contact
                </h3>
                <p style="margin:0;font-size:13px;color:#333;" id="preview-address">123 Main St, Toronto, ON</p>
                <p style="margin:0;font-size:13px;color:#333;" id="preview-phone">+1 (123) 456-7890</p>
                <p style="margin:0;font-size:13px;color:#333;" id="preview-email">john.doe@example.com</p>
                <p style="margin:0;font-size:13px;color:#333;" id="preview-website">www.johndoe.com</p>
            </section>

            <!-- Education -->
            <section id="preview-education" style="margin-bottom:25px;">
                <h3 style="font-size:13px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#000;">
                    Education
                </h3>
                <div class="preview-content" style="font-size:13px;color:#333;">
                    <p><strong>University Name</strong> – Degree (20XX – 20XX)</p>
                </div>
            </section>

            <!-- Skills -->
            <section id="preview-skills" style="margin-bottom:25px;">
                <h3 style="font-size:13px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#000;">
                    Skills
                </h3>
                <ul style="font-size:13px;margin:0;padding-left:18px;color:#333;">

                </ul>
            </section>

            <!-- Languages -->
            <section id="preview-languages" style="margin-bottom:25px;">
                <h3 style="font-size:13px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#000;">
                    Languages
                </h3>
                <ul style="font-size:13px;margin:0;padding-left:18px;color:#333;">

                </ul>
            </section>

            <!-- Professional Affiliations -->
            <section id="preview-affiliations" style="margin-bottom:25px;">
                <h3 style="font-size:13px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#000;">
                    Professional Affiliations
                </h3>
                <p style="font-size:13px;color:#333;">Member, IEEE</p>
            </section>

            <!-- References -->
            <section id="preview-references">
                <h3 style="font-size:13px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#000;">
                    References
                </h3>
                <p style="font-size:13px;color:#666;"></p>
            </section>
        </aside>

        <!-- Right Main -->
        <main style="width:65%;padding:25px 25px;">

            <!-- Summary / Objective -->
            <section id="preview-summary" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;color:#000;text-transform:uppercase;margin:0 0 8px;">
                    Summary / Objective
                </h3>
                <div class="preview-content" style="font-size:13px;color:#333;">
                    Motivated professional with strong analytical and leadership skills.
                </div>
            </section>

            <!-- Work Experience -->
            <section id="preview-experience" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;color:#000;text-transform:uppercase;margin:0 0 8px;">
                    Work Experience
                </h3>
                <div class="preview-content" style="font-size:13px;color:#333;">
                    <p><strong>Company Name</strong> – Job Title (20XX – Present)</p>
                    <p>• Description of responsibilities and achievements.</p>
                </div>
            </section>

            <!-- Projects -->
            <section id="preview-projects" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;color:#000;text-transform:uppercase;margin:0 0 8px;">
                    Projects
                </h3>
                <div class="preview-content" style="font-size:13px;color:#333;">
                    <p><strong>Project Title</strong> – Short description of the project and outcome.</p>
                </div>
            </section>

            <!-- Certifications -->
            <section id="preview-certifications" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;color:#000;text-transform:uppercase;margin:0 0 8px;">
                    Certifications & Licenses
                </h3>
                <div class="preview-content" style="font-size:13px;color:#333;">
                    <p>AWS Certified Solutions Architect – 2022</p>
                </div>
            </section>

            <!-- Awards -->
            <section id="preview-awards" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;color:#000;text-transform:uppercase;margin:0 0 8px;">
                    Awards & Achievements
                </h3>
                <div class="preview-content" style="font-size:13px;color:#333;">
                    <p>Employee of the Year – 2021</p>
                </div>
            </section>

            <!-- Volunteer -->
            <section id="preview-volunteer" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;color:#000;text-transform:uppercase;margin:0 0 8px;">
                    Volunteer Experience
                </h3>
                <div class="preview-content" style="font-size:13px;color:#333;">
                    <p>Community Volunteer – Local NGO (20XX – Present)</p>
                </div>
            </section>

            <!-- Internships -->
            <section id="preview-internships" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;color:#000;text-transform:uppercase;margin:0 0 8px;">
                    Internships
                </h3>
                <div class="preview-content" style="font-size:13px;color:#333;">
                    <p>Software Intern – ABC Company (20XX)</p>
                </div>
            </section>
        </main>
    </div>
</div>
',
                'css'       => '',
                'status'    => 'active',
            ]);

            // Ninth Template for USA & Canada
            Template::create([
                'region_id' => $usa->id,
                'image'     => 'admin/assets/images/regions/us-cv9.png',
                'html'      => '<div class="resume-wrapper" style="max-width:1000px;margin:auto;border:1px solid #ddd;font-family:Georgia, serif;background:#f9f6ef;color:#000;line-height:1.6;">

    <div style="display:flex;">

        <!-- Left Sidebar -->
        <aside style="width:35%;padding:30px 20px;border-right:1px solid #ccc;">

            <!-- Header -->
            <header style="margin-bottom:30px;">
                <h1 id="preview-name" data-default="JOHN DOE"
                    style="margin:0;font-size:32px;font-weight:bold;letter-spacing:1px;color:#000;line-height:1.2;">
                    JOHN DOE
                </h1>
                <p id="preview-title" style="margin:5px 0 0;font-size:14px;font-weight:normal;color:#444;">
                    Software Engineer
                </p>
            </header>

            <!-- Objective -->
            <section id="preview-summary" style="margin-bottom:25px;">
                <h3 style="font-size:13px;font-weight:bold;color:#000;text-transform:uppercase;margin:0 0 8px;">
                    Objective
                </h3>
                <div class="preview-content" style="font-size:13px;color:#444;">
                    Motivated professional with strong analytical and leadership skills.
                </div>
            </section>

            <!-- Education -->
            <section id="preview-education" style="margin-bottom:25px;">
                <h3 style="font-size:13px;font-weight:bold;color:#000;text-transform:uppercase;margin:0 0 8px;">
                    Education
                </h3>
                <div class="preview-content" style="font-size:13px;color:#444;">
                    <p><strong>University Name</strong> – Degree (20XX – 20XX)</p>
                </div>
            </section>

            <!-- Skills -->
            <section id="preview-skills" style="margin-bottom:25px;">
                <h3 style="font-size:13px;font-weight:bold;color:#000;text-transform:uppercase;margin:0 0 8px;">
                    Skills
                </h3>
                <ul style="font-size:13px;margin:0;padding-left:18px;color:#444;">

                </ul>
            </section>

            <!-- Languages -->
            <section id="preview-languages" style="margin-bottom:25px;">
                <h3 style="font-size:13px;font-weight:bold;color:#000;text-transform:uppercase;margin:0 0 8px;">
                    Languages
                </h3>
                <ul style="font-size:13px;margin:0;padding-left:18px;color:#444;">

                </ul>
            </section>

            <!-- Professional Affiliations -->
            <section id="preview-affiliations" style="margin-bottom:25px;">
                <h3 style="font-size:13px;font-weight:bold;color:#000;text-transform:uppercase;margin:0 0 8px;">
                    Professional Affiliations
                </h3>
                <p style="font-size:13px;color:#444;">Member, IEEE</p>
            </section>

            <!-- References -->
            <section id="preview-references">
                <h3 style="font-size:13px;font-weight:bold;color:#000;text-transform:uppercase;margin:0 0 8px;">
                    References
                </h3>
                <p style="font-size:13px;color:#666;"></p>
            </section>
        </aside>

        <!-- Right Main -->
        <main style="width:65%;padding:30px 25px;">

            <!-- Contact Info -->
            <section id="preview-contact" style="margin-bottom:25px;">
                <p style="font-size:13px;margin:0;color:#444;">
                    <span id="preview-phone">+1 (123) 456-7890</span>
                    <span id="preview-email">john.doe@example.com</span>
                    <span id="preview-website">www.johndoe.com</span>
                </p>
                <p style="font-size:13px;margin:5px 0 0;color:#444;">
                    <span id="preview-address">123 Anywhere St, Toronto, ON</span>
                </p>
            </section>

            <!-- Work Experience -->
            <section id="preview-experience" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;color:#000;text-transform:uppercase;margin:0 0 8px;border-bottom:1px solid #ccc;">
                    Work Experience
                </h3>
                <div class="preview-content" style="font-size:13px;color:#444;">
                    <p><strong>Company Name</strong> – Job Title (20XX – Present)</p>
                    <p>• Description of responsibilities and achievements.</p>
                </div>
            </section>

            <!-- Projects -->
            <section id="preview-projects" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;color:#000;text-transform:uppercase;margin:0 0 8px;border-bottom:1px solid #ccc;">
                    Projects
                </h3>
                <div class="preview-content" style="font-size:13px;color:#444;">
                    <p><strong>Project Title</strong> – Short description of the project and outcome.</p>
                </div>
            </section>

            <!-- Certifications -->
            <section id="preview-certifications" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;color:#000;text-transform:uppercase;margin:0 0 8px;border-bottom:1px solid #ccc;">
                    Certifications & Licenses
                </h3>
                <div class="preview-content" style="font-size:13px;color:#444;">
                    <p>AWS Certified Solutions Architect – 2022</p>
                </div>
            </section>

            <!-- Awards -->
            <section id="preview-awards" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;color:#000;text-transform:uppercase;margin:0 0 8px;border-bottom:1px solid #ccc;">
                    Awards & Achievements
                </h3>
                <div class="preview-content" style="font-size:13px;color:#444;">
                    <p>Employee of the Year – 2021</p>
                </div>
            </section>

            <!-- Volunteer -->
            <section id="preview-volunteer" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;color:#000;text-transform:uppercase;margin:0 0 8px;border-bottom:1px solid #ccc;">
                    Volunteer Experience
                </h3>
                <div class="preview-content" style="font-size:13px;color:#444;">
                    <p>Community Volunteer – Local NGO (20XX – Present)</p>
                </div>
            </section>

            <!-- Internships -->
            <section id="preview-internships" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;color:#000;text-transform:uppercase;margin:0 0 8px;border-bottom:1px solid #ccc;">
                    Internships
                </h3>
                <div class="preview-content" style="font-size:13px;color:#444;">
                    <p>Software Intern – ABC Company (20XX)</p>
                </div>
            </section>
        </main>
    </div>
</div>
',
                'css'       => '',
                'status'    => 'active',
            ]);

            // Tenth Template for USA & Canada
            Template::create([
                'region_id' => $usa->id,
                'image'     => 'admin/assets/images/regions/us-cv10.png',
                'html'      => '<div class="resume-wrapper" style="max-width:1000px;margin:auto;border:1px solid #ddd;font-family:Georgia, serif;background:#fff;color:#000;line-height:1.6;">

  <div style="display:flex;">

    <!-- Left Sidebar -->
    <aside style="width:35%;padding:25px 20px;border-right:1px solid #ccc;background:#f5f5f5;">

      <!-- Logo Block (Editable) -->
      <div id="preview-logo" data-default="D / M"
           style="background:#000;color:#fff;text-align:center;padding:40px 20px;margin-bottom:25px;font-size:26px;font-weight:bold;letter-spacing:2px;">
        D / M
      </div>

      <!-- Education -->
      <section id="preview-education" style="margin-bottom:25px;">
        <h3 style="font-size:13px;font-weight:bold;color:#000;text-transform:uppercase;margin:0 0 8px;">Education</h3>
        <div class="preview-content" style="font-size:13px;color:#444;"></div>
      </section>

      <!-- Skills -->
      <section id="preview-skills" style="margin-bottom:25px;">
        <h3 style="font-size:13px;font-weight:bold;color:#000;text-transform:uppercase;margin:0 0 8px;">Skills</h3>
        <ul style="font-size:13px;margin:0;padding-left:18px;color:#444;"></ul>
      </section>

      <!-- Languages -->
      <section id="preview-languages" style="margin-bottom:25px;">
        <h3 style="font-size:13px;font-weight:bold;color:#000;text-transform:uppercase;margin:0 0 8px;">Languages</h3>
        <ul style="font-size:13px;margin:0;padding-left:18px;color:#444;"></ul>
      </section>

      <!-- Professional Affiliations -->
      <section id="preview-affiliations" style="margin-bottom:25px;">
        <h3 style="font-size:13px;font-weight:bold;color:#000;text-transform:uppercase;margin:0 0 8px;">Professional Affiliations</h3>
        <div class="preview-content" style="font-size:13px;color:#444;"></div>
      </section>

      <!-- References -->
      <section id="preview-references">
        <h3 style="font-size:13px;font-weight:bold;color:#000;text-transform:uppercase;margin:0 0 8px;">References</h3>
        <p style="font-size:13px;color:#666;"></p>
      </section>
    </aside>

    <!-- Right Main -->
    <main style="width:65%;padding:30px 25px;">

      <!-- Header / Contact Info -->
      <h1 id="preview-name" data-default="JOHN DOE"
          style="margin:0;font-size:28px;font-weight:bold;color:#000;">JOHN DOE</h1>
      <p id="preview-title" data-default="Software Engineer"
         style="margin:5px 0 20px;font-size:14px;color:#444;">Software Engineer</p>

      <section id="preview-contact" style="margin-bottom:25px;">
        <p style="font-size:13px;margin:0;color:#444;">
          <span id="preview-phone">+1 (123) 456-7890</span>
          <span id="preview-email">john.doe@example.com</span>
          <span id="preview-website">www.johndoe.com</span>
        </p>
        <p style="font-size:13px;margin:5px 0 0;color:#444;">
          <span id="preview-address">123 Anywhere St, Toronto, ON</span>
        </p>
      </section>

      <!-- Summary / Objective -->
      <section id="preview-summary" style="margin-bottom:25px;">
        <h2 style="font-size:14px;font-weight:bold;color:#000;text-transform:uppercase;margin:0 0 10px;border-bottom:1px solid #ccc;">
          Summary / Objective
        </h2>
        <div class="preview-content" style="font-size:13px;color:#444;"></div>
      </section>

      <!-- Work Experience -->
      <section id="preview-experience" style="margin-bottom:25px;">
        <h2 style="font-size:14px;font-weight:bold;color:#000;text-transform:uppercase;margin:0 0 10px;border-bottom:1px solid #ccc;">
          Work Experience
        </h2>
        <div class="preview-content" style="font-size:13px;color:#444;"></div>
      </section>

      <!-- Projects -->
      <section id="preview-projects" style="margin-bottom:25px;">
        <h2 style="font-size:14px;font-weight:bold;color:#000;text-transform:uppercase;margin:0 0 10px;border-bottom:1px solid #ccc;">
          Projects
        </h2>
        <div class="preview-content" style="font-size:13px;color:#444;"></div>
      </section>

      <!-- Certifications -->
      <section id="preview-certifications" style="margin-bottom:25px;">
        <h2 style="font-size:14px;font-weight:bold;color:#000;text-transform:uppercase;margin:0 0 10px;border-bottom:1px solid #ccc;">
          Certifications & Licenses
        </h2>
        <div class="preview-content" style="font-size:13px;color:#444;"></div>
      </section>

      <!-- Awards -->
      <section id="preview-awards" style="margin-bottom:25px;">
        <h2 style="font-size:14px;font-weight:bold;color:#000;text-transform:uppercase;margin:0 0 10px;border-bottom:1px solid #ccc;">
          Awards & Achievements
        </h2>
        <div class="preview-content" style="font-size:13px;color:#444;"></div>
      </section>

      <!-- Volunteer -->
      <section id="preview-volunteer" style="margin-bottom:25px;">
        <h2 style="font-size:14px;font-weight:bold;color:#000;text-transform:uppercase;margin:0 0 10px;border-bottom:1px solid #ccc;">
          Volunteer Experience
        </h2>
        <div class="preview-content" style="font-size:13px;color:#444;"></div>
      </section>

      <!-- Internships -->
      <section id="preview-internships" style="margin-bottom:25px;">
        <h2 style="font-size:14px;font-weight:bold;color:#000;text-transform:uppercase;margin:0 0 10px;border-bottom:1px solid #ccc;">
          Internships
        </h2>
        <div class="preview-content" style="font-size:13px;color:#444;"></div>
      </section>
    </main>
  </div>
</div>
',
                'css'       => '',
                'status'    => 'active',
            ]);
        }


        // ========== Europe ==========
        $europe = Region::where('name', 'Europe')->first();
        if ($europe) {
            // First Template
            Template::create([
                'region_id' => $europe->id,
                'image'     => 'admin/assets/images/regions/eu1.png',
                'html'      => '<div class="resume-wrapper" style="display:flex;max-width:1000px;margin:auto;border:1px solid #ddd;font-family:Arial, sans-serif;color:#000;">

    <!-- Sidebar -->
    <aside class="resume-sidebar" style="width:30%;background:#f7f7f7;padding:20px;color:#000;">

        <!-- Photo -->
        <div id="preview-photo" style="text-align:center;margin-bottom:15px;">
            <img src="https://via.placeholder.com/120" alt="Profile Photo"
                 style="width:120px;height:120px;border-radius:50%;border:1px solid #ccc;">
        </div>

        <!-- Contact -->
        <div id="preview-contact" style="margin-bottom:15px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #ccc;text-transform:uppercase;color:#000;">
                Contact
            </h3>
            <p id="preview-email" style="font-size:13px;margin:4px 0;color:#000;">john.doe@example.com</p>
            <p id="preview-phone" style="font-size:13px;margin:4px 0;color:#000;">+44 1234 567890</p>
            <p id="preview-address" style="font-size:13px;margin:4px 0;color:#000;">221B Baker Street, London, UK</p>
        </div>

<!-- Education -->
<div id="preview-education" style="margin-bottom:15px;color:#000;">
    <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #ccc;
               text-transform:uppercase;color:#000;">
        Education
    </h3>
    <div class="preview-content" style="color:#000;">
        <div class="education-item" style="margin-bottom:8px;color:#000;">
            <p style="font-size:13px;margin:4px 0;font-weight:bold;color:#000;">
                MSc Computer Science – University of Oxford
            </p>
            <span style="font-size:12px;color:#000;">2019</span>
            <p style="font-size:13px;margin:4px 0;color:#000;">
                Specialized in Machine Learning and Cloud Computing.
            </p>
        </div>
        <div class="education-item" style="margin-bottom:8px;color:#000;">
            <p style="font-size:13px;margin:4px 0;font-weight:bold;color:#000;">
                B.Sc Computer Science – University of Manchester
            </p>
            <span style="font-size:12px;color:#000;">2015 – 2018</span>
            <p style="font-size:13px;margin:4px 0;color:#000;">
                Graduated with First Class Honours.
            </p>
        </div>
    </div>
</div>


        <!-- Skills -->
<section id="preview-skills" style="margin-bottom:15px;">
    <h3 style="font-size:14px;margin:0 0 6px;
               border-bottom:1px solid #ccc;
               text-transform:uppercase;color:#000;">
        Skills
    </h3>
    <div class="preview-content" style="color:#000;">
        <!-- JS yahan dynamically skills inject karega -->
    </div>
</section>



        <!-- Languages -->
        <section id="preview-languages" style="margin-bottom:15px;">
    <h3 style="font-size:14px;margin:0 0 6px;
               border-bottom:1px solid #ccc;
               text-transform:uppercase;color:#000;">
        Languages
    </h3>
    <div class="preview-content" style="color:#000;">
        <!-- JS yahan dynamically languages inject karega -->
    </div>
</section>


        <!-- Hobbies -->
        <section id="preview-hobbies" style="margin-bottom:15px;">
    <h3 style="font-size:14px;margin:0 0 6px;
               border-bottom:1px solid #ccc;
               text-transform:uppercase;color:#000;">
        Hobbies & Interests
    </h3>
    <div class="preview-content" style="color:#000;">
        <!-- JS yahan dynamically hobbies inject karega -->
    </div>
</section>

    </aside>

    <!-- Main Content -->
    <main class="resume-main" style="width:70%;background:#fff;padding:20px;color:#000;">

        <!-- Header -->
        <header id="preview-header" style="margin-bottom:20px;">
            <h1 id="preview-name" style="margin:0;font-size:22px;font-weight:bold;color:#000;">JOHN DOE</h1>
            <h4 id="preview-title" style="margin:5px 0 0;font-size:15px;font-weight:normal;color:#000;">Data Scientist</h4>
        </header>

        <!-- Summary -->
        <section id="preview-summary" style="margin-bottom:15px;">
    <h3 style="font-size:14px;margin:0 0 6px;
               border-bottom:1px solid #ccc;
               text-transform:uppercase;color:#000;">
        Professional Summary
    </h3>
    <div class="preview-content" style="color:#000;">
        <!-- JS yahan dynamically summary inject karega -->
    </div>
</section>


       <!-- Work Experience -->
<section id="preview-experience" style="margin-bottom:15px;color:#000;">
    <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #ccc;
               text-transform:uppercase;color:#000;">
        Work Experience
    </h3>
    <div class="preview-content" style="color:#000;">
        <div class="experience-item" style="margin-bottom:10px;color:#000;">
            <h4 style="font-size:13px;margin:0;font-weight:bold;color:#000;">
                Senior Data Scientist – ABC Analytics
            </h4>
            <span style="font-size:12px;color:#000;">2020 – Present</span>
            <p style="font-size:13px;margin:4px 0;color:#000;">
                Developed ML models for customer prediction, increasing retention by 15%.
            </p>
        </div>
        <div class="experience-item" style="margin-bottom:10px;color:#000;">
            <h4 style="font-size:13px;margin:0;font-weight:bold;color:#000;">
                Data Analyst – XYZ Corp
            </h4>
            <span style="font-size:12px;color:#000;">2017 – 2020</span>
            <p style="font-size:13px;margin:4px 0;color:#000;">
                Performed statistical analysis and dashboards for business KPIs using Tableau.
            </p>
        </div>
    </div>
</section>


        <!-- Projects -->
        <section id="preview-projects" style="margin-bottom:15px;">
    <h3 style="font-size:14px;margin:0 0 6px;
               border-bottom:1px solid #ccc;
               text-transform:uppercase;color:#000;">
        Projects
    </h3>
    <div class="preview-content" style="color:#000;">
        <!-- JS yahan dynamically project items inject karega -->
    </div>
</section>


        <!-- Certifications -->
        <section id="preview-certifications" style="margin-bottom:15px;">
    <h3 style="font-size:14px;margin:0 0 6px;
               border-bottom:1px solid #ccc;
               text-transform:uppercase;color:#000;">
        Certifications
    </h3>
    <div class="preview-content" style="color:#000;">
        <!-- JS yahan dynamically certifications inject karega -->
    </div>
</section>


        <!-- Awards -->
        <section id="preview-awards" style="margin-bottom:15px;">
    <h3 style="font-size:14px;margin:0 0 6px;
               border-bottom:1px solid #ccc;
               text-transform:uppercase;color:#000;">
        Awards
    </h3>
    <div class="preview-content" style="color:#000;">
        <!-- JS yahan dynamically awards inject karega -->
    </div>
</section>


        <!-- Internships -->
        <section id="preview-internships" style="margin-bottom:15px;">
    <h3 style="font-size:14px;margin:0 0 6px;
               border-bottom:1px solid #ccc;
               text-transform:uppercase;color:#000;">
        Internships
    </h3>
    <div class="preview-content" style="color:#000;">
        <!-- JS yahan dynamically internships inject karega -->
    </div>
</section>


        <!-- Volunteer -->
        <section id="preview-volunteer" style="margin-bottom:15px;">
    <h3 style="font-size:14px;margin:0 0 6px;
               border-bottom:1px solid #ccc;
               text-transform:uppercase;color:#000;">
        Volunteer Work
    </h3>
    <div class="preview-content" style="color:#000;">
        <!-- JS yahan dynamically volunteer work inject karega -->
    </div>
</section>


        <!-- Publications -->
        <section id="preview-publications" style="margin-bottom:15px;">
    <h3 style="font-size:14px;margin:0 0 6px;
               border-bottom:1px solid #ccc;
               text-transform:uppercase;color:#000;">
        Publications
    </h3>
    <div class="preview-content" style="color:#000;">
        <!-- JS yahan dynamically publications inject karega -->
    </div>
</section>


        <!-- Affiliations -->
        <section id="preview-affiliations" style="margin-bottom:15px;">
    <h3 style="font-size:14px;margin:0 0 6px;
               border-bottom:1px solid #ccc;
               text-transform:uppercase;color:#000;">
        Affiliations
    </h3>
    <div class="preview-content" style="color:#000;">
        <!-- JS yahan dynamically affiliations inject karega -->
    </div>
</section>


        <!-- References -->
        <section id="preview-references" style="margin-bottom:15px;">
    <h3 style="font-size:14px;margin:0 0 6px;
               border-bottom:1px solid #ccc;
               text-transform:uppercase;color:#000;">
        References
    </h3>
    <div class="preview-content" style="color:#000;">
        <!-- JS yahan dynamically references inject karega -->
    </div>
</section>

    </main>
</div>
',
                'css'       => 'h1{font-size:22px;} h3{font-size:14px;}',
                'status'    => 'active',
            ]);

            // Second Template for Europe
            Template::create([
                'region_id' => $europe->id,
                'image'     => 'admin/assets/images/regions/eu2.png',
                'html'      => '<div class="resume-wrapper" style="display:flex;max-width:1000px;margin:auto;border:1px solid #222;font-family:Arial, sans-serif;">

    <!-- Sidebar (Dark) -->
    <aside class="resume-sidebar" style="width:30%;background:#222;padding:20px;color:#fff;">

        <!-- Photo -->
        <div id="preview-photo" style="text-align:center;margin-bottom:15px;">
            <img src="https://via.placeholder.com/120" alt="Profile Photo"
                 style="width:120px;height:120px;border-radius:50%;border:2px solid #fff;">
        </div>

        <!-- Contact -->
        <div id="preview-contact" style="margin-bottom:15px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #555;text-transform:uppercase;color:#fff;">
                Contact
            </h3>
            <p id="preview-email" style="font-size:13px;margin:4px 0;color:#fff;">john.doe@example.com</p>
            <p id="preview-phone" style="font-size:13px;margin:4px 0;color:#fff;">+44 1234 567890</p>
            <p id="preview-address" style="font-size:13px;margin:4px 0;color:#fff;">221B Baker Street, London, UK</p>
        </div>

        <!-- Education -->
        <section id="preview-education" style="margin-bottom:15px;color:#fff;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #555;text-transform:uppercase;color:#fff;">
                Education
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Skills -->
        <section id="preview-skills" style="margin-bottom:15px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #555;text-transform:uppercase;color:#fff;">
                Skills
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Languages -->
        <section id="preview-languages" style="margin-bottom:15px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #555;text-transform:uppercase;color:#fff;">
                Languages
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Hobbies -->
        <section id="preview-hobbies" style="margin-bottom:15px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #555;text-transform:uppercase;color:#fff;">
                Hobbies & Interests
            </h3>
            <div class="preview-content"></div>
        </section>
    </aside>

    <!-- Main Content (Light) -->
    <main class="resume-main" style="width:70%;background:#fff;padding:20px;color:#000;">

        <!-- Header -->
        <header id="preview-header" style="margin-bottom:20px;">
            <h1 id="preview-name" style="margin:0;font-size:22px;font-weight:bold;color:#000;">JOHN DOE</h1>
            <h4 id="preview-title" style="margin:5px 0 0;font-size:15px;font-weight:normal;color:#000;">Data Scientist</h4>
        </header>

        <!-- Professional Summary -->
        <section id="preview-summary" style="margin-bottom:15px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #ccc;text-transform:uppercase;color:#000;">
                Professional Summary
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Work Experience -->
        <section id="preview-experience" style="margin-bottom:15px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #ccc;text-transform:uppercase;color:#000;">
                Work Experience
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Projects -->
        <section id="preview-projects" style="margin-bottom:15px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #ccc;text-transform:uppercase;color:#000;">
                Projects
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Certifications -->
        <section id="preview-certifications" style="margin-bottom:15px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #ccc;text-transform:uppercase;color:#000;">
                Certifications
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Awards -->
        <section id="preview-awards" style="margin-bottom:15px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #ccc;text-transform:uppercase;color:#000;">
                Awards
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Volunteer -->
        <section id="preview-volunteer" style="margin-bottom:15px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #ccc;text-transform:uppercase;color:#000;">
                Volunteer Work
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Internships -->
        <section id="preview-internships" style="margin-bottom:15px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #ccc;text-transform:uppercase;color:#000;">
                Internships
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Publications -->
        <section id="preview-publications" style="margin-bottom:15px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #ccc;text-transform:uppercase;color:#000;">
                Publications / Conferences
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Affiliations -->
        <section id="preview-affiliations" style="margin-bottom:15px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #ccc;text-transform:uppercase;color:#000;">
                Professional Affiliations
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- References -->
        <section id="preview-references" style="margin-bottom:15px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #ccc;text-transform:uppercase;color:#000;">
                References
            </h3>
            <div class="preview-content"></div>
        </section>
    </main>
</div>
',
                'css'       => 'h1{font-size:24px;} h3{font-size:16px;}',
                'status'    => 'active',
            ]);

            // Third Template for Europe
            Template::create([
                'region_id' => $europe->id,
                'image'     => 'admin/assets/images/regions/eu3.png',
                'html'      => '<div class="resume-wrapper" style="display:flex;max-width:1000px;margin:auto;border:1px solid #ddd;font-family:Arial, sans-serif;">

    <!-- Sidebar (Blue) -->
    <aside class="resume-sidebar" style="width:30%;background:#1a73e8;padding:20px;color:#fff;">

        <!-- Photo -->
        <div id="preview-photo" style="text-align:center;margin-bottom:15px;">
            <img src="https://via.placeholder.com/120" alt="Profile Photo"
                 style="width:120px;height:120px;border-radius:50%;border:2px solid #fff;">
        </div>

        <!-- Contact -->
        <div id="preview-contact" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:2px solid rgba(255,255,255,0.5);text-transform:uppercase;color:#fff;">
                Contact
            </h3>
            <p id="preview-email" style="font-size:13px;margin:4px 0;color:#fff;">john.doe@example.com</p>
            <p id="preview-phone" style="font-size:13px;margin:4px 0;color:#fff;">+44 1234 567890</p>
            <p id="preview-address" style="font-size:13px;margin:4px 0;color:#fff;">221B Baker Street, London, UK</p>
        </div>

        <!-- Skills -->
        <section id="preview-skills" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:2px solid rgba(255,255,255,0.5);text-transform:uppercase;color:#fff;">
                Skills
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Languages -->
        <section id="preview-languages" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:2px solid rgba(255,255,255,0.5);text-transform:uppercase;color:#fff;">
                Languages
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Hobbies -->
        <section id="preview-hobbies" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:2px solid rgba(255,255,255,0.5);text-transform:uppercase;color:#fff;">
                Hobbies & Interests
            </h3>
            <div class="preview-content"></div>
        </section>
    </aside>

    <!-- Main Content (White) -->
    <main class="resume-main" style="width:70%;background:#fff;padding:25px;color:#000;">

        <!-- Header -->
        <header id="preview-header" style="margin-bottom:25px;padding-bottom:10px;border-bottom:3px solid #1a73e8;">
            <h1 id="preview-name" style="margin:0;font-size:24px;font-weight:bold;color:#1a73e8;">JOHN DOE</h1>
            <h4 id="preview-title" style="margin:5px 0 0;font-size:15px;font-weight:normal;color:#333;">Data Scientist</h4>
        </header>

        <!-- Professional Summary -->
        <section id="preview-summary" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #ccc;text-transform:uppercase;color:#1a73e8;">
                Professional Summary
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Work Experience -->
        <section id="preview-experience" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #ccc;text-transform:uppercase;color:#1a73e8;">
                Work Experience
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Education -->
        <section id="preview-education" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #ccc;text-transform:uppercase;color:#1a73e8;">
                Education
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Projects -->
        <section id="preview-projects" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #ccc;text-transform:uppercase;color:#1a73e8;">
                Projects
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Certifications -->
        <section id="preview-certifications" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #ccc;text-transform:uppercase;color:#1a73e8;">
                Certifications
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Awards -->
        <section id="preview-awards" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #ccc;text-transform:uppercase;color:#1a73e8;">
                Awards
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Volunteer -->
        <section id="preview-volunteer" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #ccc;text-transform:uppercase;color:#1a73e8;">
                Volunteer Work
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Internships -->
        <section id="preview-internships" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #ccc;text-transform:uppercase;color:#1a73e8;">
                Internships
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Publications -->
        <section id="preview-publications" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #ccc;text-transform:uppercase;color:#1a73e8;">
                Publications / Conferences
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Affiliations -->
        <section id="preview-affiliations" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #ccc;text-transform:uppercase;color:#1a73e8;">
                Professional Affiliations
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- References -->
        <section id="preview-references" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #ccc;text-transform:uppercase;color:#1a73e8;">
                References
            </h3>
            <div class="preview-content"></div>
        </section>
    </main>
</div>
',
                'css'       => 'h1{font-size:28px;} h3{font-size:18px;}',
                'status'    => 'active',
            ]);


            // Fourth Template for Europe
            Template::create([
                'region_id' => $europe->id,
                'image'     => 'admin/assets/images/regions/eu4.png',
                'html'      => '<div class="resume-wrapper" style="max-width:1000px;margin:auto;font-family:Arial, sans-serif;border:1px solid #ddd;background:#fff;display:flex;">

  <!-- Left Column -->
  <aside style="width:65%;padding:25px;background:#fff;">

    <!-- Header -->
    <header style="margin-bottom:25px;">
      <div style="display:flex;align-items:center;gap:15px;">
        <div id="preview-photo" style="flex-shrink:0;">
          <img src="https://via.placeholder.com/120" alt="Profile Photo"
               style="width:120px;height:120px;border-radius:50%;border:2px solid #1a73e8;">
        </div>
        <div>
          <h1 id="preview-name" style="margin:0;font-size:26px;font-weight:bold;color:#1a73e8;">JOHN DOE</h1>
          <h4 id="preview-title" style="margin:5px 0 0;font-size:15px;font-weight:normal;color:#333;">Software Engineer</h4>
        </div>
      </div>
    </header>

    <!-- Professional Summary -->
    <section id="preview-summary" style="margin-bottom:25px;">
      <h3 style="font-size:14px;margin:0 0 8px;color:#1a73e8;text-transform:uppercase;">Professional Summary</h3>
      <div class="preview-content" style="font-size:13px;color:#444;"></div>
    </section>

    <!-- Work Experience -->
    <section id="preview-experience" style="margin-bottom:25px;">
      <h3 style="font-size:14px;margin:0 0 8px;color:#1a73e8;text-transform:uppercase;">Work Experience</h3>
      <div class="preview-content" style="font-size:13px;color:#444;"></div>
    </section>

    <!-- Education -->
    <section id="preview-education" style="margin-bottom:25px;">
      <h3 style="font-size:14px;margin:0 0 8px;color:#1a73e8;text-transform:uppercase;">Education</h3>
      <div class="preview-content" style="font-size:13px;color:#444;"></div>
    </section>

    <!-- Projects -->
    <section id="preview-projects" style="margin-bottom:25px;">
      <h3 style="font-size:14px;margin:0 0 8px;color:#1a73e8;text-transform:uppercase;">Projects</h3>
      <div class="preview-content" style="font-size:13px;color:#444;"></div>
    </section>

    <!-- Certifications -->
    <section id="preview-certifications" style="margin-bottom:25px;">
      <h3 style="font-size:14px;margin:0 0 8px;color:#1a73e8;text-transform:uppercase;">Certifications</h3>
      <div class="preview-content" style="font-size:13px;color:#444;"></div>
    </section>

    <!-- Awards -->
    <section id="preview-awards" style="margin-bottom:25px;">
      <h3 style="font-size:14px;margin:0 0 8px;color:#1a73e8;text-transform:uppercase;">Awards</h3>
      <div class="preview-content" style="font-size:13px;color:#444;"></div>
    </section>

    <!-- Volunteer -->
    <section id="preview-volunteer" style="margin-bottom:25px;">
      <h3 style="font-size:14px;margin:0 0 8px;color:#1a73e8;text-transform:uppercase;">Volunteer Work</h3>
      <div class="preview-content" style="font-size:13px;color:#444;"></div>
    </section>

    <!-- Internships -->
    <section id="preview-internships" style="margin-bottom:25px;">
      <h3 style="font-size:14px;margin:0 0 8px;color:#1a73e8;text-transform:uppercase;">Internships</h3>
      <div class="preview-content" style="font-size:13px;color:#444;"></div>
    </section>

    <!-- Publications -->
    <section id="preview-publications" style="margin-bottom:25px;">
      <h3 style="font-size:14px;margin:0 0 8px;color:#1a73e8;text-transform:uppercase;">Publications / Conferences</h3>
      <div class="preview-content" style="font-size:13px;color:#444;"></div>
    </section>
  </aside>

  <!-- Right Column -->
  <aside style="width:35%;padding:25px;background:#f7f9fc;border-left:1px solid #ddd;">

    <!-- Contact -->
    <section id="preview-contact" style="margin-bottom:20px;">
      <p id="preview-email" style="font-size:13px;margin:4px 0;color:#000;">john.doe@example.com</p>
      <p id="preview-phone" style="font-size:13px;margin:4px 0;color:#000;">+44 1234 567890</p>
      <p id="preview-address" style="font-size:13px;margin:4px 0;color:#000;">221B Baker Street, London, UK</p>
      <p id="preview-linkedin" style="font-size:13px;margin:4px 0;color:#000;">linkedin.com/in/johndoe</p>
    </section>

    <!-- Skills -->
<section id="preview-skills" style="margin-bottom:20px;">
  <h3 style="font-size:14px;margin:0 0 6px;text-transform:uppercase;color:#000;">Skills</h3>
  <div class="preview-content" style="color:#000;"></div>
</section>

<!-- Languages -->
<section id="preview-languages" style="margin-bottom:20px;">
  <h3 style="font-size:14px;margin:0 0 6px;text-transform:uppercase;color:#000;">Languages</h3>
  <div class="preview-content" style="color:#000;"></div>
</section>

<!-- Affiliations -->
<section id="preview-affiliations" style="margin-bottom:20px;">
  <h3 style="font-size:14px;margin:0 0 6px;text-transform:uppercase;color:#000;">Professional Affiliations</h3>
  <div class="preview-content" style="color:#000;"></div>
</section>

<!-- Hobbies -->
<section id="preview-hobbies" style="margin-bottom:20px;">
  <h3 style="font-size:14px;margin:0 0 6px;text-transform:uppercase;color:#000;">Hobbies & Interests</h3>
  <div class="preview-content" style="color:#000;"></div>
</section>

<!-- References -->
<section id="preview-references">
  <h3 style="font-size:14px;margin:0 0 6px;text-transform:uppercase;color:#000;">References</h3>
  <p style="font-size:13px;color:#000;">Available upon request</p>
</section>

  </aside>
</div>
',
                'css'       => '',
                'status'    => 'active',
            ]);


            // Fifth Template for Europe
            Template::create([
                'region_id' => $europe->id,
                'image'     => 'admin/assets/images/regions/eu5.png',
                'html'      => '<div class="resume-wrapper" style="max-width:1000px;margin:auto;font-family:Arial, sans-serif;border:1px solid #ddd;background:#fff;">

  <!-- Header Section -->
  <div style="background:#028A74;color:#fff;padding:25px;display:flex;justify-content:space-between;align-items:center;">
    <div>
      <h1 id="preview-name" style="margin:0;font-size:28px;font-weight:bold;">JOHN DOE</h1>
      <p id="preview-title" style="margin:5px 0 10px;font-size:15px;">Software Engineer Specializing in AI & Data Solutions</p>
      <p style="font-size:13px;margin:0;">
        <span id="preview-phone">+44 1234 567890</span>
        <span id="preview-email">john.doe@example.com</span>
      </p>
      <p style="font-size:13px;margin:0;">
        <span id="preview-address">221B Baker Street, London, UK</span>
      </p>
    </div>
    <div id="preview-photo">
      <img src="https://via.placeholder.com/120" alt="Profile Photo"
           style="width:120px;height:120px;border-radius:50%;border:3px solid #fff;">
    </div>
  </div>

  <!-- Body Section -->
  <div style="display:flex;gap:20px;padding:25px;">

    <!-- Left Column -->
    <div style="width:65%;">

      <!-- Professional Summary -->
      <section id="preview-summary" style="margin-bottom:25px;">
        <h3 style="font-size:14px;color:#028A74;text-transform:uppercase;border-bottom:1px solid #ccc;padding-bottom:3px;">
          Professional Summary
        </h3>
        <div class="preview-content" style="font-size:13px;color:#444;"></div>
      </section>

      <!-- Work Experience -->
      <section id="preview-experience" style="margin-bottom:25px;">
        <h3 style="font-size:14px;color:#028A74;text-transform:uppercase;border-bottom:1px solid #ccc;padding-bottom:3px;">
          Work Experience
        </h3>
        <div class="preview-content" style="font-size:13px;color:#444;"></div>
      </section>

      <!-- Education -->
      <section id="preview-education" style="margin-bottom:25px;">
        <h3 style="font-size:14px;color:#028A74;text-transform:uppercase;border-bottom:1px solid #ccc;padding-bottom:3px;">
          Education
        </h3>
        <div class="preview-content" style="font-size:13px;color:#444;"></div>
      </section>

      <!-- Projects -->
      <section id="preview-projects" style="margin-bottom:25px;">
        <h3 style="font-size:14px;color:#028A74;text-transform:uppercase;border-bottom:1px solid #ccc;padding-bottom:3px;">
          Projects
        </h3>
        <div class="preview-content" style="font-size:13px;color:#444;"></div>
      </section>

      <!-- Certifications -->
      <section id="preview-certifications" style="margin-bottom:25px;">
        <h3 style="font-size:14px;color:#028A74;text-transform:uppercase;border-bottom:1px solid #ccc;padding-bottom:3px;">
          Certifications
        </h3>
        <div class="preview-content" style="font-size:13px;color:#444;"></div>
      </section>

      <!-- Awards -->
      <section id="preview-awards" style="margin-bottom:25px;">
        <h3 style="font-size:14px;color:#028A74;text-transform:uppercase;border-bottom:1px solid #ccc;padding-bottom:3px;">
          Awards
        </h3>
        <div class="preview-content" style="font-size:13px;color:#444;"></div>
      </section>

      <!-- Volunteer -->
      <section id="preview-volunteer" style="margin-bottom:25px;">
        <h3 style="font-size:14px;color:#028A74;text-transform:uppercase;border-bottom:1px solid #ccc;padding-bottom:3px;">
          Volunteer Work
        </h3>
        <div class="preview-content" style="font-size:13px;color:#444;"></div>
      </section>

      <!-- Internships -->
      <section id="preview-internships" style="margin-bottom:25px;">
        <h3 style="font-size:14px;color:#028A74;text-transform:uppercase;border-bottom:1px solid #ccc;padding-bottom:3px;">
          Internships
        </h3>
        <div class="preview-content" style="font-size:13px;color:#444;"></div>
      </section>

      <!-- Publications -->
      <section id="preview-publications" style="margin-bottom:25px;">
        <h3 style="font-size:14px;color:#028A74;text-transform:uppercase;border-bottom:1px solid #ccc;padding-bottom:3px;">
          Publications / Conferences
        </h3>
        <div class="preview-content" style="font-size:13px;color:#444;"></div>
      </section>
    </div>

    <!-- Right Column -->
    <div style="width:35%;">

      <!-- Skills -->
      <section id="preview-skills" style="margin-bottom:20px;">
        <h3 style="font-size:14px;color:#028A74;text-transform:uppercase;border-bottom:1px solid #ccc;padding-bottom:3px;">
          Skills
        </h3>
        <div class="preview-content" style="font-size:13px;color:#444;"></div>
      </section>

      <!-- Languages -->
      <section id="preview-languages" style="margin-bottom:20px;">
        <h3 style="font-size:14px;color:#028A74;text-transform:uppercase;border-bottom:1px solid #ccc;padding-bottom:3px;">
          Languages
        </h3>
        <div class="preview-content" style="font-size:13px;color:#444;"></div>
      </section>

      <!-- Affiliations -->
      <section id="preview-affiliations" style="margin-bottom:20px;">
        <h3 style="font-size:14px;color:#028A74;text-transform:uppercase;border-bottom:1px solid #ccc;padding-bottom:3px;">
          Professional Affiliations
        </h3>
        <div class="preview-content" style="font-size:13px;color:#444;"></div>
      </section>

      <!-- Hobbies -->
      <section id="preview-hobbies" style="margin-bottom:20px;">
        <h3 style="font-size:14px;color:#028A74;text-transform:uppercase;border-bottom:1px solid #ccc;padding-bottom:3px;">
          Hobbies & Interests
        </h3>
        <div class="preview-content" style="font-size:13px;color:#444;"></div>
      </section>

        <!-- References -->
        <section id="preview-references">
        <h3 style="font-size:14px;color:#028A74;text-transform:uppercase;border-bottom:1px solid #ccc;padding-bottom:3px;">
          References
        </h3>
        <p class="preview-content" style="font-size:13px;color:#444 !important; background:transparent !important; margin:0;">
            Available upon request
        </p>
        </section>
    </div>
  </div>
</div>
',
                'css'       => '',
                'status'    => 'active',
            ]);


            // Sixth Template for Europe
            Template::create([
                'region_id' => $europe->id,
                'image'     => 'admin/assets/images/regions/eu6.png',
                'html'      => '<div class="resume-wrapper" style="max-width:1000px;margin:auto;border:1px solid #ddd;font-family:Arial, sans-serif;background:#fff;">

  <!-- Header -->
  <div style="background:#3A4C57;color:#fff;text-align:center;padding:50px 20px 80px;position:relative;">
  <h1 id="preview-name" style="margin:0;font-size:26px;font-weight:bold;">JOHN DOE</h1>
  <p id="preview-title" style="margin:5px 0;font-size:15px;">Software Engineer – AI & Data Solutions</p>
  <p style="font-size:13px;margin:0;">
    <span id="preview-phone">+44 1234 567890</span>
    <span id="preview-email">john.doe@example.com</span>
    <span id="preview-address">221B Baker Street, London, UK</span>
  </p>

  <!-- ✅ Image wrapper for runtime update -->
  <div id="preview-photo"
       style="position:absolute;left:50%;bottom:-60px;transform:translateX(-50%);">
    <img src="https://via.placeholder.com/120" alt="Profile Photo"
         style="width:120px;height:120px;border-radius:50%;border:4px solid #fff;">
  </div>
</div>


  <!-- Body -->
  <div style="display:flex;gap:20px;padding:70px 25px 25px;">

    <!-- Left Column -->
    <div style="width:35%;">

      <!--Professional Summary  -->
      <section style="margin-bottom:20px;">
        <h3 style="font-size:14px;color:#3A4C57;border-bottom:1px solid #ccc;padding-bottom:4px;">Professional Summary</h3>
        <p id="preview-summary" style="font-size:13px;color:#444;"></p>
      </section>

      <!-- Skills -->
      <section style="margin-bottom:20px;">
        <h3 style="font-size:14px;color:#3A4C57;border-bottom:1px solid #ccc;padding-bottom:4px;">Skills</h3>
        <div id="preview-skills" style="font-size:13px;color:#444;"></div>
      </section>

      <!-- Languages -->
      <section style="margin-bottom:20px;">
        <h3 style="font-size:14px;color:#3A4C57;border-bottom:1px solid #ccc;padding-bottom:4px;">Languages</h3>
        <div id="preview-languages" style="font-size:13px;color:#444;"></div>
      </section>

      <!-- Awards -->
      <section style="margin-bottom:20px;">
        <h3 style="font-size:14px;color:#3A4C57;border-bottom:1px solid #ccc;padding-bottom:4px;">Awards</h3>
        <div id="preview-awards" style="font-size:13px;color:#444;"></div>
      </section>

      <!-- Hobbies -->
      <section style="margin-bottom:20px;">
        <h3 style="font-size:14px;color:#3A4C57;border-bottom:1px solid #ccc;padding-bottom:4px;">Hobbies & Interests</h3>
        <div id="preview-hobbies" style="font-size:13px;color:#444;"></div>
      </section>
    </div>

    <!-- Right Column -->
    <div style="width:65%;">

      <!-- Work Experience -->
      <section style="margin-bottom:20px;">
        <h3 style="font-size:14px;color:#3A4C57;border-bottom:1px solid #ccc;padding-bottom:4px;">Work Experience</h3>
        <div id="preview-experience" style="font-size:13px;color:#444;"></div>
      </section>

      <!-- Education -->
      <section style="margin-bottom:20px;">
        <h3 style="font-size:14px;color:#3A4C57;border-bottom:1px solid #ccc;padding-bottom:4px;">Education</h3>
        <div id="preview-education" style="font-size:13px;color:#444;"></div>
      </section>

      <!-- Projects -->
      <section style="margin-bottom:20px;">
        <h3 style="font-size:14px;color:#3A4C57;border-bottom:1px solid #ccc;padding-bottom:4px;">Projects</h3>
        <div id="preview-projects" style="font-size:13px;color:#444;"></div>
      </section>

      <!-- Certifications -->
      <section style="margin-bottom:20px;">
        <h3 style="font-size:14px;color:#3A4C57;border-bottom:1px solid #ccc;padding-bottom:4px;">Certifications</h3>
        <div id="preview-certifications" style="font-size:13px;color:#444;"></div>
      </section>

      <!-- Volunteer -->
      <section style="margin-bottom:20px;">
        <h3 style="font-size:14px;color:#3A4C57;border-bottom:1px solid #ccc;padding-bottom:4px;">Volunteer Work</h3>
        <div id="preview-volunteer" style="font-size:13px;color:#444;"></div>
      </section>

      <!-- Internships -->
      <section style="margin-bottom:20px;">
        <h3 style="font-size:14px;color:#3A4C57;border-bottom:1px solid #ccc;padding-bottom:4px;">Internships</h3>
        <div id="preview-internships" style="font-size:13px;color:#444;"></div>
      </section>

      <!-- Publications -->
      <section style="margin-bottom:20px;">
        <h3 style="font-size:14px;color:#3A4C57;border-bottom:1px solid #ccc;padding-bottom:4px;">Publications / Conferences</h3>
        <div id="preview-publications" style="font-size:13px;color:#444;"></div>
      </section>

      <!-- Affiliations -->
      <section style="margin-bottom:20px;">
        <h3 style="font-size:14px;color:#3A4C57;border-bottom:1px solid #ccc;padding-bottom:4px;">Professional Affiliations</h3>
        <div id="preview-affiliations" style="font-size:13px;color:#444;"></div>
      </section>

      <!-- References -->
        <section id="preview-references">
        <h3 style="font-size:14px;color:#3A4C57;border-bottom:1px solid #ccc;padding-bottom:4px;">References</h3>
        <div class="preview-content" style="font-size:13px;color:#444;"></div>
        </section>


    </div>
  </div>
</div>
',
                'css'       => '',
                'status'    => 'active',
            ]);


            // Seventh Template for Europe
            Template::create([
                'region_id' => $europe->id,
                'image'     => 'admin/assets/images/regions/eu7.png',
                'html'      => '<div class="resume-wrapper" style="max-width:1000px;margin:auto;border:1px solid #ddd;font-family:Arial, sans-serif;background:#fff;">

  <!-- Header -->
  <div style="display:flex;justify-content:space-between;align-items:center;background:#3A87BD;color:#fff;padding:20px;">
    <div>
      <h1 id="preview-name" style="margin:0;font-size:28px;font-weight:bold;">JOHN DOE</h1>
      <p id="preview-title" style="margin:5px 0 10px;font-size:15px;">Software Engineer – AI & Data Solutions</p>
      <p style="font-size:13px;margin:0;">
        <span id="preview-phone">+44 1234 567890</span>
        <span id="preview-email">john.doe@example.com</span>
      </p>
      <p style="font-size:13px;margin:0;">
        <span id="preview-address">221B Baker Street, London, UK</span>
      </p>
    </div>
    <div id="preview-photo">
      <img src="https://via.placeholder.com/120" alt="Profile Photo"
           style="width:120px;height:120px;border-radius:50%;border:3px solid #fff;">
    </div>
  </div>

  <!-- Body -->
  <div style="padding:20px;">

    <!-- Professional Summary -->
    <section style="margin-bottom:20px;">
      <div style="background:#3A87BD;color:#fff;padding:6px 12px;font-size:14px;font-weight:bold;">
        Professional Summary
      </div>
      <div id="preview-summary" style="padding:10px;font-size:13px;color:#444;"></div>
    </section>

    <!-- Work Experience -->
    <section style="margin-bottom:20px;">
      <div style="background:#3A87BD;color:#fff;padding:6px 12px;font-size:14px;font-weight:bold;">
        Work Experience
      </div>
      <div id="preview-experience" style="padding:10px;font-size:13px;color:#444;"></div>
    </section>

    <!-- Education -->
    <section style="margin-bottom:20px;">
      <div style="background:#3A87BD;color:#fff;padding:6px 12px;font-size:14px;font-weight:bold;">
        Education
      </div>
      <div id="preview-education" style="padding:10px;font-size:13px;color:#444;"></div>
    </section>

    <!-- Skills -->
    <section style="margin-bottom:20px;">
      <div style="background:#3A87BD;color:#fff;padding:6px 12px;font-size:14px;font-weight:bold;">
        Skills
      </div>
      <div id="preview-skills" style="padding:10px;font-size:13px;color:#444;"></div>
    </section>

    <!-- Languages -->
    <section style="margin-bottom:20px;">
      <div style="background:#3A87BD;color:#fff;padding:6px 12px;font-size:14px;font-weight:bold;">
        Languages
      </div>
      <div id="preview-languages" style="padding:10px;font-size:13px;color:#444;"></div>
    </section>

    <!-- Projects -->
    <section style="margin-bottom:20px;">
      <div style="background:#3A87BD;color:#fff;padding:6px 12px;font-size:14px;font-weight:bold;">
        Projects
      </div>
      <div id="preview-projects" style="padding:10px;font-size:13px;color:#444;"></div>
    </section>

    <!-- Certifications -->
    <section style="margin-bottom:20px;">
      <div style="background:#3A87BD;color:#fff;padding:6px 12px;font-size:14px;font-weight:bold;">
        Certifications
      </div>
      <div id="preview-certifications" style="padding:10px;font-size:13px;color:#444;"></div>
    </section>

    <!-- Awards -->
    <section style="margin-bottom:20px;">
      <div style="background:#3A87BD;color:#fff;padding:6px 12px;font-size:14px;font-weight:bold;">
        Awards
      </div>
      <div id="preview-awards" style="padding:10px;font-size:13px;color:#444;"></div>
    </section>

    <!-- Volunteer Work -->
    <section style="margin-bottom:20px;">
      <div style="background:#3A87BD;color:#fff;padding:6px 12px;font-size:14px;font-weight:bold;">
        Volunteer Work
      </div>
      <div id="preview-volunteer" style="padding:10px;font-size:13px;color:#444;"></div>
    </section>

    <!-- Internships -->
    <section style="margin-bottom:20px;">
      <div style="background:#3A87BD;color:#fff;padding:6px 12px;font-size:14px;font-weight:bold;">
        Internships
      </div>
      <div id="preview-internships" style="padding:10px;font-size:13px;color:#444;"></div>
    </section>

    <!-- Publications / Conferences -->
    <section style="margin-bottom:20px;">
      <div style="background:#3A87BD;color:#fff;padding:6px 12px;font-size:14px;font-weight:bold;">
        Publications / Conferences
      </div>
      <div id="preview-publications" style="padding:10px;font-size:13px;color:#444;"></div>
    </section>

    <!-- Professional Affiliations -->
    <section style="margin-bottom:20px;">
      <div style="background:#3A87BD;color:#fff;padding:6px 12px;font-size:14px;font-weight:bold;">
        Professional Affiliations
      </div>
      <div id="preview-affiliations" style="padding:10px;font-size:13px;color:#444;"></div>
    </section>

    <!-- Hobbies -->
    <section style="margin-bottom:20px;">
      <div style="background:#3A87BD;color:#fff;padding:6px 12px;font-size:14px;font-weight:bold;">
        Hobbies & Interests
      </div>
      <div id="preview-hobbies" style="padding:10px;font-size:13px;color:#444;"></div>
    </section>

    <!-- References -->
    <section style="margin-bottom:20px;">
      <div style="background:#3A87BD;color:#fff;padding:6px 12px;font-size:14px;font-weight:bold;">
        References
      </div>
      <div id="preview-references" style="padding:10px;font-size:13px;color:#444;"></div>
    </section>

  </div>
</div>
',
                'css'       => '',
                'status'    => 'active',
            ]);


            // Eighth Template for Europe
            Template::create([
                'region_id' => $europe->id,
                'image'     => 'admin/assets/images/regions/eu8.png',
                'html'      => '<div style="max-width:1000px;margin:auto;border:1px solid #ddd;font-family:Arial, sans-serif;background:#fff;">

  <!-- Header -->
  <div style="display:flex;justify-content:space-between;align-items:center;padding:25px;background:#f5e7dc;">
    <div>
      <h1 id="preview-name" style="margin:0;font-size:28px;font-weight:bold;color:#333;">JOHN DOE</h1>
      <p id="preview-title" style="margin:5px 0 10px;font-size:16px;color:#555;">Software Engineer – AI & Data Solutions</p>
      <p style="font-size:14px;margin:0;color:#444;">
        <span id="preview-phone">+44 1234 567890</span>
        <span id="preview-email">john.doe@example.com</span>
        <span id="preview-address">221B Baker Street, London, UK</span>
      </p>
    </div>
    <div id="preview-photo">
      <img src="https://via.placeholder.com/120" alt="Profile Photo"
           style="width:120px;height:120px;border-radius:50%;object-fit:cover;">
    </div>
  </div>

  <!-- Body -->
  <div style="display:flex;">

    <!-- Left Column -->
    <div style="width:35%;background:#f5e7dc;padding:20px;">

      <!-- Professional Summary -->
      <section style="margin-bottom:20px;">
        <h3 style="font-size:16px;font-weight:bold;margin-bottom:8px;color:#333;">Professional Summary</h3>
        <p id="preview-summary" style="font-size:14px;color:#444;"></p>
      </section>

      <!-- Skills -->
      <section style="margin-bottom:20px;">
        <h3 style="font-size:16px;font-weight:bold;margin-bottom:8px;color:#333;">Skills</h3>
        <div id="preview-skills" style="font-size:14px;color:#444;"></div>
      </section>

      <!-- Languages -->
      <section style="margin-bottom:20px;">
        <h3 style="font-size:16px;font-weight:bold;margin-bottom:8px;color:#333;">Languages</h3>
        <div id="preview-languages" style="font-size:14px;color:#444;"></div>
      </section>

      <!-- Hobbies -->
      <section style="margin-bottom:20px;">
        <h3 style="font-size:16px;font-weight:bold;margin-bottom:8px;color:#333;">Hobbies & Interests</h3>
        <div id="preview-hobbies" style="font-size:14px;color:#444;"></div>
      </section>
    </div>

    <!-- Right Column -->
    <div style="width:65%;background:#fff;padding:20px;">

      <!-- Education -->
      <section style="margin-bottom:20px;">
        <h3 style="font-size:16px;font-weight:bold;margin-bottom:8px;color:#333;">Education</h3>
        <div id="preview-education" style="font-size:14px;color:#444;"></div>
      </section>

      <!-- Work Experience -->
      <section style="margin-bottom:20px;">
        <h3 style="font-size:16px;font-weight:bold;margin-bottom:8px;color:#333;">Work Experience</h3>
        <div id="preview-experience" style="font-size:14px;color:#444;"></div>
      </section>

      <!-- Projects -->
      <section style="margin-bottom:20px;">
        <h3 style="font-size:16px;font-weight:bold;margin-bottom:8px;color:#333;">Projects</h3>
        <div id="preview-projects" style="font-size:14px;color:#444;"></div>
      </section>

      <!-- Certifications -->
      <section style="margin-bottom:20px;">
        <h3 style="font-size:16px;font-weight:bold;margin-bottom:8px;color:#333;">Certifications</h3>
        <div id="preview-certifications" style="font-size:14px;color:#444;"></div>
      </section>

      <!-- Awards -->
      <section style="margin-bottom:20px;">
        <h3 style="font-size:16px;font-weight:bold;margin-bottom:8px;color:#333;">Awards</h3>
        <div id="preview-awards" style="font-size:14px;color:#444;"></div>
      </section>

      <!-- Volunteer Work -->
      <section style="margin-bottom:20px;">
        <h3 style="font-size:16px;font-weight:bold;margin-bottom:8px;color:#333;">Volunteer Work</h3>
        <div id="preview-volunteer" style="font-size:14px;color:#444;"></div>
      </section>

      <!-- Internships -->
      <section style="margin-bottom:20px;">
        <h3 style="font-size:16px;font-weight:bold;margin-bottom:8px;color:#333;">Internships</h3>
        <div id="preview-internships" style="font-size:14px;color:#444;"></div>
      </section>

      <!-- Publications -->
      <section style="margin-bottom:20px;">
        <h3 style="font-size:16px;font-weight:bold;margin-bottom:8px;color:#333;">Publications / Conferences</h3>
        <div id="preview-publications" style="font-size:14px;color:#444;"></div>
      </section>

      <!-- Professional Affiliations -->
      <section style="margin-bottom:20px;">
        <h3 style="font-size:16px;font-weight:bold;margin-bottom:8px;color:#333;">Professional Affiliations</h3>
        <div id="preview-affiliations" style="font-size:14px;color:#444;"></div>
      </section>

      <!-- References -->
      <section style="margin-bottom:20px;">
        <h3 style="font-size:16px;font-weight:bold;margin-bottom:8px;color:#333;">References</h3>
        <div id="preview-references" style="font-size:14px;color:#444;"></div>
      </section>
    </div>
  </div>
</div>
',
                'css'       => '',
                'status'    => 'active',
            ]);


            // Ninth Template for Europe
            Template::create([
                'region_id' => $europe->id,
                'image'     => 'admin/assets/images/regions/eu9.png',
                'html'      => '<div style="max-width:1000px;margin:auto;border:1px solid #ddd;font-family:Arial, sans-serif;display:flex;flex-direction:column;background:#fff;">

  <!-- Header -->
  <header style="background:#1c2d3c;color:#fff;padding:20px;display:flex;align-items:center;justify-content:space-between;">
    <div>
      <p style="margin:0;font-size:12px;">
        <span id="preview-phone">+32 777 45 98</span>
        <span id="preview-email">info@email.com</span>
        <span id="preview-address">Brussels, Belgium</span>
      </p>
      <h1 id="preview-name" style="margin:5px 0 0;font-size:28px;font-weight:bold;">ZACHARY POWELL</h1>
      <h4 id="preview-title" style="margin:0;font-size:15px;font-weight:normal;">Chief Financial Officer (CFO)</h4>
    </div>
    <div id="preview-photo">
      <img src="https://via.placeholder.com/120" alt="Profile Photo"
           style="width:120px;height:120px;border-radius:50%;border:2px solid #fff;object-fit:cover;">
    </div>
  </header>

  <!-- Body -->
  <div style="display:flex;background:#fff;">

    <!-- Left Column -->
    <aside style="width:65%;padding:25px;">

      <!-- Professional Summary -->
      <section style="margin-bottom:25px;">
        <h3 style="font-size:14px;margin:0 0 8px;color:#1c2d3c;text-transform:uppercase;">Professional Summary</h3>
        <div id="preview-summary" style="font-size:13px;color:#333;line-height:1.5;"></div>
      </section>

      <!-- Work Experience -->
      <section style="margin-bottom:25px;">
        <h3 style="font-size:14px;margin:0 0 8px;color:#1c2d3c;text-transform:uppercase;">Work Experience</h3>
        <div id="preview-experience" style="font-size:13px;color:#333;"></div>
      </section>

      <!-- Education -->
      <section style="margin-bottom:25px;">
        <h3 style="font-size:14px;margin:0 0 8px;color:#1c2d3c;text-transform:uppercase;">Education</h3>
        <div id="preview-education" style="font-size:13px;color:#333;"></div>
      </section>

      <!-- Projects -->
      <section style="margin-bottom:25px;">
        <h3 style="font-size:14px;margin:0 0 8px;color:#1c2d3c;text-transform:uppercase;">Projects</h3>
        <div id="preview-projects" style="font-size:13px;color:#333;"></div>
      </section>

      <!-- Certifications -->
      <section style="margin-bottom:25px;">
        <h3 style="font-size:14px;margin:0 0 8px;color:#1c2d3c;text-transform:uppercase;">Certifications</h3>
        <div id="preview-certifications" style="font-size:13px;color:#333;"></div>
      </section>

      <!-- Awards -->
      <section style="margin-bottom:25px;">
        <h3 style="font-size:14px;margin:0 0 8px;color:#1c2d3c;text-transform:uppercase;">Awards</h3>
        <div id="preview-awards" style="font-size:13px;color:#333;"></div>
      </section>

      <!-- Volunteer -->
      <section style="margin-bottom:25px;">
        <h3 style="font-size:14px;margin:0 0 8px;color:#1c2d3c;text-transform:uppercase;">Volunteer Work</h3>
        <div id="preview-volunteer" style="font-size:13px;color:#333;"></div>
      </section>

      <!-- Internships -->
      <section style="margin-bottom:25px;">
        <h3 style="font-size:14px;margin:0 0 8px;color:#1c2d3c;text-transform:uppercase;">Internships</h3>
        <div id="preview-internships" style="font-size:13px;color:#333;"></div>
      </section>

      <!-- Publications -->
      <section style="margin-bottom:25px;">
        <h3 style="font-size:14px;margin:0 0 8px;color:#1c2d3c;text-transform:uppercase;">Publications / Conferences</h3>
        <div id="preview-publications" style="font-size:13px;color:#333;"></div>
      </section>
    </aside>

    <!-- Right Column -->
    <aside style="width:35%;padding:25px;background:#f7f9fc;border-left:1px solid #ddd;">

      <!-- Skills -->
      <section style="margin-bottom:20px;">
        <h3 style="font-size:14px;margin:0 0 6px;text-transform:uppercase;color:#1c2d3c;">Skills</h3>
        <div id="preview-skills" style="font-size:13px;color:#333;"></div>
      </section>

      <!-- Languages -->
      <section style="margin-bottom:20px;">
        <h3 style="font-size:14px;margin:0 0 6px;text-transform:uppercase;color:#1c2d3c;">Languages</h3>
        <div id="preview-languages" style="font-size:13px;color:#333;"></div>
      </section>

      <!-- Affiliations -->
      <section style="margin-bottom:20px;">
        <h3 style="font-size:14px;margin:0 0 6px;text-transform:uppercase;color:#1c2d3c;">Professional Affiliations</h3>
        <div id="preview-affiliations" style="font-size:13px;color:#333;"></div>
      </section>

      <!-- Hobbies -->
      <section style="margin-bottom:20px;">
        <h3 style="font-size:14px;margin:0 0 6px;text-transform:uppercase;color:#1c2d3c;">Hobbies & Interests</h3>
        <div id="preview-hobbies" style="font-size:13px;color:#333;"></div>
      </section>

      <!-- References -->
      <section>
        <h3 style="font-size:14px;margin:0 0 6px;text-transform:uppercase;color:#1c2d3c;">References</h3>
        <div id="preview-references" style="font-size:13px;color:#333;"></div>
      </section>
    </aside>
  </div>
</div>
',
                'css'       => '',
                'status'    => 'active',
            ]);


            // Tenth Template for Europe
            Template::create([
                'region_id' => $europe->id,
                'image'     => 'admin/assets/images/regions/eu10.png',
                'html'      => '<div style="max-width:1000px;margin:auto;border:1px solid #ddd;font-family:Arial, sans-serif;display:flex;background:#fff;">

  <!-- Left Sidebar -->
  <aside style="width:35%;background:#f1f3f6;padding:20px;display:flex;flex-direction:column;align-items:center;">

    <!-- Photo -->
    <div id="preview-photo" style="margin-bottom:20px;">
      <img src="https://via.placeholder.com/150" alt="Profile Photo"
           style="width:150px;height:150px;border-radius:8px;object-fit:cover;">
    </div>

    <!-- Education -->
    <section style="margin-bottom:25px;width:100%;">
      <h3 style="font-size:14px;font-weight:bold;margin-bottom:8px;color:#1c2d3c;text-transform:uppercase;">Education</h3>
      <div id="preview-education" style="font-size:13px;color:#333;"></div>
    </section>

    <!-- Skills -->
    <section style="margin-bottom:25px;width:100%;">
      <h3 style="font-size:14px;font-weight:bold;margin-bottom:8px;color:#1c2d3c;text-transform:uppercase;">Skills</h3>
      <div id="preview-skills" style="font-size:13px;color:#333;"></div>
    </section>

    <!-- Languages -->
    <section style="margin-bottom:25px;width:100%;">
      <h3 style="font-size:14px;font-weight:bold;margin-bottom:8px;color:#1c2d3c;text-transform:uppercase;">Languages</h3>
      <div id="preview-languages" style="font-size:13px;color:#333;"></div>
    </section>

    <!-- Hobbies -->
    <section style="margin-bottom:25px;width:100%;">
      <h3 style="font-size:14px;font-weight:bold;margin-bottom:8px;color:#1c2d3c;text-transform:uppercase;">Hobbies & Interests</h3>
      <div id="preview-hobbies" style="font-size:13px;color:#333;"></div>
    </section>
  </aside>

  <!-- Main Column -->
  <main style="width:65%;background:#fff;display:flex;flex-direction:column;">

    <!-- Header / Name -->
    <div style="background:#1c2d3c;color:#fff;padding:25px;text-align:center;">
      <h1 id="preview-name" style="margin:0;font-size:28px;font-weight:bold;">Sophie Lefèvre</h1>
      <h4 id="preview-title" style="margin:5px 0 0;font-size:15px;font-weight:normal;">Front-End Developer</h4>
      <p style="margin:8px 0 0;font-size:13px;">
        <span id="preview-phone">+33 123 456 789</span>
        <span id="preview-email">sophie.lefevre@email.com</span>
        <span id="preview-address">Paris, France</span>
      </p>
    </div>

    <!-- Professional Summary -->
    <section style="padding:20px;background:#eef2f6;">
      <h3 style="font-size:14px;font-weight:bold;margin-bottom:8px;color:#1c2d3c;text-transform:uppercase;">Professional Summary</h3>
      <div id="preview-summary" style="font-size:13px;color:#333;line-height:1.5;"></div>
    </section>

    <!-- Work Experience -->
    <section style="padding:20px;">
      <h3 style="font-size:14px;font-weight:bold;margin-bottom:8px;color:#1c2d3c;text-transform:uppercase;">Work Experience</h3>
      <div id="preview-experience" style="font-size:13px;color:#333;"></div>
    </section>

    <!-- Projects -->
    <section style="padding:20px;">
      <h3 style="font-size:14px;font-weight:bold;margin-bottom:8px;color:#1c2d3c;text-transform:uppercase;">Projects</h3>
      <div id="preview-projects" style="font-size:13px;color:#333;"></div>
    </section>

    <!-- Certifications -->
    <section style="padding:20px;">
      <h3 style="font-size:14px;font-weight:bold;margin-bottom:8px;color:#1c2d3c;text-transform:uppercase;">Certifications</h3>
      <div id="preview-certifications" style="font-size:13px;color:#333;"></div>
    </section>

    <!-- Awards -->
    <section style="padding:20px;">
      <h3 style="font-size:14px;font-weight:bold;margin-bottom:8px;color:#1c2d3c;text-transform:uppercase;">Awards</h3>
      <div id="preview-awards" style="font-size:13px;color:#333;"></div>
    </section>

    <!-- Volunteer -->
    <section style="padding:20px;">
      <h3 style="font-size:14px;font-weight:bold;margin-bottom:8px;color:#1c2d3c;text-transform:uppercase;">Volunteer Work</h3>
      <div id="preview-volunteer" style="font-size:13px;color:#333;"></div>
    </section>

    <!-- Internships -->
    <section style="padding:20px;">
      <h3 style="font-size:14px;font-weight:bold;margin-bottom:8px;color:#1c2d3c;text-transform:uppercase;">Internships</h3>
      <div id="preview-internships" style="font-size:13px;color:#333;"></div>
    </section>

    <!-- Publications -->
    <section style="padding:20px;">
      <h3 style="font-size:14px;font-weight:bold;margin-bottom:8px;color:#1c2d3c;text-transform:uppercase;">Publications / Conferences</h3>
      <div id="preview-publications" style="font-size:13px;color:#333;"></div>
    </section>

    <!-- Affiliations -->
    <section style="padding:20px;">
      <h3 style="font-size:14px;font-weight:bold;margin-bottom:8px;color:#1c2d3c;text-transform:uppercase;">Professional Affiliations</h3>
      <div id="preview-affiliations" style="font-size:13px;color:#333;"></div>
    </section>

    <!-- References -->
    <section style="padding:20px;">
      <h3 style="font-size:14px;font-weight:bold;margin-bottom:8px;color:#1c2d3c;text-transform:uppercase;">References</h3>
      <div id="preview-references" style="font-size:13px;color:#333;"></div>
    </section>
  </main>
</div>
',
                'css'       => '',
                'status'    => 'active',
            ]);
        }


        // ========== Asia ==========
        $asia = Region::where('name', 'Asia')->first();
        if ($asia) {
            // First Template
            Template::create([
                'region_id' => $asia->id,
                'image'     => 'admin/assets/images/regions/asia1.png',
                'html'      => '<div class="resume-wrapper" style="max-width:900px;margin:auto;border:1px solid #ddd;font-family:Arial, sans-serif;background:#fff;color:#000;">

    <!-- Header -->
    <header style="display:flex;justify-content:space-between;align-items:center;padding:20px;">
        <div>
            <h1 id="preview-name" style="margin:0;font-size:26px;font-weight:bold;color:#111;">Your Name</h1>
            <h4 id="preview-title" style="margin:5px 0 0;font-size:15px;font-weight:normal;color:#000;">
             Software Engineer
            </h4>
            <p id="preview-address" style="margin:4px 0;font-size:13px;color:#444;">123 Your Street, Your City, ST 12345</p>
            <p id="preview-phone" style="margin:4px 0;font-size:13px;color:#444;">+91 98765 43210</p>
            <p id="preview-email" style="margin:4px 0;font-size:13px;color:#444;">youremail@example.com</p>
        </div>
        <div id="preview-photo" style="text-align:right;">
            <img src="https://via.placeholder.com/120" alt="Profile Photo"
                 style="width:120px;height:120px;border-radius:6px;border:1px solid #ccc;">
        </div>
    </header>

    <hr style="border:none;border-top:1px solid #ccc;margin:0 20px;">

    <main style="padding:20px;">

        <!-- Career Objective / Summary -->
        <section id="preview-objective" style="margin-bottom:15px;">
            <h3 style="font-size:14px;margin:0 0 6px;
                    border-bottom:1px solid #ccc;
                    text-transform:uppercase;color:#000;">
                Career Objective
            </h3>
            <div class="preview-content" style="color:#000;">
                <!-- JS yahan dynamically career objective inject karega -->
            </div>
        </section>


        <!-- Work Experience -->
        <section id="preview-experience" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 8px;color:#004080;text-transform:uppercase;">Work Experience</h3>
            <div class="preview-content"></div>
        </section>

        <!-- Education -->
        <section id="preview-education" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 8px;color:#004080;text-transform:uppercase;">Education</h3>
            <div class="preview-content"></div>
        </section>

        <!-- Skills -->
        <section id="preview-skills" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 8px;color:#004080;text-transform:uppercase;">Skills</h3>
            <div class="preview-content"></div>
        </section>

        <!-- Projects -->
        <section id="preview-projects" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 8px;color:#004080;text-transform:uppercase;">Projects</h3>
            <div class="preview-content"></div>
        </section>

        <!-- Certifications -->
        <section id="preview-certifications" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 8px;color:#004080;text-transform:uppercase;">Certifications</h3>
            <div class="preview-content"></div>
        </section>

        <!-- Awards -->
        <section id="preview-awards" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 8px;color:#004080;text-transform:uppercase;">Awards / Scholarships</h3>
            <div class="preview-content"></div>
        </section>

        <!-- Internships -->
        <section id="preview-internships" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 8px;color:#004080;text-transform:uppercase;">Internships</h3>
            <div class="preview-content"></div>
        </section>

        <!-- Volunteer -->
        <section id="preview-volunteer" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 8px;color:#004080;text-transform:uppercase;">Volunteer Work</h3>
            <div class="preview-content"></div>
        </section>

        <!-- Languages -->
        <section id="preview-languages" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 8px;color:#004080;text-transform:uppercase;">Languages</h3>
            <div class="preview-content"></div>
        </section>

        <!-- Extracurricular -->
        <section id="preview-extracurricular" style="margin-bottom:15px;">
    <h3 style="font-size:14px;margin:0 0 6px;
               border-bottom:1px solid #ccc;
               text-transform:uppercase;color:#000;">
        Extracurricular / Leadership Activities
    </h3>
    <div class="preview-content" style="color:#000;">
        <!-- JS yahan dynamically extracurricular inject karega -->
    </div>
</section>


        <!-- Hobbies -->
        <section id="preview-hobbies" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 8px;color:#004080;text-transform:uppercase;">Hobbies</h3>
            <div class="preview-content"></div>
        </section>

        <!-- Personal Info -->
        <section id="preview-personal" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 8px;color:#004080;text-transform:uppercase;">Personal Information</h3>
            <p id="preview-dob" style="font-size:13px;margin:4px 0;color:#333;">DOB: 01 Jan 1995</p>
            <p id="preview-gender" style="font-size:13px;margin:4px 0;color:#333;">Gender: Male</p>
            <p id="preview-nationality" style="font-size:13px;margin:4px 0;color:#333;">Nationality: Indian</p>
        </section>

        <!-- References -->
        <section id="preview-references" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 8px;color:#004080;text-transform:uppercase;">References</h3>
            <div class="preview-content" style="font-size:13px;color:#555;">
                Available upon request
            </div>
        </section>

    </main>
</div>
',
                'css'       => 'h1{font-size:22px;} h3{font-size:14px;}',
                'status'    => 'active',
            ]);

            // Second Template for Asia
            Template::create([
                'region_id' => $asia->id,
                'image'     => 'admin/assets/images/regions/asia2.png',
                'html'      => '<div class="resume-wrapper" style="display:flex;max-width:1000px;margin:auto;
    border:1px solid #ddd;font-family:Arial, sans-serif;">

    <!-- Sidebar -->
    <aside style="width:30%;background:#222;color:#fff;padding:20px;">

        <!-- Photo -->
        <div id="preview-photo" style="text-align:center;margin-bottom:20px;">
            <img src="https://via.placeholder.com/140" alt="Profile Photo"
                 style="width:140px;height:140px;border-radius:8px;border:3px solid #fff;">
        </div>

        <!-- Personal Background -->
        <section id="preview-summary" style="margin-bottom:20px;">
            <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;
                       border-bottom:1px solid #555;color:#fff;">
                Personal Background
            </h3>
            <div class="preview-content" style="font-size:13px;line-height:1.5;color:#fff;">
                <!-- Injected summary -->
            </div>
        </section>

        <!-- Achievements -->
        <section id="preview-awards" style="margin-bottom:20px;">
            <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;
                       border-bottom:1px solid #555;color:#fff;">
                Achievements
            </h3>
            <div class="preview-content" style="font-size:13px;line-height:1.5;color:#fff;">
                <!-- Injected awards -->
            </div>
        </section>

        <!-- Contact -->
        <section id="preview-contact" style="margin-bottom:20px;">
            <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;
                       border-bottom:1px solid #555;color:#fff;">
                Get in Touch with Me
            </h3>
            <p id="preview-phone" style="font-size:13px;margin:4px 0;color:#fff;">+91 98765 43210</p>
            <p id="preview-email" style="font-size:13px;margin:4px 0;color:#fff;">youremail@example.com</p>
            <p id="preview-address" style="font-size:13px;margin:4px 0;color:#fff;">123, Main Street, New Delhi</p>
        </section>

        <!-- Hobbies -->
        <section id="preview-hobbies" style="margin-bottom:20px;">
            <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;
                       border-bottom:1px solid #555;color:#fff;">
                Hobbies
            </h3>
            <div class="preview-content" style="font-size:13px;color:#fff;">
                <!-- Injected hobbies -->
            </div>
        </section>

        <!-- Personal Info -->
        <section id="preview-personal" style="margin-bottom:20px;">
            <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;
                       border-bottom:1px solid #555;color:#fff;">
                Personal Information
            </h3>
            <p id="preview-dob" style="font-size:13px;margin:4px 0;color:#fff;">DOB: 01 Jan 1995</p>
            <p id="preview-gender" style="font-size:13px;margin:4px 0;color:#fff;">Gender: Male</p>
            <p id="preview-nationality" style="font-size:13px;margin:4px 0;color:#fff;">Nationality: Indian</p>
            <p id="preview-marital" style="font-size:13px;margin:4px 0;color:#fff;">Marital Status: Single</p>

        </section>
    </aside>

    <!-- Main Content -->
    <main style="width:70%;background:#fff;color:#000;padding:25px;">

        <!-- Header -->
        <header style="margin-bottom:20px;">
            <h1 id="preview-name" style="margin:0;font-size:26px;font-weight:bold;color:#000;">Your Name</h1>
            <h4 id="preview-title" style="margin:4px 0 0;font-size:16px;font-weight:normal;color:#444;">
                Job Title
            </h4>
        </header>

        <!-- Career Objective -->
        <section id="preview-objective" style="margin-bottom:20px;">
            <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;
                       border-bottom:1px solid #ccc;color:#000;">
                Career Objective
            </h3>
            <div class="preview-content" style="font-size:13px;line-height:1.5;color:#000;"></div>
        </section>

        <!-- Work Experience -->
        <section id="preview-experience" style="margin-bottom:20px;">
            <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;
                       border-bottom:1px solid #ccc;color:#000;">
                Work Experience
            </h3>
            <div class="preview-content" style="color:#000;"></div>
        </section>

        <!-- Education -->
        <section id="preview-education" style="margin-bottom:20px;">
            <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;
                       border-bottom:1px solid #ccc;color:#000;">
                Education
            </h3>
            <div class="preview-content" style="color:#000;"></div>
        </section>

        <!-- Skills -->
        <section id="preview-skills" style="margin-bottom:20px;">
            <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;
                       border-bottom:1px solid #ccc;color:#000;">
                Skills
            </h3>
            <div class="preview-content" style="color:#000;"></div>
        </section>

        <!-- Projects -->
        <section id="preview-projects" style="margin-bottom:20px;">
            <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;
                       border-bottom:1px solid #ccc;color:#000;">
                Projects
            </h3>
            <div class="preview-content" style="color:#000;"></div>
        </section>

        <!-- Certifications -->
        <section id="preview-certifications" style="margin-bottom:20px;">
            <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;
                       border-bottom:1px solid #ccc;color:#000;">
                Certifications
            </h3>
            <div class="preview-content" style="color:#000;"></div>
        </section>

        <!-- Internships -->
        <section id="preview-internships" style="margin-bottom:20px;">
            <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;
                       border-bottom:1px solid #ccc;color:#000;">
                Internships
            </h3>
            <div class="preview-content" style="color:#000;"></div>
        </section>

        <!-- Volunteer Work -->
        <section id="preview-volunteer" style="margin-bottom:20px;">
            <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;
                       border-bottom:1px solid #ccc;color:#000;">
                Volunteer Work
            </h3>
            <div class="preview-content" style="color:#000;"></div>
        </section>

        <!-- Languages -->
        <section id="preview-languages" style="margin-bottom:20px;">
            <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;
                       border-bottom:1px solid #ccc;color:#000;">
                Languages
            </h3>
            <div class="preview-content" style="color:#000;"></div>
        </section>

        <!-- Extracurricular / Leadership -->
        <section id="preview-extracurricular" style="margin-bottom:20px;">
            <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;
                       border-bottom:1px solid #ccc;color:#000;">
                Extracurricular / Leadership Activities
            </h3>
            <div class="preview-content" style="color:#000;"></div>
        </section>

        <!-- References -->
        <section id="preview-references" style="margin-bottom:20px;">
            <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;
                       border-bottom:1px solid #ccc;color:#000;">
                References
            </h3>
            <p style="font-size:13px;color:#000;">Available upon request</p>
        </section>
    </main>
</div>
',
                'css'       => 'h1{font-size:24px;} h3{font-size:16px;}',
                'status'    => 'active',
            ]);

            // Third Template for Asia
            Template::create([
                'region_id' => $asia->id,
                'image'     => 'admin/assets/images/regions/asia3.png',
                'html'      => '<div class="resume-wrapper" style="display:flex;max-width:1000px;margin:auto;
    font-family:Arial, sans-serif;border:1px solid #ddd;">

    <!-- Sidebar -->
    <aside style="width:30%;background:#f7f7f7;padding:20px;text-align:center;">

        <!-- Photo -->
        <div id="preview-photo" style="margin-bottom:15px;">
            <img src="https://via.placeholder.com/140" alt="Profile Photo"
                 style="width:140px;height:140px;border-radius:50%;border:3px solid #ddd;">
        </div>

        <!-- Name & Title -->
        <h1 id="preview-name" style="margin:0;font-size:22px;font-weight:bold;color:#000;">Your Name</h1>
        <h4 id="preview-title" style="margin:4px 0 15px;font-size:14px;font-weight:normal;color:#666;">
            Job Title
        </h4>

        <!-- About / Career Objective -->
        <section id="preview-objective" style="margin-bottom:20px;text-align:left;">
            <h3 style="font-size:13px;text-transform:uppercase;margin:0 0 6px;color:#000;">
                Who Am I
            </h3>
            <div class="preview-content" style="font-size:12px;color:#333;line-height:1.5;">
                <!-- JS yahan Career Objective inject karega -->
            </div>
        </section>

        <!-- Skills -->
        <section id="preview-skills" style="margin-bottom:20px;text-align:left;">
            <h3 style="font-size:13px;text-transform:uppercase;margin:0 0 6px;color:#000;">
                Skills
            </h3>
            <ul class="preview-content" style="list-style:none;padding:0;margin:0;font-size:12px;color:#333;">
                <!-- JS inject karega -->
            </ul>
        </section>

        <!-- Languages -->
        <section id="preview-languages" style="margin-bottom:20px;text-align:left;">
            <h3 style="font-size:13px;text-transform:uppercase;margin:0 0 6px;color:#000;">
                Languages
            </h3>
            <ul class="preview-content" style="list-style:none;padding:0;margin:0;font-size:12px;color:#333;">
                <!-- JS inject karega -->
            </ul>
        </section>

        <!-- Contact -->
        <section id="preview-contact" style="margin-bottom:20px;text-align:left;">
            <h3 style="font-size:13px;text-transform:uppercase;margin:0 0 6px;color:#000;">
                Contact
            </h3>
            <p id="preview-phone" style="margin:3px 0;font-size:12px;color:#333;">+91 98765 43210</p>
            <p id="preview-email" style="margin:3px 0;font-size:12px;color:#333;">you@example.com</p>
            <p id="preview-address" style="margin:3px 0;font-size:12px;color:#333;">123, Main Street, New Delhi</p>
        </section>

        <!-- Personal Info -->
        <section id="preview-personal" style="margin-bottom:20px;text-align:left;">
            <h3 style="font-size:13px;text-transform:uppercase;margin:0 0 6px;color:#000;">
                Personal Information
            </h3>
            <p id="preview-dob" style="font-size:12px;margin:2px 0;color:#333;">DOB: 01 Jan 1995</p>
            <p id="preview-gender" style="font-size:12px;margin:2px 0;color:#333;">Gender: Male</p>
            <p id="preview-nationality" style="font-size:12px;margin:2px 0;color:#333;">Nationality: Indian</p>
        </section>
    </aside>

    <!-- Main Content -->
    <main style="width:70%;background:#fff;padding:30px;">

        <!-- Education -->
        <section id="preview-education" style="margin-bottom:25px;">
            <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;color:#000;
                       border-bottom:1px solid #ccc;">
                Education
            </h3>
            <div class="preview-content" style="font-size:13px;color:#000;line-height:1.5;">
                <!-- Injected education -->
            </div>
        </section>

        <!-- Work Experience -->
        <section id="preview-experience" style="margin-bottom:25px;">
            <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;color:#000;
                       border-bottom:1px solid #ccc;">
                Work Experience
            </h3>
            <div class="preview-content" style="font-size:13px;color:#000;line-height:1.5;">
                <!-- Injected experience -->
            </div>
        </section>

        <!-- Projects -->
        <section id="preview-projects" style="margin-bottom:25px;">
            <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;color:#000;
                       border-bottom:1px solid #ccc;">
                Projects
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Certifications -->
        <section id="preview-certifications" style="margin-bottom:25px;">
            <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;color:#000;
                       border-bottom:1px solid #ccc;">
                Certifications
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Awards -->
        <section id="preview-awards" style="margin-bottom:25px;">
            <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;color:#000;
                       border-bottom:1px solid #ccc;">
                Awards / Scholarships
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Internships -->
        <section id="preview-internships" style="margin-bottom:25px;">
            <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;color:#000;
                       border-bottom:1px solid #ccc;">
                Internships
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Volunteer -->
        <section id="preview-volunteer" style="margin-bottom:25px;">
            <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;color:#000;
                       border-bottom:1px solid #ccc;">
                Volunteer Work
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- Extracurricular -->
        <section id="preview-extracurricular" style="margin-bottom:25px;">
            <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;color:#000;
                       border-bottom:1px solid #ccc;">
                Extracurricular / Leadership
            </h3>
            <div class="preview-content"></div>
        </section>

        <!-- References -->
        <section id="preview-references">
            <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;color:#000;
                       border-bottom:1px solid #ccc;">
                References
            </h3>
            <p style="font-size:12px;color:#000;">Available upon request</p>
        </section>
    </main>
</div>
',
                'css'       => 'h1{font-size:26px;} h3{font-size:18px;}',
                'status'    => 'active',
            ]);


            // Fourth Template for Asia
            Template::create([
                'region_id' => $asia->id,
                'image'     => 'admin/assets/images/regions/asia4.png',
                'html'      => '<div class="resume-wrapper" style="max-width:1000px;margin:auto;border:1px solid #ccc;
    font-family:Arial, sans-serif;background:#fff;">

  <!-- Header -->
  <header style="background:#2c3e50;color:#fff;padding:15px 20px;display:flex;align-items:center;justify-content:space-between;">
    <div>
      <h1 id="preview-name" style="margin:0;font-size:24px;font-weight:bold;">Your Name</h1>
      <h4 id="preview-title" style="margin:4px 0 0;font-size:15px;font-weight:normal;">Job Title</h4>
      <p style="margin:8px 0 0;font-size:13px;">
        <span id="preview-dob">DOB: </span>
        <span id="preview-gender">Gender: </span>
        <span id="preview-nationality">Nationality: </span>
      </p>
    </div>
    <div id="preview-photo" style="flex-shrink:0;">
      <img src="https://via.placeholder.com/120" alt="Profile Photo"
           style="width:120px;height:120px;border-radius:8px;border:3px solid #fff;object-fit:cover;">
    </div>
  </header>

  <!-- Contact Info Row -->
  <section style="background:#f4f6f8;padding:10px 20px;border-bottom:1px solid #ddd;">
    <p style="margin:0;font-size:13px;color:#333;">
      <span id="preview-phone">+91 98765 43210</span>
      <span id="preview-email">youremail@example.com</span>
      <span id="preview-address">123 Main Street, New Delhi</span>
    </p>
  </section>

  <!-- Body -->
  <div style="display:flex;">

    <!-- Left Column -->
    <aside style="width:30%;padding:20px;background:#fafafa;border-right:1px solid #ddd;">

      <!-- Education -->
      <section id="preview-education" style="margin-bottom:20px;">
        <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;border-bottom:1px solid #999;color:#2c3e50;">
          Education
        </h3>
        <div class="preview-content" style="font-size:13px;line-height:1.5;color:#333;"></div>
      </section>

      <!-- Skills -->
      <section id="preview-skills" style="margin-bottom:20px;">
        <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;border-bottom:1px solid #999;color:#2c3e50;">
          Skills
        </h3>
        <div class="preview-content" style="font-size:13px;color:#333;"></div>
      </section>

      <!-- Languages -->
      <section id="preview-languages" style="margin-bottom:20px;">
        <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;border-bottom:1px solid #999;color:#2c3e50;">
          Languages
        </h3>
        <div class="preview-content" style="font-size:13px;color:#333;"></div>
      </section>

      <!-- Hobbies -->
      <section id="preview-hobbies" style="margin-bottom:20px;">
        <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;border-bottom:1px solid #999;color:#2c3e50;">
          Hobbies & Interests
        </h3>
        <div class="preview-content" style="font-size:13px;color:#333;"></div>
      </section>

    </aside>

    <!-- Right Column -->
    <main style="width:70%;padding:20px;">

      <!-- Career Objective -->
      <section id="preview-objective" style="margin-bottom:20px;">
        <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;border-bottom:1px solid #ccc;color:#2c3e50;">
          Career Objective
        </h3>
        <div class="preview-content" style="font-size:13px;line-height:1.5;color:#000;"></div>
      </section>

      <!-- Work Experience -->
      <section id="preview-experience" style="margin-bottom:20px;">
        <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;border-bottom:1px solid #ccc;color:#2c3e50;">
          Work Experience
        </h3>
        <div class="preview-content" style="font-size:13px;color:#000;"></div>
      </section>

      <!-- Projects -->
      <section id="preview-projects" style="margin-bottom:20px;">
        <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;border-bottom:1px solid #ccc;color:#2c3e50;">
          Projects
        </h3>
        <div class="preview-content" style="font-size:13px;color:#000;"></div>
      </section>

      <!-- Certifications -->
      <section id="preview-certifications" style="margin-bottom:20px;">
        <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;border-bottom:1px solid #ccc;color:#2c3e50;">
          Certifications
        </h3>
        <div class="preview-content" style="font-size:13px;color:#000;"></div>
      </section>

      <!-- Awards / Scholarships -->
      <section id="preview-awards" style="margin-bottom:20px;">
        <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;border-bottom:1px solid #ccc;color:#2c3e50;">
          Awards / Scholarships
        </h3>
        <div class="preview-content" style="font-size:13px;color:#000;"></div>
      </section>

      <!-- Internships -->
      <section id="preview-internships" style="margin-bottom:20px;">
        <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;border-bottom:1px solid #ccc;color:#2c3e50;">
          Internships
        </h3>
        <div class="preview-content" style="font-size:13px;color:#000;"></div>
      </section>

      <!-- Volunteer Work -->
      <section id="preview-volunteer" style="margin-bottom:20px;">
        <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;border-bottom:1px solid #ccc;color:#2c3e50;">
          Volunteer Work
        </h3>
        <div class="preview-content" style="font-size:13px;color:#000;"></div>
      </section>

      <!-- Extracurricular -->
      <section id="preview-extracurricular" style="margin-bottom:20px;">
        <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;border-bottom:1px solid #ccc;color:#2c3e50;">
          Extracurricular / Leadership Activities
        </h3>
        <div class="preview-content" style="font-size:13px;color:#000;"></div>
      </section>

      <!-- References -->
      <section id="preview-references">
        <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;border-bottom:1px solid #ccc;color:#2c3e50;">
          References
        </h3>
        <p style="font-size:13px;color:#000;">Available upon request</p>
      </section>
    </main>
  </div>
</div>',
                'css'       => 'h1{font-size:26px;} h3{font-size:18px;}',
                'status'    => 'active',
            ]);

            // Fifth Template for Asia
            Template::create([
                'region_id' => $asia->id,
                'image'     => 'admin/assets/images/regions/asia5.png',
                'html'      => '<div class="resume-wrapper" style="display:flex;max-width:1000px;margin:auto;
    border:1px solid #ddd;font-family:Arial, sans-serif;color:#000;">

    <!-- Sidebar -->
    <aside style="width:35%;background:#f7f7f7;padding:20px;color:#000;">

        <!-- Photo -->
        <div id="preview-photo" style="text-align:center;margin-bottom:20px;">
            <img src="https://via.placeholder.com/140" alt="Profile Photo"
                 style="width:140px;height:140px;border-radius:8px;border:3px solid #ccc;">
        </div>

        <!-- Contact -->
        <section id="preview-contact" style="margin-bottom:20px;">
            <p id="preview-email" style="font-size:13px;margin:4px 0;">youremail@example.com</p>
            <p id="preview-phone" style="font-size:13px;margin:4px 0;">+92 321 4567890</p>
            <p id="preview-address" style="font-size:13px;margin:4px 0;">Karachi, Pakistan</p>
        </section>

        <!-- Skills -->
        <section id="preview-skills" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #ccc;text-transform:uppercase;color:#000;">Skills</h3>
            <p>JavaScript</p>
            <div style="background:#ddd;height:6px;margin-bottom:8px;">
                <div style="background:#4CAF50;width:85%;height:6px;"></div>
            </div>
            <p>PHP</p>
            <div style="background:#ddd;height:6px;margin-bottom:8px;">
                <div style="background:#4CAF50;width:75%;height:6px;"></div>
            </div>
            <p>SQL</p>
            <div style="background:#ddd;height:6px;margin-bottom:8px;">
                <div style="background:#4CAF50;width:80%;height:6px;"></div>
            </div>
            <p>Communication</p>
            <div style="background:#ddd;height:6px;margin-bottom:8px;">
                <div style="background:#4CAF50;width:90%;height:6px;"></div>
            </div>
        </section>

        <!-- Languages -->
        <section id="preview-languages" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #ccc;text-transform:uppercase;color:#000;">Languages</h3>

        </section>

        <!-- Hobbies -->
        <section id="preview-hobbies" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #ccc;text-transform:uppercase;color:#000;">Hobbies</h3>
            <p></p>
        </section>

        <!-- Personal Info -->
        <section id="preview-personal" style="margin-bottom:20px;">
            <h3 style="font-size:14px;margin:0 0 6px;border-bottom:1px solid #ccc;text-transform:uppercase;color:#000;">Personal Information</h3>
            <p id="preview-dob">DOB: 01 Jan 1995</p>
            <p id="preview-gender">Gender: Male</p>
            <p id="preview-nationality">Nationality: Pakistani</p>
        </section>
    </aside>

    <!-- Main Content -->
    <section style="width:65%;padding:20px;background:#fff;color:#000;">

        <!-- Header -->
        <header style="margin-bottom:20px;">
            <h1 id="preview-name" style="font-size:26px;margin:0;color:#000;">Your Name</h1>
            <h2 id="preview-title" style="font-size:15px;margin:4px 0 15px;color:#000;">Job Title</h2>
        </header>

        <!-- Career Objective -->
        <section id="preview-objective" style="margin-bottom:20px;">
            <h3 style="font-size:14px;border-bottom:1px solid #ccc;padding-bottom:4px;color:#000;">Career Objective</h3>
            <div class="preview-content" style="font-size:13px;line-height:1.5;color:#000;"></div>
        </section>

        <!-- Work Experience -->
        <section id="preview-experience" style="margin-bottom:20px;">
            <h3 style="font-size:14px;border-bottom:1px solid #ccc;padding-bottom:4px;color:#000;">Work Experience</h3>
            <div class="preview-content" style="color:#000;"></div>
        </section>

        <!-- Education -->
        <section id="preview-education" style="margin-bottom:20px;">
            <h3 style="font-size:14px;border-bottom:1px solid #ccc;padding-bottom:4px;color:#000;">Education</h3>
            <div class="preview-content" style="color:#000;"></div>
        </section>

        <!-- Projects -->
        <section id="preview-projects" style="margin-bottom:20px;">
            <h3 style="font-size:14px;border-bottom:1px solid #ccc;padding-bottom:4px;color:#000;">Projects</h3>
            <div class="preview-content" style="color:#000;"></div>
        </section>

        <!-- Certifications -->
        <section id="preview-certifications" style="margin-bottom:20px;">
            <h3 style="font-size:14px;border-bottom:1px solid #ccc;padding-bottom:4px;color:#000;">Certifications</h3>
            <div class="preview-content" style="color:#000;"></div>
        </section>

        <!-- Awards -->
        <section id="preview-awards" style="margin-bottom:20px;">
            <h3 style="font-size:14px;border-bottom:1px solid #ccc;padding-bottom:4px;color:#000;">Awards / Scholarships</h3>
            <div class="preview-content" style="color:#000;"></div>
        </section>

        <!-- Internships -->
        <section id="preview-internships" style="margin-bottom:20px;">
            <h3 style="font-size:14px;border-bottom:1px solid #ccc;padding-bottom:4px;color:#000;">Internships</h3>
            <div class="preview-content" style="color:#000;"></div>
        </section>

        <!-- Volunteer Work -->
        <section id="preview-volunteer" style="margin-bottom:20px;">
            <h3 style="font-size:14px;border-bottom:1px solid #ccc;padding-bottom:4px;color:#000;">Volunteer Work</h3>
            <div class="preview-content" style="color:#000;"></div>
        </section>

        <!-- Extracurricular -->
        <section id="preview-extracurricular" style="margin-bottom:20px;">
            <h3 style="font-size:14px;border-bottom:1px solid #ccc;padding-bottom:4px;color:#000;">Extracurricular / Leadership Activities</h3>
            <div class="preview-content" style="color:#000;"></div>
        </section>

        <!-- References -->
        <section id="preview-references" style="margin-bottom:20px;">
            <h3 style="font-size:14px;border-bottom:1px solid #ccc;padding-bottom:4px;color:#000;">References</h3>
            <p style="font-size:13px;color:#000;"></p>
        </section>
    </section>
</div>
',
                'css'       => 'h1{font-size:26px;} h3{font-size:18px;}',
                'status'    => 'active',
            ]);



            // Sixth Template for Asia
            Template::create([
                'region_id' => $asia->id,
                'image'     => 'admin/assets/images/regions/asia6.png',
                'html'      => '<div class="resume-wrapper" style="max-width:1000px;margin:auto;border:1px solid #ddd;
    font-family:Arial, sans-serif;color:#000;background:#fff;">

    <!-- Header -->
    <header style="display:flex;align-items:center;padding:20px;border-bottom:4px solid #6AA84F;">
        <!-- Photo -->
        <div id="preview-photo" style="flex:0 0 120px;margin-right:20px;">
            <img src="https://via.placeholder.com/120" alt="Profile Photo"
                 style="width:120px;height:120px;border-radius:50%;border:3px solid #6AA84F;">
        </div>
        <!-- Name + Title -->
        <div>
            <h1 id="preview-name" style="margin:0;font-size:26px;color:#000;">Your Name</h1>
            <h2 id="preview-title" style="margin:4px 0 0;font-size:16px;font-weight:normal;color:#000;">Job Title</h2>
        </div>
    </header>

    <div style="display:flex;">
        <!-- Left Column -->
        <aside style="width:35%;padding:20px;border-right:1px solid #ddd;">

            <!-- Contact -->
            <section id="preview-contact" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;
                           border-bottom:4px solid #6AA84F;color:#000;">
                    Contacts
                </h3>
                <p id="preview-email" style="font-size:13px;margin:4px 0;">youremail@example.com</p>
                <p id="preview-phone" style="font-size:13px;margin:4px 0;">+92 321 4567890</p>
                <p id="preview-address" style="font-size:13px;margin:4px 0;">Karachi, Pakistan</p>
            </section>

            <!-- Career Objective -->
            <section id="preview-objective" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;
                           border-bottom:4px solid #6AA84F;color:#000;">
                    Career Objective
                </h3>
                <div class="preview-content" style="font-size:13px;line-height:1.5;color:#000;"></div>
            </section>

            <!-- Skills -->
            <section id="preview-skills" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;
                           border-bottom:4px solid #6AA84F;color:#000;">
                    Skills
                </h3>
                <div class="preview-content" style="font-size:13px;color:#000;"></div>
            </section>

            <!-- Languages -->
            <section id="preview-languages" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;
                           border-bottom:4px solid #6AA84F;color:#000;">
                    Languages
                </h3>
                <div class="preview-content" style="font-size:13px;color:#000;"></div>
            </section>

            <!-- Hobbies -->
            <section id="preview-hobbies" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;
                           border-bottom:4px solid #6AA84F;color:#000;">
                    Hobbies
                </h3>
                <div class="preview-content" style="font-size:13px;color:#000;"></div>
            </section>

            <!-- Personal Info -->
            <section id="preview-personal" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;
                           border-bottom:4px solid #6AA84F;color:#000;">
                    Personal Information
                </h3>
                <p id="preview-dob" style="font-size:13px;margin:4px 0;">DOB: 01 Jan 1995</p>
                <p id="preview-gender" style="font-size:13px;margin:4px 0;">Gender: Male</p>
                <p id="preview-nationality" style="font-size:13px;margin:4px 0;">Nationality: Pakistani</p>
            </section>
        </aside>

        <!-- Right Column -->
        <main style="width:65%;padding:20px;">

            <!-- Work Experience -->
            <section id="preview-experience" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;
                           border-bottom:4px solid #6AA84F;color:#000;">
                    Work Experience
                </h3>
                <div class="preview-content" style="font-size:13px;color:#000;"></div>
            </section>

            <!-- Education -->
            <section id="preview-education" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;
                           border-bottom:4px solid #6AA84F;color:#000;">
                    Education
                </h3>
                <div class="preview-content" style="font-size:13px;color:#000;"></div>
            </section>

            <!-- Projects -->
            <section id="preview-projects" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;
                           border-bottom:4px solid #6AA84F;color:#000;">
                    Projects
                </h3>
                <div class="preview-content" style="font-size:13px;color:#000;"></div>
            </section>

            <!-- Certifications -->
            <section id="preview-certifications" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;
                           border-bottom:4px solid #6AA84F;color:#000;">
                    Certifications
                </h3>
                <div class="preview-content" style="font-size:13px;color:#000;"></div>
            </section>

            <!-- Awards -->
            <section id="preview-awards" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;
                           border-bottom:4px solid #6AA84F;color:#000;">
                    Awards / Scholarships
                </h3>
                <div class="preview-content" style="font-size:13px;color:#000;"></div>
            </section>

            <!-- Internships -->
            <section id="preview-internships" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;
                           border-bottom:4px solid #6AA84F;color:#000;">
                    Internships
                </h3>
                <div class="preview-content" style="font-size:13px;color:#000;"></div>
            </section>

            <!-- Volunteer Work -->
            <section id="preview-volunteer" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;
                           border-bottom:4px solid #6AA84F;color:#000;">
                    Volunteer Work
                </h3>
                <div class="preview-content" style="font-size:13px;color:#000;"></div>
            </section>

            <!-- Extracurricular -->
            <section id="preview-extracurricular" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;
                           border-bottom:4px solid #6AA84F;color:#000;">
                    Extracurricular / Leadership Activities
                </h3>
                <div class="preview-content" style="font-size:13px;color:#000;"></div>
            </section>

            <!-- References -->
            <section id="preview-references" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;margin:0 0 8px;
                           border-bottom:4px solid #6AA84F;color:#000;">
                    References
                </h3>
                <p style="font-size:13px;color:#000;"></p>
            </section>
        </main>
    </div>
</div>
',
                'css'       => 'h1{font-size:26px;} h3{font-size:18px;}',
                'status'    => 'active',
            ]);



            // Seventh Template for Asia
            Template::create([
                'region_id' => $asia->id,
                'image'     => 'admin/assets/images/regions/asia7.png',
                'html'      => '<div class="resume-wrapper" style="max-width:1000px; margin:auto; border:1px solid #ddd; display:flex; flex-wrap:wrap; color:#000;">

    <!-- Left Sidebar -->
    <div style="width:30%; background:#f5f2ef; padding:30px; box-sizing:border-box;">
      <!-- Profile Image -->
      <div style="text-align:center; margin-bottom:20px;">
        <img id="preview-photo" src="https://via.placeholder.com/120" alt="Profile Photo" style="border-radius:50%; width:120px; height:120px; object-fit:cover; border:3px solid #000;">
      </div>

      <!-- Contact -->
      <section id="preview-contact" style="margin-bottom:25px;">
        <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #000; color:#000;">Contact Details</h3>
        <p id="preview-email" style="margin:6px 0; font-size:13px; color:#000;">youremail@example.com</p>
        <p id="preview-phone" style="margin:6px 0; font-size:13px; color:#000;">+92 300 1234567</p>
        <p id="preview-address" style="margin:6px 0; font-size:13px; color:#000;">Lahore, Pakistan</p>
      </section>

      <!-- Personal Info -->
      <section id="preview-personal" style="margin-bottom:25px;">
        <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #000; color:#000;">Personal Information</h3>
        <p id="preview-dob" style="font-size:13px; margin:4px 0; color:#000;">DOB: 01 Jan 1995</p>
        <p id="preview-gender" style="font-size:13px; margin:4px 0; color:#000;">Gender: Male</p>
        <p id="preview-nationality" style="font-size:13px; margin:4px 0; color:#000;">Nationality: Pakistani</p>
      </section>

      <!-- Education -->
      <section id="preview-education" style="margin-bottom:25px;">
        <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #000; color:#000;">Education</h3>
        <div class="preview-content" style="font-size:13px; color:#000;">
          <b>Bachelor of Science in Computer Science</b><br>
          University of Punjab<br>
          2016 - 2020
        </div>
      </section>

      <!-- Skills -->
      <section id="preview-skills" style="margin-bottom:25px;">
        <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #000; color:#000;">Skills</h3>
        <div class="preview-content" style="font-size:13px; color:#000;"></div>
      </section>

      <!-- Languages -->
      <section id="preview-languages" style="margin-bottom:25px;">
        <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #000; color:#000;">Languages</h3>
        <div class="preview-content" style="font-size:13px; color:#000;"></div>
      </section>

      <!-- Hobbies -->
      <section id="preview-hobbies">
        <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #000; color:#000;">Hobbies</h3>
        <div class="preview-content" style="font-size:13px; color:#000;"></div>
      </section>
    </div>

    <!-- Right Content -->
    <div style="width:70%; padding:30px; background:#fff; box-sizing:border-box; color:#000;">

      <!-- Header -->
      <header style="background:#000; color:#fff; padding:20px; border-radius:6px;">
        <h1 id="preview-name" style="margin:0; font-size:28px; color:#fff;">Your Name</h1>
        <p id="preview-title" style="margin:5px 0 0; font-size:16px; color:#fff;">Job Title</p>
      </header>

      <!-- Career Objective -->
      <section id="preview-objective" style="margin-top:25px;">
        <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #000; color:#000;">Career Objective</h3>
        <div class="preview-content" style="font-size:13px; line-height:1.5; color:#000;"></div>
      </section>

      <!-- Work Experience -->
      <section id="preview-experience" style="margin-top:25px;">
        <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #000; color:#000;">Work Experience</h3>
        <div class="preview-content" style="font-size:13px; color:#000;"></div>
      </section>

      <!-- Projects -->
      <section id="preview-projects" style="margin-top:25px;">
        <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #000; color:#000;">Projects</h3>
        <div class="preview-content" style="font-size:13px; color:#000;"></div>
      </section>

      <!-- Certifications -->
      <section id="preview-certifications" style="margin-top:25px;">
        <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #000; color:#000;">Certifications</h3>
        <div class="preview-content" style="font-size:13px; color:#000;"></div>
      </section>

      <!-- Awards -->
      <section id="preview-awards" style="margin-top:25px;">
        <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #000; color:#000;">Awards / Scholarships</h3>
        <div class="preview-content" style="font-size:13px; color:#000;"></div>
      </section>

      <!-- Internships -->
      <section id="preview-internships" style="margin-top:25px;">
        <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #000; color:#000;">Internships</h3>
        <div class="preview-content" style="font-size:13px; color:#000;"></div>
      </section>

      <!-- Volunteer Work -->
      <section id="preview-volunteer" style="margin-top:25px;">
        <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #000; color:#000;">Volunteer Work</h3>
        <div class="preview-content" style="font-size:13px; color:#000;"></div>
      </section>

      <!-- Extracurricular -->
      <section id="preview-extracurricular" style="margin-top:25px;">
        <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #000; color:#000;">Extracurricular / Leadership Activities</h3>
        <div class="preview-content" style="font-size:13px; color:#000;"></div>
      </section>

      <!-- References -->
      <section id="preview-references" style="margin-top:25px;">
        <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #000; color:#000;">References</h3>
        <p style="font-size:13px; color:#000;"></p>
      </section>

    </div>
  </div>

',
                'css'       => 'h1{font-size:26px;} h3{font-size:18px;}',
                'status'    => 'active',
            ]);



            // Eigth Template for Asia
            Template::create([
                'region_id' => $asia->id,
                'image'     => 'admin/assets/images/regions/asia8.png',
                'html'      => '<div class="resume-wrapper" style="max-width:1000px; margin:auto; border:1px solid #ddd; display:flex; flex-wrap:wrap;">

  <!-- Left Sidebar -->
  <aside style="width:30%; background:#8B1E3F; color:#fff; padding:25px; box-sizing:border-box;">
    <!-- Profile Photo -->
    <div style="text-align:center; margin-bottom:20px;">
      <img id="preview-photo" src="https://via.placeholder.com/120" alt="Profile" style="border-radius:50%; width:120px; height:120px; object-fit:cover; border:3px solid #fff;">
    </div>

    <!-- Contact Info -->
    <section id="preview-contact" style="margin-bottom:25px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #fff;">Contact</h3>
      <p id="preview-email" style="font-size:13px; margin:4px 0;">youremail@example.com</p>
      <p id="preview-phone" style="font-size:13px; margin:4px 0;">+92 300 1234567</p>
      <p id="preview-address" style="font-size:13px; margin:4px 0;">Lahore, Pakistan</p>
    </section>

    <!-- Skills -->
    <section id="preview-skills" style="margin-bottom:25px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #fff;">Skills</h3>
      <div class="preview-content" style="font-size:13px;"></div>
    </section>

    <!-- Languages -->
    <section id="preview-languages" style="margin-bottom:25px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #fff;">Languages</h3>
      <div class="preview-content" style="font-size:13px;"></div>
    </section>

    <!-- Hobbies -->
    <section id="preview-hobbies" style="margin-bottom:25px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #fff;">Hobbies</h3>
      <div class="preview-content" style="font-size:13px;"></div>
    </section>

    <!-- Strengths -->
    <section id="preview-strengths" style="margin-bottom:25px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #fff;">Strengths</h3>
      <div class="preview-content" style="font-size:13px;"></div>
    </section>

    <!-- Personal Info -->
    <section id="preview-personal">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #fff;">Personal Info</h3>
      <p id="preview-dob" style="font-size:13px; margin:4px 0;">DOB: 01 Jan 1995</p>
      <p id="preview-gender" style="font-size:13px; margin:4px 0;">Gender: Male</p>
      <p id="preview-nationality" style="font-size:13px; margin:4px 0;">Nationality: Pakistani</p>
    </section>
  </aside>

  <!-- Right Main Content -->
  <main style="width:70%; padding:30px; box-sizing:border-box; background:#fff; color:#000;">

    <!-- Header -->
    <header style="border-bottom:4px solid #8B1E3F; padding-bottom:15px; margin-bottom:20px;">
      <h1 id="preview-name" style="margin:0; font-size:26px; color:#000;">Your Name</h1>
      <h2 id="preview-title" style="margin:5px 0 0; font-size:16px; font-weight:normal; color:#8B1E3F;">Job Title</h2>
    </header>

    <!-- Career Objective -->
    <section id="preview-objective" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; border-bottom:2px solid #8B1E3F; margin:0 0 8px; color:#000;">Career Objective</h3>
      <div class="preview-content" style="font-size:13px; line-height:1.5; color:#000;"></div>
    </section>

    <!-- Work Experience -->
    <section id="preview-experience" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; border-bottom:2px solid #8B1E3F; margin:0 0 8px; color:#000;">Work Experience</h3>
      <div class="preview-content" style="font-size:13px; color:#000;"></div>
    </section>

    <!-- Education -->
    <section id="preview-education" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; border-bottom:2px solid #8B1E3F; margin:0 0 8px; color:#000;">Education</h3>
      <div class="preview-content" style="font-size:13px; color:#000;"></div>
    </section>

    <!-- Projects -->
    <section id="preview-projects" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; border-bottom:2px solid #8B1E3F; margin:0 0 8px; color:#000;">Projects</h3>
      <div class="preview-content" style="font-size:13px; color:#000;"></div>
    </section>

    <!-- Certifications -->
    <section id="preview-certifications" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; border-bottom:2px solid #8B1E3F; margin:0 0 8px; color:#000;">Certifications</h3>
      <div class="preview-content" style="font-size:13px; color:#000;"></div>
    </section>

    <!-- Awards -->
    <section id="preview-awards" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; border-bottom:2px solid #8B1E3F; margin:0 0 8px; color:#000;">Awards / Scholarships</h3>
      <div class="preview-content" style="font-size:13px; color:#000;"></div>
    </section>

    <!-- Internships -->
    <section id="preview-internships" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; border-bottom:2px solid #8B1E3F; margin:0 0 8px; color:#000;">Internships</h3>
      <div class="preview-content" style="font-size:13px; color:#000;"></div>
    </section>

    <!-- Volunteer -->
    <section id="preview-volunteer" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; border-bottom:2px solid #8B1E3F; margin:0 0 8px; color:#000;">Volunteer Work</h3>
      <div class="preview-content" style="font-size:13px; color:#000;"></div>
    </section>

    <!-- Extracurricular -->
    <section id="preview-extracurricular" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; border-bottom:2px solid #8B1E3F; margin:0 0 8px; color:#000;">Extracurricular / Leadership</h3>
      <div class="preview-content" style="font-size:13px; color:#000;"></div>
    </section>

    <!-- Achievements -->
    <section id="preview-achievements" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; border-bottom:2px solid #8B1E3F; margin:0 0 8px; color:#000;">Achievements</h3>
      <div class="preview-content" style="font-size:13px; color:#000;"></div>
    </section>

    <!-- References -->
    <section id="preview-references">
      <h3 style="font-size:14px; text-transform:uppercase; border-bottom:2px solid #8B1E3F; margin:0 0 8px; color:#000;">References</h3>
      <p style="font-size:13px; color:#000;"></p>
    </section>

  </main>
</div>',
                'css'       => 'h1{font-size:26px;} h3{font-size:18px;}',
                'status'    => 'active',
            ]);


            // Ninth Template for Asia
            Template::create([
                'region_id' => $asia->id,
                'image'     => 'admin/assets/images/regions/asia9.png',
                'html'      => '<div class="resume-wrapper" style="max-width:1000px; margin:auto; border:1px solid #ddd; display:flex; flex-wrap:wrap;">

  <!-- Left Column (Main Content) -->
  <div style="width:65%; background:#fff; padding:25px; color:#000;">

    <!-- Header -->
    <header style="display:flex; align-items:center; border-bottom:4px solid #4C3A51; padding-bottom:15px; margin-bottom:20px;">
      <div style="flex:0 0 100px; margin-right:20px;">
        <img id="preview-photo" src="https://via.placeholder.com/100" alt="Profile" style="border-radius:50%; width:100px; height:100px; object-fit:cover; border:3px solid #4C3A51;">
      </div>
      <div>
        <h1 id="preview-name" style="margin:0; font-size:24px; color:#000;">Your Name</h1>
        <h2 id="preview-title" style="margin:4px 0 0; font-size:16px; font-weight:normal; color:#4C3A51;">Job Title</h2>
        <div id="preview-contact" style="margin-top:8px; font-size:13px; color:#000;">
          <span id="preview-email">youremail@example.com</span>
          <span id="preview-phone">+92 300 1234567</span>
          <span id="preview-address">Lahore, Pakistan</span>
        </div>
      </div>
    </header>

    <!-- Career Objective -->
    <section id="preview-objective" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #4C3A51; color:#000;">Career Objective</h3>
      <div class="preview-content" style="font-size:13px; line-height:1.6; color:#000;">
        To secure a challenging position in a reputable organization to expand my learnings, knowledge, and skills.
      </div>
    </section>

    <!-- Work Experience -->
    <section id="preview-experience" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #4C3A51; color:#000;">Work Experience</h3>
      <div class="preview-content" style="font-size:13px; color:#000;"></div>
    </section>

    <!-- Education -->
    <section id="preview-education" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #4C3A51; color:#000;">Education</h3>
      <div class="preview-content" style="font-size:13px; color:#000;"></div>
    </section>

    <!-- Projects -->
    <section id="preview-projects" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #4C3A51; color:#000;">Projects</h3>
      <div class="preview-content" style="font-size:13px; color:#000;"></div>
    </section>

    <!-- Certifications -->
    <section id="preview-certifications" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #4C3A51; color:#000;">Certifications</h3>
      <div class="preview-content" style="font-size:13px; color:#000;"></div>
    </section>

    <!-- Internships -->
    <section id="preview-internships" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #4C3A51; color:#000;">Internships</h3>
      <div class="preview-content" style="font-size:13px; color:#000;"></div>
    </section>

    <!-- Volunteer Work -->
    <section id="preview-volunteer" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #4C3A51; color:#000;">Volunteer Work</h3>
      <div class="preview-content" style="font-size:13px; color:#000;"></div>
    </section>

    <!-- Extracurricular -->
    <section id="preview-extracurricular" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #4C3A51; color:#000;">Extracurricular / Leadership</h3>
      <div class="preview-content" style="font-size:13px; color:#000;"></div>
    </section>

    <!-- References -->
    <section id="preview-references" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #4C3A51; color:#000;">References</h3>
      <p style="font-size:13px; color:#000;">Available upon request</p>
    </section>

  </div>

  <!-- Right Column (Sidebar) -->
  <aside style="width:35%; background:#4C3A51; color:#fff; padding:25px;">

    <!-- Skills -->
    <section id="preview-skills" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #fff; color:#fff;">Skills</h3>
      <div class="preview-content" style="font-size:13px; color:#fff;">
        <p>Java</p>
        <div style="background:#fff; height:6px; border-radius:4px;">
          <div style="width:80%; background:#000; height:6px; border-radius:4px;"></div>
        </div>
      </div>
    </section>

    <!-- Languages -->
    <section id="preview-languages" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #fff; color:#fff;">Languages</h3>
      <div class="preview-content" style="font-size:13px; display:flex; justify-content:space-between; text-align:center; color:#fff;">
        <div>
          <div style="width:60px; height:60px; border:5px solid #fff; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:auto;">80%</div>
          <p style="margin-top:5px; font-size:12px; color:#fff;">English</p>
        </div>
        <div>
          <div style="width:60px; height:60px; border:5px solid #fff; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:auto;">70%</div>
          <p style="margin-top:5px; font-size:12px; color:#fff;">Urdu</p>
        </div>
        <div>
          <div style="width:60px; height:60px; border:5px solid #fff; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:auto;">60%</div>
          <p style="margin-top:5px; font-size:12px; color:#fff;">Chinese</p>
        </div>
      </div>
    </section>

    <!-- Hobbies -->
    <section id="preview-hobbies" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #fff; color:#fff;">Hobbies</h3>
      <div class="preview-content" style="font-size:13px; color:#fff;">Reading, Chess, Hiking</div>
    </section>

    <!-- Strengths -->
    <section id="preview-strengths" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #fff; color:#fff;">Strengths</h3>
      <div class="preview-content" style="font-size:13px; color:#fff;">Teamwork, Adaptability, Problem Solving</div>
    </section>

    <!-- Achievements -->
    <section id="preview-achievements" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #fff; color:#fff;">Achievements</h3>
      <div class="preview-content" style="font-size:13px; color:#fff;"></div>
    </section>

    <!-- Personal Info -->
    <section id="preview-personal">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #fff; color:#fff;">Personal Info</h3>
      <p id="preview-dob" style="font-size:13px; margin:4px 0; color:#fff;">DOB: 01 Jan 1995</p>
      <p id="preview-gender" style="font-size:13px; margin:4px 0; color:#fff;">Gender: Male</p>
      <p id="preview-nationality" style="font-size:13px; margin:4px 0; color:#fff;">Nationality: Pakistani</p>
    </section>

  </aside>
</div>',
                'css'       => 'h1{font-size:26px;} h3{font-size:18px;}',
                'status'    => 'active',
            ]);


            // Tenth Template for Asia
            Template::create([
                'region_id' => $asia->id,
                'image'     => 'admin/assets/images/regions/asia10.png',
                'html'      => '<div class="resume-wrapper" style="max-width:1000px; margin:auto; border:1px solid #ddd; display:flex; flex-wrap:wrap;">

  <!-- Left Sidebar -->
  <aside style="width:35%; background:#2C6B6B; color:#fff; padding:25px;">

    <!-- Photo + Name -->
    <div style="text-align:center; margin-bottom:20px;">
      <img id="preview-photo" src="https://via.placeholder.com/120" alt="Profile" style="border-radius:50%; width:120px; height:120px; object-fit:cover; border:3px solid #fff;">
      <h1 id="preview-name" style="margin:10px 0 0; font-size:22px; color:#fff;">Your Name</h1>
      <h2 id="preview-title" style="margin:4px 0 10px; font-size:14px; font-weight:normal; color:#fff;">Job Title</h2>
    </div>

    <!-- Contact Info -->
    <section id="preview-contact" style="margin-bottom:20px; font-size:13px; color:#fff;">
      <p id="preview-email">youremail@example.com</p>
      <p id="preview-phone">+92 300 1234567</p>
      <p id="preview-address">Lahore, Pakistan</p>
    </section>

    <!-- Skills -->
    <section id="preview-skills" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #fff; color:#fff;">Skills</h3>
      <div class="preview-content" style="font-size:13px; color:#fff;">
        <p>Java</p>
        <div style="background:#fff; height:6px; border-radius:4px; margin-bottom:8px;">
          <div style="width:80%; background:#000; height:6px; border-radius:4px;"></div>
        </div>
      </div>
    </section>

    <!-- Languages -->
    <section id="preview-languages" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #fff; color:#fff;">Languages</h3>
      <div class="preview-content" style="display:flex; justify-content:space-around; color:#fff;">
        <div style="text-align:center;">
          <div style="width:60px; height:60px; border:5px solid #fff; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:auto;">80%</div>
          <p style="margin-top:5px; font-size:12px; color:#fff;">English</p>
        </div>
        <div style="text-align:center;">
          <div style="width:60px; height:60px; border:5px solid #fff; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:auto;">70%</div>
          <p style="margin-top:5px; font-size:12px; color:#fff;">Urdu</p>
        </div>
        <div style="text-align:center;">
          <div style="width:60px; height:60px; border:5px solid #fff; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:auto;">60%</div>
          <p style="margin-top:5px; font-size:12px; color:#fff;">Chinese</p>
        </div>
      </div>
    </section>

    <!-- Hobbies -->
    <section id="preview-hobbies" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #fff; color:#fff;">Hobbies</h3>
      <div class="preview-content" style="font-size:13px; color:#fff;">Reading, Chess, Hiking</div>
    </section>

    <!-- Strengths -->
    <section id="preview-strengths" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #fff; color:#fff;">Strengths</h3>
      <div class="preview-content" style="font-size:13px; color:#fff;">Teamwork, Adaptability, Problem Solving</div>
    </section>

    <!-- Personal Info -->
    <section id="preview-personal" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #fff; color:#fff;">Personal Info</h3>
      <p id="preview-dob" style="font-size:13px; margin:4px 0; color:#fff;">DOB: 01 Jan 1995</p>
      <p id="preview-gender" style="font-size:13px; margin:4px 0; color:#fff;">Gender: Male</p>
      <p id="preview-nationality" style="font-size:13px; margin:4px 0; color:#fff;">Nationality: Pakistani</p>
    </section>
  </aside>

  <!-- Right Main Content -->
  <main style="width:65%; background:#fff; padding:25px;">

    <!-- Career Objective / Summary -->
    <section id="preview-objective" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #2C6B6B; color:#000;">Career Objective</h3>
      <div class="preview-content" style="font-size:13px; line-height:1.6; color:#000;">
        To secure a challenging position in a reputable organization to expand my learnings, knowledge, and skills.
      </div>
    </section>

    <!-- Work Experience -->
    <section id="preview-experience" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #2C6B6B; color:#000;">Work Experience</h3>
      <div class="preview-content" style="font-size:13px; color:#000;"></div>
    </section>

    <!-- Education -->
    <section id="preview-education" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #2C6B6B; color:#000;">Education</h3>
      <div class="preview-content" style="font-size:13px; color:#000;"></div>
    </section>

    <!-- Projects -->
    <section id="preview-projects" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #2C6B6B; color:#000;">Projects</h3>
      <div class="preview-content" style="font-size:13px; color:#000;"></div>
    </section>

    <!-- Certifications -->
    <section id="preview-certifications" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #2C6B6B; color:#000;">Certifications</h3>
      <div class="preview-content" style="font-size:13px; color:#000;"></div>
    </section>

    <!-- Awards -->
    <section id="preview-awards" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #2C6B6B; color:#000;">Awards / Scholarships</h3>
      <div class="preview-content" style="font-size:13px; color:#000;"></div>
    </section>

    <!-- Internships -->
    <section id="preview-internships" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #2C6B6B; color:#000;">Internships</h3>
      <div class="preview-content" style="font-size:13px; color:#000;"></div>
    </section>

    <!-- Volunteer -->
    <section id="preview-volunteer" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #2C6B6B; color:#000;">Volunteer Work</h3>
      <div class="preview-content" style="font-size:13px; color:#000;"></div>
    </section>

    <!-- Extracurricular -->
    <section id="preview-extracurricular" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #2C6B6B; color:#000;">Extracurricular / Leadership</h3>
      <div class="preview-content" style="font-size:13px; color:#000;"></div>
    </section>

    <!-- Achievements -->
    <section id="preview-achievements" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #2C6B6B; color:#000;">Achievements</h3>
      <div class="preview-content" style="font-size:13px; color:#000;"></div>
    </section>

    <!-- References -->
    <section id="preview-references" style="margin-bottom:20px;">
      <h3 style="font-size:14px; text-transform:uppercase; margin:0 0 8px; border-bottom:2px solid #2C6B6B; color:#000;">References</h3>
      <p style="font-size:13px; color:#000;"></p>
    </section>
  </main>
</div>',
                'css'       => 'h1{font-size:26px;} h3{font-size:18px;}',
                'status'    => 'active',
            ]);
        }



        // ========== Middle East ==========
        $me = Region::where('name', 'Middle East')->first();
        if ($me) {
            // First Template
            Template::create([
                'region_id' => $me->id,
                'image'     => 'admin/assets/images/regions/md1.png',
                'html'      => '<div class="resume-wrapper" style="max-width:1000px;margin:auto;
    font-family:Arial, sans-serif;border:1px solid #ddd;background:#fff;color:#000;">

    <!-- Header -->
    <header style="background:#2d2f68;color:white;padding:20px;display:flex;align-items:center;justify-content:space-between;">
        <div>
            <h1 id="preview-name" style="margin:0;font-size:26px;font-weight:bold;color:#fff;">Your Name</h1>
            <h4 id="preview-title" style="margin:5px 0 0;font-size:14px;font-weight:normal;color:#f1c40f;">
                Job Title / Specialization
            </h4>
        </div>
        <div style="text-align:right;font-size:12px;color:white;">
            <p id="preview-address" style="margin:0;color:white;">Dubai, UAE</p>
            <p id="preview-email" style="margin:0;color:white;">you@example.com</p>
            <p id="preview-phone" style="margin:0;color:white;">+971 50 123 4567</p>
        </div>
    </header>

    <!-- Photo -->
    <div id="preview-photo" style="text-align:center;margin-top:-50px;">
        <img src="https://via.placeholder.com/130"
             alt="Profile Photo"
             style="width:130px;height:130px;border-radius:50%;border:4px solid #fff;">
    </div>

    <div style="display:flex;padding:20px;">

        <!-- Left Column -->
        <aside style="width:35%;padding-right:20px;">

            <!-- Professional Summary -->
            <section id="preview-summary" style="margin-bottom:20px;color:#000;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                           border-bottom:1px solid #ccc;color:#000;margin-top:25px;padding-bottom:5px;">
                    Professional Summary
                </h3>
                <div class="preview-content" style="font-size:12px;line-height:1.5;color:#000;">
                    <!-- Inject -->
                </div>
            </section>

            <!-- Skills -->
            <section id="preview-skills" style="margin-bottom:20px;color:#000;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                           border-bottom:1px solid #ccc;color:#000;margin-top:25px;padding-bottom:5px;">
                    Skills
                </h3>
                <ul class="preview-content" style="font-size:12px;list-style:disc;padding-left:18px;color:#000;">
                    <!-- Inject -->
                </ul>
            </section>

            <!-- Languages -->
            <section id="preview-languages" style="margin-bottom:20px;color:#000;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                           border-bottom:1px solid #ccc;color:#000;margin-top:25px;padding-bottom:5px;">
                    Languages
                </h3>
                <ul class="preview-content" style="font-size:12px;list-style:disc;padding-left:18px;color:#000;">
                    <!-- Inject -->
                </ul>
            </section>

            <!-- Certifications -->
            <section id="preview-certifications" style="margin-bottom:20px;color:#000;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                           border-bottom:1px solid #ccc;color:#000;margin-top:25px;padding-bottom:5px;">
                    Certifications & Licenses
                </h3>
                <div class="preview-content" style="font-size:12px;color:#000;"></div>
            </section>

            <!-- Awards -->
            <section id="preview-awards" style="margin-bottom:20px;color:#000;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                           border-bottom:1px solid #ccc;color:#000;margin-top:25px;padding-bottom:5px;">
                    Awards & Achievements
                </h3>
                <div class="preview-content" style="font-size:12px;color:#000;"></div>
            </section>

            <!-- Personal Info -->
            <section id="preview-personal" style="margin-bottom:20px;color:#000;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                           border-bottom:1px solid #ccc;color:#000;margin-top:25px;padding-bottom:5px;">
                    Personal Details
                </h3>
                <p id="preview-dob" style="font-size:12px;margin:2px 0;">DOB: 01 Jan 1990</p>
                <p id="preview-nationality" style="font-size:12px;margin:2px 0;">Nationality: Indian</p>
                <p id="preview-marital" style="font-size:12px;margin:2px 0;">Marital Status: Married</p>
            </section>

            <!-- Hobbies -->
            <section id="preview-hobbies" style="margin-bottom:20px;color:#000;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                           border-bottom:1px solid #ccc;color:#000;margin-top:25px;padding-bottom:5px;">
                    Hobbies & Interests
                </h3>
                <div class="preview-content" style="font-size:12px;color:#000;"></div>
            </section>

        </aside>

        <!-- Right Column -->
        <main style="width:65%;padding-left:20px;">

            <!-- Work Experience -->
            <section id="preview-experience" style="margin-bottom:20px;color:#000;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                           border-bottom:1px solid #ccc;color:#000;margin-top:25px;padding-bottom:5px;">
                    Work Experience
                </h3>
                <div class="preview-content" style="font-size:13px;color:#000;"></div>
            </section>

            <!-- Education -->
            <section id="preview-education" style="margin-bottom:20px;color:#000;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                           border-bottom:1px solid #ccc;color:#000;margin-top:25px;padding-bottom:5px;">
                    Education
                </h3>
                <div class="preview-content" style="font-size:13px;color:#000;"></div>
            </section>

            <!-- Projects -->
            <section id="preview-projects" style="margin-bottom:20px;color:#000;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                           border-bottom:1px solid #ccc;color:#000;margin-top:25px;padding-bottom:5px;">
                    Projects
                </h3>
                <div class="preview-content" style="font-size:13px;color:#000;"></div>
            </section>

            <!-- Internships -->
            <section id="preview-internships" style="margin-bottom:20px;color:#000;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                           border-bottom:1px solid #ccc;color:#000;margin-top:25px;padding-bottom:5px;">
                    Internships
                </h3>
                <div class="preview-content" style="font-size:13px;color:#000;"></div>
            </section>

            <!-- Volunteer -->
            <section id="preview-volunteer" style="margin-bottom:20px;color:#000;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                           border-bottom:1px solid #ccc;color:#000;margin-top:25px;padding-bottom:5px;">
                    Volunteer Work
                </h3>
                <div class="preview-content" style="font-size:13px;color:#000;"></div>
            </section>

            <!-- Affiliations -->
            <section id="preview-affiliations" style="margin-bottom:20px;color:#000;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                           border-bottom:1px solid #ccc;color:#000;margin-top:25px;padding-bottom:5px;">
                    Professional Affiliations
                </h3>
                <div class="preview-content" style="font-size:13px;color:#000;"></div>
            </section>

            <!-- References -->
            <section id="preview-references" style="color:#000;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                           border-bottom:1px solid #ccc;color:#000;margin-top:25px;padding-bottom:5px;">
                    References
                </h3>
                <p style="font-size:12px;color:#000;"></p>
            </section>

        </main>
    </div>
</div>',
                'css'       => '.page {
    page-break-after: always; /* jab ek page end hoga */
    break-after: page;        /* modern browsers */
}

.page:last-child {
    page-break-after: auto;   /* last page break na ho */
}
',
                'status'    => 'active',
            ]);

            // Second Template for Middle East
            Template::create([
                'region_id' => $me->id,
                'image'     => 'admin/assets/images/regions/md2.png',
                'html'      => '<div class="resume-wrapper" style="max-width:1000px;margin:auto;
    font-family:Arial, sans-serif;border:1px solid #ddd;display:flex;background:#fff;">

    <!-- Sidebar -->
    <aside style="width:35%;background:#2d4d4f;color:#fff;padding:20px;text-align:center;">
        <!-- Photo -->
        <div id="preview-photo" style="margin-bottom:15px;">
            <img src="https://via.placeholder.com/130"
                 alt="Profile Photo"
                 style="width:130px;height:130px;border-radius:50%;border:4px solid #fff;">
        </div>

        <h2 id="preview-name" style="margin:10px 0 0;font-size:22px;font-weight:bold;">Your Name</h2>
        <h4 id="preview-title" style="margin:5px 0 20px;font-size:14px;font-weight:normal;color:#f1c40f;">
            Job Title / Specialization
        </h4>

        <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;border-bottom:1px solid rgba(255,255,255,0.3);padding-bottom:5px;text-align:left;">Profile</h3>
        <div id="preview-summary" style="font-size:12px;line-height:1.5;text-align:left;"></div>

        <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;border-bottom:1px solid rgba(255,255,255,0.3);padding-bottom:5px;text-align:left;">Contact Info</h3>
        <p id="preview-email" style="font-size:12px;text-align:left;"></p>
        <p id="preview-phone" style="font-size:12px;text-align:left;"></p>
        <p id="preview-address" style="font-size:12px;text-align:left;"></p>
        <p id="preview-linkedin" style="font-size:12px;text-align:left;"></p>

        <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;border-bottom:1px solid rgba(255,255,255,0.3);padding-bottom:5px;text-align:left;">Skills</h3>
        <ul id="preview-skills" style="font-size:12px;text-align:left;padding-left:18px;list-style:disc;"></ul>

        <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;border-bottom:1px solid rgba(255,255,255,0.3);padding-bottom:5px;text-align:left;">Languages</h3>
        <ul id="preview-languages" style="font-size:12px;text-align:left;padding-left:18px;list-style:disc;"></ul>

        <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;border-bottom:1px solid rgba(255,255,255,0.3);padding-bottom:5px;text-align:left;">Certifications & Licenses</h3>
        <div id="preview-certifications" style="font-size:12px;text-align:left;"></div>

        <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;border-bottom:1px solid rgba(255,255,255,0.3);padding-bottom:5px;text-align:left;">Awards & Achievements</h3>
        <div id="preview-awards" style="font-size:12px;text-align:left;"></div>

        <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;border-bottom:1px solid rgba(255,255,255,0.3);padding-bottom:5px;text-align:left;">Personal Details</h3>
        <p id="preview-dob" style="font-size:12px;text-align:left;"></p>
        <p id="preview-nationality" style="font-size:12px;text-align:left;"></p>
        <p id="preview-marital" style="font-size:12px;text-align:left;"></p>
        <p id="preview-visa" style="font-size:12px;text-align:left;"></p>

        <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;border-bottom:1px solid rgba(255,255,255,0.3);padding-bottom:5px;text-align:left;">Hobbies & Interests</h3>
        <div id="preview-hobbies" style="font-size:12px;text-align:left;"></div>
    </aside>

    <!-- Main Content -->
    <main style="width:65%;padding:30px;color:#000;">
        <section id="preview-education" style="margin-bottom:20px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;border-bottom:1px solid #ccc;padding-bottom:5px;color:#2d4d4f;">Education</h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <section id="preview-experience" style="margin-bottom:20px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;border-bottom:1px solid #ccc;padding-bottom:5px;color:#2d4d4f;">Work Experience</h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <section id="preview-projects" style="margin-bottom:20px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;border-bottom:1px solid #ccc;padding-bottom:5px;color:#2d4d4f;">Projects</h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <section id="preview-internships" style="margin-bottom:20px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;border-bottom:1px solid #ccc;padding-bottom:5px;color:#2d4d4f;">Internships</h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <section id="preview-volunteer" style="margin-bottom:20px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;border-bottom:1px solid #ccc;padding-bottom:5px;color:#2d4d4f;">Volunteer Work</h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <section id="preview-affiliations" style="margin-bottom:20px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;border-bottom:1px solid #ccc;padding-bottom:5px;color:#2d4d4f;">Professional Affiliations</h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <section id="preview-references">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;border-bottom:1px solid #ccc;padding-bottom:5px;color:#2d4d4f;">References</h3>
            <p style="font-size:12px;color:#000;"></p>
        </section>
    </main>
</div>
',
                'css'       => '',
                'status'    => 'active',
            ]);

            // Third Template for Middle East
            Template::create([
                'region_id' => $me->id,
                'image'     => 'admin/assets/images/regions/md3.png',
                'html'      => '<div class="resume-wrapper" style="max-width:1000px;margin:auto;
    font-family:Arial, sans-serif;border:1px solid #ddd;display:flex;background:#fff;">

    <!-- Sidebar -->
    <aside style="width:35%;background:#222;color:#fff;padding:20px;text-align:center;">
        <!-- Photo -->
        <div id="preview-photo" style="margin-bottom:15px;">
            <img src="https://via.placeholder.com/130"
                 alt="Profile Photo"
                 style="width:130px;height:130px;border-radius:50%;border:4px solid #fff;">
        </div>

        <h2 id="preview-name" style="margin:10px 0 0;font-size:22px;color:#fff;">Your Name</h2>

        <h4 id="preview-title"
            style="margin:5px 0 20px;font-size:14px;font-weight:normal;color:#f1c40f;">
            Job Title / Specialization
        </h4>

        <!-- Contact Info -->
        <h3 class="auto-color"
            style="font-size:14px;font-weight:bold;text-transform:uppercase;
                   border-bottom:1px solid #888;padding-bottom:5px;margin-top:15px;
                   text-align:left;color:#fff;">
            Contact
        </h3>

        <p id="preview-email" class="auto-color"
           style="font-size:12px;text-align:left;color:#fff;"></p>

        <p id="preview-phone" class="auto-color"
           style="font-size:12px;text-align:left;color:#fff;"></p>

        <p id="preview-address" class="auto-color"
           style="font-size:12px;text-align:left;color:#fff;"></p>

        <!-- Skills -->
        <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                   border-bottom:1px solid #888;padding-bottom:5px;margin-top:15px;
                   text-align:left;">
            Skills
        </h3>
        <ul id="preview-skills" style="font-size:12px;text-align:left;padding-left:18px;list-style:disc;"></ul>

        <!-- Languages -->
        <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                   border-bottom:1px solid #888;padding-bottom:5px;margin-top:15px;
                   text-align:left;">
            Languages
        </h3>
        <ul id="preview-languages" style="font-size:12px;text-align:left;padding-left:18px;list-style:disc;"></ul>

        <!-- Certifications -->
        <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                   border-bottom:1px solid #888;padding-bottom:5px;margin-top:15px;
                   text-align:left;">
            Certifications & Licenses
        </h3>
        <div id="preview-certifications" style="font-size:12px;text-align:left;"></div>

        <!-- Awards -->
        <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                   border-bottom:1px solid #888;padding-bottom:5px;margin-top:15px;
                   text-align:left;">
            Awards & Achievements
        </h3>
        <div id="preview-awards" style="font-size:12px;text-align:left;"></div>

        <!-- Personal Info -->
        <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                   border-bottom:1px solid #888;padding-bottom:5px;margin-top:15px;
                   text-align:left;">
            Personal Details
        </h3>
        <p id="preview-dob" style="font-size:12px;text-align:left;"></p>
        <p id="preview-nationality" style="font-size:12px;text-align:left;"></p>
        <p id="preview-marital" style="font-size:12px;text-align:left;"></p>
        <p id="preview-visa" style="font-size:12px;text-align:left;"></p>

        <!-- Hobbies -->
        <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                   border-bottom:1px solid #888;padding-bottom:5px;margin-top:15px;
                   text-align:left;">
            Hobbies & Interests
        </h3>
        <div id="preview-hobbies" style="font-size:12px;text-align:left;"></div>
    </aside>

    <!-- Main Content -->
    <main style="width:65%;padding:30px;color:#000;">
        <!-- Professional Summary -->
        <section id="preview-summary" style="margin-bottom:20px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:1px solid #ccc;padding-bottom:5px;margin-top:15px;
                       color:#222;">
                Professional Summary
            </h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <!-- Work Experience -->
        <section id="preview-experience" style="margin-bottom:20px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:1px solid #ccc;padding-bottom:5px;margin-top:15px;
                       color:#222;">
                Work Experience
            </h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <!-- Education -->
        <section id="preview-education" style="margin-bottom:20px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:1px solid #ccc;padding-bottom:5px;margin-top:15px;
                       color:#222;">
                Education
            </h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <!-- Projects -->
        <section id="preview-projects" style="margin-bottom:20px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:1px solid #ccc;padding-bottom:5px;margin-top:15px;
                       color:#222;">
                Projects
            </h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <!-- Internships -->
        <section id="preview-internships" style="margin-bottom:20px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:1px solid #ccc;padding-bottom:5px;margin-top:15px;
                       color:#222;">
                Internships
            </h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <!-- Volunteer -->
        <section id="preview-volunteer" style="margin-bottom:20px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:1px solid #ccc;padding-bottom:5px;margin-top:15px;
                       color:#222;">
                Volunteer Work
            </h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <!-- Affiliations -->
        <section id="preview-affiliations" style="margin-bottom:20px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:1px solid #ccc;padding-bottom:5px;margin-top:15px;
                       color:#222;">
                Professional Affiliations
            </h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <!-- References -->
        <section id="preview-references">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:1px solid #ccc;padding-bottom:5px;margin-top:15px;
                       color:#222;">
                References
            </h3>
            <p style="font-size:12px;color:#000;"></p>
        </section>
    </main>
</div>
',
                'css'       => 'h1{font-size:28px;} h3{font-size:18px;}',
                'status'    => 'active',
            ]);


            // Fourth Template for Middle East
            Template::create([
                'region_id' => $me->id,
                'image'     => 'admin/assets/images/regions/md4.png',
                'html'      => '<div style="max-width:1000px;margin:auto;
    font-family:Arial, sans-serif;
    background:#16a085; /* lighter teal background */
    padding:20px;">

    <div class="resume-wrapper" style="display:flex;background:#fff;">

        <!-- Sidebar -->
        <aside style="width:35%;background:#0e6251;color:#fff;padding:20px;text-align:center;">
            <!-- Photo -->
            <div id="preview-photo" style="margin-bottom:15px;">
                <img src="https://via.placeholder.com/130"
                     alt="Profile Photo"
                     style="width:130px;height:130px;border-radius:50%;border:4px solid #fff;">
            </div>

            <!-- Name & Title -->
            <h2 id="preview-name" style="margin:10px 0 0;font-size:22px;font-weight:bold;color:#fff;">Your Name</h2>
            <h4 id="preview-title"
                style="margin:5px 0 20px;font-size:14px;font-weight:normal;color:#f1c40f;">
                Job Title / Specialization
            </h4>

            <!-- Profile -->
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:1px solid rgba(255,255,255,0.3);padding-bottom:5px;
                       margin-top:15px;text-align:left;">Profile</h3>
            <div id="preview-summary" style="font-size:12px;text-align:left;line-height:1.5;"></div>

            <!-- Contact Info -->
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:1px solid rgba(255,255,255,0.3);padding-bottom:5px;
                       margin-top:15px;text-align:left;">Contact Info</h3>
            <p id="preview-email" style="font-size:12px;text-align:left;"></p>
            <p id="preview-phone" style="font-size:12px;text-align:left;"></p>
            <p id="preview-address" style="font-size:12px;text-align:left;"></p>
            <p id="preview-linkedin" style="font-size:12px;text-align:left;"></p>

            <!-- Skills -->
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:1px solid rgba(255,255,255,0.3);padding-bottom:5px;
                       margin-top:15px;text-align:left;">Skills</h3>
            <ul id="preview-skills" style="font-size:12px;text-align:left;padding-left:18px;list-style:disc;"></ul>

            <!-- Languages -->
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:1px solid rgba(255,255,255,0.3);padding-bottom:5px;
                       margin-top:15px;text-align:left;">Languages</h3>
            <ul id="preview-languages" style="font-size:12px;text-align:left;padding-left:18px;list-style:disc;"></ul>

            <!-- Certifications -->
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:1px solid rgba(255,255,255,0.3);padding-bottom:5px;
                       margin-top:15px;text-align:left;">Certifications & Licenses</h3>
            <div id="preview-certifications" style="font-size:12px;text-align:left;"></div>

            <!-- Awards -->
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:1px solid rgba(255,255,255,0.3);padding-bottom:5px;
                       margin-top:15px;text-align:left;">Awards & Achievements</h3>
            <div id="preview-awards" style="font-size:12px;text-align:left;"></div>

            <!-- Personal Info -->
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:1px solid rgba(255,255,255,0.3);padding-bottom:5px;
                       margin-top:15px;text-align:left;">Personal Details</h3>
            <p id="preview-dob" style="font-size:12px;text-align:left;"></p>
            <p id="preview-nationality" style="font-size:12px;text-align:left;"></p>
            <p id="preview-marital" style="font-size:12px;text-align:left;"></p>
            <p id="preview-visa" style="font-size:12px;text-align:left;"></p>

            <!-- Hobbies -->
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:1px solid rgba(255,255,255,0.3);padding-bottom:5px;
                       margin-top:15px;text-align:left;">Hobbies & Interests</h3>
            <div id="preview-hobbies" style="font-size:12px;text-align:left;"></div>
        </aside>

        <!-- Main Content -->
        <main style="width:65%;padding:30px;color:#000;background:#fff;">
            <!-- Work Experience -->
            <section id="preview-experience" style="margin-bottom:20px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                           border-bottom:1px solid #ccc;padding-bottom:5px;margin-top:15px;
                           color:#0e6251;">Work Experience</h3>
                <div class="preview-content" style="font-size:13px;color:#000;"></div>
            </section>

            <!-- Education -->
            <section id="preview-education" style="margin-bottom:20px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                           border-bottom:1px solid #ccc;padding-bottom:5px;margin-top:15px;
                           color:#0e6251;">Education</h3>
                <div class="preview-content" style="font-size:13px;color:#000;"></div>
            </section>

            <!-- Projects -->
            <section id="preview-projects" style="margin-bottom:20px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                           border-bottom:1px solid #ccc;padding-bottom:5px;margin-top:15px;
                           color:#0e6251;">Projects</h3>
                <div class="preview-content" style="font-size:13px;color:#000;"></div>
            </section>

            <!-- Internships -->
            <section id="preview-internships" style="margin-bottom:20px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                           border-bottom:1px solid #ccc;padding-bottom:5px;margin-top:15px;
                           color:#0e6251;">Internships</h3>
                <div class="preview-content" style="font-size:13px;color:#000;"></div>
            </section>

            <!-- Volunteer -->
            <section id="preview-volunteer" style="margin-bottom:20px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                           border-bottom:1px solid #ccc;padding-bottom:5px;margin-top:15px;
                           color:#0e6251;">Volunteer Work</h3>
                <div class="preview-content" style="font-size:13px;color:#000;"></div>
            </section>

            <!-- Affiliations -->
            <section id="preview-affiliations" style="margin-bottom:20px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                           border-bottom:1px solid #ccc;padding-bottom:5px;margin-top:15px;
                           color:#0e6251;">Professional Affiliations</h3>
                <div class="preview-content" style="font-size:13px;color:#000;"></div>
            </section>

            <!-- References -->
            <section id="preview-references">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                           border-bottom:1px solid #ccc;padding-bottom:5px;margin-top:15px;
                           color:#0e6251;">References</h3>
                <p style="font-size:12px;color:#000;"></p>
            </section>
        </main>
    </div>
</div>
',
                'css'       => 'h1{font-size:28px;} h3{font-size:18px;}',
                'status'    => 'active',
            ]);


            // Fifth Template for Middle East
            Template::create([
                'region_id' => $me->id,
                'image'     => 'admin/assets/images/regions/md5.png',
                'html'      => '<div class="resume-wrapper" style="max-width:900px;margin:auto;
    font-family:Arial, sans-serif;border:1px solid #ddd;background:#fff;">

    <!-- Header -->
    <header style="background:#111;color:#fff;text-align:center;padding:20px;position:relative;">
        <!-- Photo -->
        <div id="preview-photo" style="margin-bottom:10px;">
            <img src="https://via.placeholder.com/120"
                 alt="Profile Photo"
                 style="width:120px;height:120px;border-radius:50%;border:4px solid #f1c40f;">
        </div>

        <!-- Name & Title -->
        <h2 id="preview-name" style="margin:5px 0;font-size:24px;font-weight:bold;color:#fff;">Your Name</h2>
        <h4 id="preview-title" style="margin:0;font-size:14px;font-weight:normal;color:#f1c40f;">Job Title / Specialization</h4>
    </header>

    <!-- Contact Info Strip -->
        <div style="background:#f1c40f;color:#fff;display:flex;justify-content:center;
                    gap: 15px; /* spacing between items */
                    padding:12px;font-size:12px;font-weight:bold;flex-wrap:wrap;">
            <span id="preview-address">Riyadh, Saudi Arabia</span>
            <span id="preview-phone">+966 555 444 333</span>
            <span id="preview-email">my.email@gmail.com</span>
        </div>


    <!-- Main Content -->
    <main style="padding:25px;color:#000;">

        <!-- Professional Summary -->
        <section id="preview-summary" style="margin-bottom:20px;">
            <p style="font-size:13px;line-height:1.6;color:#000;">

            </p>
        </section>

        <!-- Work Experience -->
        <section id="preview-experience" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:2px solid #111;padding-bottom:5px;margin-top:25px;color:#000;">
                Work Experience
            </h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <!-- Education -->
        <section id="preview-education" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:2px solid #111;padding-bottom:5px;margin-top:25px;color:#000;">
                Education
            </h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <!-- Skills -->
        <section id="preview-skills" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:2px solid #111;padding-bottom:5px;margin-top:25px;color:#000;">
                Skills
            </h3>
            <ul style="font-size:13px;list-style:disc;padding-left:20px;color:#000;"></ul>
        </section>

        <!-- Projects -->
        <section id="preview-projects" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:2px solid #111;padding-bottom:5px;margin-top:25px;color:#000;">
                Projects
            </h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <!-- Certifications -->
        <section id="preview-certifications" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:2px solid #111;padding-bottom:5px;margin-top:25px;color:#000;">
                Certifications & Licenses
            </h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <!-- Languages -->
        <section id="preview-languages" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:2px solid #111;padding-bottom:5px;margin-top:25px;color:#000;">
                Languages
            </h3>
            <ul style="font-size:13px;list-style:disc;padding-left:20px;color:#000;"></ul>
        </section>

        <!-- Awards -->
        <section id="preview-awards" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:2px solid #111;padding-bottom:5px;margin-top:25px;color:#000;">
                Awards & Achievements
            </h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <!-- Internships -->
        <section id="preview-internships" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:2px solid #111;padding-bottom:5px;margin-top:25px;color:#000;">
                Internships
            </h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <!-- Volunteer -->
        <section id="preview-volunteer" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:2px solid #111;padding-bottom:5px;margin-top:25px;color:#000;">
                Volunteer Work
            </h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <!-- Affiliations -->
        <section id="preview-affiliations" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:2px solid #111;padding-bottom:5px;margin-top:25px;color:#000;">
                Professional Affiliations
            </h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <!-- Personal Details -->
        <section id="preview-personal" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                    border-bottom:2px solid #111;padding-bottom:5px;margin-top:25px;color:#000;">
                Personal Details
            </h3>

            <div style="font-size:13px;color:#000;display:flex;gap:5px;margin-bottom:5px;">
                <strong style="min-width:120px;">Date of Birth:</strong>
                <span id="preview-dob"></span>
            </div>

            <div style="font-size:13px;color:#000;display:flex;gap:5px;margin-bottom:5px;">
                <strong style="min-width:120px;">Nationality:</strong>
                <span id="preview-nationality"></span>
            </div>

            <div style="font-size:13px;color:#000;display:flex;gap:5px;margin-bottom:5px;">
                <strong style="min-width:120px;">Marital Status:</strong>
                <span id="preview-marital"></span>
            </div>

            <div style="font-size:13px;color:#000;display:flex;gap:5px;margin-bottom:5px;">
                <strong style="min-width:120px;">Gender:</strong>
                <span id="preview-gender"></span>
            </div>

        </section>




        <!-- Hobbies -->
        <section id="preview-hobbies" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:2px solid #111;padding-bottom:5px;margin-top:25px;color:#000;">
                Hobbies & Interests
            </h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <!-- References -->
        <section id="preview-references">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:2px solid #111;padding-bottom:5px;margin-top:25px;color:#000;">
                References
            </h3>
            <p style="font-size:12px;color:#000;"></p>
        </section>
    </main>
</div>
',
                'css'       => 'h1{font-size:28px;} h3{font-size:18px;}',
                'status'    => 'active',
            ]);


            // Sixth Template for Middle East
            Template::create([
                'region_id' => $me->id,
                'image'     => 'admin/assets/images/regions/md6.png',
                'html'      => '<div class="resume-wrapper" style="max-width:1000px;margin:auto;
    font-family:Arial, sans-serif;border:1px solid #ddd;background:#fff;">

    <!-- Header -->
    <header style="background:#2c3e50;color:#fff;display:flex;align-items:center;padding:20px;">
        <!-- Photo -->
        <div id="preview-photo" style="margin-right:20px;">
            <img src="https://via.placeholder.com/100"
                 alt="Profile Photo"
                 style="width:100px;height:100px;border-radius:50%;">
        </div>
        <!-- Name & Title -->
        <div>
            <h2 id="preview-name" style="margin:0;font-size:24px;font-weight:bold;color:#fff;">Your Name</h2>
            <h4 id="preview-title" style="margin:5px 0 0;font-size:14px;font-weight:normal;color:#f1c40f;">Job Title / Specialization</h4>
        </div>
    </header>

    <div style="display:flex;">
        <!-- Sidebar -->
        <aside style="width:35%;background:#fbeaea;padding:20px;color:#000;">
            <!-- Contact -->
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;border-bottom:1px solid #bbb;padding-bottom:5px;margin-top:15px;color:#000;">Contact Details</h3>
            <p id="preview-email" style="font-size:13px;margin:5px 0;color:#000;"></p>
            <p id="preview-phone" style="font-size:13px;margin:5px 0;color:#000;"></p>
            <p id="preview-address" style="font-size:13px;margin:5px 0;color:#000;"></p>

            <!-- Education -->
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;border-bottom:1px solid #bbb;padding-bottom:5px;margin-top:25px;color:#000;">Education</h3>
            <div id="preview-education" style="font-size:13px;color:#000;"></div>

            <!-- Skills -->
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;border-bottom:1px solid #bbb;padding-bottom:5px;margin-top:25px;color:#000;">Skills</h3>
            <ul id="preview-skills" style="font-size:13px;list-style:disc;padding-left:18px;color:#000;"></ul>

            <!-- Personal Details -->
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                    border-bottom:1px solid #bbb;padding-bottom:5px;margin-top:25px;color:#000;">
                Personal Details
            </h3>

            <div style="font-size:13px;color:#000;display:flex;justify-content:space-between;margin-bottom:5px;">
                <strong>DOB:</strong>
                <span id="preview-dob"></span>
            </div>

            <div style="font-size:13px;color:#000;display:flex;justify-content:space-between;margin-bottom:5px;">
                <strong>Nationality:</strong>
                <span id="preview-nationality"></span>
            </div>

            <div style="font-size:13px;color:#000;display:flex;justify-content:space-between;margin-bottom:5px;">
                <strong>Marital:</strong>
                <span id="preview-marital"></span>
            </div>

            <div style="font-size:13px;color:#000;display:flex;justify-content:space-between;margin-bottom:5px;">
                <strong>Gender:</strong>
                <span id="preview-gender"></span>
            </div>



            <!-- Hobbies -->
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;border-bottom:1px solid #bbb;padding-bottom:5px;margin-top:25px;color:#000;">Hobbies & Interests</h3>
            <div id="preview-hobbies" style="font-size:13px;color:#000;"></div>
        </aside>

        <!-- Main Content -->
        <main style="width:65%;padding:20px;">
            <!-- Summary -->
            <section id="preview-summary" style="margin-bottom:20px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                        border-bottom:1px solid #111;padding-bottom:5px;color:#000;">
                    Professional Summary
                </h3>
                <div style="font-size:13px;color:#000 !important;" id="summary-content"></div>
            </section>

            <!-- Work Experience -->
            <section id="preview-experience" style="margin-bottom:20px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;border-bottom:1px solid #111;padding-bottom:5px;color:#000;">Work Experience</h3>
                <div class="preview-content" style="font-size:13px;color:#000;"></div>
            </section>

            <!-- Projects -->
            <section id="preview-projects" style="margin-bottom:20px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;border-bottom:1px solid #111;padding-bottom:5px;color:#000;">Projects</h3>
                <div class="preview-content" style="font-size:13px;color:#000;"></div>
            </section>

            <!-- Certifications -->
            <section id="preview-certifications" style="margin-bottom:20px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;border-bottom:1px solid #111;padding-bottom:5px;color:#000;">Certifications & Licenses</h3>
                <div class="preview-content" style="font-size:13px;color:#000;"></div>
            </section>

            <!-- Languages -->
            <section id="preview-languages" style="margin-bottom:20px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                        border-bottom:1px solid #111;padding-bottom:5px;color:#000;">
                    Languages
                </h3>
                <ul style="font-size:13px;list-style:disc;padding-left:18px;color:#000 !important;" id="languages-list"></ul>
            </section>

            <!-- Awards -->
            <section id="preview-awards" style="margin-bottom:20px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;border-bottom:1px solid #111;padding-bottom:5px;color:#000;">Awards & Achievements</h3>
                <div class="preview-content" style="font-size:13px;color:#000;"></div>
            </section>

            <!-- Internships -->
            <section id="preview-internships" style="margin-bottom:20px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;border-bottom:1px solid #111;padding-bottom:5px;color:#000;">Internships</h3>
                <div class="preview-content" style="font-size:13px;color:#000;"></div>
            </section>

            <!-- Volunteer -->
            <section id="preview-volunteer" style="margin-bottom:20px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;border-bottom:1px solid #111;padding-bottom:5px;color:#000;">Volunteer Work</h3>
                <div class="preview-content" style="font-size:13px;color:#000;"></div>
            </section>

            <!-- Affiliations -->
            <section id="preview-affiliations" style="margin-bottom:20px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;border-bottom:1px solid #111;padding-bottom:5px;color:#000;">Professional Affiliations</h3>
                <div class="preview-content" style="font-size:13px;color:#000;"></div>
            </section>

            <!-- References -->
            <section id="preview-references">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                        border-bottom:1px solid #111;padding-bottom:5px;color:#000;">
                    References
                </h3>
                <p style="font-size:13px;color:#000 !important;" id="references-content">

                </p>
            </section>
        </main>
    </div>
</div>
',
                'css'       => 'h1{font-size:28px;} h3{font-size:18px;}',
                'status'    => 'active',
            ]);


            // Seventh Template for Middle East
            Template::create([
                'region_id' => $me->id,
                'image'     => 'admin/assets/images/regions/md7.png',
                'html'      => '<div class="resume-wrapper" style="max-width:1000px;margin:auto;
    font-family:Arial, sans-serif;border:1px solid #ddd;display:flex;">

    <!-- Sidebar -->
    <aside style="width:35%;background:#7a2d36;color:#fff;padding:25px;text-align:center;">
        <!-- Photo -->
        <div id="preview-photo" style="margin-bottom:15px;">
            <img src="https://via.placeholder.com/150"
                 alt="Profile Photo"
                 style="width:150px;height:150px;border-radius:50%;border:4px solid #fff;">
        </div>

        <!-- Contact -->
        <section id="preview-contact" style="text-align:left;margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:1px solid #fff;padding-bottom:5px;">My Contact</h3>
            <p id="preview-email" style="font-size:12px;margin:6px 0;">you@example.com</p>
            <p id="preview-phone" style="font-size:12px;margin:6px 0;">+971 50 123 4567</p>
            <p id="preview-address" style="font-size:12px;margin:6px 0;">Dubai, UAE</p>
        </section>

        <!-- Skills -->
        <section id="preview-skills" style="text-align:left;margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:1px solid #fff;padding-bottom:5px;">Skills</h3>
            <ul class="preview-content" style="font-size:12px;list-style:disc;padding-left:18px;">
                <!-- Inject -->
            </ul>
        </section>

        <!-- Languages -->
        <section id="preview-languages" style="text-align:left;margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:1px solid #fff;padding-bottom:5px;">Languages</h3>
            <ul class="preview-content" style="font-size:12px;list-style:disc;padding-left:18px;">
                <!-- Inject -->
            </ul>
        </section>

        <!-- Certifications -->
        <section id="preview-certifications" style="text-align:left;margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:1px solid #fff;padding-bottom:5px;">Certifications & Licenses</h3>
            <div class="preview-content" style="font-size:12px;"></div>
        </section>

        <!-- Awards -->
        <section id="preview-awards" style="text-align:left;margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:1px solid #fff;padding-bottom:5px;">Awards & Achievements</h3>
            <div class="preview-content" style="font-size:12px;"></div>
        </section>

        <!-- Education -->
        <section id="preview-education" style="text-align:left;margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:1px solid #fff;padding-bottom:5px;">Education</h3>
            <div class="preview-content" style="font-size:12px;"></div>
        </section>

        <!-- Personal Details -->
        <section id="preview-personal" style="text-align:left;margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:1px solid #fff;padding-bottom:5px;">Personal Details</h3>
            <p style="font-size:12px;margin:3px 0;"><strong>DOB:</strong> <span id="preview-dob"></span></p>
            <p style="font-size:12px;margin:3px 0;"><strong>Nationality:</strong> <span id="preview-nationality"></span></p>
            <p style="font-size:12px;margin:3px 0;"><strong>Marital Status:</strong> <span id="preview-marital"></span></p>
            <p style="font-size:12px;margin:3px 0;"><strong>Visa Status:</strong> <span id="preview-visa"></span></p>
        </section>

        <!-- Hobbies -->
        <section id="preview-hobbies" style="text-align:left;margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;
                       border-bottom:1px solid #fff;padding-bottom:5px;">Hobbies & Interests</h3>
            <div class="preview-content" style="font-size:12px;"></div>
        </section>
    </aside>

    <!-- Main Content -->
    <main style="width:65%;background:#fff;padding:30px;color:#000;">
        <!-- Header -->
        <div style="border-bottom:2px solid #7a2d36;margin-bottom:20px;">
            <h1 id="preview-name" style="margin:0;font-size:26px;font-weight:bold;color:#7a2d36;">Your Name</h1>
            <h4 id="preview-title" style="margin:5px 0 0;font-size:14px;font-weight:normal;color:#444;">
                Job Title / Specialization
            </h4>
        </div>

        <!-- Professional Summary -->
        <section id="preview-summary" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;color:#7a2d36;
                       border-bottom:1px solid #7a2d36;padding-bottom:4px;">Professional Summary</h3>
            <div class="preview-content" style="font-size:13px;line-height:1.6;"></div>
        </section>

        <!-- Work Experience -->
        <section id="preview-experience" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;color:#7a2d36;
                       border-bottom:1px solid #7a2d36;padding-bottom:4px;">Work Experience</h3>
            <div class="preview-content" style="font-size:13px;"></div>
        </section>

        <!-- Projects -->
        <section id="preview-projects" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;color:#7a2d36;
                       border-bottom:1px solid #7a2d36;padding-bottom:4px;">Projects</h3>
            <div class="preview-content" style="font-size:13px;"></div>
        </section>

        <!-- Internships -->
        <section id="preview-internships" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;color:#7a2d36;
                       border-bottom:1px solid #7a2d36;padding-bottom:4px;">Internships</h3>
            <div class="preview-content" style="font-size:13px;"></div>
        </section>

        <!-- Volunteer Work -->
        <section id="preview-volunteer" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;color:#7a2d36;
                       border-bottom:1px solid #7a2d36;padding-bottom:4px;">Volunteer Work</h3>
            <div class="preview-content" style="font-size:13px;"></div>
        </section>

        <!-- Affiliations -->
        <section id="preview-affiliations" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;color:#7a2d36;
                       border-bottom:1px solid #7a2d36;padding-bottom:4px;">Professional Affiliations</h3>
            <div class="preview-content" style="font-size:13px;"></div>
        </section>

        <!-- References -->
        <section id="preview-references">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;color:#7a2d36;
                       border-bottom:1px solid #7a2d36;padding-bottom:4px;">References</h3>
            <p style="font-size:13px;"></p>
        </section>
    </main>
</div>
',
                'css'       => 'h1{font-size:28px;} h3{font-size:18px;}',
                'status'    => 'active',
            ]);


            // Eigth Template for Middle East
            Template::create([
                'region_id' => $me->id,
                'image'     => 'admin/assets/images/regions/md8.png',
                'html'      => '<div class="resume-wrapper" style="max-width:1000px;margin:auto;
    font-family:Arial, sans-serif;border:1px solid #ddd;background:#fff;">

    <!-- Header with Photo -->
    <div style="background:#000;color:#fff;text-align:center;padding:20px;">
        <div id="preview-photo" style="margin:auto;">
            <img src="https://via.placeholder.com/120"
                 alt="Profile Photo"
                 style="width:120px;height:120px;border-radius:50%;border:4px solid #f1c40f;">
        </div>
    </div>

    <!-- Name Bar -->
    <div style="background:#f1c40f;text-align:center;padding:10px;">
        <h1 id="preview-name" style="margin:0;font-size:22px;font-weight:bold;color:#000;">
            Your Full Name
        </h1>
        <h4 id="preview-title" style="margin:5px 0 0;font-size:14px;font-weight:bold;color:#444;">
            Job Title / Specialization
        </h4>
    </div>


    <!-- Contact Info -->
<section id="preview-contact" style="padding:20px;border-bottom:1px solid #ddd;">
    <h3 style="font-size:15px;font-weight:bold;margin-bottom:15px;color:#000;">
        <span style="color:#f1c40f;">📇</span> Contact Information
    </h3>

    <div style="display:flex;justify-content:space-between;gap:40px;flex-wrap:wrap;">

        <!-- Left Column (Address, Phone, Email) -->
        <div style="flex:1;min-width:230px;">
            <p style="margin:8px 0;font-size:13px;color:#333;">
                <span style="color:#f1c40f;margin-right:6px;">📍</span>
                <strong>Address:</strong> <span id="preview-address">Dubai, UAE</span>
            </p>
            <p style="margin:8px 0;font-size:13px;color:#333;">
                <span style="color:#f1c40f;margin-right:6px;">📞</span>
                <strong>Phone:</strong> <span id="preview-phone">+971 50 123 4567</span>
            </p>
            <p style="margin:8px 0;font-size:13px;color:#333;">
                <span style="color:#f1c40f;margin-right:6px;">✉️</span>
                <strong>Email:</strong> <span id="preview-email">you@example.com</span>
            </p>
        </div>

        <!-- Right Column (DOB, Nationality, Marital, Visa) -->
        <div style="flex:1;min-width:230px;">
            <p style="margin:8px 0;font-size:13px;color:#333;">
                <span style="color:#f1c40f;margin-right:6px;">📅</span>
                <strong>DOB:</strong> <span id="preview-dob">27 January, 2000</span>
            </p>
            <p style="margin:8px 0;font-size:13px;color:#333;">
                <span style="color:#f1c40f;margin-right:6px;">🌍</span>
                <strong>Nationality:</strong> <span id="preview-nationality">Pakistani</span>
            </p>
            <p style="margin:8px 0;font-size:13px;color:#333;">
                <span style="color:#f1c40f;margin-right:6px;">❤️</span>
                <strong>Marital Status:</strong> <span id="preview-marital">Unmarried</span>
            </p>
            <p style="margin:8px 0;font-size:13px;color:#333;">
                <span style="color:#f1c40f;margin-right:6px;">🛂</span>
                <strong>Visa Status:</strong> <span id="preview-visa">Valid UAE Residence Visa</span>
            </p>
        </div>
    </div>
</section>



    <!-- Two Columns -->
    <div style="display:flex;padding:20px;">

        <!-- Left Column -->
        <div style="width:50%;padding-right:20px;border-right:1px solid #ddd;">

            <!-- Profile Summary -->
            <section id="preview-summary" style="margin-bottom:25px;">
                <h3 style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#000;">
                    <span style="color:#f1c40f;">📝</span> Professional Summary
                </h3>
                <div class="preview-content" style="font-size:13px;color:#333;">
                    Enthusiastic professional with proven experience in...
                </div>
            </section>

            <!-- Work Experience -->
            <section id="preview-experience" style="margin-bottom:25px;">
                <h3 style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#000;">
                    <span style="color:#f1c40f;">💼</span> Work Experience
                </h3>
                <div class="preview-content" style="font-size:13px;color:#333;">
                    <p><strong>Tour Guide – Tishoury Tours</strong><br>
                    02/2018 – Present, Dubai<br>
                    - Guided groups across major landmarks<br>
                    - Ensured safety and satisfaction</p>
                </div>
            </section>

            <!-- Education -->
            <section id="preview-education" style="margin-bottom:25px;">
                <h3 style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#000;">
                    <span style="color:#f1c40f;">🎓</span> Education
                </h3>
                <div class="preview-content" style="font-size:13px;color:#333;"></div>
            </section>

            <!-- Skills -->
            <section id="preview-skills" style="margin-bottom:25px;">
                <h3 style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#000;">
                    <span style="color:#f1c40f;">⚙️</span> Skills
                </h3>
                <ul style="font-size:13px;color:#333;list-style:disc;padding-left:18px;"></ul>
            </section>
        </div>

        <!-- Right Column -->
        <div style="width:50%;padding-left:20px;">

            <!-- Volunteer Work -->
            <section id="preview-volunteer" style="margin-bottom:25px;">
                <h3 style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#000;">
                    <span style="color:#f1c40f;">🤝</span> Volunteer Work
                </h3>
                <div class="preview-content" style="font-size:13px;color:#333;"></div>
            </section>

            <!-- Certifications -->
            <section id="preview-certifications" style="margin-bottom:25px;">
                <h3 style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#000;">
                    <span style="color:#f1c40f;">📜</span> Certifications & Licenses
                </h3>
                <div class="preview-content" style="font-size:13px;color:#333;"></div>
            </section>

            <!-- Languages -->
            <section id="preview-languages" style="margin-bottom:25px;">
                <h3 style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#000;">
                    <span style="color:#f1c40f;">🌐</span> Languages
                </h3>
                <div class="preview-content" style="font-size:13px;color:#333;"></div>
            </section>

            <!-- Awards -->
            <section id="preview-awards" style="margin-bottom:25px;">
                <h3 style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#000;">
                    <span style="color:#f1c40f;">🏆</span> Awards & Achievements
                </h3>
                <div class="preview-content" style="font-size:13px;color:#333;"></div>
            </section>

            <!-- Hobbies -->
            <section id="preview-hobbies" style="margin-bottom:25px;">
                <h3 style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#000;">
                    <span style="color:#f1c40f;">🎮</span> Hobbies & Interests
                </h3>
                <div class="preview-content" style="font-size:13px;color:#333;"></div>
            </section>

            <!-- References -->
            <section id="preview-references">
                <h3 style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#000;">
                    <span style="color:#f1c40f;">👤</span> References
                </h3>
                <p id="preview-references-content" style="font-size:13px;color:#333;">

                </p>
            </section>
        </div>
    </div>
</div>
',
                'css'       => 'h1{font-size:28px;} h3{font-size:18px;}',
                'status'    => 'active',
            ]);


            // Ninth Template for Middle East
            Template::create([
                'region_id' => $me->id,
                'image'     => 'admin/assets/images/regions/md9.png',
                'html'      => '<div class="resume-wrapper" style="max-width:1000px;margin:auto;
    font-family:Arial, sans-serif;border:1px solid #ddd;display:flex;">

    <!-- Left Sidebar -->
    <aside style="width:35%;background:#009688;color:#fff;padding:25px;text-align:center;">

        <!-- Profile Photo -->
        <div id="preview-photo" style="margin-bottom:15px;">
            <img src="https://via.placeholder.com/150"
                 alt="Profile Photo"
                 style="width:150px;height:150px;border-radius:50%;border:4px solid #fff;">
        </div>

        <!-- Name -->
        <h2 id="preview-name" style="margin:0;font-size:22px;">Your Full Name</h2>
        <h4 id="preview-title" style="margin:5px 0 20px;font-size:14px;font-weight:normal;">Job Title / Specialization</h4>

        <!-- Contact Info -->
        <section style="text-align:left;margin-bottom:20px;">
            <h3 style="font-size:14px;font-weight:bold;margin-bottom:8px;">📞 Contact Me</h3>
            <p><strong>Phone:</strong> <span id="preview-phone">+971 50 123 4567</span></p>
            <p><strong>Email:</strong> <span id="preview-email">you@example.com</span></p>
            <p><strong>Address:</strong> <span id="preview-address">Dubai, UAE</span></p>
        </section>

        <!-- Personal Details -->
        <section style="text-align:left;margin-bottom:20px;">
            <h3 style="font-size:14px;font-weight:bold;margin-bottom:8px;">🧾 Personal Details</h3>
            <p><strong>DOB:</strong> <span id="preview-dob">27 January, 2000</span></p>
            <p><strong>Nationality:</strong> <span id="preview-nationality">Pakistani</span></p>
            <p><strong>Marital:</strong> <span id="preview-marital">Single</span></p>
            <p><strong>Visa:</strong> <span id="preview-visa">Valid UAE Residence Visa</span></p>
        </section>

        <!-- Education -->
        <section style="text-align:left;margin-bottom:20px;">
            <h3 style="font-size:14px;font-weight:bold;margin-bottom:8px;">🎓 Education</h3>
            <div id="preview-education" style="font-size:13px;"></div>
        </section>

        <!-- References -->
        <section style="text-align:left;margin-bottom:20px;">
            <h3 style="font-size:14px;font-weight:bold;margin-bottom:8px;">👤 References</h3>
            <div id="preview-references" style="font-size:13px;">
            </div>

        </section>
    </aside>

    <!-- Right Main Content -->
    <main style="width:65%;background:#fff;padding:30px;color:#000;">

        <!-- Professional Summary -->
        <section id="preview-summary" style="margin-bottom:25px;">
            <h3 style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#000;">📝 Professional Summary</h3>
            <div class="preview-content" style="font-size:13px;line-height:1.6;color:#000;">
                Experienced professional with expertise in...
            </div>
        </section>

        <!-- Work Experience -->
        <section id="preview-experience" style="margin-bottom:25px;">
            <h3 style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#000;">💼 Work Experience</h3>
            <div class="preview-content" style="font-size:13px;color:#000;">
                <p><strong>Tour Guide – Tishoury Tours</strong><br>
                2018 – Present | Dubai, UAE<br>
                - Led international tour groups<br>
                - Ensured guest satisfaction</p>
            </div>
        </section>

        <!-- Skills -->
        <section id="preview-skills" style="margin-bottom:25px;">
            <h3 style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#000;">⚙️ Skills</h3>
            <ul style="font-size:13px;list-style:disc;padding-left:18px;color:#000;"></ul>
        </section>

        <!-- Projects -->
        <section id="preview-projects" style="margin-bottom:25px;">
            <h3 style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#000;">📂 Projects</h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <!-- Certifications -->
        <section id="preview-certifications" style="margin-bottom:25px;">
            <h3 style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#000;">📜 Certifications & Licenses</h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <!-- Languages -->
        <section id="preview-languages" style="margin-bottom:25px;">
            <h3 style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#000;">🌐 Languages</h3>
            <p style="font-size:13px;color:#000;"></p>
        </section>

        <!-- Awards -->
        <section id="preview-awards" style="margin-bottom:25px;">
            <h3 style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#000;">🏆 Awards & Achievements</h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <!-- Internships -->
        <section id="preview-internships" style="margin-bottom:25px;">
            <h3 style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#000;">🎯 Internships</h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <!-- Volunteer Work -->
        <section id="preview-volunteer" style="margin-bottom:25px;">
            <h3 style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#000;">🤝 Volunteer Work</h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <!-- Affiliations -->
        <section id="preview-affiliations" style="margin-bottom:25px;">
            <h3 style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#000;">🏢 Professional Affiliations</h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <!-- Hobbies -->
        <section id="preview-hobbies" style="margin-bottom:25px;">
            <h3 style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#000;">🎮 Hobbies & Interests</h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>
    </main>
</div>
',
                'css'       => 'h1{font-size:28px;} h3{font-size:18px;}',
                'status'    => 'active',
            ]);


            // Tenth Template for Middle East
            Template::create([
                'region_id' => $me->id,
                'image'     => 'admin/assets/images/regions/md10.png',
                'html'      => '<div class="resume-wrapper" style="max-width:1000px;margin:auto;
    font-family:Arial, sans-serif;border:1px solid #ddd;display:flex;">

    <!-- Left Sidebar -->
    <aside style="width:35%;background:#e0f7f5;padding:25px;text-align:center;">

        <!-- Profile Photo -->
        <div id="preview-photo" style="margin-bottom:15px;">
            <img src="https://via.placeholder.com/150"
                 alt="Profile Photo"
                 style="width:150px;height:150px;border-radius:50%;border:4px solid #009688;">
        </div>

        <!-- Name -->
        <h2 id="preview-name" style="margin:0;font-size:22px;color:#009688;">Your Full Name</h2>
        <h4 id="preview-title" style="margin:5px 0 20px;font-size:14px;font-weight:normal;color:#333;">Job Title / Specialization</h4>

        <!-- Contact Info -->
        <section style="text-align:left;margin-bottom:20px;color:#000;">
            <h3 style="font-size:14px;font-weight:bold;margin-bottom:8px;color:#009688;">📞 Contact Me</h3>
            <p><strong>Phone:</strong> <span id="preview-phone">+971 50 123 4567</span></p>
            <p><strong>Email:</strong> <span id="preview-email">you@example.com</span></p>
            <p><strong>Address:</strong> <span id="preview-address">Dubai, UAE</span></p>
        </section>

        <!-- Education -->
        <section style="text-align:left;margin-bottom:20px;color:#000;">
            <h3 style="font-size:14px;font-weight:bold;margin-bottom:8px;color:#009688;">🎓 Education</h3>
            <div id="preview-education" style="font-size:13px;"></div>
        </section>

        <!-- Personal Details -->
        <section style="text-align:left;margin-bottom:20px;color:#000;">
            <h3 style="font-size:14px;font-weight:bold;margin-bottom:8px;color:#009688;">
                🧾 Personal Details
            </h3>
            <div style="display:flex;flex-wrap:wrap;gap:10px;font-size:13px;">
                <div style="flex:1 1 45%;">
                    <strong>DOB:</strong> <span id="preview-dob">27 January, 2000</span>
                </div>
                <div style="flex:1 1 45%;">
                    <strong>Nationality:</strong> <span id="preview-nationality">Pakistani</span>
                </div>
                <div style="flex:1 1 45%;">
                    <strong>Marital Status:</strong> <span id="preview-marital">Married</span>
                </div>
            </div>
        </section>


        <!-- References -->
        <section style="text-align:left;margin-bottom:20px;color:#000;">
            <h3 style="font-size:14px;font-weight:bold;margin-bottom:8px;color:#009688;">👤 References</h3>
            <div id="preview-references" style="font-size:13px;">

            </div>
        </section>
    </aside>

    <!-- Right Main Content -->
    <main style="width:65%;background:#fff;padding:30px;color:#000;">

        <!-- Professional Summary -->
        <section id="preview-summary" style="margin-bottom:25px;">
            <h3 style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#009688;">📝 About Me</h3>
            <div class="preview-content" style="font-size:13px;line-height:1.6;color:#000;">

            </div>
        </section>

        <!-- Work Experience -->
        <section id="preview-experience" style="margin-bottom:25px;">
            <h3 style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#009688;">💼 Job Experience</h3>
            <div class="preview-content" style="font-size:13px;color:#000;">
                <p><strong></strong><br><br><br></p>
            </div>
        </section>

        <!-- Skills -->
        <section id="preview-skills" style="margin-bottom:25px;">
            <h3 style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#009688;">⚙️ Skills</h3>
            <ul style="font-size:13px;list-style:disc;padding-left:18px;color:#000;">

            </ul>
        </section>

        <!-- Projects -->
        <section id="preview-projects" style="margin-bottom:25px;">
            <h3 style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#009688;">📂 Projects</h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <!-- Certifications -->
        <section id="preview-certifications" style="margin-bottom:25px;">
            <h3 style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#009688;">📜 Certifications & Licenses</h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <!-- Languages -->
        <section id="preview-languages" style="margin-bottom:25px;">
            <h3 style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#009688;">🌐 Languages</h3>
            <p style="font-size:13px;color:#000;"></p>
        </section>

        <!-- Awards -->
        <section id="preview-awards" style="margin-bottom:25px;">
            <h3 style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#009688;">🏆 Awards & Achievements</h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <!-- Internships -->
        <section id="preview-internships" style="margin-bottom:25px;">
            <h3 style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#009688;">🎯 Internships</h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <!-- Volunteer Work -->
        <section id="preview-volunteer" style="margin-bottom:25px;">
            <h3 style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#009688;">🤝 Volunteer Work</h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <!-- Affiliations -->
        <section id="preview-affiliations" style="margin-bottom:25px;">
            <h3 style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#009688;">🏢 Professional Affiliations</h3>
            <div class="preview-content" style="font-size:13px;color:#000;"></div>
        </section>

        <!-- Hobbies -->
        <section id="preview-hobbies" style="margin-bottom:25px;">
            <h3 style="font-size:15px;font-weight:bold;margin-bottom:10px;color:#009688;">🎮 Hobbies & Interests</h3>
            <div class="preview-content" style="font-size:13px;color:#000;">

            </div>
        </section>
    </main>
</div>
',
                'css'       => 'h1{font-size:28px;} h3{font-size:18px;}',
                'status'    => 'active',
            ]);
        }

        // ========== Australia & New Zealand ==========
        $anz = Region::where('name', 'Australia & NZ')->first();
        if ($anz) {

            // First Template
            Template::create([
                'region_id' => $anz->id,
                'image'     => 'admin/assets/images/regions/aus1.png',
                'html'      => '<div class="resume-wrapper" style="max-width:900px;margin:auto;font-family:Arial, sans-serif;
    border:1px solid #ddd;background:#fff;color:#000;">

    <!-- Header -->
    <header style="background:#222;color:#fff;padding:20px;text-align:center;">
        <h1 id="preview-name" style="margin:0;font-size:26px;font-weight:bold;">Your Name</h1>
        <h4 id="preview-title" style="margin:5px 0 10px;font-size:16px;font-weight:normal;">Job Title</h4>
        <p style="margin:0;font-size:13px;">
            <span id="preview-email">you@example.com</span>
            <span id="preview-phone">+61 123 456 789</span>
            <span id="preview-address">Sydney, Australia</span>
        </p>
    </header>

    <!-- Main -->
    <div style="display:flex;">

        <!-- Left Column -->
        <aside style="width:30%;background:#f7f7f7;padding:20px;">

            <!-- Skills -->
            <section id="preview-skills" style="margin-bottom:20px;">
                <h3 style="font-size:13px;text-transform:uppercase;margin:0 0 6px;color:#000;
                           border-bottom:1px solid #ccc;">Skills</h3>
                <ul class="preview-content" style="list-style:disc;padding-left:18px;font-size:12px;color:#333;">
                    <!-- JS Inject -->
                </ul>
            </section>

            <!-- Projects -->
            <section id="preview-projects" style="margin-bottom:20px;">
                <h3 style="font-size:13px;text-transform:uppercase;margin:0 0 6px;color:#000;
                           border-bottom:1px solid #ccc;">Projects</h3>
                <div class="preview-content" style="font-size:12px;color:#333;"></div>
            </section>

            <!-- Certifications -->
            <section id="preview-certifications" style="margin-bottom:20px;">
                <h3 style="font-size:13px;text-transform:uppercase;margin:0 0 6px;color:#000;
                           border-bottom:1px solid #ccc;">Certifications</h3>
                <div class="preview-content" style="font-size:12px;color:#333;"></div>
            </section>

            <!-- Volunteer -->
            <section id="preview-volunteer" style="margin-bottom:20px;">
                <h3 style="font-size:13px;text-transform:uppercase;margin:0 0 6px;color:#000;
                           border-bottom:1px solid #ccc;">Volunteer Experience</h3>
                <div class="preview-content" style="font-size:12px;color:#333;"></div>
            </section>

            <!-- Languages -->
            <section id="preview-languages" style="margin-bottom:20px;">
                <h3 style="font-size:13px;text-transform:uppercase;margin:0 0 6px;color:#000;
                           border-bottom:1px solid #ccc;">Languages</h3>
                <ul class="preview-content" style="list-style:disc;padding-left:18px;font-size:12px;color:#333;">
                    <!-- JS Inject -->
                </ul>
            </section>
        </aside>

        <!-- Right Column -->
        <main style="width:70%;padding:20px;">

            <!-- Summary -->
            <section id="preview-summary" style="margin-bottom:20px;">
                <h3 style="font-size:13px;text-transform:uppercase;margin:0 0 6px;color:#000;
                           border-bottom:1px solid #ccc;">Professional Summary</h3>
                <div class="preview-content" style="font-size:13px;color:#333;line-height:1.5;">
                    <!-- JS Inject -->
                </div>
            </section>

            <!-- Work Experience -->
            <section id="preview-experience" style="margin-bottom:20px;">
                <h3 style="font-size:13px;text-transform:uppercase;margin:0 0 6px;color:#000;
                           border-bottom:1px solid #ccc;">Work Experience</h3>
                <div class="preview-content" style="font-size:13px;color:#333;"></div>
            </section>

            <!-- Education -->
            <section id="preview-education" style="margin-bottom:20px;">
                <h3 style="font-size:13px;text-transform:uppercase;margin:0 0 6px;color:#000;
                           border-bottom:1px solid #ccc;">Education</h3>
                <div class="preview-content" style="font-size:13px;color:#333;"></div>
            </section>

            <!-- Achievements -->
            <section id="preview-awards" style="margin-bottom:20px;">
                <h3 style="font-size:13px;text-transform:uppercase;margin:0 0 6px;color:#000;
                           border-bottom:1px solid #ccc;">Achievements</h3>
                <div class="preview-content" style="font-size:13px;color:#333;"></div>
            </section>

            <!-- References -->
            <section id="preview-references">
                <h3 style="font-size:13px;text-transform:uppercase;margin:0 0 6px;color:#000;
                           border-bottom:1px solid #ccc;">References</h3>
                <p style="font-size:12px;color:#333;"></p>
            </section>
        </main>
    </div>
</div>
',
                'css'       => 'h1{font-size:22px;} h3{font-size:14px;}',
                'status'    => 'active',
            ]);

            // Second Template for Australia & NZ
            Template::create([
                'region_id' => $anz->id,
                'image'     => 'admin/assets/images/regions/aus2.png',
                'html'      => '<div class="resume-wrapper" style="max-width:900px;margin:auto;font-family:Arial, sans-serif;
    border:1px solid #ddd;background:#fff;color:#000;">

    <!-- Header -->
    <header style="background:#222;color:#fff;padding:20px;text-align:center;">
        <h1 id="preview-name" style="margin:0;font-size:26px;font-weight:bold;">Your Name</h1>
        <h4 id="preview-title" style="margin:5px 0 10px;font-size:16px;font-weight:bold;">Job Title / Specialization</h4>
        <p style="margin:0;font-size:13px;">
            <span id="preview-email">you@example.com</span>
            <span id="preview-phone">+61 400 123 456</span>
            <span id="preview-address">Sydney, Australia</span>
        </p>
    </header>

    <!-- Main -->
    <div style="display:flex;">

        <!-- Sidebar -->
        <aside style="width:30%;background:#f7f7f7;padding:20px;">

            <!-- Skills -->
            <section id="preview-skills" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;font-weight:bold;margin:0 0 6px;color:#b30000;
                           border-bottom:1px solid #ccc;">Skills</h3>
                <ul class="preview-content" style="list-style:disc;padding-left:18px;font-size:12px;color:#333;">
                </ul>
            </section>

            <!-- Projects -->
            <section id="preview-projects" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;font-weight:bold;margin:0 0 6px;color:#b30000;
                           border-bottom:1px solid #ccc;">Projects</h3>
                <div class="preview-content" style="font-size:12px;color:#333;line-height:1.4;">
                </div>
            </section>

            <!-- Certifications -->
            <section id="preview-certifications" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;font-weight:bold;margin:0 0 6px;color:#b30000;
                           border-bottom:1px solid #ccc;">Certifications</h3>
                <div class="preview-content" style="font-size:12px;color:#333;">
                </div>
            </section>

            <!-- Volunteer -->
            <section id="preview-volunteer" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;font-weight:bold;margin:0 0 6px;color:#b30000;
                           border-bottom:1px solid #ccc;">Volunteer Experience</h3>
                <div class="preview-content" style="font-size:12px;color:#333;">
                </div>
            </section>

            <!-- Languages -->
            <section id="preview-languages" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;font-weight:bold;margin:0 0 6px;color:#b30000;
                           border-bottom:1px solid #ccc;">Languages</h3>
                <ul class="preview-content" style="list-style:disc;padding-left:18px;font-size:12px;color:#333;">
                </ul>
            </section>
        </aside>

        <!-- Right Column -->
        <main style="width:70%;padding:20px;">

            <!-- Summary -->
            <section id="preview-summary" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;font-weight:bold;margin:0 0 6px;color:#b30000;
                           border-bottom:1px solid #ccc;">Summary / Objective</h3>
                <div class="preview-content" style="font-size:13px;color:#333;line-height:1.5;">
                </div>
            </section>

            <!-- Work Experience -->
            <section id="preview-experience" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;font-weight:bold;margin:0 0 6px;color:#b30000;
                           border-bottom:1px solid #ccc;">Work Experience</h3>
                <div class="preview-content" style="font-size:13px;color:#333;line-height:1.5;">
                </div>
            </section>

            <!-- Education -->
            <section id="preview-education" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;font-weight:bold;margin:0 0 6px;color:#b30000;
                           border-bottom:1px solid #ccc;">Education</h3>
                <div class="preview-content" style="font-size:13px;color:#333;">
                </div>
            </section>

            <!-- Achievements -->
            <section id="preview-awards" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;font-weight:bold;margin:0 0 6px;color:#b30000;
                           border-bottom:1px solid #ccc;">Achievements</h3>
                <div class="preview-content" style="font-size:13px;color:#333;">
                </div>
            </section>

            <!-- References -->
            <section id="preview-references">
                <h3 style="font-size:14px;text-transform:uppercase;font-weight:bold;margin:0 0 6px;color:#b30000;
                           border-bottom:1px solid #ccc;">References</h3>
                <p style="font-size:12px;color:#333;"></p>
            </section>
        </main>
    </div>
</div>
',
                'css'       => 'h1{font-size:24px;} h3{font-size:16px;}',
                'status'    => 'active',
            ]);

            // Third Template for Australia & NZ
            Template::create([
                'region_id' => $anz->id,
                'image'     => 'admin/assets/images/regions/aus3.png',
                'html'      => '<div class="resume-wrapper" style="max-width:900px;margin:auto;font-family:Arial, sans-serif;
    border:1px solid #ddd;background:#fff;color:#000;">

    <!-- Header -->
    <header style="background:#e8f0ec;padding:25px;text-align:center;border-bottom:3px solid #a3c2b2;">
        <h1 id="preview-name" style="margin:0;font-size:28px;font-weight:bold;font-family:Georgia, serif;color:#000;">
            Your Name
        </h1>
        <h4 id="preview-title" style="margin:5px 0 10px;font-size:16px;font-weight:normal;color:#333;">
            Job Title
        </h4>
        <p style="margin:0;font-size:13px;color:#333;">
            <span id="preview-phone">+61 123 456 789</span>
            <span id="preview-email">you@example.com</span>
            <span id="preview-address">Sydney, Australia</span>
        </p>
    </header>

    <!-- Main -->
    <div style="display:flex;">

        <!-- Left Sidebar -->
        <aside style="width:32%;background:#f9f9f9;padding:20px;border-right:1px solid #ccc;">

            <!-- Education -->
            <section id="preview-education" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;font-weight:bold;margin:0 0 8px;
                           border-bottom:2px solid #a3c2b2;color:#000;">Education</h3>
                <div class="preview-content" style="font-size:12px;color:#333;line-height:1.4;">
                </div>
            </section>

            <!-- Skills -->
            <section id="preview-skills" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;font-weight:bold;margin:0 0 8px;
                           border-bottom:2px solid #a3c2b2;color:#000;">Skills</h3>
                <ul class="preview-content" style="list-style:disc;padding-left:18px;font-size:12px;color:#333;">
                </ul>
            </section>

            <!-- Languages -->
            <section id="preview-languages" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;font-weight:bold;margin:0 0 8px;
                           border-bottom:2px solid #a3c2b2;color:#000;">Languages</h3>
                <ul class="preview-content" style="list-style:disc;padding-left:18px;font-size:12px;color:#333;">
                </ul>
            </section>
        </aside>

        <!-- Right Content -->
        <main style="width:68%;padding:20px;">

            <!-- Summary -->
            <section id="preview-summary" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;font-weight:bold;margin:0 0 8px;
                           border-bottom:2px solid #a3c2b2;color:#000;">Professional Summary</h3>
                <div class="preview-content" style="font-size:13px;color:#333;line-height:1.5;">
                </div>
            </section>

            <!-- Work Experience -->
            <section id="preview-experience" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;font-weight:bold;margin:0 0 8px;
                           border-bottom:2px solid #a3c2b2;color:#000;">Work Experience</h3>
                <div class="preview-content" style="font-size:13px;color:#333;line-height:1.5;">
                </div>
            </section>

            <!-- Projects -->
            <section id="preview-projects" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;font-weight:bold;margin:0 0 8px;
                           border-bottom:2px solid #a3c2b2;color:#000;">Projects</h3>
                <div class="preview-content" style="font-size:13px;color:#333;line-height:1.5;">
                </div>
            </section>

            <!-- Certifications -->
            <section id="preview-certifications" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;font-weight:bold;margin:0 0 8px;
                           border-bottom:2px solid #a3c2b2;color:#000;">Certifications</h3>
                <div class="preview-content" style="font-size:13px;color:#333;">
                </div>
            </section>

            <!-- Volunteer -->
            <section id="preview-volunteer" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;font-weight:bold;margin:0 0 8px;
                           border-bottom:2px solid #a3c2b2;color:#000;">Volunteer Experience</h3>
                <div class="preview-content" style="font-size:13px;color:#333;">
                </div>
            </section>

            <!-- Achievements -->
            <section id="preview-awards" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;font-weight:bold;margin:0 0 8px;
                           border-bottom:2px solid #a3c2b2;color:#000;">Achievements</h3>
                <div class="preview-content" style="font-size:13px;color:#333;">
                </div>
            </section>

            <!-- References -->
            <section id="preview-references">
                <h3 style="font-size:14px;text-transform:uppercase;font-weight:bold;margin:0 0 8px;
                           border-bottom:2px solid #a3c2b2;color:#000;">References</h3>
                <p style="font-size:12px;color:#333;"></p>
            </section>
        </main>
    </div>
</div>
',
                'css'       => 'h1{font-size:26px;} h3{font-size:18px;}',
                'status'    => 'active',
            ]);


            // Fourth Template for Australia & NZ
            Template::create([
                'region_id' => $anz->id,
                'image'     => 'admin/assets/images/regions/aus4.png',
                'html'      => '<div class="resume-wrapper" style="max-width:900px;margin:auto;font-family:Arial, sans-serif;
    border:1px solid #ddd;background:#fff;color:#000;">

    <!-- Header -->
    <header style="padding:25px 20px;text-align:center;border-bottom:3px solid #006666;">
        <h1 id="preview-name" style="margin:0;font-size:30px;font-weight:bold;letter-spacing:1px;color:#000;">
            Your Name
        </h1>
        <h4 id="preview-title" style="margin:5px 0 0;font-size:16px;font-weight:normal;color:#006666;">
            Job Title / Specialization
        </h4>
    </header>

    <!-- Main -->
    <div style="display:flex;">

        <!-- Left Sidebar -->
        <aside style="width:30%;background:#f9f9f9;padding:20px;border-right:1px solid #ccc;">

            <!-- Contact Info -->
            <section id="preview-contact" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;font-weight:bold;color:#006666;
                           margin:0 0 8px;border-bottom:2px solid #006666;">Contact</h3>
                <p id="preview-phone" style="font-size:12px;color:#333;margin:4px 0;">+61 123 456 789</p>
                <p id="preview-email" style="font-size:12px;color:#333;margin:4px 0;">you@example.com</p>
                <p id="preview-address" style="font-size:12px;color:#333;margin:4px 0;">Sydney, Australia</p>
            </section>

            <!-- Education -->
            <section id="preview-education" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;font-weight:bold;color:#006666;
                           margin:0 0 8px;border-bottom:2px solid #006666;">Education</h3>
                <div class="preview-content" style="font-size:12px;color:#333;line-height:1.4;"></div>
            </section>

            <!-- Skills -->
            <section id="preview-skills" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;font-weight:bold;color:#006666;
                           margin:0 0 8px;border-bottom:2px solid #006666;">Skills</h3>
                <ul class="preview-content" style="list-style:disc;padding-left:16px;font-size:12px;color:#333;"></ul>
            </section>
        </aside>

        <!-- Right Column -->
        <main style="width:70%;padding:20px;">

            <!-- Summary -->
            <section id="preview-summary" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;font-weight:bold;color:#006666;
                           margin:0 0 8px;border-bottom:2px solid #006666;">Summary / Objective</h3>
                <div class="preview-content" style="font-size:13px;color:#333;line-height:1.5;"></div>
            </section>

            <!-- Work Experience -->
            <section id="preview-experience" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;font-weight:bold;color:#006666;
                           margin:0 0 8px;border-bottom:2px solid #006666;">Work Experience</h3>
                <div class="preview-content" style="font-size:13px;color:#333;line-height:1.5;"></div>
            </section>

            <!-- Projects -->
            <section id="preview-projects" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;font-weight:bold;color:#006666;
                           margin:0 0 8px;border-bottom:2px solid #006666;">Projects</h3>
                <div class="preview-content" style="font-size:13px;color:#333;"></div>
            </section>

            <!-- Certifications -->
            <section id="preview-certifications" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;font-weight:bold;color:#006666;
                           margin:0 0 8px;border-bottom:2px solid #006666;">Certifications</h3>
                <div class="preview-content" style="font-size:13px;color:#333;"></div>
            </section>

            <!-- Volunteer Experience -->
            <section id="preview-volunteer" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;font-weight:bold;color:#006666;
                           margin:0 0 8px;border-bottom:2px solid #006666;">Volunteer Experience</h3>
                <div class="preview-content" style="font-size:13px;color:#333;"></div>
            </section>

            <!-- Languages -->
            <section id="preview-languages" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;font-weight:bold;color:#006666;
                           margin:0 0 8px;border-bottom:2px solid #006666;">Languages</h3>
                <ul class="preview-content" style="list-style:disc;padding-left:16px;font-size:13px;color:#333;"></ul>
            </section>

            <!-- Achievements -->
            <section id="preview-awards" style="margin-bottom:20px;">
                <h3 style="font-size:14px;text-transform:uppercase;font-weight:bold;color:#006666;
                           margin:0 0 8px;border-bottom:2px solid #006666;">Achievements</h3>
                <div class="preview-content" style="font-size:13px;color:#333;"></div>
            </section>

            <!-- References -->
            <section id="preview-references">
                <h3 style="font-size:14px;text-transform:uppercase;font-weight:bold;color:#006666;
                           margin:0 0 8px;border-bottom:2px solid #006666;">References</h3>
                <p style="font-size:12px;color:#333;"></p>
            </section>
        </main>
    </div>
</div>
',
                'css'       => 'h1{font-size:26px;} h3{font-size:18px;}',
                'status'    => 'active',
            ]);


            // Fifth Template for Australia & NZ
            Template::create([
                'region_id' => $anz->id,
                'image'     => 'admin/assets/images/regions/aus5.png',
                'html'      => '<div class="resume-wrapper" style="max-width:900px;margin:auto;font-family:Arial, sans-serif;
    border:1px solid #ddd;background:#fff;color:#000;">

    <!-- Header -->
    <header style="background:#666;padding:25px 20px;color:#fff;">
        <h1 id="preview-name" style="margin:0;font-size:28px;font-weight:bold;text-transform:uppercase;">
            Your Name
        </h1>
        <h4 id="preview-title" style="margin:5px 0 0;font-size:16px;font-weight:normal;color:#f0f0f0;">
            Job Title / Specialization
        </h4>
    </header>

    <!-- Main -->
    <div style="display:flex;">

        <!-- Left Sidebar -->
        <aside style="width:30%;background:#f7f7f7;padding:20px;border-right:1px solid #ccc;">

            <!-- Contact Info -->
            <section id="preview-contact" style="margin-bottom:20px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 10px;color:#000;">
                    Personal Details
                </h3>
                <p id="preview-phone" style="font-size:12px;margin:6px 0;">+61 400 123 456</p>
                <p id="preview-email" style="font-size:12px;margin:6px 0;">you@example.com</p>
                <p id="preview-address" style="font-size:12px;margin:6px 0;">Sydney, Australia</p>
            </section>

            <!-- Education -->
            <section id="preview-education" style="margin-bottom:20px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#000;
                           border-bottom:1px solid #ccc;">Education</h3>
                <div class="preview-content" style="font-size:12px;color:#333;line-height:1.4;"></div>
            </section>

            <!-- Skills -->
            <section id="preview-skills" style="margin-bottom:20px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#000;
                           border-bottom:1px solid #ccc;">Skills</h3>
                <ul class="preview-content" style="list-style:disc;padding-left:16px;font-size:12px;color:#333;"></ul>
            </section>

            <!-- Languages -->
            <section id="preview-languages" style="margin-bottom:20px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#000;
                           border-bottom:1px solid #ccc;">Languages</h3>
                <ul class="preview-content" style="list-style:disc;padding-left:16px;font-size:12px;color:#333;"></ul>
            </section>
        </aside>

        <!-- Right Content -->
        <main style="width:70%;padding:20px;">

            <!-- Summary -->
            <section id="preview-summary" style="margin-bottom:20px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#000;
                           border-bottom:1px solid #ccc;">Summary / Objective</h3>
                <div class="preview-content" style="font-size:13px;color:#333;line-height:1.5;"></div>
            </section>

            <!-- Work Experience -->
            <section id="preview-experience" style="margin-bottom:20px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#000;
                           border-bottom:1px solid #ccc;">Work Experience</h3>
                <div class="preview-content" style="font-size:13px;color:#333;line-height:1.5;"></div>
            </section>

            <!-- Projects -->
            <section id="preview-projects" style="margin-bottom:20px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#000;
                           border-bottom:1px solid #ccc;">Projects</h3>
                <div class="preview-content" style="font-size:13px;color:#333;"></div>
            </section>

            <!-- Certifications -->
            <section id="preview-certifications" style="margin-bottom:20px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#000;
                           border-bottom:1px solid #ccc;">Certifications</h3>
                <div class="preview-content" style="font-size:13px;color:#333;"></div>
            </section>

            <!-- Volunteer -->
            <section id="preview-volunteer" style="margin-bottom:20px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#000;
                           border-bottom:1px solid #ccc;">Volunteer Experience</h3>
                <div class="preview-content" style="font-size:13px;color:#333;"></div>
            </section>

            <!-- Achievements -->
            <section id="preview-awards" style="margin-bottom:20px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#000;
                           border-bottom:1px solid #ccc;">Achievements</h3>
                <div class="preview-content" style="font-size:13px;color:#333;"></div>
            </section>

            <!-- References -->
            <section id="preview-references">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#000;
                           border-bottom:1px solid #ccc;">References</h3>
                <p style="font-size:12px;color:#333;">Available upon request</p>
            </section>
        </main>
    </div>
</div>
',
                'css'       => 'h1{font-size:26px;} h3{font-size:18px;}',
                'status'    => 'active',
            ]);



            // Sixth Template for Australia & NZ
            Template::create([
                'region_id' => $anz->id,
                'image'     => 'admin/assets/images/regions/aus6.png',
                'html'      => '<div class="resume-wrapper" style="max-width:900px;margin:auto;font-family:Arial, sans-serif;
    border:1px solid #ddd;background:#fff;color:#000;">

    <!-- Header with angled bottom -->
    <header style="background:#004080;color:#fff;text-align:center;position:relative;">
        <div style="padding:30px 20px;">
            <h1 id="preview-name" style="margin:0;font-size:28px;font-weight:bold;">Full Name</h1>
            <p style="margin:8px 0 0;font-size:13px;">
                <span id="preview-email">email@example.com</span>
                <span id="preview-phone">+61 400 123 456</span>
                <span id="preview-address">Sydney, Australia</span>
            </p>
        </div>
        <!-- Angled effect -->
        <div style="position:absolute;bottom:-40px;left:0;width:100%;height:40px;
                    background:#004080;clip-path:polygon(0 0, 100% 100%, 0% 100%);"></div>
    </header>

    <!-- Main -->
    <div style="display:flex;margin-top:40px;"><!-- margin-top for angled header space -->

        <!-- Left Sidebar -->
        <aside style="width:30%;padding:20px;border-right:1px solid #ccc;">

            <!-- Education -->
            <section id="preview-education" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;margin:0 0 8px;color:#004080;">Education</h3>
                <hr style="border:0;border-top:1px solid #ccc;margin:6px 0;">
                <div class="preview-content" style="font-size:12px;color:#333;line-height:1.5;"></div>
            </section>

            <!-- Skills -->
            <section id="preview-skills" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;margin:0 0 8px;color:#004080;">Skills</h3>
                <hr style="border:0;border-top:1px solid #ccc;margin:6px 0;">
                <ul class="preview-content" style="list-style:disc;padding-left:18px;font-size:12px;color:#333;"></ul>
            </section>

            <!-- Languages -->
            <section id="preview-languages" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;margin:0 0 8px;color:#004080;">Languages</h3>
                <hr style="border:0;border-top:1px solid #ccc;margin:6px 0;">
                <ul class="preview-content" style="list-style:disc;padding-left:18px;font-size:12px;color:#333;"></ul>
            </section>

            <!-- Achievements -->
            <section id="preview-awards" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;margin:0 0 8px;color:#004080;">Achievements</h3>
                <hr style="border:0;border-top:1px solid #ccc;margin:6px 0;">
                <div class="preview-content" style="font-size:12px;color:#333;"></div>
            </section>
        </aside>

        <!-- Right Column -->
        <main style="width:70%;padding:20px;">

            <!-- Summary -->
            <section id="preview-summary" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;margin:0 0 8px;color:#004080;">Summary / Objective</h3>
                <hr style="border:0;border-top:1px solid #ccc;margin:6px 0;">
                <div class="preview-content" style="font-size:13px;color:#333;line-height:1.5;"></div>
            </section>

            <!-- Work Experience -->
            <section id="preview-experience" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;margin:0 0 8px;color:#004080;">Work Experience</h3>
                <hr style="border:0;border-top:1px solid #ccc;margin:6px 0;">
                <div class="preview-content" style="font-size:13px;color:#333;line-height:1.6;"></div>
            </section>

            <!-- Projects -->
            <section id="preview-projects" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;margin:0 0 8px;color:#004080;">Projects</h3>
                <hr style="border:0;border-top:1px solid #ccc;margin:6px 0;">
                <div class="preview-content" style="font-size:13px;color:#333;"></div>
            </section>

            <!-- Certifications -->
            <section id="preview-certifications" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;margin:0 0 8px;color:#004080;">Certifications</h3>
                <hr style="border:0;border-top:1px solid #ccc;margin:6px 0;">
                <div class="preview-content" style="font-size:13px;color:#333;"></div>
            </section>

            <!-- Volunteer -->
            <section id="preview-volunteer" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;margin:0 0 8px;color:#004080;">Volunteer Experience</h3>
                <hr style="border:0;border-top:1px solid #ccc;margin:6px 0;">
                <div class="preview-content" style="font-size:13px;color:#333;"></div>
            </section>

            <!-- References -->
            <section id="preview-references">
                <h3 style="font-size:14px;font-weight:bold;margin:0 0 8px;color:#004080;">References</h3>
                <hr style="border:0;border-top:1px solid #ccc;margin:6px 0;">
                <p style="font-size:12px;color:#333;"></p>
            </section>
        </main>
    </div>
</div>
',
                'css'       => 'h1{font-size:26px;} h3{font-size:18px;}',
                'status'    => 'active',
            ]);


            // Seventh Template for Australia & NZ
            Template::create([
                'region_id' => $anz->id,
                'image'     => 'admin/assets/images/regions/aus7.png',
                'html'      => '<div class="resume-wrapper" style="max-width:900px;margin:auto;font-family:Arial, sans-serif;
    border:1px solid #ddd;background:#fff;color:#000;">

    <!-- Header -->
    <header style="padding:25px 20px;text-align:center;border-bottom:2px solid #ccc;">
        <h1 id="preview-name" style="margin:0;font-size:28px;font-weight:bold;color:#333;">
            Your Name
        </h1>
        <h4 id="preview-title" style="margin:5px 0 0;font-size:16px;font-weight:normal;color:#a94442;">
            Professional Title / Specialization
        </h4>
    </header>

    <!-- Main -->
    <div style="display:flex;">

        <!-- Left Sidebar -->
        <aside style="width:30%;padding:20px;border-right:1px solid #ccc;background:#fafafa;">

            <!-- Contact -->
            <section id="preview-contact" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#a94442;">
                    Contact
                </h3>
                <p id="preview-phone" style="font-size:12px;margin:6px 0;">+61 400 123 456</p>
                <p id="preview-email" style="font-size:12px;margin:6px 0;">you@example.com</p>
                <p id="preview-address" style="font-size:12px;margin:6px 0;">Sydney, Australia</p>
            </section>

            <!-- Education -->
            <section id="preview-education" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#a94442;">
                    Education
                </h3>
                <div class="preview-content" style="font-size:12px;color:#333;line-height:1.5;"></div>
            </section>

            <!-- Skills -->
            <section id="preview-skills" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#a94442;">
                    Skills
                </h3>
                <ul class="preview-content" style="list-style:disc;padding-left:16px;font-size:12px;color:#333;"></ul>
            </section>

            <!-- Achievements -->
            <section id="preview-awards" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#a94442;">
                    Achievements
                </h3>
                <div class="preview-content" style="font-size:12px;color:#333;"></div>
            </section>
        </aside>

        <!-- Right Content -->
        <main style="width:70%;padding:20px;">

            <!-- Summary -->
            <section id="preview-summary" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#a94442;">
                    Summary / Objective
                </h3>
                <div class="preview-content" style="font-size:13px;color:#333;line-height:1.6;"></div>
            </section>

            <!-- Work Experience -->
            <section id="preview-experience" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#a94442;">
                    Work Experience
                </h3>
                <div class="preview-content" style="font-size:13px;color:#333;line-height:1.6;"></div>
            </section>

            <!-- Projects -->
            <section id="preview-projects" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#a94442;">
                    Projects
                </h3>
                <div class="preview-content" style="font-size:13px;color:#333;"></div>
            </section>

            <!-- Certifications -->
            <section id="preview-certifications" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#a94442;">
                    Certifications
                </h3>
                <div class="preview-content" style="font-size:13px;color:#333;"></div>
            </section>

            <!-- Volunteer -->
            <section id="preview-volunteer" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#a94442;">
                    Volunteer Experience
                </h3>
                <div class="preview-content" style="font-size:13px;color:#333;"></div>
            </section>

            <!-- Languages -->
            <section id="preview-languages" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#a94442;">
                    Languages
                </h3>
                <ul class="preview-content" style="list-style:disc;padding-left:16px;font-size:13px;color:#333;"></ul>
            </section>

            <!-- References -->
            <section id="preview-references">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#a94442;">
                    References
                </h3>
                <p style="font-size:12px;color:#333;"></p>
            </section>
        </main>
    </div>
</div>
',
                'css'       => 'h1{font-size:26px;} h3{font-size:18px;}',
                'status'    => 'active',
            ]);



            // Eigth Template for Australia & NZ
            Template::create([
                'region_id' => $anz->id,
                'image'     => 'admin/assets/images/regions/aus8.png',
                'html'      => '<div class="resume-wrapper" style="max-width:900px;margin:auto;font-family:Arial, sans-serif;
    border:1px solid #ddd;background:#fff;color:#000;">

    <!-- Header -->
    <header style="padding:25px 20px;text-align:center;border-bottom:2px solid #ccc;background:#fff;">
        <h1 id="preview-name" style="margin:0;font-size:28px;font-weight:bold;color:#333;">
            Your Name
        </h1>
        <h4 id="preview-title" style="margin:5px 0 0;font-size:16px;font-weight:normal;color:#a94442;">
            Professional Title / Specialization
        </h4>
    </header>

    <!-- Main -->
    <div style="display:flex;">

        <!-- Left Sidebar -->
        <aside style="width:30%;padding:20px;border-right:1px solid #ccc;background:#f9f9f9;">

            <!-- Contact -->
            <section id="preview-contact" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#a94442;">
                    Contact
                </h3>
                <p id="preview-phone" style="font-size:12px;margin:6px 0;">+61 400 123 456</p>
                <p id="preview-email" style="font-size:12px;margin:6px 0;">you@example.com</p>
                <p id="preview-address" style="font-size:12px;margin:6px 0;">Sydney, Australia</p>
            </section>

            <!-- Education -->
            <section id="preview-education" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#a94442;">
                    Education
                </h3>
                <div class="preview-content" style="font-size:12px;color:#333;line-height:1.5;"></div>
            </section>

            <!-- Skills -->
            <section id="preview-skills" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#a94442;">
                    Skills
                </h3>
                <ul class="preview-content" style="list-style:disc;padding-left:16px;font-size:12px;color:#333;"></ul>
            </section>

            <!-- Achievements -->
            <section id="preview-awards" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#a94442;">
                    Achievements
                </h3>
                <div class="preview-content" style="font-size:12px;color:#333;"></div>
            </section>

            <!-- Associations (optional) -->
            <section id="preview-associations" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#a94442;">
                    Associations
                </h3>
                <div class="preview-content" style="font-size:12px;color:#333;"></div>
            </section>
        </aside>

        <!-- Right Content -->
        <main style="width:70%;padding:20px;">

            <!-- Summary -->
            <section id="preview-summary" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#a94442;">
                    Summary / Objective
                </h3>
                <hr style="border:0;border-top:1px solid #ccc;margin:6px 0;">
                <div class="preview-content" style="font-size:13px;color:#333;line-height:1.6;"></div>
            </section>

            <!-- Work Experience -->
            <section id="preview-experience" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#a94442;">
                    Work Experience
                </h3>
                <hr style="border:0;border-top:1px solid #ccc;margin:6px 0;">
                <div class="preview-content" style="font-size:13px;color:#333;line-height:1.6;"></div>
            </section>

            <!-- Projects -->
            <section id="preview-projects" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#a94442;">
                    Projects
                </h3>
                <hr style="border:0;border-top:1px solid #ccc;margin:6px 0;">
                <div class="preview-content" style="font-size:13px;color:#333;"></div>
            </section>

            <!-- Certifications -->
            <section id="preview-certifications" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#a94442;">
                    Certifications
                </h3>
                <hr style="border:0;border-top:1px solid #ccc;margin:6px 0;">
                <div class="preview-content" style="font-size:13px;color:#333;"></div>
            </section>

            <!-- Volunteer -->
            <section id="preview-volunteer" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#a94442;">
                    Volunteer Experience
                </h3>
                <hr style="border:0;border-top:1px solid #ccc;margin:6px 0;">
                <div class="preview-content" style="font-size:13px;color:#333;"></div>
            </section>

            <!-- Languages -->
            <section id="preview-languages" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#a94442;">
                    Languages
                </h3>
                <hr style="border:0;border-top:1px solid #ccc;margin:6px 0;">
                <ul class="preview-content" style="list-style:disc;padding-left:16px;font-size:13px;color:#333;"></ul>
            </section>

            <!-- References -->
            <section id="preview-references">
                <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;margin:0 0 8px;color:#a94442;">
                    References
                </h3>
                <hr style="border:0;border-top:1px solid #ccc;margin:6px 0;">
                <p style="font-size:12px;color:#333;"></p>
            </section>
        </main>
    </div>
</div>
',
                'css'       => 'h1{font-size:26px;} h3{font-size:18px;}',
                'status'    => 'active',
            ]);


            // Ninth Template for Australia & NZ
            Template::create([
                'region_id' => $anz->id,
                'image'     => 'admin/assets/images/regions/aus9.png',
                'html'      => '<div class="resume-wrapper" style="max-width:900px;margin:auto;font-family:Arial, sans-serif;
    border:1px solid #ddd;background:#fff;color:#000;">

    <!-- Header -->
    <header style="background:#004080;color:#fff;text-align:center;padding:30px 20px;">
        <h1 id="preview-name" style="margin:0;font-size:30px;font-weight:bold;">Your Name</h1>
        <h3 id="preview-title" style="margin:5px 0 10px;font-size:16px;font-weight:normal;">
            Job Title / Specialization
        </h3>
        <p style="margin:0;font-size:13px;">
            <span id="preview-address">Sydney, NSW 2000</span>
            <span id="preview-phone">0000 000 000</span>
            <span id="preview-email">you@example.com</span>
        </p>
    </header>

    <!-- Body -->
    <main style="padding:30px;">

        <!-- Summary -->
        <section id="preview-summary" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;color:#004080;margin:0 0 8px;">
                Summary / Objective
            </h3>
            <hr style="border:0;border-top:1px solid #ccc;margin:6px 0 12px;">
            <div class="preview-content" style="font-size:13px;color:#333;line-height:1.6;"></div>
        </section>

        <!-- Work Experience -->
        <section id="preview-experience" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;color:#004080;margin:0 0 8px;">
                Work Experience
            </h3>
            <hr style="border:0;border-top:1px solid #ccc;margin:6px 0 12px;">
            <div class="preview-content" style="font-size:13px;color:#333;line-height:1.6;"></div>
        </section>

        <!-- Education -->
        <section id="preview-education" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;color:#004080;margin:0 0 8px;">
                Education
            </h3>
            <hr style="border:0;border-top:1px solid #ccc;margin:6px 0 12px;">
            <div class="preview-content" style="font-size:13px;color:#333;line-height:1.6;"></div>
        </section>

        <!-- Skills -->
        <section id="preview-skills" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;color:#004080;margin:0 0 8px;">
                Skills
            </h3>
            <hr style="border:0;border-top:1px solid #ccc;margin:6px 0 12px;">
            <ul class="preview-content" style="columns:2;list-style:disc;padding-left:18px;font-size:13px;color:#333;"></ul>
        </section>

        <!-- Projects -->
        <section id="preview-projects" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;color:#004080;margin:0 0 8px;">
                Projects
            </h3>
            <hr style="border:0;border-top:1px solid #ccc;margin:6px 0 12px;">
            <div class="preview-content" style="font-size:13px;color:#333;"></div>
        </section>

        <!-- Certifications -->
        <section id="preview-certifications" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;color:#004080;margin:0 0 8px;">
                Certifications
            </h3>
            <hr style="border:0;border-top:1px solid #ccc;margin:6px 0 12px;">
            <div class="preview-content" style="font-size:13px;color:#333;"></div>
        </section>

        <!-- Volunteer -->
        <section id="preview-volunteer" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;color:#004080;margin:0 0 8px;">
                Volunteer Experience
            </h3>
            <hr style="border:0;border-top:1px solid #ccc;margin:6px 0 12px;">
            <div class="preview-content" style="font-size:13px;color:#333;"></div>
        </section>

        <!-- Languages -->
        <section id="preview-languages" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;color:#004080;margin:0 0 8px;">
                Languages
            </h3>
            <hr style="border:0;border-top:1px solid #ccc;margin:6px 0 12px;">
            <ul class="preview-content" style="list-style:disc;padding-left:18px;font-size:13px;color:#333;"></ul>
        </section>

        <!-- Achievements -->
        <section id="preview-awards" style="margin-bottom:25px;">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;color:#004080;margin:0 0 8px;">
                Achievements
            </h3>
            <hr style="border:0;border-top:1px solid #ccc;margin:6px 0 12px;">
            <div class="preview-content" style="font-size:13px;color:#333;"></div>
        </section>

        <!-- References -->
        <section id="preview-references">
            <h3 style="font-size:14px;font-weight:bold;text-transform:uppercase;color:#004080;margin:0 0 8px;">
                References
            </h3>
            <hr style="border:0;border-top:1px solid #ccc;margin:6px 0 12px;">
            <p style="font-size:12px;color:#333;"></p>
        </section>
    </main>
</div>
',
                'css'       => 'h1{font-size:26px;} h3{font-size:18px;}',
                'status'    => 'active',
            ]);

            // Tenth Template for Australia & NZ
            Template::create([
                'region_id' => $anz->id,
                'image'     => 'admin/assets/images/regions/aus10.png',
                'html'      => '<div class="resume-wrapper" style="max-width:900px;margin:auto;font-family:Arial, sans-serif;
    border:1px solid #ddd;background:#fff;color:#000;">

    <!-- Header -->
    <header style="background:#cfe8f6;padding:25px 20px;text-align:center;border-bottom:2px solid #ccc;">
        <h1 id="preview-name" style="margin:0;font-size:28px;font-weight:bold;font-family:Georgia, serif;">
            Your Name
        </h1>
        <p style="margin:8px 0 0;font-size:13px;color:#333;">
            <span id="preview-email">you@example.com</span>
            <span id="preview-phone">+61 400 123 456</span>
            <span id="preview-address">Sydney, Australia</span>
        </p>
    </header>

    <!-- Main -->
    <div style="display:flex;align-items:flex-start;">

        <!-- Left Sidebar -->
        <aside style="width:30%;padding:20px;border-right:1px solid #ccc;background:#f9f9f9;">

            <!-- Skills -->
            <section id="preview-skills" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;font-style:italic;text-transform:uppercase;
                           margin:0 0 8px;color:#0073b1;">Skills</h3>
                <ul class="preview-content" style="list-style:disc;padding-left:16px;font-size:12px;color:#333;line-height:1.5;"></ul>
            </section>

            <!-- Education -->
            <section id="preview-education" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;font-style:italic;text-transform:uppercase;
                           margin:0 0 8px;color:#0073b1;">Education</h3>
                <div class="preview-content" style="font-size:12px;color:#333;line-height:1.5;"></div>
            </section>

            <!-- Achievements -->
            <section id="preview-awards" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;font-style:italic;text-transform:uppercase;
                           margin:0 0 8px;color:#0073b1;">Achievements</h3>
                <div class="preview-content" style="font-size:12px;color:#333;"></div>
            </section>

            <!-- Languages -->
            <section id="preview-languages" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;font-style:italic;text-transform:uppercase;
                           margin:0 0 8px;color:#0073b1;">Languages</h3>
                <ul class="preview-content" style="list-style:disc;padding-left:16px;font-size:12px;color:#333;"></ul>
            </section>
        </aside>

        <!-- Right Column -->
        <main style="width:70%;padding:20px;">

            <!-- Summary -->
            <section id="preview-summary" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;font-style:italic;text-transform:uppercase;
                           margin:0 0 8px;color:#0073b1;">Professional Summary</h3>
                <div class="preview-content" style="font-size:13px;color:#333;line-height:1.6;"></div>
            </section>

            <!-- Work Experience -->
            <section id="preview-experience" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;font-style:italic;text-transform:uppercase;
                           margin:0 0 8px;color:#0073b1;">Work Experience</h3>
                <div class="preview-content" style="font-size:13px;color:#333;line-height:1.6;"></div>
            </section>

            <!-- Projects -->
            <section id="preview-projects" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;font-style:italic;text-transform:uppercase;
                           margin:0 0 8px;color:#0073b1;">Projects</h3>
                <div class="preview-content" style="font-size:13px;color:#333;"></div>
            </section>

            <!-- Certifications -->
            <section id="preview-certifications" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;font-style:italic;text-transform:uppercase;
                           margin:0 0 8px;color:#0073b1;">Certifications</h3>
                <div class="preview-content" style="font-size:13px;color:#333;"></div>
            </section>

            <!-- Volunteer -->
            <section id="preview-volunteer" style="margin-bottom:25px;">
                <h3 style="font-size:14px;font-weight:bold;font-style:italic;text-transform:uppercase;
                           margin:0 0 8px;color:#0073b1;">Volunteer Experience</h3>
                <div class="preview-content" style="font-size:13px;color:#333;"></div>
            </section>

            <!-- References -->
            <section id="preview-references">
                <h3 style="font-size:14px;font-weight:bold;font-style:italic;text-transform:uppercase;
                           margin:0 0 8px;color:#0073b1;">References</h3>
                <p style="font-size:12px;color:#333;"></p>
            </section>
        </main>
    </div>
</div>
',
                'css'       => 'h1{font-size:26px;} h3{font-size:18px;}',
                'status'    => 'active',
            ]);

        }
    }
}
