<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\View;
use App\Repositories\AdmissionEnquiryRepository;
use App\Repositories\AnnouncementRepository;
use App\Repositories\GalleryRepository;
use App\Repositories\JobApplicationRepository;
use App\Repositories\PageRepository;
use App\Repositories\SettingRepository;

final class DashboardController
{
    public function index(): void
    {
        $schoolId = Auth::schoolId();
        $enqRepo = new AdmissionEnquiryRepository($schoolId);
        $appRepo = new JobApplicationRepository($schoolId);
        $annRepo = new AnnouncementRepository($schoolId);
        $pageRepo = new PageRepository($schoolId);
        $galleryRepo = new GalleryRepository($schoolId);
        $settingRepo = new SettingRepository($schoolId);

        // Row 1 metrics
        $totalEnquiries = $enqRepo->countAll();
        $enqThisMonth = $enqRepo->countForMonth(0);
        $enqLastMonth = $enqRepo->countForMonth(1);

        $totalApplications = $appRepo->countAll();
        $appThisMonth = $appRepo->countForMonth(0);
        $appLastMonth = $appRepo->countForMonth(1);

        $admittedTotal = $enqRepo->countByStatus('admitted');
        $admittedThisMonth = $enqRepo->countForMonth(0, 'admitted');
        $admittedLastMonth = $enqRepo->countForMonth(1, 'admitted');

        $conversionRate = $totalEnquiries > 0 ? round(($admittedTotal / $totalEnquiries) * 100, 1) : 0.0;
        $convThisMonth = $enqThisMonth > 0 ? ($admittedThisMonth / $enqThisMonth) * 100 : 0.0;
        $convLastMonth = $enqLastMonth > 0 ? ($admittedLastMonth / $enqLastMonth) * 100 : 0.0;

        // Row 2 metrics
        $announcementCount = $annRepo->countActive();
        $pageCount = $pageRepo->countPublished();
        $galleryPhotoCount = $galleryRepo->countActiveItems();

        // 6-month trend
        $enqMonthly = $enqRepo->monthlyCounts(6);
        $appMonthly = $appRepo->monthlyCounts(6);
        $trendLabels = [];
        $trendEnquiries = [];
        $trendApplications = [];
        for ($i = 5; $i >= 0; $i--) {
            $ts = strtotime("-{$i} months");
            $ym = date('Y-m', $ts);
            $trendLabels[] = date('M', $ts);
            $trendEnquiries[] = $enqMonthly[$ym] ?? 0;
            $trendApplications[] = $appMonthly[$ym] ?? 0;
        }

        // Grade distribution & admissions progress
        $gradeGroups = $enqRepo->countsByGradeGroup();
        $seatsJson = $settingRepo->get('admission_seats_json');
        $seatsMap = is_string($seatsJson) ? (json_decode($seatsJson, true) ?? []) : [];
        $defaultSeats = [
            'Pre-Primary' => 90,
            'Primary' => 150,
            'Secondary' => 150,
            'Higher Secondary' => 120,
        ];

        $gradeAdmissions = [];
        foreach ($gradeGroups as $wing => $counts) {
            $seats = (int) ($seatsMap[$wing] ?? $defaultSeats[$wing] ?? 100);
            $enrolled = (int) $counts['enrolled'];
            $pct = $seats > 0 ? min(100, (int) round(($enrolled / $seats) * 100)) : 0;
            $gradeAdmissions[] = [
                'wing' => $wing,
                'enrolled' => $enrolled,
                'total_enquiries' => (int) $counts['total'],
                'seats' => $seats,
                'pct' => $pct,
            ];
        }

        $recentEnquiries = $enqRepo->recent(5);

        echo View::render('admin/screens/dashboard', [
            'pageTitle' => 'Dashboard – KG Schools Admin',
            'totalEnquiries' => $totalEnquiries,
            'totalEnquiriesDelta' => $this->formatPctDelta($enqThisMonth, $enqLastMonth),
            'newEnquiriesThisMonth' => $enqThisMonth,
            'newEnquiriesDelta' => $this->formatPctDelta($enqThisMonth, $enqLastMonth),
            'totalApplications' => $totalApplications,
            'applicationsDelta' => $this->formatPctDelta($appThisMonth, $appLastMonth),
            'conversionRate' => $conversionRate,
            'conversionDelta' => $this->formatPointDelta($convThisMonth, $convLastMonth),
            'announcementCount' => $announcementCount,
            'pageCount' => $pageCount,
            'galleryPhotoCount' => $galleryPhotoCount,
            'admittedTotal' => $admittedTotal,
            'trendLabels' => $trendLabels,
            'trendEnquiries' => $trendEnquiries,
            'trendApplications' => $trendApplications,
            'hasTrendData' => array_sum($trendEnquiries) > 0 || array_sum($trendApplications) > 0,
            'gradeGroups' => $gradeGroups,
            'hasGradeData' => $totalEnquiries > 0,
            'gradeAdmissions' => $gradeAdmissions,
            'hasAdmittedData' => $admittedTotal > 0,
            'recentEnquiries' => $recentEnquiries,
        ], 'admin/layouts/main');
    }

    public function stub(string $heading, string $subtitle): void
    {
        echo View::render('admin/screens/stub', [
            'pageTitle' => $heading . ' – KG Schools Admin',
            'heading' => $heading,
            'subtitle' => $subtitle,
        ], 'admin/layouts/main');
    }

    private function formatPctDelta(int $current, int $previous): string
    {
        if ($previous === 0) {
            return $current > 0 ? '+100% from last month' : '0% from last month';
        }
        $pct = round((($current - $previous) / $previous) * 100, 1);
        $sign = $pct > 0 ? '+' : '';
        return "{$sign}{$pct}% from last month";
    }

    private function formatPointDelta(float $current, float $previous): string
    {
        $diff = round($current - $previous, 1);
        $sign = $diff > 0 ? '+' : '';
        return "{$sign}{$diff}% from last month";
    }
}
