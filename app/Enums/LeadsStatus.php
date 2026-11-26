<?php

namespace App\Enums;
use Illuminate\Support\Str;

enum LeadsStatus : string{
    case NEW = "new";
    case CONTACTED = "contacted";
    case QUALIFIED = "qualified";
    case PROPOSAL = "proposal";
    case NEGOTIATION = "negotiation";
    case CONVERTED = "converted";
    case LOST = "lost";

    public function label():string{
        return Str::headline($this->value); 
    }

    public function dotStatus(){
        return match ($this){
            self::NEW => 'bg-blue-400',
            self::CONTACTED => 'bg-yellow-400',
            self::QUALIFIED => 'bg-amber-400',
            self::PROPOSAL => 'bg-purple-400',
            self::NEGOTIATION => 'bg-indigo-400',
            self::CONVERTED => 'bg-green-400',
            self::LOST => 'bg-red-400',
        };
    }
}
