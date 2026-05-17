<?php
namespace App\Enum;

enum MetodoPago: string
{
    case TARJETA = 'Tarjeta';
    case PAYPAL = 'Paypal';
}