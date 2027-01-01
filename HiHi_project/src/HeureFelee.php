<?php

class HeureFelee {
    private const START = '16:30';
    private const DURATION_SECONDS = 270;   // 4 min 30

    private const FORCE = false;

    public static function isActive(): bool {
        if (self::FORCE) {
            return true;
        }

        $timezone = new DateTimeZone('Europe/Zurich');
        $now = new DateTime('now', $timezone);

        $start = new DateTime('today ' . self::START, $timezone);
        $end = (clone $start)->modify('+' . self::DURATION_SECONDS . ' seconds');

        return $now >= $start && $now < $end;
    }
}
