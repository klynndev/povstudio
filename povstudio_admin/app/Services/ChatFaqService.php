<?php

namespace App\Services;

use App\Models\Frame;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ChatFaqService
{
    public const GREETING = 'Halo! Saya asisten POV Studio. Tanya saja soal paket & harga, jadwal booking, frame, cetak struk, QR, atau hal lainnya.';

    public const FALLBACK = 'Maaf, saya belum punya jawaban untuk itu. Coba tanyakan soal paket foto, harga, jadwal booking, frame, cetak struk, atau QR. Kalau masih bingung, hubungi admin POV Studio.';

    public const QUICK_PROMPTS = [
        'Berapa harga paket foto?',
        'Bagaimana cara booking & foto?',
        'Frame apa saja yang tersedia?',
        'Bagaimana cara cetak struk & QR?',
        'Mengapa kamera tidak dapat digunakan?',
    ];

    private const FAQS = [
        'start' => [
            'keywords' => ['mulai', 'session', 'sesi', 'photobooth', 'mulai sesi', 'langkah'],
            'answer' => 'Pilih paket dan jadwal, tekan "Pilih Frame", ambil foto langsung dari kamera, lalu tekan "Selesai & Buat QR" untuk mendapatkan QR unduh foto dan cetak struk termal 58mm.',
        ],
        'booking' => [
            'keywords' => ['booking', 'pesan', 'jadwal', 'slot', 'jam buka', 'buka jam', 'kapan', 'reservasi', 'orang'],
            'answer' => 'Studio buka setiap hari pukul 09:00–17:00 WIB dengan slot tiap 15 menit (maksimal 30 orang per sesi). Buka menu Paket → pilih paket → tentukan tanggal, jam, jumlah orang → klik "Pilih Frame" untuk langsung lanjut sesi foto.',
        ],
        'payment' => [
            'keywords' => ['bayar', 'pembayaran', 'cash', 'tunai', 'transfer', 'qris', 'dp', 'metode'],
            'answer' => 'Pembayaran dilakukan secara Cash (tunai) langsung di studio POVSTUDIO saat sesi berlangsung. Struk termal 58mm berisi kode booking, rincian paket, dan QR unduh foto.',
        ],
        'frame_sticker' => [
            'keywords' => ['frame', 'template', 'stiker', 'sticker', 'ganti frame', 'pilih frame'],
            'answer' => 'Setelah pilih paket & jadwal, klik "Pilih Frame" untuk melihat daftar frame aktif dari admin. Ketuk frame yang diinginkan untuk langsung masuk ke kamera.',
        ],
        'retake' => [
            'keywords' => ['retake', 'ulang', 'ulangi', 'ganti foto', 'salah foto', 'foto buruk'],
            'answer' => 'Setelah mengambil foto, klik tombol "Foto ulang" sebelum menekan "Selesai & Buat QR". Foto lama di slot tersebut otomatis diganti dengan foto baru.',
        ],
        'print' => [
            'keywords' => ['cetak', 'print', 'struk', 'termal', 'thermal', 'kertas', 'printer', 'cetak foto', 'cetak struk'],
            'answer' => 'Di halaman hasil, tekan "Cetak Struk Termal (58mm)" tepat di bawah QR Code. Foto bisa dicetak di kertas A4, lalu struk 58 mm berisi kode booking, rincian paket, dan QR unduh foto.',
        ],
        'download' => [
            'keywords' => ['qr', 'qr code', 'download', 'unduh', 'link', 'hp lain', 'gagal dibuka'],
            'answer' => 'Pindai QR Code yang tampil di layar atau di struk termal menggunakan kamera HP (pastikan satu Wi-Fi dengan server studio), atau tekan tombol "Buka hasil foto" langsung dari aplikasi.',
        ],
        'server' => [
            'keywords' => ['ip', 'server', 'alamat', 'koneksi', 'konek', 'wifi', 'host', 'hostname', 'tanpa ip', 'otomatis'],
            'answer' => 'Pastikan HP dan komputer server berada di Wi-Fi yang sama, jalankan server admin di port 8000, dan set API_BASE_URL serta PUBLIC_BASE_URL ke alamat IP komputer server.',
        ],
        'offline_sticker' => [
            'keywords' => ['stiker tidak tercetak', 'tidak tercetak', 'stiker offline', 'tidak muncul', 'preview saja'],
            'answer' => 'Hubungkan aplikasi ke server dan pilih stiker yang aktif di admin agar ikut tercetak pada hasil foto.',
        ],
        'save' => [
            'keywords' => ['simpan', 'menyimpan', 'hasil', 'download', 'unduh', 'bagikan', 'share', 'galeri'],
            'answer' => 'Setelah render selesai, pindai QR Code atau klik "Buka hasil foto" untuk mengunduh versi digital dan versi cetak ke HP Anda.',
        ],
        'camera' => [
            'keywords' => ['kamera', 'camera', 'tidak bisa', 'gagal', 'hitam', 'blank', 'izin', 'permission', 'digunakan'],
            'answer' => 'Jika kamera tidak bisa dibuka, izinkan akses Kamera di pengaturan perangkat atau browser Anda, tutup aplikasi lain yang sedang memakai kamera, lalu muat ulang halaman dan coba lagi.',
        ],
        'finish' => [
            'keywords' => ['selesai', 'reset', 'awal', 'kembali', 'sesi baru'],
            'answer' => 'Tekan "Selesai" di halaman hasil QR untuk kembali ke beranda dan memulai sesi foto baru.',
        ],
        'render_error' => [
            'keywords' => ['render', 'gagal', 'error', 'gambar', 'tidak muncul', 'broken'],
            'answer' => 'Periksa koneksi ke server lalu coba tekan "Selesai & Buat QR" lagi. Jika masih gagal, minta operator mengecek server admin.',
        ],
        'greeting' => [
            'keywords' => ['halo', 'hai', 'hi', 'hello', 'selamat pagi', 'selamat siang', 'selamat sore', 'selamat malam', 'permisi', 'assalamualaikum'],
            'answer' => 'Halo! Selamat datang di POVSTUDIO. Ada yang bisa saya bantu? Anda bisa tanya soal paket & harga, jadwal buka, frame tersedia, kamera, QR, atau cetak struk.',
        ],
        'thanks' => [
            'keywords' => ['terima kasih', 'makasih', 'thanks', 'thank you', 'oke makasih'],
            'answer' => 'Sama-sama! Kalau masih ada yang ingin ditanyakan soal POVSTUDIO, tulis saja di sini ya.',
        ],
    ];

    public function answer(string $message): array
    {
        $aiReply = $this->askGemini($message);
        if ($aiReply !== null) {
            return [
                'answer' => $aiReply,
                'needs_admin' => false,
                'intent' => 'ai',
            ];
        }

        $normalized = $this->normalize($message);

        if ($this->matchesAny($normalized, ['harga', 'paket', 'biaya', 'tarif', 'berapa', 'promo', 'murah', 'cocok', 'rekomendasi', 'konsep'])) {
            return [
                'answer' => $this->packagesAnswer(),
                'needs_admin' => false,
                'intent' => 'packages',
            ];
        }

        if ($this->matchesAny($normalized, ['frame apa', 'daftar frame', 'frame tersedia', 'pilihan frame', 'list frame'])) {
            return [
                'answer' => $this->framesAnswer(),
                'needs_admin' => false,
                'intent' => 'frames_list',
            ];
        }

        $bestIntent = null;
        $bestScore = 0;

        foreach (self::FAQS as $intent => $faq) {
            $score = 0;

            foreach ($faq['keywords'] as $keyword) {
                $normalizedKeyword = $this->normalize($keyword);

                if ($normalizedKeyword !== '' && str_contains($normalized, $normalizedKeyword)) {
                    $score += Str::length($normalizedKeyword);
                }
            }

            if ($score > $bestScore) {
                $bestScore = $score;
                $bestIntent = $intent;
            }
        }

        if ($bestIntent === null) {
            return [
                'answer' => self::FALLBACK,
                'needs_admin' => true,
                'intent' => 'fallback',
            ];
        }

        return [
            'answer' => self::FAQS[$bestIntent]['answer'],
            'needs_admin' => false,
            'intent' => $bestIntent,
        ];
    }

    private function askGemini(string $message): ?string
    {
        $apiKey = (string) config('services.gemini.api_key');
        if ($apiKey === '') {
            return null;
        }

        $model = (string) config('services.gemini.model', 'gemini-2.5-flash');
        $context = "Kamu adalah asisten ramah POVSTUDIO (studio foto & photobooth). Jawab pertanyaan pelanggan secara ringkas, sopan, dan jelas dalam bahasa Indonesia. Kamu boleh menjawab pertanyaan umum apa saja, dan jika ditanya soal POVSTUDIO gunakan data terbaru berikut:\n"
            ."- Jam buka: setiap hari 09:00-17:00 WIB (slot tiap 15 menit, maks 30 orang/sesi).\n"
            ."- Pembayaran: Cash di studio.\n"
            ."- Alur sesi: Pilih Paket -> pilih tanggal, jam, jumlah orang -> Pilih Frame -> Ambil Foto -> QR Code unduh foto & Cetak Struk Termal 58mm.\n"
            .'- '.$this->packagesAnswer()."\n"
            .'- '.$this->framesAnswer();

        try {
            $response = Http::timeout(12)->post(
                "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}",
                [
                    'system_instruction' => ['parts' => [['text' => $context]]],
                    'contents' => [['role' => 'user', 'parts' => [['text' => $message]]]],
                ]
            );

            if (! $response->successful()) {
                return null;
            }

            $text = trim((string) data_get($response->json(), 'candidates.0.content.parts.0.text', ''));

            return $text !== '' ? $text : null;
        } catch (\Throwable) {
            return null;
        }
    }

    private function packagesAnswer(): string
    {
        if (! Schema::hasTable('photography_packages')) {
            return 'Daftar paket tersedia di menu Paket pada aplikasi POVSTUDIO.';
        }

        $packages = DB::table('photography_packages')
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->orderBy('price')
            ->get(['name', 'price', 'duration_minutes', 'photo_count']);

        if ($packages->isEmpty()) {
            return 'Saat ini belum ada paket foto aktif. Silakan cek lagi nanti atau hubungi admin POVSTUDIO.';
        }

        $lines = $packages->map(fn ($p) => sprintf(
            '• %s — Rp%s (%d menit, %d foto)',
            $p->name,
            number_format((int) $p->price, 0, ',', '.'),
            (int) $p->duration_minutes,
            (int) $p->photo_count
        ))->implode("\n");

        return "Paket foto aktif di POVSTUDIO saat ini:\n{$lines}\n\nPembayaran Cash di studio. Buka menu Paket untuk langsung pilih jadwal dan frame.";
    }

    private function framesAnswer(): string
    {
        if (! Schema::hasTable('frames')) {
            return 'Pilihan frame dapat dilihat setelah menekan tombol Pilih Frame.';
        }

        $frames = Frame::whereIn('status', [1, '1', 'aktif', 'Aktif'])
            ->get(['nama', 'photo_count', 'print_size']);

        if ($frames->isEmpty()) {
            return 'Saat ini belum ada frame aktif di admin.';
        }

        $lines = $frames->map(fn (Frame $f) => sprintf(
            '• %s (%d foto, ukuran %s)',
            $f->nama,
            (int) ($f->photo_count ?: 1),
            $f->print_size ?: '4r'
        ))->implode("\n");

        return "Frame yang sedang tersedia:\n{$lines}";
    }

    private function matchesAny(string $normalized, array $keywords): bool
    {
        foreach ($keywords as $keyword) {
            $k = $this->normalize($keyword);
            if ($k !== '' && str_contains($normalized, $k)) {
                return true;
            }
        }

        return false;
    }

    private function normalize(string $value): string
    {
        $value = Str::lower(trim($value));
        $value = preg_replace('/[^\p{L}\p{N}]+/u', ' ', $value) ?? '';
        $value = preg_replace('/\s+/', ' ', $value) ?? '';

        return trim($value);
    }
}
