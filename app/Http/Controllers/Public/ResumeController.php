<?php

namespace App\Http\Controllers\Public;

use App\Models\Region;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Template;

class ResumeController extends Controller
{
    public function selectRegion()
    {
        $regions = Region::where('status', 'active')->get();
        return view('resume.region', compact('regions'));
    }

    public function builder($regionId, $templateId)
    {
        $region = Region::findOrFail($regionId);
        $template = Template::findOrFail($templateId);

        // region ke hisaab se allowed sections
        $sections = [];
        switch ($region->name) {
            case 'USA & Canada':
                $sections = ['header', 'summary', 'experience', 'education', 'skills', 'projects', 'certifications', 'awards', 'volunteer', 'internships', 'languages', 'affiliations', 'references'];
                break;

            case 'Europe':
                $sections = ['header', 'summary', 'experience', 'education', 'skills', 'languages', 'projects', 'certifications', 'awards', 'volunteer', 'internships', 'publications', 'affiliations', 'hobbies', 'references'];
                break;

            case 'Asia':
                $sections = ['header', 'objective', 'experience', 'education', 'skills', 'projects', 'certifications', 'awards', 'internships', 'volunteer', 'extracurricular', 'languages', 'hobbies', 'personal', 'references'];
                break;

            case 'Middle East':
                $sections = ['header', 'summary', 'experience', 'education', 'skills', 'projects', 'certifications', 'languages', 'awards', 'internships', 'volunteer', 'affiliations', 'hobbies', 'personal', 'references'];
                break;

            case 'Australia & NZ':
                $sections = ['header', 'summary', 'experience', 'education', 'skills', 'projects', 'certifications', 'volunteer', 'languages', 'references', 'awards'];
                break;
        }

        return view('resume.builder', compact('region', 'template', 'sections'));
    }


    public function showTemplates($regionId)
    {
        // Region find karo (sirf active)
        $region = Region::where('status', 'active')->findOrFail($regionId);

        // Templates fetch karo is region ke
        $templates = Template::where('region_id', $region->id)
            ->where('status', 'active')
            ->get();

        return view('resume.templates', compact('region', 'templates'));
    }
}
