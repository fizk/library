<?php

namespace Library\Hydration;

use DateTime;

trait HydrateDateTrait
{
    private function hydrateDate(mixed $date)
    {
        if (is_null($date)) {
            return null;
        }

        if (is_string($date)) {
            return new DateTime($date);
        }

        if ($date instanceof DateTime) {
            return $date;
        }
    }
}
