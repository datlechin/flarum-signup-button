<?php

/*
 * This file is part of datlechin/flarum-signup-button.
 *
 * Copyright (c) 2026 Ngo Quoc Dat.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Datlechin\SignupButton\Tests\integration;

use Flarum\Testing\integration\TestCase;
use PHPUnit\Framework\Attributes\Test;

class ShowsTheSignUpButtonTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->extension('datlechin-signup-button');
    }

    #[Test]
    public function the_forum_page_loads_the_button_script_styles_and_label(): void
    {
        $response = $this->send($this->request('GET', '/'));

        $this->assertSame(200, $response->getStatusCode());

        $assets = $this->tmpDir().'/public/assets';

        $this->assertStringContainsString('SignUpButton', (string) file_get_contents("$assets/forum.js"));
        $this->assertStringContainsString('.SignUpButton', (string) file_get_contents("$assets/forum.css"));
        $this->assertStringContainsString(
            '"datlechin-signup-button.forum.index.sign_up_button":"Sign Up"',
            (string) file_get_contents("$assets/forum-en.js"),
        );
    }

    #[Test]
    public function a_guest_is_told_sign_up_is_open_by_default(): void
    {
        $this->assertTrue($this->allowSignUp());
    }

    #[Test]
    public function closing_sign_up_in_the_admin_reaches_guests(): void
    {
        $response = $this->send($this->request('POST', '/api/settings', [
            'authenticatedAs' => 1,
            'json' => ['allow_sign_up' => false],
        ]));

        $this->assertSame(204, $response->getStatusCode());
        $this->assertFalse($this->allowSignUp());
    }

    private function allowSignUp(): mixed
    {
        $response = $this->send($this->request('GET', '/api'));

        $this->assertSame(200, $response->getStatusCode());

        $body = json_decode((string) $response->getBody(), true);

        return is_array($body) && is_array($body['data'] ?? null) ? $body['data']['attributes']['allowSignUp'] ?? null : null;
    }
}
