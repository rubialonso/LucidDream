<?php
// Utilidades de presentación compartidas por las páginas de pedidos.

if (!function_exists('e')) {
    function e($texto): string
    {
        return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
    }
}

function moneda($valor): string
{
    return '$' . number_format((float) $valor, 2, '.', ',');
}

function portada($imagen): string
{
    $patron = '~^img/albums/[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)$~i';
    if (!is_string($imagen) || !preg_match($patron, $imagen)) {
        return 'img/albums/sin-portada.svg';
    }
    return $imagen;
}

function fecha_corta($fecha): string
{
    $marca = strtotime((string) $fecha);
    return $marca ? date('d/m/Y H:i', $marca) : '';
}

const ESTADOS_CORREO = [
    'enviado' => 'Correo enviado',
    'pendiente' => 'Correo pendiente',
    'fallido' => 'Correo no enviado',
];
