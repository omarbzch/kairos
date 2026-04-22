<?php

return [
    'bookingSuccess' => 'Booking created successfully',
    'bookingUpdateSuccess' => 'Booking updated successfully.',
    'bookingDeleteSuccess' => 'Booking deleted successfully.',

    // All validations and error messages together
    'validation' => [
        // Business logic errors
        'errorSameDay' => 'Bookings must be made for the same day. Multi-day bookings are not allowed.',
        'errorPastDate' => 'You cannot make a booking for a date in the past.',
        'errorPastTime' => 'You cannot make a booking for a time that has already passed.',
        'errorTimeRange' => 'The allowed booking hours are from 08:00 to 21:00.',
        'errorCapacity' => 'The requested quantity exceeds the total capacity of the resource (:capacity).',
        'errorOverlapRoom' => 'This room is already booked for the selected time.',
        'errorOverlapResource' => 'There are not enough units of :name available for the selected time (Available: :available).',

        // Field validations (Admin)
        'user_id.required' => 'The user is required.',
        'user_id.exists' => 'The selected user does not exist.',
        'resource_id.required' => 'The resource is required.',
        'resource_id.exists' => 'The selected resource does not exist.',
        'title.required' => 'The title is required.',
        'quantity.required' => 'The quantity is required.',
        'quantity.integer' => 'The quantity must be an integer.',
        'quantity.min' => 'The minimum quantity is 1.',
        'date.required' => 'The date is required.',
        'date.date' => 'The date is not valid.',
        'date.after_or_equal' => 'The date cannot be before today.',
        'start_time.required' => 'The start time is required.',
        'end_time.required' => 'The end time is required.',
        'end_time.after' => 'The end time must be after the start time.',

        // Field validations (API)
        'start.required' => 'The start date and time are required.',
        'start.date' => 'The start date is not valid.',
        'start.after_or_equal' => 'The start date cannot be before today.',
        'end.required' => 'The end date and time are required.',
        'end.after' => 'The end time must be after the start time.',
    ],
];
