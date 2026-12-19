<?php

declare(strict_types=1);

namespace Tests\Unit;

use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class FormUiHelperTest extends CIUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        helper('form_ui');
    }

    public function testAFieldWithoutAnErrorGetsNoMarkup(): void
    {
        $errors = ['email' => 'Bad e-mail.'];

        $this->assertSame('', ui_invalid($errors, 'name'));
        $this->assertSame('', ui_error($errors, 'name'));
        $this->assertSame('', ui_aria($errors, 'name'));
    }

    public function testAFieldWithAnErrorIsMarkedAndDescribed(): void
    {
        $errors = ['email' => 'Bad <e-mail>.'];

        $this->assertSame(' is-invalid', ui_invalid($errors, 'email'));
        $this->assertSame(' aria-invalid="true" aria-describedby="email-error"', ui_aria($errors, 'email'));
        $this->assertStringContainsString('id="email-error"', ui_error($errors, 'email'));
        $this->assertStringContainsString('Bad &lt;e-mail&gt;.', ui_error($errors, 'email'), 'The message must be escaped.');
    }

    public function testTheHelpTextStaysDescribedWithAndWithoutAnError(): void
    {
        $this->assertSame(' aria-describedby="slug-help"', ui_aria([], 'slug', 'slug-help'));
        $this->assertSame(
            ' aria-invalid="true" aria-describedby="slug-error slug-help"',
            ui_aria(['slug' => 'Taken.'], 'slug', 'slug-help'),
        );
    }

    public function testNoErrorsNoSummary(): void
    {
        $this->assertSame('', ui_summary([]));
    }

    public function testTheSummaryLinksAKeyedErrorToItsField(): void
    {
        $html = ui_summary(['email' => 'Bad e-mail.', 'password' => 'Too short.']);

        $this->assertStringContainsString('role="alert"', $html);
        $this->assertStringContainsString('data-error-summary', $html, 'pepite.js focuses this element.');
        $this->assertStringContainsString('There are 2 problems', $html);
        $this->assertStringContainsString('<a class="alert-link" href="#email">Bad e-mail.</a>', $html);
        $this->assertStringContainsString('<a class="alert-link" href="#password">Too short.</a>', $html);
    }

    public function testAnErrorWithoutAFieldIsPlainTextAndSingular(): void
    {
        $html = ui_summary(['Something went wrong <badly>.']);

        $this->assertStringContainsString('There is a problem', $html);
        $this->assertStringContainsString('<li>Something went wrong &lt;badly&gt;.</li>', $html);
        $this->assertStringNotContainsString('<a ', $html);
    }
}
