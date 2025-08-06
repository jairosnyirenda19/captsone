<?php

namespace App\Enums;

use App\Traits\EnumToArrayConversion;
enum DocumentationType : string {
    
    use EnumToArrayConversion;

    case OFFER_LETTER          = 'offer-letter';
    case LAND_OWNERSHIP        = 'land-ownership';
    case LAND_OWNERSHIP_NO_GVH = 'land-ownership-no-gvh';
    case LAND_SALE_AGREEMENT   = 'land-sale-agreement';
}