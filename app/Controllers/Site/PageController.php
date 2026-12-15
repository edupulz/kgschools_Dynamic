<?php

declare(strict_types=1);

namespace App\Controllers\Site;

use App\Core\Auth;
use App\Core\View;
use App\Repositories\AcademicLevelRepository;
use App\Repositories\ActivityRepository;
use App\Repositories\AnnouncementRepository;
use App\Repositories\FacilityRepository;
use App\Repositories\GalleryRepository;
use App\Repositories\LeaderRepository;
use App\Repositories\MenuRepository;
use App\Repositories\PageRepository;
use App\Repositories\SchoolRepository;
use App\Repositories\SettingRepository;

final class PageController
{
    private ?array $chromeCache = null;

    public function home(): void
    {
        $chrome = $this->siteChrome();
        $schoolId = (int) ($chrome['school']['id'] ?? 1);
        $homePage = (new PageRepository($schoolId))->findBySlug('home', !$this->isPreview());
        $facilities = (new FacilityRepository($schoolId))->forHome();
        $gallery = (new GalleryRepository($schoolId))->findWithItemsBySlug('home-student-life');

        $this->renderPage('site/pages/home', [
            'title' => $homePage['meta_title'] ?? 'KG Matric Hr. Sec. School – KG SCHOOLS | Erode, Tamil Nadu',
            'description' => $homePage['meta_description'] ?? 'Established in 2004 in Erode, Komarasamy Gounder Matric Higher Secondary School offers quality education from Pre-Primary to Class XII.',
            'ogTitle' => 'KG Matric Hr. Sec. School – KG SCHOOLS',
            'ogDescription' => 'Nurturing Excellence, Building Character. Quality education from Pre-Primary to Class XII in Erode, Tamil Nadu.',
            'ogImage' => !empty($homePage['og_image_path']) ? asset((string) $homePage['og_image_path']) : '/images/campus.jpg',
            'includeLightbox' => true,
            'homeSections' => $homePage['sections'] ?? [],
            'homeFacilities' => $facilities,
            'homeGallery' => $gallery['items'] ?? [],
        ]);
    }

    public function about(): void
    {
        $page = $this->loadPublishedOrPreviewPage('about');
        if ($page === null) {
            $this->triggerNotFound();
            return;
        }

        $schoolId = (int) ($this->siteChrome()['school']['id'] ?? 1);
        $leaderRepo = new LeaderRepository($schoolId);

        $this->renderPage('site/pages/about', [
            'title' => $page['meta_title'] ?: 'About Us – KG Matric Hr. Sec. School | KG SCHOOLS',
            'description' => $page['meta_description'] ?: 'Learn about Komarasamy Gounder Matric Higher Secondary School, our vision, founder\'s message, and executive board.',
            'ogImage' => !empty($page['og_image_path']) ? asset((string) $page['og_image_path']) : '/images/about-campus.jpg',
            'page' => $page,
            'sections' => $page['sections_by_key'] ?? [],
            'founder' => $leaderRepo->founder(),
            'boardMembers' => $leaderRepo->board(),
        ]);
    }

    public function academics(): void
    {
        $page = $this->loadPublishedOrPreviewPage('academics');
        if ($page === null) {
            $this->triggerNotFound();
            return;
        }

        $schoolId = (int) ($this->siteChrome()['school']['id'] ?? 1);
        $levels = (new AcademicLevelRepository($schoolId))->active($this->isPreview());

        $headExtra = <<<'HTML'
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
      {
        "@type": "ListItem",
        "position": 1,
        "name": "Home",
        "item": "https://www.kgschools.org/"
      },
      {
        "@type": "ListItem",
        "position": 2,
        "name": "Academics",
        "item": "https://www.kgschools.org/academics"
      }
    ]
  }
  </script>
