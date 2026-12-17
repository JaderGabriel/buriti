<?php

namespace Tests\Unit;

use Tests\TestCase;

class WebRootGuardTest extends TestCase
{
    public function test_project_root_htaccess_blocks_secrets_and_source(): void
    {
        $rules = (string) file_get_contents(base_path('.htaccess'));

        $this->assertStringContainsString('(^|/)\.', $rules);
        $this->assertStringContainsString('composer\\.(json|lock)', $rules);
        $this->assertStringContainsString('storage', $rules);
        $this->assertStringContainsString('[F,L]', $rules);
        $this->assertStringContainsString('\\.well-known/', $rules);
        $this->assertStringContainsString('public/ [R=301,L]', $rules);
        $this->assertStringContainsString('public/storage/', $rules);
        $this->assertStringContainsString('zip|gz|tgz|tar|7z', $rules);
        $this->assertStringContainsString('Strict-Transport-Security', $rules);
    }

    public function test_public_htaccess_blocks_hidden_files(): void
    {
        $rules = (string) file_get_contents(public_path('.htaccess'));

        $this->assertStringContainsString('(^|/)\.', $rules);
        $this->assertStringContainsString('[F,L]', $rules);
        $this->assertStringContainsString('storage/.+\\.(php', $rules);
    }
}
