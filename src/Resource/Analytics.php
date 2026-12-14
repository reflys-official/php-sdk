<?php

declare(strict_types=1);

namespace Reflys\Api\Resource;

/** Analytics: scope analytics:read. */
final class Analytics extends Resource
{
    /**
     * `GET /analytics/summary`: messages received/sent, new contacts, orders and revenue,
     * campaign sends. Dates are UTC and inclusive; default the last 30 days; at most 90 days.
     *
     * @param string|\DateTimeInterface|null $from `YYYY-MM-DD`
     * @param string|\DateTimeInterface|null $to   `YYYY-MM-DD`
     */
    public function summary(string|\DateTimeInterface|null $from = null, string|\DateTimeInterface|null $to = null): ?array
    {
        $day = static fn ($d) => $d instanceof \DateTimeInterface ? $d->format('Y-m-d') : $d;

        return $this->client->request('GET', '/analytics/summary', ['from' => $day($from), 'to' => $day($to)]);
    }
}
