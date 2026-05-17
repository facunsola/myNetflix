<?php
namespace App\Enum;

enum EstadoUsuario: string
{
    case ACTIVO = 'Activo';
    case SUSPENDIDO = 'Suspendido';
}