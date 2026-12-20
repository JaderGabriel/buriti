<?php

namespace Tests\Unit;

use App\Support\PublicWebRoot;
use Illuminate\Http\Request;
use Tests\TestCase;

class PublicWebRootTest extends TestCase
{
    public function test_strips_public_prefix_from_front_controller(): void
    {
        $server = PublicWebRoot::normalize([
            'SCRIPT_NAME' => '/public/index.php',
            'PHP_SELF' => '/public/index.php',
            'ORIG_SCRIPT_NAME' => '/public/index.php',
            'SCRIPT_FILENAME' => '/home/buriti/public_html/public/index.php',
            'REQUEST_URI' => '/public/admin/login',
            'HTTP_HOST' => 'buriti.dev.br',
            'SERVER_NAME' => 'buriti.dev.br',
            'HTTPS' => 'on',
            'SERVER_PORT' => '443',
        ]);

        $this->assertSame('/index.php', $server['SCRIPT_NAME']);
        $this->assertSame('/index.php', $server['PHP_SELF']);
        $this->assertSame('/admin/login', $server['REQUEST_URI']);

        $request = Request::create('/admin/login', 'GET', server: $server);

        $this->assertSame('/admin/login', $request->getPathInfo());
        $this->assertSame('', $request->getBaseUrl());
        $this->assertSame('https://buriti.dev.br', $request->root());
    }

    public function test_internal_rewrite_keeps_browser_path_and_drops_script_prefix(): void
    {
        $server = PublicWebRoot::normalize([
            'SCRIPT_NAME' => '/public/index.php',
            'PHP_SELF' => '/public/index.php',
            'SCRIPT_FILENAME' => '/home/buriti/public_html/public/index.php',
            'REQUEST_URI' => '/admin/login',
            'HTTP_HOST' => 'buriti.dev.br',
            'SERVER_NAME' => 'buriti.dev.br',
            'HTTPS' => 'on',
            'SERVER_PORT' => '443',
        ]);

        $request = Request::create('/admin/login', 'GET', server: $server);

        $this->assertSame('/index.php', $server['SCRIPT_NAME']);
        $this->assertSame('/admin/login', $request->getPathInfo());
        $this->assertSame('', $request->getBaseUrl());
        $this->assertSame('https://buriti.dev.br', $request->root());
    }

    public function test_home_and_query_string_stay_at_domain_root(): void
    {
        $server = PublicWebRoot::normalize([
            'SCRIPT_NAME' => '/public/index.php',
            'SCRIPT_FILENAME' => '/home/buriti/public_html/public/index.php',
            'REQUEST_URI' => '/public/index.php?utm=1',
            'HTTP_HOST' => 'buriti.dev.br',
            'SERVER_NAME' => 'buriti.dev.br',
            'HTTPS' => 'on',
            'SERVER_PORT' => '443',
        ]);

        $this->assertSame('/?utm=1', $server['REQUEST_URI']);

        $request = Request::create('/?utm=1', 'GET', server: $server);

        $this->assertSame('/', $request->getPathInfo());
        $this->assertSame('https://buriti.dev.br', $request->root());
    }

    public function test_leaves_urls_that_only_start_with_the_same_letters(): void
    {
        $this->assertSame('/publicidade', PublicWebRoot::stripPrefix('/publicidade'));
        $this->assertSame('/admin', PublicWebRoot::stripPrefix('/admin'));
        $this->assertSame('/', PublicWebRoot::stripPrefix('/public'));
        $this->assertSame('/', PublicWebRoot::stripPrefix('/public/'));
        $this->assertSame('/webhooks/telegram/abc?x=1', PublicWebRoot::stripPrefix('/public/webhooks/telegram/abc?x=1'));
    }
}
