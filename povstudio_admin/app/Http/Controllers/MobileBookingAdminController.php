<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MobileBookingAdminController extends Controller
{
    public function index()
    {
        $bookings = DB::table('bookings')
            ->leftJoin('users', 'bookings.user_id', '=', 'users.id')
            ->leftJoin('photography_packages', 'bookings.package_id', '=', 'photography_packages.id')
            ->leftJoin('booking_schedules', 'bookings.schedule_id', '=', 'booking_schedules.id')
            ->whereNull('bookings.deleted_at')
            ->orderByDesc('bookings.id')
            ->select([
                'bookings.id', 'bookings.booking_code', 'bookings.guest_name', 'bookings.guest_email',
                'bookings.guest_phone', 'bookings.people_count', 'bookings.price_snapshot', 'bookings.status',
                'bookings.payment_status', 'bookings.created_at', 'photography_packages.name as package_name',
                'booking_schedules.date as schedule_date', 'booking_schedules.starts_at as schedule_time',
                'users.name as user_name', 'users.phone as user_phone',
            ])->get();

        return view('photo-bookings.index', compact('bookings'));
    }

    public function update(Request $request, int $booking)
    {
        $values = $request->validate(['status' => ['required', 'in:pending,confirmed,completed,cancelled']]);
        $updated = DB::table('bookings')->where('id', $booking)->whereNull('deleted_at')
            ->update(['status' => $values['status'], 'updated_at' => now()]);
        abort_unless($updated, 404);

        return back()->with('success', 'Status booking diperbarui.');
    }
}
