<?php

declare(strict_types=1);

/**
 * This file is part of simplysmart/board.
 *
 * Copyright (c) 2026 Marcin Ulezalka <marcin.ulezalka@simplysmart.pl>
 *
 * Licensed under the Simplysmart Restricted Source License 1.0.
 * See the LICENSE file distributed with this source code.
 */

namespace Simplysmart\Board\Tickets;

use Carbon\CarbonImmutable;
use Illuminate\Config\Repository;
use LogicException;
use Simplysmart\Board\Enums\SlaClock;
use Simplysmart\Board\Support\WorkHours;
use Simplysmart\Polygon\Queries\Dictionaries\HolidaysIn;

/**
 * Termin SLA: chwila startu plus czas w minutach według zegara kolejki. Godziny kalendarzowe biegną całą dobę; godziny
 * pracy tylko w oknie `board.work_hours` w dni robocze strefy aplikacji (`app.timezone`), z pominięciem dni wolnych
 * kraju aplikacji z polygonu (Queries\Dictionaries\HolidaysIn). Wynik w strefie aplikacji (tak zapisuje go Eloquent).
 */
final readonly class SlaCalendar
{
    /** Najdalszy horyzont liczenia w dniach (czas SLA kolejki ma najwyżej 30 dni). */
    private const int HORIZON_DAYS = 400;

    public function __construct(
        private Repository $config,
        private HolidaysIn $holidays,
    ) {}

    /**
     * @throws LogicException Gdy termin wypada dalej niż horyzont (np. zero dni pracy).
     */
    public function dueAt(CarbonImmutable $start, int $minutes, SlaClock $clock): CarbonImmutable
    {
        if ($clock === SlaClock::Calendar || $minutes <= 0) {
            return $start->addMinutes(max(0, $minutes))->setTimezone($this->timezone());
        }

        return $this->businessDueAt($start, $minutes);
    }

    private function businessDueAt(CarbonImmutable $start, int $remaining): CarbonImmutable
    {
        $hours = WorkHours::fromConfig($this->config);
        $cursor = $start->setTimezone($this->timezone());
        $daysOff = $this->holidays->applicationDaysOff($cursor->startOfDay(), $cursor->addDays(self::HORIZON_DAYS));

        for ($day = 0; $day <= self::HORIZON_DAYS; $day++) {
            $date = $cursor->startOfDay();

            if ($hours->isWorkDay($date) && ! isset($daysOff[$date->toDateString()])) {
                $opens = $date->addMinutes($hours->startMinute);
                $closes = $date->addMinutes($hours->endMinute);
                $from = $cursor->max($opens);

                if ($from < $closes) {
                    $available = (int) $from->diffInMinutes($closes);

                    if ($remaining <= $available) {
                        return $from->addMinutes($remaining);
                    }

                    $remaining -= $available;
                }
            }

            $cursor = $date->addDay();
        }

        throw new LogicException('Termin SLA poza horyzontem liczenia.');
    }

    private function timezone(): string
    {
        return $this->config->string('app.timezone', 'UTC');
    }
}
