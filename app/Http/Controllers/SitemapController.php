<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use App\Models\Club;
use App\Models\News;
use App\Models\Service;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = [
            ['loc' => url('/'), 'priority' => '1.0'],
            ['loc' => url('/o-kompanii'), 'priority' => '0.8'],
            ['loc' => url('/uslugi'), 'priority' => '0.8'],
            ['loc' => url('/kluby'), 'priority' => '0.9'],
            ['loc' => url('/kejsy'), 'priority' => '0.7'],
            ['loc' => url('/akcii-i-novosti'), 'priority' => '0.8'],
            ['loc' => url('/vakansii'), 'priority' => '0.7'],
            ['loc' => url('/stat-klientom'), 'priority' => '0.9'],
            ['loc' => url('/franchiza'), 'priority' => '0.7'],
            ['loc' => url('/kontakty'), 'priority' => '0.8'],
        ];

        foreach (Service::where('is_active', true)->get() as $s) {
            $urls[] = ['loc' => url('/uslugi/'.$s->slug), 'priority' => '0.6'];
        }
        foreach (Club::where('is_active', true)->get() as $c) {
            $urls[] = ['loc' => url('/kluby/'.$c->slug), 'priority' => '0.7'];
        }
        foreach (News::where('is_published', true)->get() as $n) {
            $urls[] = ['loc' => url('/akcii-i-novosti/'.$n->slug), 'priority' => '0.6'];
        }
        foreach (CaseStudy::where('is_published', true)->where('members_only', false)->get() as $c) {
            $urls[] = ['loc' => url('/kejsy/'.$c->slug), 'priority' => '0.5'];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ($urls as $u) {
            $xml .= '<url><loc>'.e($u['loc']).'</loc><priority>'.$u['priority'].'</priority></url>';
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }
}
