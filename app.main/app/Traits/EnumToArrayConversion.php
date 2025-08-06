<?php 

namespace  App\Traits;

trait EnumToArrayConversion
{
    public static function toAssociativeArray(string $key = 'value'): array {
        return array_column(self::cases(), $key, $key === 'value' ? 'name' : 'value');
    }
    
    public static function toArray(): array {
        return array_column(self::cases(), 'value');
    }
}