<?php
namespace App\Enums;
use Illuminate\Support\Str;

enum Role: string{
    case EMPLOYEE = 'employee';
    case ADMIN = "admin";

    public function label():string{
        return Str::headline($this->value);
    }
}