<?php

declare(strict_types=1);

namespace Tests\Feature;

use CodeIgniter\Security\Exceptions\SecurityException;
use CodeIgniter\Shield\Entities\User;
use CodeIgniter\Shield\Models\UserModel;
use CodeIgniter\Shield\Test\AuthenticationTesting;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Tests\Support\LogsOut;

/**
 * Logging out changes state: it is a POST behind CSRF, never a link that a
 * third-party page could fire for a logged-in user.
 *
 * @internal
 */
final class LogoutTest extends CIUnitTestCase
{
    use AuthenticationTesting;
    use DatabaseTestTrait;
    use FeatureTestTrait;
    use LogsOut;

    protected $migrate = true;
    protected $refresh = true;
    protected $namespace;

    public function testAGetDoesNotLogAnyoneOut(): void
    {
        $this->actingAs($this->user());

        $this->get('logout')->assertRedirectTo(site_url('/'));

        $this->assertTrue(auth()->loggedIn(), 'A GET must not end the session.');
    }

    public function testAPostWithoutACsrfTokenIsRefused(): void
    {
        $this->actingAs($this->user());

        $threw = false;

        try {
            $this->post('logout');
        } catch (SecurityException) {
            $threw = true;
        }

        $this->assertTrue($threw, 'A forged cross-site POST must be stopped by the CSRF filter.');
        $this->assertTrue(auth()->loggedIn());
    }

    public function testAPostWithTheTokenLogsOutAndGoesToLogin(): void
    {
        $this->actingAs($this->user());

        $page  = (string) $this->get('account')->response()->getBody();
        $token = (preg_match('/name="csrf_test_name"\s+value="([^"]+)"/', $page, $m) === 1) ? $m[1] : '';

        $this->assertNotSame('', $token, 'The navbar form must carry a CSRF field.');

        $this->post('logout', ['csrf_test_name' => $token])->assertRedirectTo(site_url('login'));

        $this->assertFalse(auth()->loggedIn());
    }

    public function testTheNavbarOffersAFormNotALink(): void
    {
        $this->actingAs($this->user());

        $html = (string) $this->get('account')->response()->getBody();

        $this->assertMatchesRegularExpression('#<form method="post" action="' . preg_quote(site_url('logout'), '#') . '">.*?<button type="submit" class="nav-link">Log out</button>#s', $html);
        $this->assertStringNotContainsString('href="' . site_url('logout') . '"', $html);
    }

    private function user(): User
    {
        $users = model(UserModel::class);
        $users->save(new User(['username' => 'dev', 'email' => 'dev@pepite.test', 'password' => 'pepite-test-2026']));
        $user = $users->findById($users->getInsertID());
        $user->activate();

        return $user;
    }
}
