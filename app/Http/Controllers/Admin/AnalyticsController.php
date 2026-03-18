<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Book;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function index()
    {
        return view('admin.analytics');
    }

    public function data(Request $request)
    {
        $period = $request->get('period', 'week');
        $stats = $this->getAnalyticsStats($period);
        return response()->json($stats);
    }

    public function export(Request $request)
    {
        $period = $request->get('period', 'week');
        $stats = $this->getAnalyticsStats($period);

        $filename = "hms_analytics_{$period}_" . date('Ymd_His') . ".csv";
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function () use ($stats, $period) {
            $file = fopen('php://output', 'w');

            // 1. KPI Summary
            fputcsv($file, ['KPI Summary (Last ' . ucfirst($period) . ')']);
            fputcsv($file, ['Metric', 'Value']);
            fputcsv($file, ['Total Bookings', $stats['kpi']['total_bookings']]);
            fputcsv($file, ['Fines Collected (NPR)', $stats['kpi']['fines_collected']]);
            fputcsv($file, ['New Members', $stats['kpi']['new_members']]);
            fputcsv($file, ['Approval Rate (%)', $stats['kpi']['approval_rate']]);
            fputcsv($file, []);

            // 2. Booking Volume (Time Series)
            fputcsv($file, ['Booking Volume']);
            fputcsv($file, ['Period Label', 'Books', 'Tables']);
            foreach ($stats['chart']['labels'] as $i => $label) {
                fputcsv($file, [$label, $stats['chart']['books'][$i], $stats['chart']['tables'][$i]]);
            }
            fputcsv($file, []);

            // 3. Status Distribution
            fputcsv($file, ['Status Distribution']);
            fputcsv($file, ['Status', 'Count']);
            foreach ($stats['status']['labels'] as $i => $label) {
                fputcsv($file, [ucfirst($label), $stats['status']['data'][$i]]);
            }
            fputcsv($file, []);

            // 4. Booking Type Breakdown
            fputcsv($file, ['Booking Type Breakdown']);
            fputcsv($file, ['Type', 'Count']);
            fputcsv($file, ['Books', $stats['type_breakdown']['books']]);
            fputcsv($file, ['Tables', $stats['type_breakdown']['tables']]);
            fputcsv($file, []);

            // 5. Top Members
            fputcsv($file, ['Top Members']);
            fputcsv($file, ['Rank', 'Name', 'Email', 'Bookings Count']);
            foreach ($stats['top_members'] as $i => $member) {
                fputcsv($file, [$i + 1, $member['name'], $member['email'], $member['bookings_count']]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function getAnalyticsStats(string $period): array
    {
        [$from, $groupFormat, $labelFormat, $buckets] = $this->periodConfig($period);

        // ── Booking volume by time bucket ─────────────────────────────────
        $bookRows = Booking::where('bookable_type', Book::class)
            ->where('created_at', '>=', $from)
            ->selectRaw("DATE_FORMAT(created_at, '{$groupFormat}') as bucket, COUNT(*) as cnt")
            ->groupBy('bucket')
            ->pluck('cnt', 'bucket');

        $tableRows = Booking::where('bookable_type', '!=', Book::class)
            ->where('created_at', '>=', $from)
            ->selectRaw("DATE_FORMAT(created_at, '{$groupFormat}') as bucket, COUNT(*) as cnt")
            ->groupBy('bucket')
            ->pluck('cnt', 'bucket');

        $chartLabels = [];
        $chartBooks  = [];
        $chartTables = [];

        foreach ($buckets as $bucketKey => $bucketLabel) {
            $chartLabels[] = $bucketLabel;
            $chartBooks[]  = (int) ($bookRows[$bucketKey]  ?? 0);
            $chartTables[] = (int) ($tableRows[$bucketKey] ?? 0);
        }

        // ── Status summary ────────────────────────────────────────────────
        $statusCounts = Booking::where('created_at', '>=', $from)
            ->selectRaw('status, COUNT(*) as cnt')
            ->groupBy('status')
            ->pluck('cnt', 'status');

        $statusLabels = ['pending', 'approved', 'out', 'returned', 'rejected'];
        $statusData   = array_map(fn($s) => (int) ($statusCounts[$s] ?? 0), $statusLabels);

        $totalInPeriod  = array_sum($statusData);
        $approvedInPeriod = (int) ($statusCounts['approved'] ?? 0) + (int) ($statusCounts['out'] ?? 0) + (int) ($statusCounts['returned'] ?? 0);
        $approvalRate   = $totalInPeriod > 0 ? round($approvedInPeriod / $totalInPeriod * 100, 1) : 0;

        // ── KPI cards ─────────────────────────────────────────────────────
        $totalBookings = $totalInPeriod;

        $finesCollected = Booking::where('created_at', '>=', $from)
            ->sum('fine_amount');

        $newMembers = User::where('role', 'member')
            ->where('created_at', '>=', $from)
            ->count();

        // ── Booking type breakdown ────────────────────────────────────────
        $booksCount  = (int) array_sum($chartBooks);
        $tablesCount = (int) array_sum($chartTables);

        // ── Top members (period) ──────────────────────────────────────────
        $topMembers = User::where('role', 'member')
            ->withCount(['bookings' => fn($q) => $q->where('created_at', '>=', $from)])
            ->having('bookings_count', '>', 0)
            ->orderByDesc('bookings_count')
            ->take(10)
            ->get(['id', 'name', 'email', 'avatar'])
            ->map(fn($u) => [
                'name'           => $u->name,
                'email'          => $u->email,
                'avatar_url'     => $u->avatar_url,
                'bookings_count' => $u->bookings_count,
            ]);

        return [
            'chart' => [
                'labels' => $chartLabels,
                'books'  => $chartBooks,
                'tables' => $chartTables,
            ],
            'status' => [
                'labels' => $statusLabels,
                'data'   => $statusData,
            ],
            'type_breakdown' => [
                'books'  => $booksCount,
                'tables' => $tablesCount,
            ],
            'kpi' => [
                'total_bookings'  => $totalBookings,
                'fines_collected' => (float) $finesCollected,
                'new_members'     => $newMembers,
                'approval_rate'   => $approvalRate,
            ],
            'top_members' => $topMembers,
        ];
    }

    // ── Helpers ───────────────────────────────────────────────────────────

    private function periodConfig(string $period): array
    {
        $now = Carbon::now();

        switch ($period) {
            case 'day':
                // Last 24 hours split by hour
                $from        = $now->copy()->subHours(23)->startOfHour();
                $groupFormat = '%Y-%m-%d %H';
                $buckets     = [];
                for ($i = 23; $i >= 0; $i--) {
                    $h = $now->copy()->subHours($i)->startOfHour();
                    $buckets[$h->format('Y-m-d H')] = $h->format('h A');
                }
                break;

            case 'month':
                // Last 30 days
                $from        = $now->copy()->subDays(29)->startOfDay();
                $groupFormat = '%Y-%m-%d';
                $buckets     = [];
                for ($i = 29; $i >= 0; $i--) {
                    $d = $now->copy()->subDays($i)->startOfDay();
                    $buckets[$d->format('Y-m-d')] = $d->format('M d');
                }
                break;

            case 'year':
                // Last 12 months
                $from        = $now->copy()->subMonths(11)->startOfMonth();
                $groupFormat = '%Y-%m';
                $buckets     = [];
                for ($i = 11; $i >= 0; $i--) {
                    $m = $now->copy()->subMonths($i)->startOfMonth();
                    $buckets[$m->format('Y-m')] = $m->format('M Y');
                }
                break;

            default: // week
                $from        = $now->copy()->subDays(6)->startOfDay();
                $groupFormat = '%Y-%m-%d';
                $buckets     = [];
                for ($i = 6; $i >= 0; $i--) {
                    $d = $now->copy()->subDays($i)->startOfDay();
                    $buckets[$d->format('Y-m-d')] = $d->format('D, M d');
                }
                break;
        }

        return [$from, $groupFormat, null, $buckets];
    }
}
