<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use App\Models\Resource;
use Illuminate\Http\Request;
use Carbon\Carbon;

use Illuminate\Support\Facades\Validator;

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
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'resource_id' => 'required|exists:resources,id',
            'title' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
        ], $this->messages());

        // Si faltan campos básicos, no podemos hacer validaciones lógicas complejas aún
        if ($validator->fails()) {
            // Intentar validaciones lógicas básicas si los campos necesarios existen
            $this->addLogicalValidationErrors($request, $validator);
            return back()->withErrors($validator)->withInput();
        }

        $datos = $validator->validated();
        $this->addLogicalValidationErrors($request, $validator);

        if ($validator->errors()->any()) {
            return back()->withErrors($validator)->withInput();
        }

        $startDate = Carbon::parse($datos['date'] . ' ' . $datos['start_time']);
        $endDate = Carbon::parse($datos['date'] . ' ' . $datos['end_time']);

        $resource = Resource::findOrFail($datos['resource_id']);
        $requestedQuantity = (int) $datos['quantity'];

        // Capacidad y Solapamientos (estos sí requieren que los datos básicos sean válidos)
        $capacity = ($resource->tipoRecurso === 'Aula') ? 1 : $resource->cantidad;
        if ($requestedQuantity > $capacity) {
            $validator->errors()->add('quantity', __('messages.validation.errorCapacity', ['capacity' => $capacity]));
        }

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
            $validator->errors()->add('start_time', $msg);
        }

        if ($validator->errors()->any()) {
            return back()->withErrors($validator)->withInput();
        }

        Booking::create([
            'user_id' => $datos['user_id'],
            'resource_id' => $datos['resource_id'],
            'title' => $datos['title'],
            'quantity' => $datos['quantity'],
            'start' => $startDate,
            'end' => $endDate,
        ]);

        return redirect()->route('admin.listBookings')->with('success', __('messages.bookingSuccess'));
    }

    private function addLogicalValidationErrors($request, $validator)
    {
        if ($request->filled(['date', 'start_time'])) {
            try {
                $startDate = Carbon::parse($request->date . ' ' . $request->start_time);
                if ($startDate->isPast() && !$startDate->isToday()) {
                    $validator->errors()->add('date', __('messages.validation.errorPastDate'));
                }
                if ($startDate->isToday() && $startDate->isPast()) {
                    $validator->errors()->add('start_time', __('messages.validation.errorPastTime'));
                }

                $startHour = (int) $startDate->format('H');
                if ($startHour < 8 || $startHour > 21) {
                    $validator->errors()->add('start_time', __('messages.validation.errorTimeRange'));
                }
            } catch (\Exception $e) {}
        }

        if ($request->filled(['date', 'end_time'])) {
            try {
                $endDate = Carbon::parse($request->date . ' ' . $request->end_time);
                $endHour = (int) $endDate->format('H');
                $endMinute = (int) $endDate->format('i');
                if ($endHour > 21 || ($endHour == 21 && $endMinute > 0)) {
                    if (!$validator->errors()->has('start_time')) {
                        $validator->errors()->add('end_time', __('messages.validation.errorTimeRange'));
                    }
                }
            } catch (\Exception $e) {}
        }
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

        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'resource_id' => 'required|exists:resources,id',
            'title' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'description' => 'nullable|string',
        ], $this->messages());

        if ($validator->fails()) {
            $this->addLogicalValidationErrors($request, $validator);
            return back()->withErrors($validator)->withInput();
        }

        $datos = $validator->validated();
        $this->addLogicalValidationErrors($request, $validator);

        if ($validator->errors()->any()) {
            return back()->withErrors($validator)->withInput();
        }

        $startDate = Carbon::parse($datos['date'] . ' ' . $datos['start_time']);
        $endDate = Carbon::parse($datos['date'] . ' ' . $datos['end_time']);

        $resource = Resource::findOrFail($datos['resource_id']);
        $requestedQuantity = (int) $datos['quantity'];

        $capacity = ($resource->tipoRecurso === 'Aula') ? 1 : $resource->cantidad;
        if ($requestedQuantity > $capacity) {
            $validator->errors()->add('quantity', __('messages.validation.errorCapacity', ['capacity' => $capacity]));
        }

        $reservedInInterval = Booking::where('resource_id', $resource->id)
            ->where('id', '!=', $booking->id)
            ->where(function ($query) use ($startDate, $endDate) {
                $query->where('start', '<', $endDate)
                      ->where('end', '>', $startDate);
            })
            ->sum('quantity');

        if (($reservedInInterval + $requestedQuantity) > $capacity) {
            $msg = ($resource->tipoRecurso === 'Aula') 
                ? __('messages.validation.errorOverlapRoom') 
                : __('messages.validation.errorOverlapResource', ['name' => $resource->nombreRecurso, 'available' => ($capacity - $reservedInInterval)]);
            $validator->errors()->add('start_time', $msg);
        }

        if ($validator->errors()->any()) {
            return back()->withErrors($validator)->withInput();
        }

        $booking->update([
            'user_id' => $datos['user_id'],
            'resource_id' => $datos['resource_id'],
            'title' => $datos['title'],
            'quantity' => $datos['quantity'],
            'start' => $startDate,
            'end' => $endDate,
        ]);

        return redirect()->route('admin.listBookings')->with('success', __('messages.bookingUpdateSuccess'));
    }

    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();

        return redirect()->route('admin.listBookings')->with('success', __('messages.bookingDeleteSuccess'));
    }

    private function messages()
    {
        return __('messages.validation');
    }
}
