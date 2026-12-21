<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Session extends Model
{
    use HasFactory;

    protected $table = 'kiosk_sessions';

    protected $fillable = [
        'session_code', 'frame_id', 'filter_applied',
        'retake_quota', 'retake_used', 'status', 'started_at', 'completed_at',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::creating(function (Session $session) {
            $session->session_code = $session->session_code ?? (string) Str::uuid();
            $session->started_at = $session->started_at ?? now();
        });
    }

    public function frame()
    {
        return $this->belongsTo(Frame::class);
    }

    public function photos()
    {
        return $this->hasMany(Photo::class);
    }

    public function selectedPhotos()
    {
        return $this->hasMany(Photo::class)->where('is_selected', true)->orderBy('slot_index');
    }

    public function outputs()
    {
        return $this->hasMany(Output::class);
    }

    public function stickerPlacements()
    {
        return $this->hasMany(SessionSticker::class);
    }

    public function printLogs()
    {
        return $this->hasMany(PrintLog::class);
    }

    public function shareLogs()
    {
        return $this->hasMany(ShareLog::class);
    }

    public function getRouteKeyName(): string
    {
        return 'session_code';
    }

    public function downloadUrl(): string
    {
        $base = rtrim((string) (config('app.public_url') ?: request()->getSchemeAndHttpHost()), '/');

        return $base.'/download/'.$this->session_code;
    }

    public function retakeRemaining(): int
    {
        return max(0, $this->retake_quota - $this->retake_used);
    }
}