<?php

declare(strict_types=1);

/**
 * Display formatting for the views: counts, sizes, dates, yes/no. Values come
 * out of the database raw (`2026-08-07 17:33:30`, `1234`, `1`); a person
 * wants "yesterday", "1,234 downloads" and "1 download".
 *
 * Everything returning markup (fmt_time, fmt_bool) is already escaped: echo it
 * as is. fmt_int, fmt_count and fmt_bytes return plain text, safe to echo
 * since they only contain digits, separators and fixed words.
 *
 * Timestamps are stored in the application timezone (UTC by default); the
 * <time> element carries the machine-readable value and its title spells the
 * exact moment out, so the relative wording never hides the precise one.
 */
if (! function_exists('fmt_int')) {
    /**
     * 1234567 → "1,234,567".
     */
    function fmt_int(int|string|null $value): string
    {
        return number_format((int) $value);
    }
}

if (! function_exists('fmt_count')) {
    /**
     * 1 → "1 download", 1234 → "1,234 downloads", 0 → "0 downloads".
     */
    function fmt_count(int|string|null $value, string $singular, ?string $plural = null): string
    {
        $n = (int) $value;

        return fmt_int($n) . ' ' . ($n === 1 ? $singular : ($plural ?? $singular . 's'));
    }
}

if (! function_exists('fmt_bytes')) {
    /**
     * 544_100 → "531 KB", 102_300 → "99.9 KB". Binary units, like the rest of the console.
     */
    function fmt_bytes(int|string|null $value): string
    {
        $bytes = max(0, (int) $value);

        if ($bytes < 1_024) {
            return number_format($bytes) . ' B';
        }

        foreach (['KB' => 1_024, 'MB' => 1_048_576, 'GB' => 1_073_741_824] as $unit => $size) {
            if ($bytes < $size * 1_024 || $unit === 'GB') {
                $scaled = $bytes / $size;

                return number_format($scaled, $scaled >= 100 ? 0 : 1) . ' ' . $unit;
            }
        }

        return number_format($bytes) . ' B'; // unreachable, keeps the return type honest
    }
}

if (! function_exists('fmt_time')) {
    /**
     * A moment as a <time> element.
     *
     *   'ago'  "just now", "5 minutes ago", "yesterday", "3 days ago", then the
     *          date ("7 Aug 2026") from a week on — "2 months ago" says less
     *          than the date does.
     *   'date' "7 Aug 2026".
     *   'full' "2026-08-07 17:33:30", for an audit trail that must stay exact.
     *
     * An empty value gives $empty ("never" for a "last used"); one that does
     * not parse is shown as it came, escaped, rather than hidden.
     */
    function fmt_time(?string $value, string $mode = 'ago', string $empty = 'never', ?DateTimeImmutable $now = null): string
    {
        if ($value === null || trim($value) === '') {
            return esc($empty);
        }

        $zone = new DateTimeZone(config('App')->appTimezone ?? 'UTC');

        try {
            $moment = new DateTimeImmutable($value, $zone);
        } catch (Throwable) {
            return esc($value);
        }

        $now ??= new DateTimeImmutable('now', $zone);
        $label = match ($mode) {
            'full'  => $moment->format('Y-m-d H:i:s'),
            'date'  => $moment->format('j M Y'),
            default => fmt_relative($now->getTimestamp() - $moment->getTimestamp(), $moment),
        };

        // Both attributes come out of DateTime::format(): digits, letters,
        // spaces, colons and signs only, nothing to escape.
        return '<time datetime="' . $moment->format(DATE_ATOM) . '" title="'
            . $moment->format('j M Y, H:i T') . '">' . esc($label) . '</time>';
    }
}

if (! function_exists('fmt_relative')) {
    /**
     * @internal Wording behind fmt_time('ago'); $seconds is now minus the moment.
     */
    function fmt_relative(int $seconds, DateTimeImmutable $moment): string
    {
        // A little in the future is clock skew between servers, not news.
        if ($seconds < 60 && $seconds > -300) {
            return 'just now';
        }

        if ($seconds < 3_600 && $seconds > 0) {
            $minutes = intdiv($seconds, 60);

            return $minutes . ($minutes === 1 ? ' minute ago' : ' minutes ago');
        }

        if ($seconds < 86_400 && $seconds > 0) {
            $hours = intdiv($seconds, 3_600);

            return $hours . ($hours === 1 ? ' hour ago' : ' hours ago');
        }

        if ($seconds < 172_800 && $seconds > 0) {
            return 'yesterday';
        }

        if ($seconds < 604_800 && $seconds > 0) {
            return intdiv($seconds, 86_400) . ' days ago';
        }

        return $moment->format('j M Y');
    }
}

if (! function_exists('fmt_bool')) {
    /**
     * Yes / No, the "no" muted so a column of them reads at a glance.
     */
    function fmt_bool(mixed $value): string
    {
        return $value ? 'Yes' : '<span class="text-body-secondary">No</span>';
    }
}
