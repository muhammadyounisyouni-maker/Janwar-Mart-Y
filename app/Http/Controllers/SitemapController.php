<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function robots(): Response
    {
        $body = "User-agent: *\nDisallow: /admin\nSitemap: ".url('/sitemap.xml')."\n";

        return response($body, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function sitemap(): Response
    {
        $urls = [url('/'), url('/animals'), url('/doctors'), url('/plans'), url('/help'), url('/contact')];
        $xml = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        foreach ($urls as $url) {
            $xml .= '<url><loc>'.$this->escape($url).'</loc></url>';
        }

        Listing::active()->select(['id', 'updated_at'])->orderBy('id')->chunkById(500, function ($listings) use (&$xml) {
            foreach ($listings as $listing) {
                $url = url('/animals/JM-'.(1100 + $listing->id));
                $xml .= '<url><loc>'.$this->escape($url).'</loc>';
                if ($listing->updated_at) $xml .= '<lastmod>'.$listing->updated_at->toAtomString().'</lastmod>';
                $xml .= '</url>';
            }
        });

        $xml .= '</urlset>';

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
