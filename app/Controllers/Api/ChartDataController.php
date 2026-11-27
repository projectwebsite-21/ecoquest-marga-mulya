<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Models\FacilityModel;
use App\Models\LandUseModel;
use App\Models\MessageModel;
use App\Models\PotentialModel;
use App\Models\StatisticModel;

final class ChartDataController extends Controller
{
    public function index(): void
    {
        $stats = (new StatisticModel())->getGroupedByDomain();
        $landUses = (new LandUseModel())->all();
        $facilities = (new FacilityModel())->all();
        $potentials = (new PotentialModel())->published();
        $ticketStats = (new MessageModel())->getTicketStatistics();

        $markers = [];
        foreach ($facilities as $f) {
            if ($f['latitude'] !== null && $f['longitude'] !== null) {
                $markers[] = [
                    'title' => $f['name'],
                    'group' => 'Fasilitas (' . ucfirst($f['category']) . ')',
                    'detail' => $f['condition_note'],
                    'lat' => (float) $f['latitude'],
                    'lng' => (float) $f['longitude'],
                ];
            }
        }
        foreach ($potentials as $p) {
            if ($p['latitude'] !== null && $p['longitude'] !== null) {
                $markers[] = [
                    'title' => $p['title'],
                    'group' => strtoupper($p['type']),
                    'detail' => $p['price_info'],
                    'lat' => (float) $p['latitude'],
                    'lng' => (float) $p['longitude'],
                ];
            }
        }

        $this->json([
            'kemendes_dimensions' => $stats['indeks_desa']['6 Dimensi Indeks Desa'] ?? [],
            'problem_stats' => $stats['masalah_desa']['Masalah Prioritas Desa'] ?? [],
            'ticket_stats' => $ticketStats,
            'land_uses' => $landUses,
            'livelihoods' => $stats['kependudukan']['Mata Pencaharian'] ?? [],
            'educations' => $stats['kependudukan']['Tingkat Pendidikan Penduduk'] ?? [],
            'religions' => $stats['agama']['Pemeluk Agama'] ?? [],
            'agriculture' => $stats['pertanian']['Produksi Tanaman'] ?? [],
            'infrastructure' => $stats['infrastruktur']['Jenis Permukaan'] ?? [],
            'markers' => $markers,
        ]);
    }
}