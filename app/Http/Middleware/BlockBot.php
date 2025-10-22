<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Closure;
class BlockBot
{
    public function handle(Request $request, Closure $next)
    {
        if ($this->isBot($request)) {
            return response('Bots are not allowed', 403);
        }

        return $next($request);
    }

    private function isBot(Request $request) :bool
    {
        $userAgent = $request->header('User-Agent');

        $botUserAgents = [
            'Googlebot',        // Google's web crawler
            'Bingbot',          // Microsoft's Bing search engine crawler
            'Slurp',            // Yahoo's crawler
            'DuckDuckBot',      // DuckDuckGo's web crawler
            'Baiduspider',      // Baidu's web crawler
            'YandexBot',        // Yandex's web crawler
            'Sogou',            // Sogou's web crawler
            'Exabot',           // France's Exalead search engine crawler
            'facebot',          // Facebook's crawler for social media previews
            'ia_archiver',      // Alexa's web crawler / Wayback Machine
            'LinkedInBot',      // LinkedIn's bot
            'MJ12bot',          // Distributed crawler project
            'AhrefsBot',        // Ahrefs SEO bot
            'SemrushBot',       // SEMrush SEO bot
            'DotBot',           // Moz SEO bot
            'UptimeRobot',      // Uptime monitoring bot
            'PingdomBot',       // Pingdom's monitoring bot
            'Applebot',         // Apple's crawler for Siri and Spotlight
            'SEMrushBot',       // SEMrush SEO bot
            'SEOkicks',         // SEOkicks SEO analysis bot
            'ZoominfoBot',      // ZoomInfo data gathering bot
            'BLEXBot',          // BLEX SEO bot
            'Qwantify',         // Qwant search engine bot
            'Bytespider',       // ByteDance's data gathering bot
            'Cliqzbot',         // Cliqz search engine bot
            'MegaIndex',        // Russian SEO tool bot
            'SeznamBot',        // Czech search engine bot
            'LinkpadBot',       // SEO tool bot
            'SpamBot',          // Generic spam bot
            'BlackWidow',       // Web scraping tool
            'HTTrack',          // Offline site downloader
            'Wget',             // Command-line downloader tool
            'Python-urllib',    // Python-based scraping client
            'libwww-perl',      // Perl-based scraping tool
            'Scrapy'            // Python scraping framework
        ];


        foreach ($botUserAgents as $bot) {
            if (stripos($userAgent, $bot) !== false) {
                return true;
            }
        }

        return false;
    }
}
