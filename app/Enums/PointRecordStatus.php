<?php

namespace App\Enums;

enum PointRecordStatus: int
{
    case Start = 1;
    case Pause = 2;
    case End = 3;

    public function label(): string
    {
        return match ($this) {
            self::Start => 'Início',
            self::Pause => 'Pausa',
            self::End => 'Encerramento',
        };
    }

    public function notificationMessage(): string
    {
        return match ($this) {
            self::Start => ' iniciou sua jornada de trabalho.',
            self::Pause => ' alterou status de pausa.',
            self::End => ' encerrou sua jornada de trabalho.',
        };
    }
}
