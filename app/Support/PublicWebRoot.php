<?php

namespace App\Support;

/**
 * O Apache de produção usa a raiz do projeto como document root e reescreve
 * por dentro para public/. O PHP passa a ver SCRIPT_NAME=/public/index.php
 * e, nalguns pedidos, REQUEST_URI=/public/... . Sem este ajuste o Laravel
 * trata /public como base e volta a gerar links com esse prefixo.
 */
final class PublicWebRoot
{
    /** @param  array<string, mixed>  $server */
    public static function normalize(array $server): array
    {
        foreach (['SCRIPT_NAME', 'PHP_SELF', 'ORIG_SCRIPT_NAME'] as $key) {
            if (isset($server[$key]) && is_string($server[$key])) {
                $server[$key] = self::stripPrefix($server[$key]);
            }
        }

        if (isset($server['REQUEST_URI']) && is_string($server['REQUEST_URI'])) {
            $server['REQUEST_URI'] = self::stripPrefix($server['REQUEST_URI'], collapseFrontController: true);
        }

        return $server;
    }

    public static function stripPrefix(string $value, bool $collapseFrontController = false): string
    {
        $query = '';
        $path = $value;
        $queryPos = strpos($value, '?');
        if ($queryPos !== false) {
            $path = substr($value, 0, $queryPos);
            $query = substr($value, $queryPos);
        }

        if (preg_match('#^/public(?:/|$)#', $path) !== 1) {
            return $value;
        }

        $stripped = substr($path, strlen('/public'));
        if ($stripped === '' || $stripped === false) {
            $stripped = '/';
        } elseif ($collapseFrontController && $stripped === '/index.php') {
            $stripped = '/';
        }

        return $stripped.$query;
    }
}
