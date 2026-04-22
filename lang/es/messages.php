<?php

return [
    'bookingSuccess' => 'Reserva creada con éxito',
    'bookingUpdateSuccess' => 'Reserva actualizada correctamente.',
    'bookingDeleteSuccess' => 'Reserva eliminada con éxito.',
    
    // Todas las validaciones y mensajes de error juntos
    'validation' => [
        // Errores lógicos de negocio
        'errorSameDay' => 'Las reservas deben realizarse para el mismo día. No se permiten reservas que abarquen múltiples días.',
        'errorPastDate' => 'No puedes realizar una reserva para una fecha anterior a hoy.',
        'errorPastTime' => 'No puedes realizar una reserva para una hora que ya ha pasado.',
        'errorTimeRange' => 'El horario de reserva permitido es de 08:00 a 21:00.',
        'errorCapacity' => 'La cantidad solicitada supera la capacidad total del recurso (:capacity).',
        'errorOverlapRoom' => 'Este aula ya está reservada para el horario seleccionado.',
        'errorOverlapResource' => 'No hay suficientes unidades de :name disponibles para el horario seleccionado (Disponibles: :available).',
        
        // Validaciones de campos (Admin)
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

        // Validaciones de campos (API)
        'start.required' => 'La fecha y hora de inicio son obligatorias.',
        'start.date' => 'La fecha de inicio no es válida.',
        'start.after_or_equal' => 'La fecha de inicio no puede ser anterior a hoy.',
        'end.required' => 'La fecha y hora de fin son obligatorias.',
        'end.after' => 'La hora de fin debe ser posterior a la de inicio.',
    ],
];
