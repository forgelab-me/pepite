<?php

declare(strict_types=1);

namespace Tests\Unit;

use CodeIgniter\Test\CIUnitTestCase;
use DateTimeImmutable;
use DateTimeZone;

/**
 * @internal
 */
final class FormatHelperTest extends CIUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        helper('format');
    }

    public function testCountsGetThousandsSeparators(): void
    {
        $this->assertSame('1,234,567', fmt_int(1234567));
        $this->assertSame('0', fmt_int(null));
        $this->assertSame('42', fmt_int('42'));
    }

    public function testCountsAgreeWithTheirNoun(): void
    {
        $this->assertSame('0 downloads', fmt_count(0, 'download'));
        $this->assertSame('1 download', fmt_count(1, 'download'));
        $this->assertSame('1 download', fmt_count('1', 'download'));
        $this->assertSame('1,234 downloads', fmt_count(1234, 'download'));
        $this->assertSame('2 migrations', fmt_count(2, 'migration'));
        $this->assertSame('3 entries', fmt_count(3, 'entry', 'entries'));
    }

    public function testSizesPickTheirUnit(): void
    {
        $this->assertSame('0 B', fmt_bytes(0));
        $this->assertSame('1,023 B', fmt_bytes(1023));
        $this->assertSame('1.0 KB', fmt_bytes(1024));
        $this->assertSame('99.9 KB', fmt_bytes(102_300));
        $this->assertSame('531 KB', fmt_bytes(544_100)); // three digits: no decimal
        $this->assertSame('1.0 MB', fmt_bytes(1_048_576));
        $this->assertSame('150 MB', fmt_bytes(150 * 1_048_576));
        $this->assertSame('1.5 GB', fmt_bytes((int) (1.5 * 1_073_741_824)));
        $this->assertSame('0 B', fmt_bytes(-5));
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function relativeMoments(): iterable
    {
        // "now" is 2026-08-10 12:00:00 UTC in every case below.
        yield 'same second'          => ['2026-08-10 12:00:00', 'just now'];
        yield 'half a minute'        => ['2026-08-10 11:59:30', 'just now'];
        yield 'one minute'           => ['2026-08-10 11:59:00', '1 minute ago'];
        yield 'five minutes'         => ['2026-08-10 11:55:00', '5 minutes ago'];
        yield 'one hour'             => ['2026-08-10 11:00:00', '1 hour ago'];
        yield 'three hours'          => ['2026-08-10 09:00:00', '3 hours ago'];
        yield 'yesterday'            => ['2026-08-09 06:00:00', 'yesterday'];
        yield 'three days'           => ['2026-08-07 12:00:00', '3 days ago'];
        yield 'a week or more'       => ['2026-08-02 12:00:00', '2 Aug 2026'];
        yield 'last year'            => ['2025-12-31 23:59:59', '31 Dec 2025'];
        yield 'skew in the future'   => ['2026-08-10 12:02:00', 'just now'];
        yield 'really in the future' => ['2026-08-12 12:00:00', '12 Aug 2026'];
    }

    /**
     * @dataProvider relativeMoments
     */
    public function testRelativeWording(string $value, string $expected): void
    {
        $html = fmt_time($value, 'ago', 'never', $this->now());

        $this->assertStringContainsString('>' . $expected . '</time>', $html);
    }

    public function testATimeElementKeepsTheExactMomentReadable(): void
    {
        $html = fmt_time('2026-08-07 17:33:30', 'ago', 'never', $this->now());

        $this->assertStringContainsString('datetime="2026-08-07T17:33:30+00:00"', $html);
        $this->assertStringContainsString('title="7 Aug 2026, 17:33 UTC"', $html);
    }

    public function testDateAndFullModes(): void
    {
        $this->assertStringContainsString('>7 Aug 2026</time>', fmt_time('2026-08-07 17:33:30', 'date', 'never', $this->now()));
        $this->assertStringContainsString('>2026-08-07 17:33:30</time>', fmt_time('2026-08-07 17:33:30', 'full', 'never', $this->now()));
    }

    public function testNothingToShowGivesTheFallback(): void
    {
        $this->assertSame('never', fmt_time(null));
        $this->assertSame('never', fmt_time(''));
        $this->assertSame('—', fmt_time(null, 'date', '—'));
    }

    public function testAnUnparseableValueIsShownEscapedNotHidden(): void
    {
        $this->assertSame('not a date', fmt_time('not a date'));
        $this->assertSame('&lt;b&gt;x&lt;/b&gt;', fmt_time('<b>x</b>'));
    }

    public function testBooleans(): void
    {
        $this->assertSame('Yes', fmt_bool(1));
        $this->assertSame('Yes', fmt_bool('1'));
        $this->assertSame('<span class="text-body-secondary">No</span>', fmt_bool(0));
        $this->assertSame('<span class="text-body-secondary">No</span>', fmt_bool(null));
    }

    private function now(): DateTimeImmutable
    {
        return new DateTimeImmutable('2026-08-10 12:00:00', new DateTimeZone('UTC'));
    }
}
