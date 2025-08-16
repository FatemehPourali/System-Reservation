<?php
namespace App\Filters;

use Hekmatinasser\Verta\Verta;
use Milito\QueryFilter\ArrayQueryFilter;


class AppointmentFilter extends ArrayQueryFilter
{
    public function start_time(?string $start_time = null , ?string $end_time = null)
    {
        if (!$start_time)
            return $this->builder;

        if ($start_time)
            $start_date = Verta::parse($start_time)->startDay()->datetime();

        if (!$end_time) {
            $end_of_day = Verta::parse($start_time)->endDay()->datetime();
            return $this->builder->whereBetween('start_time', [$start_date, $end_of_day]);
        }

        $end_time = Verta::parse($end_time)->endDay()->datetime();

        return $this->builder->whereBetween('start_time', [$start_date, $end_time]);

    }
}
