<?php

return [
    'required' => 'El campo :attribute es obligatorio.',
    'email' => 'El campo :attribute debe ser un correo válido.',
    'unique' => 'El :attribute ya está registrado.',
    'digits' => 'El campo :attribute debe tener :digits dígitos.',
    'confirmed' => 'La confirmación de :attribute no coincide.',
    'in' => 'El valor de :attribute no es válido.',
    'numeric' => 'El campo :attribute debe ser un número.',
    'string' => 'El campo :attribute debe ser texto.',
    'min' => ['string' => 'El campo :attribute debe tener al menos :min caracteres.', 'numeric' => 'El campo :attribute debe ser como mínimo :min.'],
    'max' => ['string' => 'El campo :attribute no debe pasar de :max caracteres.', 'numeric' => 'El campo :attribute no debe ser mayor que :max.'],
    'attributes' => ['name' => 'nombre', 'email' => 'correo', 'password' => 'contraseña', 'telefono' => 'celular', 'titulo' => 'título', 'descripcion' => 'descripción', 'categoria' => 'categoría'],
];
