<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Subject;
use App\Models\TutorProfile;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    /** How long the rendered sitemap is cached (seconds). */
    private const CACHE_TTL = 3600;

    /**
     * Dynamic sitemap covering static pages, SEO landing pages, and every
     * approved tutor profile. The rendered XML is cached to avoid rebuilding
     * (and re-querying every tutor) on each crawl.
     */
    public function index(): Response
    {
        $xml = Cache::remember('sitemap.xml', self::CACHE_TTL, fn () => $this->build());

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }

    private function build(): string
    {
        $urls = [];

        $urls[] = ['loc' => route('home'), 'priority' => '1.0'];
        $urls[] = ['loc' => route('tutors.index'), 'priority' => '0.9'];

        foreach (Subject::active()->get() as $subject) {
            $urls[] = ['loc' => route('seo.subject', $subject->slug), 'priority' => '0.7'];
        }

        foreach (City::active()->get() as $city) {
            $urls[] = ['loc' => route('seo.city', $city->slug), 'priority' => '0.7'];
        }

        TutorProfile::approved()->select('slug', 'updated_at')->chunk(500, function ($tutors) use (&$urls) {
            foreach ($tutors as $tutor) {
                $urls[] = [
                    'loc' => route('tutors.show', $tutor->slug),
                    'lastmod' => $tutor->updated_at?->toAtomString(),
                    'priority' => '0.8',
                ];
            }
        });

        return view('sitemap', ['urls' => $urls])->render();
    }

    /**
     * robots.txt with an absolute sitemap URL and private areas disallowed.
     */
    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /my',
            'Disallow: /tutor',
            'Disallow: /manage',
            'Sitemap: '.route('sitemap'),
        ];

        return response(implode("\n", $lines), 200)->header('Content-Type', 'text/plain');
    }
}