HTML;

        $this->renderPage('site/pages/academics/index', [
            'title' => $page['meta_title'] ?: 'Academic Programmes (Pre-Primary to Class XII) | KG Schools, Erode',
            'description' => $page['meta_description'] ?: 'Explore our academic programmes from Pre-Primary and Primary to Secondary and Higher Secondary at Komarasamy Gounder Matric Higher Secondary School, Erode.',
            'ogTitle' => 'Academic Programmes | KG Matric Hr. Sec. School, Erode',
            'ogDescription' => 'From the first steps of discovery to higher secondary education, KG Schools provides a progressive learning journey focused on academic excellence, personal growth and strong values.',
            'ogImage' => !empty($page['og_image_path']) ? asset((string) $page['og_image_path']) : '/images/kindergarten.jpg',
            'headExtra' => $headExtra,
            'page' => $page,
            'sections' => $page['sections_by_key'] ?? [],
            'levels' => $levels,
        ]);
    }

    public function academicLevel(string $slug): void
    {
        $schoolId = (int) ($this->siteChrome()['school']['id'] ?? 1);
        $level = (new AcademicLevelRepository($schoolId))->findBySlug($slug, $this->isPreview());

        if ($level === null) {
            $this->triggerNotFound();
            return;
        }

        $ogImage = !empty($level['og_image_path'])
            ? asset((string) $level['og_image_path'])
            : (!empty($level['image_path']) ? asset((string) $level['image_path']) : '/images/kindergarten.jpg');

        $this->renderPage('site/pages/academics/level', [
            'title' => $level['meta_title'] ?: ($level['name'] . ' | KG Schools, Erode'),
            'description' => $level['meta_description'] ?: $level['banner_description'],
            'ogTitle' => $level['meta_title'] ?: ($level['name'] . ' | KG Schools, Erode'),
            'ogDescription' => $level['meta_description'] ?: $level['banner_description'],
            'ogImage' => $ogImage,
            'level' => $level,
        ]);
    }

    public function infrastructure(): void
    {
        $page = $this->loadPublishedOrPreviewPage('infrastructure');
        if ($page === null) {
            $this->triggerNotFound();
            return;
        }

        $schoolId = (int) ($this->siteChrome()['school']['id'] ?? 1);
        $facilities = (new FacilityRepository($schoolId))->forInfrastructure();

        $this->renderPage('site/pages/infrastructure', [
            'title' => $page['meta_title'] ?: 'Infrastructure – KG Matric Hr. Sec. School | KG SCHOOLS',
            'description' => $page['meta_description'] ?: 'Explore campus infrastructure at KG Matric Hr. Sec. School.',
            'ogImage' => !empty($page['og_image_path']) ? asset((string) $page['og_image_path']) : '/images/smart-class.jpg',
            'page' => $page,
            'sections' => $page['sections_by_key'] ?? [],
            'facilities' => $facilities,
        ]);
    }

    public function extracurricular(): void
    {
        $page = $this->loadPublishedOrPreviewPage('extracurricular');
        if ($page === null) {
            $this->triggerNotFound();
            return;
        }

        $schoolId = (int) ($this->siteChrome()['school']['id'] ?? 1);
        $activities = (new ActivityRepository($schoolId))->active();

        $this->renderPage('site/pages/extracurricular', [
            'title' => $page['meta_title'] ?: 'Extra Curricular – KG Matric Hr. Sec. School | KG SCHOOLS',
            'description' => $page['meta_description'] ?: 'Beyond Academics at KG Matric Hr. Sec. School.',
            'ogImage' => !empty($page['og_image_path']) ? asset((string) $page['og_image_path']) : '/images/ncc.jpg',
            'page' => $page,
            'sections' => $page['sections_by_key'] ?? [],
            'activities' => $activities,
        ]);
    }

    public function admission(): void
    {
        $this->renderPage('site/pages/admission', [
            'title' => 'Admission – KG Matric Hr. Sec. School | KG SCHOOLS',
            'description' => 'Apply online for admission from Pre-KG to Class XII at Komarasamy Gounder Matric Higher Secondary School, Erode.',
            'ogTitle' => 'Admission – KG Matric Hr. Sec. School',
            'ogDescription' => 'Online Admission Form for Pre-KG to Class XII at KG Matric Hr. Sec. School, Erode.',
            'ogImage' => '/images/campus.jpg',
        ]);
    }

    public function joinTheTeam(): void
    {
        $this->renderPage('site/pages/join-the-team', [
            'title' => 'Join the Team – KG Matric Hr. Sec. School | KG SCHOOLS',
            'description' => 'Careers at Komarasamy Gounder Matric Hr. Sec. School, Erode. Join our team of passionate, dedicated educators.',
            'ogTitle' => 'Join the Team – KG Matric Hr. Sec. School',
            'ogDescription' => 'Become part of a supportive, innovative, and dynamic environment dedicated to nurturing the next generation.',
            'ogImage' => '/images/campus.jpg',
        ]);
    }

    public function privacyPolicy(): void
    {
        $page = $this->loadPublishedOrPreviewPage('privacy-policy');
        if ($page === null) {
            $this->triggerNotFound();
            return;
        }

        $this->renderPage('site/pages/legal', [
            'title' => $page['meta_title'] ?: 'Privacy Policy – KG Matric Hr. Sec. School | KG SCHOOLS',
            'description' => $page['meta_description'] ?: 'Privacy Policy for Komarasamy Gounder Matric Higher Secondary School (KG SCHOOLS), Erode.',
            'ogImage' => !empty($page['og_image_path']) ? asset((string) $page['og_image_path']) : '/images/campus.jpg',
            'page' => $page,
        ]);
    }

    public function termsOfService(): void
    {
        $page = $this->loadPublishedOrPreviewPage('terms-of-service');
        if ($page === null) {
            $this->triggerNotFound();
            return;
        }

        $this->renderPage('site/pages/legal', [
            'title' => $page['meta_title'] ?: 'Terms of Service – KG Matric Hr. Sec. School | KG SCHOOLS',
            'description' => $page['meta_description'] ?: 'Terms of Service for Komarasamy Gounder Matric Higher Secondary School (KG SCHOOLS), Erode.',
            'ogImage' => !empty($page['og_image_path']) ? asset((string) $page['og_image_path']) : '/images/campus.jpg',
            'page' => $page,
        ]);
    }

    public function notFound(): void
    {
        http_response_code(404);
        $this->renderPage('site/pages/404', [
            'title' => 'Page Not Found – KG Matric Hr. Sec. School | KG SCHOOLS',
            'description' => 'The requested page could not be found.',
            'noindex' => true,
        ]);
    }

    public function sitemap(): void
    {
        $chrome = $this->siteChrome();
        $schoolId = (int) ($chrome['school']['id'] ?? 1);
        $base = $this->publicBaseUrl();

        $urls = [];
        $pages = (new PageRepository($schoolId))->all();
        foreach ($pages as $p) {
            if (($p['status'] ?? '') !== 'published') {
                continue;
            }
            $slug = (string) ($p['slug'] ?? '');
            $path = $slug === 'home' ? '/' : '/' . ltrim($slug, '/');
            $urls[$path] = substr((string) ($p['updated_at'] ?? date('Y-m-d')), 0, 10);
        }

        $levels = (new AcademicLevelRepository($schoolId))->active();
        foreach ($levels as $lvl) {
            if (($lvl['status'] ?? 'published') !== 'published') {
                continue;
            }
            $path = '/academics/' . ltrim((string) $lvl['slug'], '/');
            $urls[$path] = substr((string) ($lvl['updated_at'] ?? date('Y-m-d')), 0, 10);
        }

        header('Content-Type: application/xml; charset=UTF-8');
        echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
        echo "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
        foreach ($urls as $path => $lastmod) {
            $loc = htmlspecialchars($base . $path, ENT_XML1, 'UTF-8');
            $mod = htmlspecialchars($lastmod, ENT_XML1, 'UTF-8');
            echo "  <url>\n";
            echo "    <loc>{$loc}</loc>\n";
            echo "    <lastmod>{$mod}</lastmod>\n";
            echo "  </url>\n";
        }
        echo "</urlset>\n";
        exit;
    }

    public function robots(): void
    {
        $base = $this->publicBaseUrl();
        header('Content-Type: text/plain; charset=UTF-8');
        echo "User-agent: *\n";
        echo "Allow: /\n";
        echo "Disallow: /admin/\n";
        echo "Sitemap: {$base}/sitemap.xml\n";
        exit;
    }

    public function customPage(string $slug): void
    {
        $page = $this->loadPublishedOrPreviewPage($slug);
        if ($page === null || ($page['template'] ?? '') !== 'builder') {
            $this->triggerNotFound();
            return;
        }

        $schoolId = (int) ($this->siteChrome()['school']['id'] ?? 1);
        $sections = $page['sections'] ?? [];

        $hasGallery = false;
        $hasLeaders = false;
        foreach ($sections as $s) {
            if (($s['section_type'] ?? '') === 'gallery') {
                $hasGallery = true;
            }
            if (($s['section_type'] ?? '') === 'leader_cards') {
                $hasLeaders = true;
            }
        }

        $gallery = $hasGallery ? (new GalleryRepository($schoolId))->findWithItemsBySlug('home-student-life') : null;
        $boardMembers = $hasLeaders ? (new LeaderRepository($schoolId))->board() : [];

        $this->renderPage('site/pages/builder', [
            'title' => $page['meta_title'] ?: ($page['title'] . ' – KG Schools'),
            'description' => $page['meta_description'] ?: ($page['banner_description'] ?? ''),
            'ogImage' => !empty($page['og_image_path']) ? asset((string) $page['og_image_path']) : '/images/campus.jpg',
            'includeLightbox' => $hasGallery,
            'page' => $page,
            'sections' => $sections,
            'homeGallery' => $gallery['items'] ?? [],
            'boardMembers' => $boardMembers,
        ]);
    }

    private function isPreview(): bool
    {
        return isset($_GET['preview']) && $_GET['preview'] === '1' && Auth::hasPermission('content.view');
    }

    private function loadPublishedOrPreviewPage(string $slug): ?array
    {
        $schoolId = (int) ($this->siteChrome()['school']['id'] ?? 1);
        return (new PageRepository($schoolId))->findBySlug($slug, !$this->isPreview());
    }

    private function triggerNotFound(): void
    {
        http_response_code(404);
        $this->notFound();
    }

    private function renderPage(string $template, array $data = []): void
    {
        $chrome = $this->siteChrome();
        $base = $this->publicBaseUrl();
        $path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $path = $path === '' ? '/' : $path;

        if (empty($data['noindex'])) {
            $data['canonicalUrl'] = $data['canonicalUrl'] ?? ($base . $path);
            $data['ogUrl'] = $data['ogUrl'] ?? $data['canonicalUrl'];
        }

        $ogImage = (string) ($data['ogImage'] ?? '/images/campus.jpg');
        if ($ogImage !== '' && !preg_match('#^https?://#i', $ogImage)) {
            $data['ogImage'] = $base . '/' . ltrim($ogImage, '/');
        }

        echo View::render($template, array_merge($chrome, $data), 'site/layouts/main');
    }

    private function publicBaseUrl(): string
    {
        $configured = rtrim((string) config('app.url', ''), '/');
        if ($configured !== '') {
            return $configured;
        }
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = (string) ($_SERVER['HTTP_HOST'] ?? 'localhost');
        return $scheme . '://' . $host;
    }

    private function siteChrome(): array
    {
        if ($this->chromeCache !== null) {
            return $this->chromeCache;
        }

        $schoolRepo = new SchoolRepository();
        $slug = (string) config('app.default_school_slug', 'kg-schools');
        $school = $schoolRepo->findBySlug($slug) ?? $schoolRepo->findDefault() ?? [];
        $schoolId = (int) ($school['id'] ?? 1);

        $settings = (new SettingRepository($schoolId))->allAsMap();
        $menuRepo = new MenuRepository($schoolId);
        $announcements = (new AnnouncementRepository($schoolId))->active();

        $this->chromeCache = [
            'school' => $school,
            'settings' => $settings,
            'headerMenu' => $menuRepo->byLocation('header'),
            'footerMenu' => $menuRepo->byLocation('footer'),
            'announcements' => $announcements,
        ];

        return $this->chromeCache;
    }
}
