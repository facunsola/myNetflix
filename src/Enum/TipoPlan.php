<?php
namespace App\Enum;

enum TipoPlan: string
{
    case BASICO = 'Basico';
    case ESTANDAR = 'Estandar';
    case PREMIUM = 'Premium';
}