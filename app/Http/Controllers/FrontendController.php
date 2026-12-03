<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Pengurus;
use App\Models\Member;
use App\Models\User;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class FrontendController extends Controller
{
    public function index()
    {
        try {
            $news = News::orderBy('id_news', 'desc')->take(5)->get();
        } catch (\Exception $e) {
            $news = collect([]);
        }

        // Get statistics from database
        try {
            $activeMembersBase = DB::table('data_i4')
                ->join('datadiri', 'data_i4.username', '=', 'datadiri.username')
                ->where('data_i4.aktivasi', 'yes')
                ->where('datadiri.status', 'aktif')
                ->whereNotNull('data_i4.nomeranggota')
                ->where('data_i4.nomeranggota', '!=', '')
                ->where('data_i4.nomeranggota', '!=', '-');

            $totalMembers = (clone $activeMembersBase)
                ->distinct('data_i4.id_data')
                ->count('data_i4.id_data');

            $totalCountries = (clone $activeMembersBase)
                ->whereNotNull('data_i4.negara_domisili')
                ->where('data_i4.negara_domisili', '!=', '')
                ->where('data_i4.negara_domisili', '!=', '-')
                ->distinct('data_i4.negara_domisili')
                ->count('data_i4.negara_domisili');

            $totalKlaster = (clone $activeMembersBase)
                ->whereNotNull('datadiri.klaster')
                ->where('datadiri.klaster', '!=', '')
                ->where('datadiri.klaster', '!=', '-')
                ->distinct('datadiri.klaster')
                ->count('datadiri.klaster');

            $totalKawasan = (clone $activeMembersBase)
                ->whereNotNull('data_i4.kawasan')
                ->where('data_i4.kawasan', '!=', '')
                ->where('data_i4.kawasan', '!=', '-')
                ->distinct('data_i4.kawasan')
                ->count('data_i4.kawasan');
        } catch (\Exception $e) {
            // Fallback to default values if query fails
            $totalMembers = 0;
            $totalCountries = 0;
            $totalKlaster = 0;
            $totalKawasan = 0;
        }

        $stats = [
            'total_members' => $totalMembers,
            'total_countries' => $totalCountries,
            'total_klaster' => $totalKlaster,
            'total_kawasan' => $totalKawasan,
        ];

        $gisMarkers = $this->getGisMarkers();

        return view('frontend.home', compact('news', 'stats', 'gisMarkers'));
    }

    private function getGisMarkers(): array
    {
        $markers = [];

        $countryCoordinates = [
            'jepang' => ['Jepang', 36.2048, 138.2529],
            'japan' => ['Jepang', 36.2048, 138.2529],
            'taiwan' => ['Taiwan', 23.6978, 120.9605],
            'australia' => ['Australia', -25.2744, 133.7751],
            'malaysia' => ['Malaysia', 4.2105, 101.9758],
            'jerman' => ['Jerman', 51.1657, 10.4515],
            'germany' => ['Jerman', 51.1657, 10.4515],
            'united kingdom' => ['United Kingdom', 55.3781, -3.4360],
            'inggris' => ['United Kingdom', 55.3781, -3.4360],
            'amerika' => ['Amerika Serikat', 37.0902, -95.7129],
            'amerika serikat' => ['Amerika Serikat', 37.0902, -95.7129],
            'thailand' => ['Thailand', 15.8700, 100.9925],
            'korea selatan' => ['Korea Selatan', 35.9078, 127.7669],
            'belanda' => ['Belanda', 52.1326, 5.2913],
            'netherlands' => ['Belanda', 52.1326, 5.2913],
            'singapura' => ['Singapura', 1.3521, 103.8198],
            'singapore' => ['Singapura', 1.3521, 103.8198],
            'prancis' => ['Prancis', 46.2276, 2.2137],
            'arab saudi' => ['Arab Saudi', 23.8859, 45.0792],
            'mesir' => ['Mesir', 26.8206, 30.8025],
            'kanada' => ['Kanada', 56.1304, -106.3468],
            'tiongkok' => ['Tiongkok', 35.8617, 104.1954],
            'china' => ['Tiongkok', 35.8617, 104.1954],
        ];

        $cityRules = [
            ['Surabaya', -7.2575, 112.7521, ['surabaya', 'airlangga', 'its', 'unair', 'unesa']],
            ['Malang', -7.9666, 112.6326, ['malang', 'brawijaya', 'ub', 'um', 'uin malang', 'pakisaji']],
            ['Jakarta', -6.2088, 106.8456, ['jakarta', 'jaksel', 'jakpus', 'jakbar', 'jaktim', 'jakut', 'ui', 'universitas indonesia', 'brin', 'kementerian']],
            ['Bandung', -6.9175, 107.6191, ['bandung', 'itb', 'unpad', 'upi', 'telkom']],
            ['Yogyakarta', -7.7956, 110.3695, ['yogyakarta', 'jogja', 'ugm', 'gadjah mada', 'uny', 'uad', 'uii']],
            ['Bogor', -6.5971, 106.7996, ['bogor', 'ipb', 'ciawi', 'gunungputri', 'djuanda']],
            ['Depok', -6.4025, 106.7942, ['depok', 'bojongsari']],
            ['Tangerang', -6.1783, 106.6319, ['tangerang', 'ciledug', 'bsd', 'rajeg']],
            ['Bekasi', -6.2383, 106.9756, ['bekasi', 'cikarang']],
            ['Semarang', -6.9667, 110.4167, ['semarang', 'undip', 'unnes', 'sultan agung']],
            ['Jember', -8.1845, 113.6681, ['jember', 'unej']],
            ['Surakarta (Solo)', -7.5755, 110.8243, ['solo', 'surakarta', 'uns']],
            ['Medan', 3.5952, 98.6722, ['medan', 'usu', 'sumatera utara']],
            ['Makassar', -5.1477, 119.4327, ['makassar', 'unhas', 'hasanuddin']],
            ['Bali / Denpasar', -8.6705, 115.2126, ['denpasar', 'bali', 'unud', 'udayana']],
            ['Palembang', -2.9761, 104.7754, ['palembang', 'unsri', 'sriwijaya']],
            ['Padang', -0.9471, 100.4172, ['padang', 'unand', 'andalas']],
            ['Pekanbaru', 0.5071, 101.4478, ['pekanbaru', 'riau', 'unri']],
            ['Lampung', -5.4500, 105.2667, ['lampung', 'unila']],
            ['Manado', 1.4748, 124.8428, ['manado', 'unsrat']],
            ['Pontianak', -0.0263, 109.3425, ['pontianak', 'untan']],
            ['Banjarmasin', -3.3194, 114.5925, ['banjarmasin', 'ulm', 'lambung mangkurat']],
            ['Samarinda', -0.5022, 117.1536, ['samarinda', 'unmul', 'mulawarman']],
            ['Lombok / Mataram', -8.5833, 116.1167, ['mataram', 'lombok', 'unram', 'sumbawa']],
            ['Aceh', 5.5483, 95.3238, ['aceh', 'unsyiah', 'syiah kuala']],
            ['Purwokerto', -7.4244, 109.2394, ['purwokerto', 'soedirman', 'unsoed']],
        ];

        try {
            $internationalMembers = DB::table('data_i4')
                ->whereNotNull('negara_domisili')
                ->where('negara_domisili', '!=', '')
                ->where('negara_domisili', '!=', '-')
                ->whereRaw("LOWER(negara_domisili) NOT IN ('indonesia', 'indonesian')")
                ->select('negara_domisili', DB::raw('COUNT(*) as total'))
                ->groupBy('negara_domisili')
                ->get();

            foreach ($internationalMembers as $member) {
                $coordinates = $countryCoordinates[strtolower(trim($member->negara_domisili))] ?? null;
                if ($coordinates) {
                    $this->incrementGisMarker($markers, $coordinates[0], $coordinates[1], $coordinates[2], (int) $member->total);
                }
            }

            $indonesianMembers = DB::table('data_i4')
                ->where(function ($query) {
                    $query->whereNull('negara_domisili')
                        ->orWhere('negara_domisili', '')
                        ->orWhere('negara_domisili', '-')
                        ->orWhereRaw("LOWER(negara_domisili) IN ('indonesia', 'indonesian')");
                })
                ->get(['alamat_indonesia', 'institusi']);

            foreach ($indonesianMembers as $member) {
                $searchText = strtolower(($member->alamat_indonesia ?? '') . ' ' . ($member->institusi ?? ''));
                $matchedCity = null;

                foreach ($cityRules as $city) {
                    foreach ($city[3] as $keyword) {
                        $matches = strlen($keyword) <= 3
                            ? preg_match('/\b' . preg_quote($keyword, '/') . '\b/i', $searchText) === 1
                            : str_contains($searchText, $keyword);

                        if ($matches) {
                            $matchedCity = $city;
                            break 2;
                        }
                    }
                }

                if ($matchedCity) {
                    $this->incrementGisMarker($markers, $matchedCity[0], $matchedCity[1], $matchedCity[2]);
                } else {
                    $this->incrementGisMarker($markers, 'Indonesia', -2.0, 118.0);
                }
            }
        } catch (\Throwable $exception) {
            report($exception);
            return [];
        }

        return array_values($markers);
    }

    private function incrementGisMarker(array &$markers, string $location, float $latitude, float $longitude, int $count = 1): void
    {
        if (!isset($markers[$location])) {
            $markers[$location] = [
                'location' => $location,
                'lat' => $latitude,
                'lng' => $longitude,
                'total' => 0,
            ];
        }

        $markers[$location]['total'] += $count;
    }

    public function news()
    {
        $news = News::orderBy('id_news', 'desc')->paginate(10);
        return view('frontend.news', compact('news'));
    }

    public function newsDetail($id)
    {
        $news = News::findOrFail($id);
        return view('frontend.news-detail', compact('news'));
    }

    public function newsImage($id)
    {
        $news = News::findOrFail($id);
        $imagePath = (string) $news->image_news;

        abort_if($imagePath === '' || preg_match('#^https?://#i', $imagePath), 404);

        $imagePath = preg_replace('#^/?storage/#', '', $imagePath);
        $imagePath = ltrim($imagePath, '/');
        abort_if($imagePath === '' || str_contains($imagePath, '..'), 404);

        $publicDisk = Storage::disk('public');
        if ($publicDisk->exists($imagePath)) {
            return $publicDisk->response($imagePath);
        }

        $storageRoot = realpath(public_path('storage'));
        $storagePath = realpath(public_path('storage/' . $imagePath));
        abort_unless(
            $storageRoot
                && $storagePath
                && is_file($storagePath)
                && str_starts_with($storagePath, $storageRoot . DIRECTORY_SEPARATOR),
            404
        );

        return response()->file($storagePath);
    }

    public function pengurusInti()
    {
        $penguruses = Pengurus::where('is_active', true)
            ->orderBy('urutan')
            ->get();

        $groupedPengurus = $penguruses->groupBy(function ($pengurus) {
            $jabatan = strtolower($pengurus->jabatan);

            return match (true) {
                str_contains($jabatan, 'divisi') => 'Pengurus Divisi',
                str_contains($jabatan, 'program director') => 'Program Director',
                str_contains($jabatan, 'managing director kawasan') => 'Pengurus Kawasan',
                str_contains($jabatan, 'koordinator') => 'Koordinator Klaster',
                default => 'Pengurus Utama',
            };
        });

        return view('frontend.pengurus-inti', compact('penguruses', 'groupedPengurus'));
    }

    public function pengurusKawasan()
    {
        // Get pengurus with jabatan containing "Kawasan" or "Koordinator Kawasan"
        $penguruses = Pengurus::where('is_active', true)
            ->where(function($query) {
                $query->where('jabatan', 'like', '%Kawasan%')
                      ->orWhere('jabatan', 'like', '%Koordinator Kawasan%');
            })
            ->orderBy('urutan')
            ->orderBy('jabatan')
            ->get();
        
        // Group by kawasan name (extract from jabatan)
        $groupedPengurus = $penguruses->groupBy(function($pengurus) {
            // Extract kawasan name from jabatan (e.g., "Koordinator Kawasan Indonesia" -> "Indonesia")
            $jabatan = $pengurus->jabatan;
            if (strpos($jabatan, 'Kawasan') !== false) {
                $parts = explode('Kawasan', $jabatan);
                return trim($parts[1] ?? $jabatan);
            }
            return $jabatan;
        });
        
        return view('frontend.pengurus-kawasan', compact('penguruses', 'groupedPengurus'));
    }

    public function pengurusKlaster()
    {
        // Get pengurus with jabatan containing "Klaster" or "Koordinator Klaster"
        $penguruses = Pengurus::where('is_active', true)
            ->where(function($query) {
                $query->where('jabatan', 'like', '%Klaster%')
                      ->orWhere('jabatan', 'like', '%Koordinator Klaster%');
            })
            ->orderBy('urutan')
            ->orderBy('jabatan')
            ->get();
        
        // Group by klaster name (extract from jabatan)
        $groupedPengurus = $penguruses->groupBy(function($pengurus) {
            // Extract klaster name from jabatan (e.g., "Koordinator Klaster Biologi" -> "Biologi")
            $jabatan = $pengurus->jabatan;
            if (strpos($jabatan, 'Klaster') !== false) {
                $parts = explode('Klaster', $jabatan);
                return trim($parts[1] ?? $jabatan);
            }
            return $jabatan;
        });
        
        return view('frontend.pengurus-klaster', compact('penguruses', 'groupedPengurus'));
    }

    public function page($slug)
    {
        $page = Page::where('slug', $slug)
            ->where('is_published', 1)
            ->firstOrFail();
        
        return view('frontend.page', compact('page'));
    }
}
