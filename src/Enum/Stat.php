<?php
namespace App\Enum;

enum Stat: string {
    case NOW = 'nowe';
    case UZY = 'uzywane';
    case REP = 'naprawa';
    case ZLO = 'zlom';

    public function label(): string {
        return match($this) {
            self::NOW => 'Nowy',
            self::UZY => 'W użyciu',
            self::REP => 'W naprawie',
            self::ZLO => 'Złomowany',
        };
    }
}