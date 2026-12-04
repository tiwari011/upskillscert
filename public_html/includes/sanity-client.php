<?php
/**
 * UpskillsCert — Sanity CMS Client (PHP + Local Cache + Safe Defaults)
 * Queries Sanity's CDN HTTP API via GROQ when SANITY_PROJECT_ID is configured.
 * Falls back to clean placeholder content until Sanity is connected.
 */

function sanity_query(string $groq, string $cacheKey): array
{
    if (empty(SANITY_PROJECT_ID)) {
        return [];
    }

    $cacheDir = __DIR__ . '/../config/cache';
    if (!is_dir($cacheDir)) {
        @mkdir($cacheDir, 0755, true);
    }

    $cacheFile = $cacheDir . '/' . preg_replace('/[^a-zA-Z0-9_-]/', '', $cacheKey) . '.json';
    if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < SANITY_CACHE_TTL) {
        $cached = json_decode((string) file_get_contents($cacheFile), true);
        if (is_array($cached)) {
            return $cached;
        }
    }

    $url = sprintf(
        'https://%s.apicdn.sanity.io/v%s/data/query/%s?query=%s',
        rawurlencode(SANITY_PROJECT_ID),
        SANITY_API_VERSION,
        rawurlencode(SANITY_DATASET),
        rawurlencode($groq)
    );

    $response = false;
    $httpCode = 0;

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 6,
            CURLOPT_SSL_VERIFYPEER => (ENVIRONMENT === 'production'),
        ]);
        $response = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
    } elseif (in_array('https', stream_get_wrappers(), true)) {
        $ctx = stream_context_create(['http' => ['timeout' => 6, 'ignore_errors' => true]]);
        $response = @file_get_contents($url, false, $ctx);
        $httpCode = $response !== false ? 200 : 0;
    }

    if ($httpCode === 200 && $response) {
        $decoded = json_decode($response, true);
        if (isset($decoded['result']) && is_array($decoded['result'])) {
            @file_put_contents($cacheFile, json_encode($decoded['result']));
            return $decoded['result'];
        }
    }

    return [];
}

function get_site_settings(): array
{
    $defaults = [
        'phone' => '',
        'phoneCanada' => '',
        'phoneIndia' => '',
        'email' => '',
        'supportEmail' => '',
        'addressUsa' => '',
        'addressIndia' => '',
        'hours' => '',
        'heroHeadline' => '',
        'heroSubtext' => '',
        'pmiDisclaimer' => '',
        'trustLogos' => [],
        'stats' => [],
    ];
    $data = sanity_query('*[_type == "siteSettings"][0]', 'site_settings');
    return is_array($data) ? array_merge($defaults, $data) : $defaults;
}

function get_courses(): array
{
    return sanity_query('*[_type == "course"] | order(order asc){..., "slug": slug.current, "headerImageUrl": headerImage.asset->url}', 'courses');
}

function get_batches(): array
{
    return sanity_query('*[_type == "batch"] | order(order asc)', 'batches');
}

function get_curriculum_modules(): array
{
    return sanity_query('*[_type == "curriculumModule"] | order(number asc)', 'curriculum');
}

function get_trainers(): array
{
    return sanity_query('*[_type == "trainer"] | order(order asc){..., "photoUrl": photo.asset->url}', 'trainers');
}

function get_reviews(): array
{
    return sanity_query('*[_type == "review"] | order(order asc)', 'reviews');
}

/**
 * Combine standalone Student Reviews with all Course-Specific Reviews from Sanity.
 */
function get_all_reviews_combined(): array
{
    $combined = get_reviews();
    $courses = get_courses();
    foreach ($courses as $course) {
        if (empty($course['reviews']) || !is_array($course['reviews'])) {
            continue;
        }
        $courseTitle = (string) ($course['shortTitle'] ?? ($course['title'] ?? ''));
        foreach ($course['reviews'] as $rev) {
            if (empty($rev['name']) || empty($rev['text'])) {
                continue;
            }
            $loc = trim((string) ($rev['country'] ?? ''));
            $roleLabel = trim(($loc !== '' ? $loc . ' · ' : '') . $courseTitle);
            $combined[] = [
                'name' => $rev['name'],
                'initials' => strtoupper(substr((string) $rev['name'], 0, 2)),
                'role' => $roleLabel,
                'rating' => (int) ($rev['rating'] ?? 5),
                'text' => $rev['text'],
            ];
        }
    }
    return $combined;
}

function get_faqs(): array
{
    return sanity_query('*[_type == "faq"] | order(order asc)', 'faqs');
}

function get_blog_posts(): array
{
    $groq = '*[_type == "blogPost"] | order(publishedAt desc){
        ...,
        "slug": slug.current,
        "coverImageUrl": coverImage.asset->url,
        "coverImageAlt": coverImage.alt,
        "authorPhotoUrl": authorPhoto.asset->url,
        body[]{
            ...,
            _type == "image" => {
                ...,
                "url": asset->url
            }
        }
    }';
    return sanity_query($groq, 'blog_posts');
}
