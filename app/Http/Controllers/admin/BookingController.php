<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use App\Models\Resource;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function listBookings()
    {
        $bookings = Booking::with(['user', 'resource'])->orderBy('start', 'desc')->get();
        return view('admin.listBookings', compact('bookings'));
    }

    public function altaBooking()
    {
        $users = User::all();
        $resources = Resource::all();
        return view('admin.altaBooking', compact('users', 'resources'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'user_id' => 'required|exists:users,id',
            'resource_id' => 'required|exists:resources,id',
            'title' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
        ], $this->messages());

        $start = $datos['date'] . ' ' . $datos['start_time'];
        $end = $datos['date'] . ' ' . $datos['end_time'];

        $startDate = Carbon::parse($start);
        $endDate = Carbon::parse($end);

        // Validar rango de horas (08:00 - 21:00)
        $startHour = (int) $startDate->format('H');
        $endHour = (int) $endDate->format('H');
        $endMinute = (int) $endDate->format('i');

        if ($startHour < 8 || $endHour > 21 || ($endHour == 21 && $endMinute > 0)) {
            return back()->withErrors(['start_time' => 'El horario de reserva permitido es de 08:00 a 21:00.'])->withInput();
        }

        $resource = Resource::findOrFail($datos['resource_id']);
        $requestedQuantity = (int) $datos['quantity'];

        // 2. Determinar capacidad real
        $capacity = ($resource->tipoRecurso === 'Aula') ? 1 : $resource->cantidad;

        if ($requestedQuantity > $capacity) {
            return back()->withErrors(['quantity' => 'La cantidad solicitada supera la capacidad total del recurso (' . $capacity . ').'])->withInput();
        }

        // 3. Comprobar solapamientos sumando las cantidades ya reservadas
        $reservedInInterval = Booking::where('resource_id', $resource->id)
            ->where(function ($query) use ($startDate, $endDate) {
                $query->where('start', '<', $endDate)
                      ->where('end', '>', $startDate);
            })
            ->sum('quantity');

        if (($reservedInInterval + $requestedQuantity) > $capacity) {
            $msg = ($resource->tipoRecurso === 'Aula') 
                ? 'Este aula ya está reservada para el horario seleccionado.' 
                : 'No hay suficientes unidades de ' . $resource->nombreRecurso . ' disponibles para el horario seleccionado (Disponibles: ' . ($capacity - $reservedInInterval) . ').';
            
            return back()->withErrors(['start_time' => $msg])->withInput();
        }

        Booking::create([
            'user_id' => $datos['user_id'],
            'resource_id' => $datos['resource_id'],
            'title' => $datos['title'],
            'quantity' => $datos['quantity'],
            'start' => $startDate,
            'end' => $endDate,
        ]);

        return redirect()->route('admin.listBookings')->with('success', 'Reserva creada correctamente.');
    }

    public function edit($id)
    {
        $booking = Booking::findOrFail($id);
        $users = User::all();
        $resources = Resource::all();
        return view('admin.editBooking', compact('booking', 'users', 'resources'));
    }

    public function update(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        $datos = $request->validate([
            'user_id' => 'required|exists:users,id',
            'resource_id' => 'required|exists:resources,id',
            'title' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'description' => 'nullable|string',
        ], $this->messages());

        $start = $datos['date'] . ' ' . $datos['start_time'];
        $end = $datos['date'] . ' ' . $datos['end_time'];

        $startDate = Carbon::parse($start);
        $endDate = Carbon::parse($end);

        // Validar rango de horas (08:00 - 21:00)
        $startHour = (int) $startDate->format('H');
        $endHour = (int) $endDate->format('H');
        $endMinute = (int) $endDate->format('i');

        if ($startHour < 8 || $endHour > 21 || ($endHour == 21 && $endMinute > 0)) {
            return back()->withErrors(['start_time' => 'El horario de reserva permitido es de 08:00 a 21:00.'])->withInput();
        }

        $resource = Resource::findOrFail($datos['resource_id']);
        $requestedQuantity = (int) $datos['quantity'];

        // 2. Determinar capacidad real
        $capacity = ($resource->tipoRecurso === 'Aula') ? 1 : $resource->cantidad;

        if ($requestedQuantity > $capacity) {
            return back()->withErrors(['quantity' => 'La cantidad solicitada supera la capacidad total del recurso (' . $capacity . ').'])->withInput();
        }

        // 3. Comprobar solapamientos (excluyendo la reserva actual)
        $reservedInInterval = Booking::where('resource_id', $resource->id)
            ->where('id', '!=', $booking->id)
            ->where(function ($query) use ($startDate, $endDate) {
                $query->where('start', '<', $endDate)
                      ->where('end', '>', $startDate);
            })
            ->sum('quantity');

        if (($reservedInInterval + $requestedQuantity) > $capacity) {
            $msg = ($resource->tipoRecurso === 'Aula') 
                ? 'Este aula ya está reservada para el horario seleccionado.' 
                : 'No hay suficientes unidades de ' . $resource->nombreRecurso . ' disponibles para el horario seleccionado (Disponibles: ' . ($capacity - $reservedInInterval) . ').';
            
            return back()->withErrors(['start_time' => $msg])->withInput();
        }

        $booking->update([
            'user_id' => $datos['user_id'],
            'resource_id' => $datos['resource_id'],
            'title' => $datos['title'],
            'quantity' => $datos['quantity'],
            'start' => $startDate,
            'end' => $endDate,
        ]);

        return redirect()->route('admin.listBookings')->with('success', 'Reserva actualizada correctamente.');
    }

    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();

        return redirect()->route('admin.listBookings')->with('success', 'Reserva eliminada con éxito.');
    }

    private function messages()
    {
        return [
            'user_id.required' => 'El usuario es obligatorio.',
            'user_id.exists' => 'El usuario seleccionado no existe.',
            'resource_id.required' => 'El recurso es obligatorio.',
            'resource_id.exists' => 'El recurso seleccionado no existe.',
            'title.required' => 'El título es obligatorio.',
            'quantity.required' => 'La cantidad es obligatoria.',
            'quantity.integer' => 'La cantidad debe ser un número entero.',
            'quantity.min' => 'La cantidad mínima es 1.',
            'date.required' => 'La fecha es obligatoria.',
            'date.date' => 'La fecha no es válida.',
            'date.after_or_equal' => 'La fecha no puede ser anterior a hoy.',
            'start_time.required' => 'La hora de inicio es obligatoria.',
            'end_time.required' => 'La hora de fin es obligatoria.',
            'end_time.after' => 'La hora de fin debe ser posterior a la de inicio.',
        ];
    }
}
