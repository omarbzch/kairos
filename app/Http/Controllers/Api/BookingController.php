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
                'cantidad' => $resource->cantidad,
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
                'quantity' => $booking->quantity,
                'start' => $booking->start->format('Y-m-d H:i:s'),
                'end' => $booking->end->format('Y-m-d H:i:s'),
                'userId' => $booking->user_id,
                'userName' => $booking->user->name . ' ' . $booking->user->surname,
                'userDepartment' => $booking->user->department,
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
            'quantity' => 'required|integer|min:1',
            'start' => 'required|date|after_or_equal:today',
            'end' => 'required|date|after:start',
        ], $this->messages());

        $startDate = \Carbon\Carbon::parse($validated['start']);
        $endDate = \Carbon\Carbon::parse($validated['end']);

        // 1. Validar que la fecha no sea anterior a hoy
        if ($startDate->isPast() && !$startDate->isToday()) {
            return response()->json([
                'message' => __('messages.validation.errorPastDate')
            ], 422);
        }

        // 2. Validar que si es hoy, la hora no haya pasado
        if ($startDate->isToday() && $startDate->isPast()) {
            return response()->json([
                'message' => __('messages.validation.errorPastTime')
            ], 422);
        }

        // 3. Validar rango de horas (08:00 - 21:00)
        $startHour = (int) $startDate->format('H');
        $endHour = (int) $endDate->format('H');
        $endMinute = (int) $endDate->format('i');

        if ($startHour < 8 || $endHour > 21 || ($endHour == 21 && $endMinute > 0)) {
            return response()->json([
                'message' => __('messages.validation.errorTimeRange')
            ], 422);
        }

        // 4. Validar que sea el mismo día
        if (!$startDate->copy()->startOfDay()->equalTo($endDate->copy()->startOfDay())) {
            return response()->json([
                'message' => __('messages.validation.errorSameDay')
            ], 422);
        }

        $resource = Resource::findOrFail($validated['resource_id']);
        $requestedQuantity = (int) $validated['quantity'];

        // Determinar capacidad real
        $capacity = ($resource->tipoRecurso === 'Aula') ? 1 : $resource->cantidad;

        if ($requestedQuantity > $capacity) {
            return response()->json([
                'message' => __('messages.validation.errorCapacity', ['capacity' => $capacity])
            ], 422);
        }

        // Comprobar solapamientos sumando las cantidades ya reservadas
        $reservedInInterval = Booking::where('resource_id', $resource->id)
            ->where(function ($query) use ($startDate, $endDate) {
                $query->where('start', '<', $endDate)
                      ->where('end', '>', $startDate);
            })
            ->sum('quantity');

        if (($reservedInInterval + $requestedQuantity) > $capacity) {
            $msg = ($resource->tipoRecurso === 'Aula') 
                ? __('messages.validation.errorOverlapRoom') 
                : __('messages.validation.errorOverlapResource', ['name' => $resource->nombreRecurso, 'available' => ($capacity - $reservedInInterval)]);
            
            return response()->json([
                'message' => $msg
            ], 422);
        }

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'resource_id' => $validated['resource_id'],
            'title' => $validated['title'],
            'quantity' => $requestedQuantity,
            'start' => $validated['start'],
            'end' => $validated['end'],
            'status' => 'confirmed',
        ]);

        return response()->json([
            'message' => __('messages.bookingSuccess'),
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

    private function messages()
    {
        return __('messages.validation');
    }
}
