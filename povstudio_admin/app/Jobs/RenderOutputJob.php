<?php

namespace App\Jobs;

use App\Models\Output;
use App\Models\Session;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\Format;
use Intervention\Image\ImageManager;

class RenderOutputJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Session $session)
    {
    }

    public function handle(): void
    {
        $session = $this->session->fresh(['frame.slots', 'selectedPhotos', 'stickerPlacements.sticker']);
        $frame = $session->frame;

        if (! $frame) {
            throw new \RuntimeException("Frame tidak ditemukan untuk sesi {$session->id}");
        }

        $frameAsset = $frame->overlay_path ?: $frame->gambar ?: $frame->thumbnail_path;
        if (! $frameAsset) {
            throw new \RuntimeException("Frame tidak memiliki gambar untuk sesi {$session->id}");
        }

        $overlayPath = Storage::disk('public')->path($frameAsset);
        if (! file_exists($overlayPath)) {
            throw new \RuntimeException("Gambar frame tidak ditemukan untuk sesi {$session->id}");
        }

        $slots = $frame->slots->sortBy('slot_index')->values();
        if ($slots->isEmpty()) {
            throw new \RuntimeException("Frame {$frame->id} belum memiliki slot foto.");
        }

        $manager = new ImageManager(GdDriver::class);
        $baseOverlay = $manager->decodePath($overlayPath);
        if ($baseOverlay->width() !== $frame->output_width_px || $baseOverlay->height() !== $frame->output_height_px) {
            $baseOverlay->resize($frame->output_width_px, $frame->output_height_px);
        }

        $photos = $session->selectedPhotos->values();
        $slotCount = max(1, $slots->count());
        $batches = $photos->chunk($slotCount);

        $session->outputs()->delete();
        $totalRendered = 0;

        foreach ($batches as $batchIndex => $batch) {
            $canvas = $manager->createImage($frame->output_width_px, $frame->output_height_px);
            $canvas->fill('#ffffff');
            $canvas->insert(clone $baseOverlay, x: 0, y: 0, alignment: 'top-left');

            $batchRendered = 0;
            foreach ($batch->values() as $idx => $photo) {
                $slot = $slots->get($idx) ?? $slots->first();
                $photoPath = Storage::disk('public')->path($photo->file_path);
                if (! file_exists($photoPath)) {
                    Log::warning("RenderOutputJob: photo file not found {$photoPath}");
                    continue;
                }

                try {
                    $img = $manager->decodePath($photoPath);
                    $img = $this->applyFilterToImage($img, $session->filter_applied ?? 'original');
                    $img->cover($slot->width, $slot->height);

                    if ((float) $slot->rotation !== 0.0) {
                        $img->rotate(-(float) $slot->rotation, background: '#ffffff');
                    }

                    $canvas->insert($img, x: (int) $slot->x, y: (int) $slot->y, alignment: 'top-left');
                    $batchRendered++;
                } catch (\Throwable $e) {
                    Log::error("RenderOutputJob: gagal proses foto {$photo->id}: {$e->getMessage()}");
                    continue;
                }
            }

            if ($batchRendered === 0) {
                continue;
            }

            foreach ($session->stickerPlacements as $placement) {
                $sticker = $placement->sticker;
                if (! $sticker) {
                    continue;
                }
                $stickerPath = Storage::disk('public')->path($sticker->gambar);
                if (! file_exists($stickerPath)) {
                    continue;
                }
                try {
                    $stickerImage = $manager->decodePath($stickerPath);
                    $size = max(24, (int) round($placement->size * $frame->output_width_px));
                    $stickerImage->scale(width: $size, height: $size);
                    if ((float) $placement->rotation !== 0.0) {
                        $stickerImage->rotate(-(float) $placement->rotation, background: 'transparent');
                    }
                    $x = max(0, min((int) round($placement->x * $frame->output_width_px), $frame->output_width_px - $stickerImage->width()));
                    $y = max(0, min((int) round($placement->y * $frame->output_height_px), $frame->output_height_px - $stickerImage->height()));
                    $canvas->insert($stickerImage, x: $x, y: $y, alignment: 'top-left');
                } catch (\Throwable $e) {
                    Log::error("RenderOutputJob: gagal proses stiker {$sticker->id}: {$e->getMessage()}");
                }
            }

            $suffix = $batchIndex === 0 ? '' : '_'.($batchIndex + 1);
            $printPath = "sessions/{$session->session_code}/output_print{$suffix}.jpg";
            Storage::disk('public')->put($printPath, (string) $canvas->encode(Format::JPEG->encoder(quality: 95)));
            Output::create([
                'session_id' => $session->id,
                'type' => 'print_image',
                'file_path' => $printPath,
                'dpi' => $frame->dpi,
            ]);

            $digital = clone $canvas;
            $digital->scaleDown(width: (int) ($frame->output_width_px / 2));
            $digitalPath = "sessions/{$session->session_code}/output_digital{$suffix}.jpg";
            Storage::disk('public')->put($digitalPath, (string) $digital->encode(Format::JPEG->encoder(quality: 85)));
            Output::create([
                'session_id' => $session->id,
                'type' => 'digital_image',
                'file_path' => $digitalPath,
                'dpi' => $frame->dpi,
            ]);

            $totalRendered += $batchRendered;
        }

        if ($totalRendered === 0) {
            throw new \RuntimeException('Tidak ada foto yang bisa dirender. Periksa slot frame dan file foto.');
        }

        $session->update(['status' => 'reviewing']);
    }

    private function applyFilterToImage(\Intervention\Image\Interfaces\ImageInterface $image, string $filter): \Intervention\Image\Interfaces\ImageInterface
    {
        return match ($filter) {
            'natural' => $image->brightness(4)->contrast(5),
            'cold' => $image->colorize(red: -10, green: 0, blue: 18)->contrast(3),
            'warm' => $image->colorize(red: 18, green: 8, blue: -10)->brightness(3),
            'bw', 'blackWhite', 'blackwhite', 'black_white' => $image->grayscale(),
            'vintage' => $image->colorize(red: 15, green: 8, blue: -5)->contrast(-5)->brightness(-3),
            default => $image,
        };
    }

    public function failed(\Throwable $exception): void
    {
        Log::error("RenderOutputJob failed for session {$this->session->id}: {$exception->getMessage()}");
        try {
            $this->session->update(['status' => 'abandoned']);
        } catch (\Throwable $e) {
        }
    }
}
