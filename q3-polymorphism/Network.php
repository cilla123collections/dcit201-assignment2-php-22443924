<?php
/* Name :   Priscilla Andoh
Student ID: 22443924
QUESTION 3: Polymorphism (Checkout Payment Methods) */

declare(strict_types = 1);


enum Network: string
{
    case MTN = 'MTN';
    case Telecel = 'Telecel';
    case AirtelTigo = 'AirtelTigo';
}