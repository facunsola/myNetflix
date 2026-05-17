<?php
namespace App\Enum;

enum EstadoSuscripcion: string
{
    case ACTIVA = 'Activa';
    case CANCELADA = 'Cancelada';
    case VENCIDA = 'Vencida';
}