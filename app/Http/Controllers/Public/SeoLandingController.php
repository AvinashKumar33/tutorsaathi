<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Subject;
use App\Services\TutorSearchService;
use Illuminate\View\View;

class SeoLandingController extends Controller
{
    public function subject(string $subject, TutorSearchService $search): View
    {
        $model = Subject::active()->where('slug', $subject)->firstOrFail();

        return view('public.landing', [
            'tutors' => $search->search(['subject' => $subject]),
            'h1' => "{$model->name} Tutors",
            'metaTitle' => "{$model->name} Tutors — Home & Online Tuition",
            'metaDescription' => "Find verified {$model->name} tutors for home and online tuition on TutorSaathi. Compare fees, ratings and availability.",
            'intro' => "Browse experienced, verified {$model->name} tutors offering home and online tuition. Compare profiles, fees and reviews, then send a request.",
            'relatedTitle' => 'Browse by city',
            'relatedLinks' => City::active()->orderBy('name')->limit(12)->get()
                ->map(fn (City $c) => [
                    'label' => "{$model->name} tutors in {$c->name}",
                    'url' => route('seo.subject_city', ['subject' => $model->slug, 'city' => $c->slug]),
                ]),
        ]);
    }

    public function city(string $city, TutorSearchService $search): View
    {
        $model = City::active()->where('slug', $city)->firstOrFail();

        return view('public.landing', [
            'tutors' => $search->search(['city' => $city]),
            'h1' => "Home & Online Tutors in {$model->name}",
            'metaTitle' => "Tutors in {$model->name} — Home Tuition & Online Classes",
            'metaDescription' => "Find verified home and online tutors in {$model->name} on TutorSaathi. Filter by subject, class, fee and rating.",
            'intro' => "Connect with trusted, verified tutors in {$model->name} for home tuition and online classes across all subjects and classes.",
            'relatedTitle' => 'Browse by subject',
            'relatedLinks' => Subject::active()->orderBy('name')->limit(12)->get()
                ->map(fn (Subject $s) => [
                    'label' => "{$s->name} tutors in {$model->name}",
                    'url' => route('seo.subject_city', ['subject' => $s->slug, 'city' => $model->slug]),
                ]),
        ]);
    }

    public function subjectCity(string $subject, string $city, TutorSearchService $search): View
    {
        $subjectModel = Subject::active()->where('slug', $subject)->firstOrFail();
        $cityModel = City::active()->where('slug', $city)->firstOrFail();

        return view('public.landing', [
            'tutors' => $search->search(['subject' => $subject, 'city' => $city]),
            'h1' => "{$subjectModel->name} Tutors in {$cityModel->name}",
            'metaTitle' => "{$subjectModel->name} Tutors in {$cityModel->name} — Home & Online",
            'metaDescription' => "Find verified {$subjectModel->name} tutors in {$cityModel->name} for home tuition and online classes. Compare fees and ratings on TutorSaathi.",
            'intro' => "Looking for a {$subjectModel->name} tutor in {$cityModel->name}? Browse verified tutors offering home and online tuition, and send a request in minutes.",
            'relatedTitle' => 'Other subjects in '.$cityModel->name,
            'relatedLinks' => Subject::active()->where('id', '!=', $subjectModel->id)->orderBy('name')->limit(12)->get()
                ->map(fn (Subject $s) => [
                    'label' => "{$s->name} tutors in {$cityModel->name}",
                    'url' => route('seo.subject_city', ['subject' => $s->slug, 'city' => $cityModel->slug]),
                ]),
        ]);
    }
}
