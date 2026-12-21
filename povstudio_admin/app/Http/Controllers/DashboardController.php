<?php

namespace App\Http\Controllers;

use App\Models\Frame;
use App\Models\Photo;
use App\Models\Session;
use App\Models\Sticker;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalPhotosToday = Photo::whereDate('created_at', today())->count();
        $totalPhotos = Photo::count();
        $totalUsers = User::count();
        $totalFrames = Frame::count();
        $activeFrames = Frame::whereIn('status', [1, '1', 'aktif', 'Aktif'])->count();
        $totalStickers = Sticker::count();
        $totalBookings = DB::table('bookings')->whereNull('deleted_at')->count();
        $recentFrames = Frame::latest()->take(5)->get();

        // Period chart: real counts of photos + bookings
        $period = in_array($request->query('period'), ['7d', '30d', '12m'], true)
            ? $request->query('period')
            : '7d';

        $chartRaw = [];
        if ($period === '30d') {
            for ($i = 5; $i >= 0; $i--) {
                $end = today()->subDays($i * 5)->endOfDay();
                $start = today()->subDays($i * 5 + 4)->startOfDay();
                $count = Photo::whereBetween('created_at', [$start, $end])->count()
                    + DB::table('bookings')
                        ->whereNull('deleted_at')
                        ->whereBetween('created_at', [$start, $end])
                        ->count();

                $chartRaw[] = [
                    'label' => $end->format('d M'),
                    'count' => $count,
                ];
            }
        } elseif ($period === '12m') {
            for ($i = 11; $i >= 0; $i--) {
                $month = now()->startOfMonth()->subMonths($i);
                $start = $month->copy()->startOfMonth();
                $end = $month->copy()->endOfMonth();
                $count = Photo::whereBetween('created_at', [$start, $end])->count()
                    + DB::table('bookings')
                        ->whereNull('deleted_at')
                        ->whereBetween('created_at', [$start, $end])
                        ->count();

                $chartRaw[] = [
                    'label' => $month->format('M'),
                    'count' => $count,
                ];
            }
        } else {
            for ($i = 6; $i >= 0; $i--) {
                $day = today()->subDays($i);
                $count = Photo::whereDate('created_at', $day)->count()
                    + DB::table('bookings')
                        ->whereNull('deleted_at')
                        ->whereDate('created_at', $day)
                        ->count();

                $chartRaw[] = [
                    'label' => $day->format('d M'),
                    'count' => $count,
                ];
            }
        }

        $maxChart = collect($chartRaw)->max('count') ?? 0;
        $chartBars = collect($chartRaw)->map(function (array $bar) use ($maxChart): array {
            $height = $maxChart > 0
                ? max(8, (int) round(($bar['count'] / $maxChart) * 90))
                : 8;

            return [
                'label' => $bar['label'],
                'count' => $bar['count'],
                'height' => $height,
                'highlight' => $maxChart > 0 && $bar['count'] === $maxChart,
            ];
        })->all();

        // Favorite photo modes from real kiosk_sessions joined with frames
        $palette = ['#f16ba9', '#8b61e8', '#5fa8eb', '#f59e0b', '#94a3b8'];
        $modeRows = DB::table('kiosk_sessions')
            ->join('frames', 'kiosk_sessions.frame_id', '=', 'frames.id')
            ->select('frames.photo_count', DB::raw('COUNT(*) as total'))
            ->groupBy('frames.photo_count')
            ->orderByDesc('total')
            ->get();

        $modeTotal = (int) $modeRows->sum('total');
        $modeStats = [];
        $gradientStops = [];
        $cursor = 0.0;

        foreach ($modeRows->values() as $idx => $row) {
            $photoCount = (int) ($row->photo_count ?: 1);
            $label = match ($photoCount) {
                1 => '1 Foto (4R)',
                4 => '4-Strip',
                6 => '6-Strip',
                8 => '8-Strip',
                default => "{$photoCount}-Foto",
            };
            $count = (int) $row->total;
            $percent = $modeTotal > 0 ? round(($count / $modeTotal) * 100, 1) : 0;
            $color = $palette[$idx % count($palette)];
            $endCursor = $idx === $modeRows->count() - 1 ? 100.0 : min(100.0, $cursor + $percent);
            $gradientStops[] = "{$color} {$cursor}% {$endCursor}%";
            $cursor = $endCursor;

            $modeStats[] = [
                'label' => $label,
                'count' => $count,
                'percent' => (int) round($percent),
                'color' => $color,
            ];
        }

        $donutGradient = $modeTotal > 0 && count($gradientStops) > 0
            ? 'conic-gradient('.implode(', ', $gradientStops).')'
            : 'conic-gradient(#f0e5ec 0% 100%)';

        // Recent real activities: bookings + kiosk sessions + users
        $bookingItems = DB::table('bookings')
            ->leftJoin('users', 'bookings.user_id', '=', 'users.id')
            ->leftJoin('photography_packages', 'bookings.package_id', '=', 'photography_packages.id')
            ->whereNull('bookings.deleted_at')
            ->orderByDesc('bookings.created_at')
            ->limit(5)
            ->select([
                'bookings.booking_code',
                'bookings.guest_name',
                'bookings.guest_email',
                'bookings.created_at',
                'users.name as user_name',
                'photography_packages.name as package_name',
            ])
            ->get()
            ->map(function ($b): array {
                $ts = $b->created_at ? Carbon::parse($b->created_at) : now();
                $who = $b->user_name ?: $b->guest_name ?: $b->guest_email ?: 'Pelanggan mobile';
                $pkg = $b->package_name ?: 'Paket sesi foto';

                return [
                    'icon' => '📅',
                    'title' => $who,
                    'detail' => "Booking {$b->booking_code} · {$pkg}",
                    'time_label' => $ts->diffForHumans(),
                    'timestamp' => $ts->timestamp,
                ];
            });

        $sessionItems = Session::with('frame')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get()
            ->map(function (Session $s): array {
                $ts = $s->created_at ?? now();
                $frameName = $s->frame?->nama ?? 'Frame';

                return [
                    'icon' => '📸',
                    'title' => 'Sesi Photobooth',
                    'detail' => "Menggunakan frame {$frameName}",
                    'time_label' => $ts->diffForHumans(),
                    'timestamp' => $ts->timestamp,
                ];
            });

        $userItems = User::orderByDesc('created_at')
            ->limit(5)
            ->get()
            ->map(function (User $u): array {
                $ts = $u->created_at ?? now();

                return [
                    'icon' => '👤',
                    'title' => $u->name ?: $u->username ?: 'Pengguna',
                    'detail' => 'Terdaftar sebagai '.($u->role === 'admin' ? 'admin' : 'pengguna'),
                    'time_label' => $ts->diffForHumans(),
                    'timestamp' => $ts->timestamp,
                ];
            });

        $recentActivities = collect()
            ->concat($bookingItems)
            ->concat($sessionItems)
            ->concat($userItems)
            ->sortByDesc('timestamp')
            ->take(5)
            ->values()
            ->all();

        return view('dashboard', compact(
            'totalPhotosToday',
            'totalPhotos',
            'totalUsers',
            'totalFrames',
            'activeFrames',
            'totalStickers',
            'totalBookings',
            'recentFrames',
            'period',
            'chartBars',
            'modeStats',
            'modeTotal',
            'donutGradient',
            'recentActivities'
        ));
    }
}
