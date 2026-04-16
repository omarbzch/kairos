<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Resource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function getResources()
    {
        \Illuminate\Support\Facades\Log::info('API getResources called');
        $resources = Resource::all();
        \Illuminate\Support\Facades\Log::info('Found resources: ' . $resources->count());
        
        $mapped = $resources->map(function ($resource) {
            // Asignar un color basado en el tipo o ID para el calendario
            $colors = [
                'Aula' => '#3b82f6',
                'Portatiles' => '#10b981',
                'RealidadVirtual' => '#f59e0b',
            ];
            
            return [
                'id' => (string) $resource->id,
                'name' => $resource->nombreRecurso,
                'type' => $resource->tipoRecurso,
                'color' => $colors[$resource->tipoRecurso] ?? '#8b5cf6',
            ];
        });

        return response()->json($mapped);
    }

    public function getBookings()
    {
        $bookings = Booking::with('user', 'resource')->get()->map(function ($booking) {
            return [
                'id' => (string) $booking->id,
                'resourceId' => (string) $booking->resource_id,
                'title' => $booking->title,
                'start' => $booking->start->toIso8601String(),
                'end' => $booking->end->toIso8601String(),
                'userId' => $booking->user_id,
                'userName' => $booking->user->name . ' ' . $booking->user->surname,
                'userDepartment' => $booking->user->department,
                'description' => $booking->description,
                'backgroundColor' => $this->getResourceColor($booking->resource->tipoRecurso),
                'borderColor' => $this->getResourceColor($booking->resource->tipoRecurso),
            ];
        });

        return response()->json($bookings);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'resource_id' => 'required|exists:resources,id',
            'title' => 'required|string|max:255',
            'start' => 'required|date|after_or_equal:today',
            'end' => 'required|date|after:start',
            'description' => 'nullable|string',
        ]);

        // Validar que sea el mismo día
        $startDate = \Carbon\Carbon::parse($validated['start'])->startOfDay();
        $endDate = \Carbon\Carbon::parse($validated['end'])->startOfDay();

        if (!$startDate->equalTo($endDate)) {
            return response()->json([
                'message' => 'Las reservas deben realizarse para el mismo día.'
            ], 422);
        }

        $resource = Resource::findOrFail($validated['resource_id']);

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'resource_id' => $validated['resource_id'],
            'title' => $validated['title'],
            'start' => $validated['start'],
            'end' => $validated['end'],
            'description' => $validated['description'] ?? null,
            'status' => 'confirmed',
        ]);

        $resource->decrement('cantidad');

        return response()->json([
            'message' => 'Reserva creada con éxito',
            'booking' => $booking->load('user', 'resource')
        ], 201);
    }

    private function getResourceColor($type)
    {
        $colors = [
            'Aula' => '#3b82f6',
            'Portatiles' => '#10b981',
            'RealidadVirtual' => '#f59e0b',
        ];
        return $colors[$type] ?? '#8b5cf6';
    }
}
