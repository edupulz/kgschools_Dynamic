<?php

declare(strict_types=1);

use App\Repositories\AnnouncementRepository;
use App\Repositories\PageRepository;
use App\Repositories\SettingRepository;
use PHPUnit\Framework\TestCase;

final class ContentEditingTest extends TestCase
{
    public function testPurifyHtmlStripsScriptAndEventHandlers(): void
    {
        $dirty = '<p onclick="alert(1)">Hello <strong>World</strong></p><script>alert("xss")</script>';
        $clean = purify_html($dirty);

        $this->assertStringContainsString('<strong>World</strong>', $clean);
        $this->assertStringNotContainsString('<script', $clean);
        $this->assertStringNotContainsString('onclick', $clean);
    }

    public function testCustomPageDraftVsPublishedAndSectionCrud(): void
    {
        $pageRepo = new PageRepository(1);
        $slug = 'phpunit-page-' . bin2hex(random_bytes(3));
        $pageId = $pageRepo->createPage([
            'slug' => $slug,
            'title' => 'PHPUnit Custom Page',
            'status' => 'draft',
        ]);

        // Draft is hidden when publishedOnly = true, visible when false
        $this->assertNull($pageRepo->findBySlug($slug, true));
        $this->assertNotNull($pageRepo->findBySlug($slug, false));

        $secId = $pageRepo->addSection([
            'page_id' => $pageId,
            'section_key' => 'sec_1',
            'section_type' => 'text',
            'background' => 'ivory',
            'title' => 'Initial Heading',
            'sort_order' => 1,
            'is_active' => 1,
        ]);
        $this->assertGreaterThan(0, $secId);

        $pageRepo->updateBuilderPage($pageId, [
            'slug' => $slug,
            'title' => 'PHPUnit Custom Page Updated',
            'status' => 'published',
        ]);
        $published = $pageRepo->findBySlug($slug, true);
        $this->assertNotNull($published);
        $this->assertSame('PHPUnit Custom Page Updated', $published['title']);
        $this->assertCount(1, $published['sections']);

        // School isolation check
        $this->assertNull((new PageRepository(9999))->findBySlug($slug, true));

        $pageRepo->deleteBuilderPage($pageId);
    }

    public function testAnnouncementAndSettingRepositories(): void
    {
        $annRepo = new AnnouncementRepository(1);
        $annId = $annRepo->create([
            'text' => 'PHPUnit Announcement',
            'is_new' => 1,
            'is_active' => 1,
            'sort_order' => 99,
        ]);
        $this->assertGreaterThan(0, $annId);

        $activeTexts = array_column($annRepo->active(), 'text');
        $this->assertContains('PHPUnit Announcement', $activeTexts);
        $annRepo->delete($annId);

        $settingRepo = new SettingRepository(1);
        $original = $settingRepo->get('seo_default_title');
        $settingRepo->set('seo_default_title', 'PHPUnit SEO Title', 'seo');
        $this->assertSame('PHPUnit SEO Title', $settingRepo->get('seo_default_title'));
        if ($original !== null) {
            $settingRepo->set('seo_default_title', $original, 'seo');
        }
    }
}
