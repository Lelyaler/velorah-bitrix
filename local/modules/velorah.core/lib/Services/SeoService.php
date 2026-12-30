<?php

declare(strict_types=1);

namespace Velorah\Core\Services;

/**
 * Technical SEO & Schema.org JSON-LD generator for 1C-Bitrix D7 pages.
 */
final class SeoService
{
    /**
     * @param array<string, mixed> $meta
     */
    public static function renderHeadTags(array $meta = []): string
    {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8095';
        $origin = $scheme . '://' . $host;

        $switch = LocaleService::getSwitchUrls();
        $canonical = $origin . ($switch['lang'] === 'en' ? $switch['en_url'] : $switch['ru_url']);
        $title = (string) ($meta['title'] ?? 'VELORAH — Independent Digital Atelier');
        $desc = (string) ($meta['description'] ?? LocaleService::t('hero_desc'));
        $type = (string) ($meta['schema_type'] ?? 'WebPage');
        $ogLocale = LocaleService::t('og_locale');

        $out = [];
        $out[] = '<link rel="canonical" href="' . htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8') . '">';
        $out[] = '<link rel="alternate" hreflang="ru" href="' . htmlspecialchars($origin . $switch['ru_url'], ENT_QUOTES, 'UTF-8') . '">';
        $out[] = '<link rel="alternate" hreflang="en" href="' . htmlspecialchars($origin . $switch['en_url'], ENT_QUOTES, 'UTF-8') . '">';
        $out[] = '<link rel="alternate" hreflang="x-default" href="' . htmlspecialchars($origin . $switch['ru_url'], ENT_QUOTES, 'UTF-8') . '">';
        $out[] = '<meta property="og:type" content="' . ($type === 'Article' ? 'article' : 'website') . '">';
        $out[] = '<meta property="og:title" content="' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '">';
        $out[] = '<meta property="og:description" content="' . htmlspecialchars($desc, ENT_QUOTES, 'UTF-8') . '">';
        $out[] = '<meta property="og:url" content="' . htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8') . '">';
        $out[] = '<meta property="og:locale" content="' . htmlspecialchars($ogLocale, ENT_QUOTES, 'UTF-8') . '">';

        $schemas = [];
        if ($type === 'Home') {
            $schemas[] = [
                '@context' => 'https://schema.org',
                '@type' => 'Organization',
                'name' => 'VELORAH Digital Atelier',
                'url' => $origin . '/',
                'email' => 'director@velorah.studio',
                'description' => $desc,
            ];
        } elseif ($type === 'CreativeWork' && !empty($meta['case'])) {
            $c = $meta['case'];
            $schemas[] = [
                '@context' => 'https://schema.org',
                '@type' => 'CreativeWork',
                'name' => $c['title'],
                'description' => $c['preview'],
                'datePublished' => (string) ($c['year'] ?? '2026'),
                'creator' => ['@type' => 'Organization', 'name' => 'VELORAH Digital Atelier'],
                'url' => $canonical,
            ];
        } elseif ($type === 'Service' && !empty($meta['service'])) {
            $s = $meta['service'];
            $schemas[] = [
                '@context' => 'https://schema.org',
                '@type' => 'Service',
                'name' => $s['title'],
                'description' => $s['preview'],
                'provider' => ['@type' => 'Organization', 'name' => 'VELORAH Digital Atelier'],
                'offers' => [
                    '@type' => 'Offer',
                    'priceCurrency' => 'USD',
                    'price' => (string) ($s['price_from'] ?? 4800),
                ],
            ];
        } elseif ($type === 'Article' && !empty($meta['article'])) {
            $a = $meta['article'];
            $schemas[] = [
                '@context' => 'https://schema.org',
                '@type' => 'Article',
                'headline' => $a['title'],
                'description' => $a['preview'],
                'author' => ['@type' => 'Person', 'name' => $a['author']],
                'publisher' => ['@type' => 'Organization', 'name' => 'VELORAH Digital Atelier'],
                'datePublished' => $a['date'],
                'mainEntityOfPage' => $canonical,
            ];
        }

        if (!empty($meta['breadcrumbs']) && is_array($meta['breadcrumbs']) && count($meta['breadcrumbs']) > 1) {
            $items = [];
            $pos = 1;
            foreach ($meta['breadcrumbs'] as $crumb) {
                $items[] = [
                    '@type' => 'ListItem',
                    'position' => $pos++,
                    'name' => $crumb['title'],
                    'item' => $origin . $crumb['url'],
                ];
            }
            $schemas[] = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => $items,
            ];
        }

        foreach ($schemas as $schema) {
            $json = json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
            if ($json !== false) {
                $out[] = "<script type=\"application/ld+json\">\n{$json}\n</script>";
            }
        }

        return implode("\n  ", $out);
    }
}
