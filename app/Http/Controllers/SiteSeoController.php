<?php

namespace App\Http\Controllers;

use App\Support\SiteSeo;
use Illuminate\Http\Response;

class SiteSeoController extends Controller
{
    public function __construct(private SiteSeo $seo) {}

    public function sitemap(): Response
    {
        return response($this->seo->sitemapXml(), 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    public function robots(): Response
    {
        return response($this->seo->robotsTxt(), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }

    public function llms(): Response
    {
        return response($this->seo->llmsTxt(), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }
}
