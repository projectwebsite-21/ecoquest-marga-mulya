<?php

declare(strict_types=1);

namespace App\Controllers\Public;

use App\Core\Controller;
use App\Models\ActivityModel;
use App\Models\GalleryModel;
use App\Models\MessageModel;
use App\Models\PotentialModel;
use App\Models\SettingModel;
use App\Models\StatisticModel;

final class HomeController extends Controller
{
    public function index(): void
    {
        $settings = (new SettingModel())->getAllAsMap();
        $stats = (new StatisticModel())->byDomain('kependudukan');
        $potentials = new PotentialModel();
        $activities = (new ActivityModel())->published(null, 5);
        $galleries = (new GalleryModel())->all(null, 5);
        $msgModel = new MessageModel();

        $ticketQuery = trim((string) ($_GET['ticket'] ?? ''));
        $trackedMessage = $ticketQuery !== '' ? $msgModel->findByTicket($ticketQuery) : null;

        $totalPenduduk = 0;
        $totalKK = 0;
        foreach ($stats as $item) {
            if (str_contains($item['label'], 'Laki-laki') || str_contains($item['label'], 'Perempuan')) {
                $totalPenduduk += (int) $item['value_number'];
            }
            if (str_contains($item['label'], 'Kepala Keluarga')) {
                $totalKK = (int) $item['value_number'];
            }
        }

        $landingSlides = [];
        foreach ($activities as $act) {
            if (!empty($act['image_url']) && $act['image_url'] !== '/assets/img/placeholder.svg') {
                $landingSlides[] = [
                    'badge' => 'Info ' . str_replace('_', ' ', $act['category']),
                    'date'  => $act['event_date'] ?: '-',
                    'title' => $act['title'],
                    'desc'  => $act['content'],
                    'image' => $act['image_url'],
                    'url'   => '/kegiatan',
                ];
            }
        }
        foreach ($galleries as $gal) {
            $landingSlides[] = [
                'badge' => 'Info ' . ucfirst($gal['category']),
                'date'  => $gal['taken_at'] ?: '-',
                'title' => $gal['title'],
                'desc'  => $gal['caption'] ?: 'Dokumentasi terbaru kegiatan dan potensi Desa Marga Mulya.',
                'image' => $gal['media_url'],
                'url'   => '/galeri',
            ];
        }
        $landingSlides = array_slice($landingSlides, 0, 5);

        $this->view('public/home', [
            'pageTitle' => 'Beranda — ' . ($settings['nama_desa'] ?? 'Desa Marga Mulya'),
            'activeMenu' => 'home',
            'settings' => $settings,
            'totalPenduduk' => $totalPenduduk,
            'totalKK' => $totalKK,
            'potentialCounts' => $potentials->countByType(),
            'featuredPotentials' => $potentials->featured(9),
            'latestActivities' => array_slice($activities, 0, 3),
            'galleries' => $galleries,
            'landingSlides' => $landingSlides,
            'ticketStats' => $msgModel->getTicketStatistics(),
            'trackedMessage' => $trackedMessage,
            'ticketQuery' => $ticketQuery,
        ]);
    }
}