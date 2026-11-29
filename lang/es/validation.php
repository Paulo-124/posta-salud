<?php

return [
    'required' => 'El campo :attribute es obligatorio.',
    'unique' => 'Ya existe un paciente con este DNI.',
    'digits' => 'El DNI debe tener exactamente :digits dígitos.',
    'date' => 'El campo :attribute debe ser una fecha válida.',
    'before_or_equal' => 'La fecha de nacimiento no puede ser futura.',
    'regex' => 'El celular debe empezar con 9.',
    'attributes' => [
        'dni' => 'DNI',
        'nombres' => 'nombres',
        'apellidos' => 'apellidos',
        'fecha_nacimiento' => 'fecha de nacimiento',
        'sexo' => 'sexo',
        'telefono' => 'celular',
        'direccion' => 'dirección',
    ],
];
