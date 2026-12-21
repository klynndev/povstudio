<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class MobileCustomerController extends Controller
{
    public function packages()
    {
        $packages = DB::table('photography_packages')
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->orderBy('price')
            ->get()
            ->map(function ($package): object {
                $package->features = json_decode($package->features ?: '[]', true) ?: [];
                $rule = $this->packagePricingRule($package);
                $package->max_included_people = $rule['max_included_people'];
                $package->extra_person_fee = $rule['extra_person_fee'];

                return $package;
            });

        return response()->json(['data' => $packages]);
    }

    public function studio()
    {
        $settings = Schema::hasTable('studio_settings')
            ? DB::table('studio_settings')->pluck('value', 'key')->all()
            : [];

        return response()->json(['data' => $settings ?: [
            'studio_name' => 'POVSTUDIO',
            'tagline' => 'Capture Your Moment, Keep It Forever.',
            'whatsapp_number' => '',
        ]]);
    }

    public function register(Request $request)
    {
        $values = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:32'],
        ]);

        $username = Str::slug(Str::before($values['email'], '@'), '.').'-'.Str::lower(Str::random(5));
        $user = User::create([
            'name' => $values['name'],
            'username' => $username,
            'email' => $values['email'],
            'password' => $values['password'],
            'phone' => $values['phone'] ?? null,
            'role' => 'user',
            'status' => 'aktif',
        ]);

        return $this->issueToken($user, 201);
    }

    public function login(Request $request)
    {
        $values = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);
        $user = User::where('email', $values['email'])->where('status', 'aktif')->first();

        if (! $user || ! Hash::check($values['password'], $user->password)) {
            throw ValidationException::withMessages(['email' => 'Email atau kata sandi salah.']);
        }

        return $this->issueToken($user);
    }

    public function logout(Request $request)
    {
        DB::table('mobile_customer_tokens')->where('id', $request->attributes->get('mobile_token_id'))->delete();

        return response()->json(['message' => 'Berhasil keluar.']);
    }

    public function me(Request $request)
    {
        return response()->json(['data' => $request->user()]);
    }

    public function updateMe(Request $request)
    {
        $values = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:32'],
        ]);

        $user = $request->user();
        $user->update($values);

        return response()->json(['data' => $user->fresh()]);
    }

    public function bookings(Request $request)
    {
        $rows = DB::table('bookings')
            ->where('user_id', $request->user()->id)
            ->whereNull('deleted_at')
            ->orderByDesc('id')
            ->get()
            ->map(fn ($booking) => $this->bookingPayload($booking));

        return response()->json(['data' => $rows]);
    }

    public function schedules(Request $request)
    {
        $values = $request->validate([
            'from' => ['required', 'date', 'after_or_equal:today'],
            'to' => ['required', 'date', 'after_or_equal:from'],
        ]);

        $from = now()->parse($values['from'])->startOfDay();
        $to = now()->parse($values['to'])->startOfDay();
        abort_if($from->diffInDays($to) > 31, 422, 'Rentang jadwal maksimal 31 hari.');

        $now = now();
        $rows = [];
        for ($day = $from->copy(); $day->lte($to); $day->addDay()) {
            $dateStr = $day->toDateString();
            for ($minute = 9 * 60; $minute < 17 * 60; $minute += 15) {
                $rows[] = [
                    'date' => $dateStr,
                    'starts_at' => sprintf('%02d:%02d:00', intdiv($minute, 60), $minute % 60),
                    'ends_at' => sprintf('%02d:%02d:00', intdiv($minute + 15, 60), ($minute + 15) % 60),
                    'capacity' => 1,
                    'is_closed' => false,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }
        foreach (array_chunk($rows, 500) as $chunk) {
            DB::table('booking_schedules')->insertOrIgnore($chunk);
        }

        $today = $now->toDateString();
        $currentTime = $now->format('H:i:s');
        $available = DB::table('booking_schedules as schedules')
            ->whereBetween('schedules.date', [$values['from'], $values['to']])
            ->where('schedules.is_closed', false)
            ->where(function ($q) use ($today, $currentTime): void {
                $q->where('schedules.date', '>', $today)
                    ->orWhere('schedules.starts_at', '>', $currentTime);
            })
            ->whereRaw('(select count(*) from bookings where bookings.schedule_id = schedules.id and bookings.status != ? and bookings.deleted_at is null) < schedules.capacity', ['cancelled'])
            ->orderBy('schedules.date')->orderBy('schedules.starts_at')
            ->get();

        return response()->json(['data' => $available]);
    }

    public function createBooking(Request $request, bool $guest = false)
    {
        $rules = [
            'package_id' => ['required', 'integer', 'exists:photography_packages,id'],
            'schedule_id' => ['required', 'integer', 'exists:booking_schedules,id'],
            'people_count' => ['required', 'integer', 'min:1', 'max:30'],
            'customer_note' => ['nullable', 'string', 'max:2000'],
            'inspiration_photo' => ['nullable', 'image', 'max:10240'],
        ];
        if ($guest) {
            $rules['guest_name'] = ['nullable', 'string', 'max:120'];
            $rules['guest_phone'] = ['nullable', 'string', 'max:32'];
            $rules['guest_email'] = ['nullable', 'email', 'max:190'];
        }
        $values = $request->validate($rules);

        $booking = DB::transaction(function () use ($request, $values, $guest): object {
            $package = DB::table('photography_packages')->where('id', $values['package_id'])->where('is_active', true)->whereNull('deleted_at')->first();
            abort_unless($package, 404, 'Paket tidak ditemukan atau sudah tidak aktif.');

            $schedule = DB::table('booking_schedules')->where('id', $values['schedule_id'])->lockForUpdate()->first();
            abort_unless($schedule && ! $schedule->is_closed, 404, 'Jadwal tidak tersedia.');
            abort_if(now()->parse($schedule->date.' '.$schedule->starts_at)->isPast(), 422, 'Slot jadwal sudah lewat.');

            $reserved = DB::table('bookings')->where('schedule_id', $schedule->id)->whereNull('deleted_at')->where('status', '!=', 'cancelled')->count();
            abort_if($reserved >= $schedule->capacity, 422, 'Slot jadwal baru saja dipesan. Silakan pilih slot lain.');

            $path = $request->file('inspiration_photo')?->store('inspiration-photos', 'public');
            $rule = $this->packagePricingRule($package);
            $extraPeople = $rule['max_included_people'] !== null
                ? max(0, $values['people_count'] - $rule['max_included_people'])
                : 0;
            $totalPrice = (int) $package->price + ($extraPeople * $rule['extra_person_fee']);

            $id = DB::table('bookings')->insertGetId([
                'booking_code' => 'POV-'.Str::upper(Str::random(8)),
                'user_id' => $guest ? null : $request->user()->id,
                'guest_name' => $guest ? ($values['guest_name'] ?? null) : null,
                'guest_email' => $guest ? ($values['guest_email'] ?? null) : null,
                'guest_phone' => $guest ? ($values['guest_phone'] ?? null) : null,
                'package_id' => $package->id,
                'schedule_id' => $schedule->id,
                'people_count' => $values['people_count'],
                'price_snapshot' => $totalPrice,
                'status' => 'pending',
                'payment_status' => 'pending',
                'payment_method' => 'cash',
                'inspiration_photo_path' => $path,
                'customer_note' => $values['customer_note'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return DB::table('bookings')->where('id', $id)->first();
        });

        return response()->json(['data' => $this->bookingPayload($booking)], 201);
    }

    public function guestBooking(Request $request)
    {
        return $this->createBooking($request, true);
    }

    public function authenticatedBooking(Request $request)
    {
        return $this->createBooking($request);
    }

    private function issueToken(User $user, int $status = 200)
    {
        $plain = Str::random(64);
        DB::table('mobile_customer_tokens')->insert([
            'user_id' => $user->id,
            'token_hash' => hash('sha256', $plain),
            'expires_at' => now()->addDays(90),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['data' => ['user' => $user, 'token' => $plain]], $status);
    }

    private function packagePricingRule(object $package): array
    {
        $slug = Str::lower((string) ($package->slug ?? ''));
        $name = Str::lower((string) ($package->name ?? ''));
        if ($slug === 'portrait-signature' || str_contains($name, 'portrait signature')) {
            return ['max_included_people' => 3, 'extra_person_fee' => 5000];
        }
        if ($slug === 'family-heritage' || str_contains($name, 'family heritage')) {
            return ['max_included_people' => 6, 'extra_person_fee' => 5000];
        }

        return ['max_included_people' => null, 'extra_person_fee' => 0];
    }

    private function bookingPayload(object $booking): array
    {
        $package = DB::table('photography_packages')->where('id', $booking->package_id)->first();
        $schedule = DB::table('booking_schedules')->where('id', $booking->schedule_id)->first();

        return [
            'id' => $booking->id,
            'booking_code' => $booking->booking_code,
            'user_id' => $booking->user_id,
            'package_id' => $booking->package_id,
            'schedule_id' => $booking->schedule_id,
            'people_count' => $booking->people_count,
            'price_snapshot' => $booking->price_snapshot,
            'status' => $booking->status,
            'payment_status' => $booking->payment_status,
            'payment_method' => $booking->payment_method,
            'package' => $package,
            'schedule' => $schedule,
            'session' => null,
        ];
    }
}
