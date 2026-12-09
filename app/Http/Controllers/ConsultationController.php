<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ConsultationController extends Controller
{
    public const TIME_SLOTS = [
        '09:00',
        '10:30',
        '13:00',
        '14:30',
        '16:00',
        '17:30',
    ];

    public function slots(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date_format:Y-m-d'],
        ]);

        $date = Carbon::createFromFormat('Y-m-d', $validated['date'], 'Africa/Addis_Ababa')->startOfDay();
        $today = Carbon::now('Africa/Addis_Ababa')->startOfDay();

        if ($date->lt($today)) {
            return response()->json([
                'date' => $validated['date'],
                'slots' => self::TIME_SLOTS,
                'booked' => self::TIME_SLOTS,
            ]);
        }

        $booked = Consultation::query()
            ->whereDate('booking_date', $validated['date'])
            ->where('status', '!=', 'cancelled')
            ->pluck('time_slot')
            ->values()
            ->all();

        return response()->json([
            'date' => $validated['date'],
            'slots' => self::TIME_SLOTS,
            'booked' => $booked,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $today = Carbon::now('Africa/Addis_Ababa')->toDateString();
        $maxDate = Carbon::now('Africa/Addis_Ababa')->addDays(60)->toDateString();

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'booking_date' => ['required', 'date_format:Y-m-d', "after_or_equal:{$today}", "before_or_equal:{$maxDate}"],
            'time_slot' => ['required', 'string', Rule::in(self::TIME_SLOTS)],
            'timezone' => ['nullable', 'string', 'max:64'],
            'topic' => ['nullable', 'string', 'max:140'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $exists = Consultation::query()
            ->whereDate('booking_date', $validated['booking_date'])
            ->where('time_slot', $validated['time_slot'])
            ->where('status', '!=', 'cancelled')
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'That time slot was just booked. Please pick another time.',
            ], 422);
        }

        $consultation = Consultation::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'booking_date' => $validated['booking_date'],
            'time_slot' => $validated['time_slot'],
            'timezone' => ($validated['timezone'] ?? null) ?: 'Africa/Addis_Ababa',
            'topic' => ($validated['topic'] ?? null) ?: 'Free 30-min Consulting Call',
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Your free consulting session is booked!',
            'consultation' => [
                'id' => $consultation->id,
                'name' => $consultation->name,
                'email' => $consultation->email,
                'booking_date' => $consultation->booking_date->format('Y-m-d'),
                'time_slot' => $consultation->time_slot,
                'topic' => $consultation->topic,
            ],
        ], 201);
    }
}
