<?php

namespace App\Enums;
use Illuminate\Support\Str;

enum Source: string{
    case WEBSITE = "website";
    case ADS = "ads";
    case SOCIAL_MEDIA = "social_media";
    case REFERRAL = "referral";

    public function label():string{
        return Str::headline($this->value);
    }
}
