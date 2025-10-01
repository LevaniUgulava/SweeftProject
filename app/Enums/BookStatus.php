<?php

namespace App\Enums;

enum BookStatus: string
{
    case Available = 'თავისუფალი';
    case notAvailable = 'დაკავებული';
}
