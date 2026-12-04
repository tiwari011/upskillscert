<?php
/**
 * UpskillsCert — Clean URL Front Controller & Router
 */

// Allow PHP built-in dev server (`php -S localhost:8000 index.php`) to serve static assets
if (php_sapi_name() === 'cli-server') {
    $reqPath = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    if (preg_match('#^/(config|includes|partials|pages)/|^/forms/(google-sheets|mailer)\.php$#', $reqPath)) {
        http_response_code(403);
        exit('Forbidden');
    }
    $staticFile = __DIR__ . $reqPath;
    if (is_file($staticFile)) {
        return false;
    }
}

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/sanity-client.php';
require_once __DIR__ . '/includes/portable-text.php';
require_once __DIR__ . '/includes/seo.php';

$route = current_route();

if ($route === 'sitemap.xml') {
    header('Content-Type: application/xml; charset=UTF-8');
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    $staticPaths = [
        ['/', '1.0'],
        ['/pmp-certification-training/', '0.9'],
        ['/online-pmp-training/', '0.9'],
        ['/pmp-course-curriculum/', '0.8'],
        ['/pmp-training-schedule/', '0.8'],
        ['/courses/', '0.9'],
        ['/csa-certification-training/', '0.7'],
        ['/lean-six-sigma-green-belt/', '0.7'],
        ['/corporate-training/', '0.8'],
        ['/about-us/', '0.6'],
        ['/our-trainers/', '0.7'],
        ['/student-reviews/', '0.7'],
        ['/blog/', '0.8'],
        ['/contact-us/', '0.8'],
        ['/privacy-policy/', '0.4'],
        ['/terms/', '0.4'],
    ];
    foreach ($staticPaths as [$path, $prio]) {
        echo '  <url><loc>' . htmlspecialchars(SITE_URL . $path, ENT_XML1, 'UTF-8') . '</loc><priority>' . $prio . '</priority></url>' . "\n";
    }
    foreach (get_courses() as $courseItem) {
        $cSlug = trim((string) ($courseItem['slug'] ?? ''));
        if ($cSlug === '') continue;
        echo '  <url><loc>' . htmlspecialchars(SITE_URL . '/courses/' . rawurlencode($cSlug) . '/', ENT_XML1, 'UTF-8') . '</loc><priority>0.8</priority></url>' . "\n";
    }
    foreach (get_blog_posts() as $postItem) {
        $bSlug = trim((string) ($postItem['slug'] ?? ''));
        if ($bSlug === '') continue;
        echo '  <url><loc>' . htmlspecialchars(SITE_URL . '/blog/' . rawurlencode($bSlug) . '/', ENT_XML1, 'UTF-8') . '</loc><priority>0.7</priority></url>' . "\n";
    }
    echo '</urlset>';
    exit;
}

$routes = [
    ''                           => ['file' => 'home.php',               'seo' => 'home'],
    'pmp-certification-training' => ['file' => 'pmp-training.php',       'seo' => 'pmp-training'],
    'online-pmp-training'        => ['file' => 'online-pmp.php',         'seo' => 'online-pmp'],
    'pmp-course-curriculum'      => ['file' => 'pmp-curriculum.php',     'seo' => 'pmp-curriculum'],
    'pmp-training-schedule'      => ['file' => 'pmp-schedule.php',       'seo' => 'pmp-schedule'],
    'courses'                    => ['file' => 'courses.php',            'seo' => 'courses'],
    'csa-certification-training' => ['file' => 'csa-training.php',       'seo' => 'csa-training'],
    'lean-six-sigma-green-belt'  => ['file' => 'lssgb-training.php',     'seo' => 'lssgb-training'],
    'corporate-training'         => ['file' => 'corporate-training.php', 'seo' => 'corporate-training'],
    'about-us'                   => ['file' => 'about.php',              'seo' => 'about'],
    'our-trainers'               => ['file' => 'trainers.php',           'seo' => 'trainers'],
    'student-reviews'            => ['file' => 'reviews.php',            'seo' => 'reviews'],
    'blog'                       => ['file' => 'blog.php',               'seo' => 'blog'],
    'contact-us'                 => ['file' => 'contact.php',            'seo' => 'contact'],
    'privacy-policy'             => ['file' => 'privacy-policy.php',     'seo' => 'privacy-policy'],
    'terms'                      => ['file' => 'terms.php',              'seo' => 'terms'],
    'sitemap'                    => ['file' => 'sitemap.php',            'seo' => 'sitemap'],
];

if (isset($routes[$route])) {
    $pageKey = $routes[$route]['seo'];
    $seo = get_page_seo($pageKey);
    $pageFile = __DIR__ . '/pages/' . $routes[$route]['file'];
} elseif (str_starts_with($route, 'blog/')) {
    $slug = rawurldecode(trim(substr($route, 5), '/'));
    $blogPosts = get_blog_posts();
    $matchedPost = null;
    foreach ($blogPosts as $post) {
        if ($post['slug'] === $slug) {
            $matchedPost = $post;
            break;
        }
    }
    if ($matchedPost) {
        $seo = [
            'title' => !empty($matchedPost['seoTitle']) ? $matchedPost['seoTitle'] : ($matchedPost['title'] . ' | UpskillsCert Blog'),
            'description' => !empty($matchedPost['seoDescription']) ? $matchedPost['seoDescription'] : ($matchedPost['excerpt'] ?? ''),
            'canonical' => SITE_URL . '/blog/' . $matchedPost['slug'] . '/',
            'image' => !empty($matchedPost['coverImageUrl']) ? ($matchedPost['coverImageUrl'] . '?auto=format&w=1200&fm=webp') : '',
            'ogType' => 'article',
        ];
        $pageFile = __DIR__ . '/pages/blog-post.php';
    } else {
        http_response_code(404);
        $seo = get_page_seo('404');
        $pageFile = __DIR__ . '/pages/404.php';
    }
} elseif (str_starts_with($route, 'courses/')) {
    $courseSlug = rawurldecode(trim(substr($route, 8), '/'));
    $allCourses = get_courses();
    $matchedCourse = null;
    foreach ($allCourses as $courseItem) {
        if (strtolower((string) ($courseItem['slug'] ?? '')) === strtolower($courseSlug)) {
            $matchedCourse = $courseItem;
            break;
        }
    }
    if ($matchedCourse) {
        $seo = [
            'title' => $matchedCourse['title'] . ' | UpskillsCert',
            'description' => $matchedCourse['description'] ?? '',
            'canonical' => SITE_URL . '/courses/' . $matchedCourse['slug'] . '/',
            'image' => !empty($matchedCourse['headerImageUrl']) ? ($matchedCourse['headerImageUrl'] . '?auto=format&w=1200&fm=webp') : '',
        ];
        $pageFile = __DIR__ . '/pages/course-detail.php';
    } else {
        http_response_code(404);
        $seo = get_page_seo('404');
        $pageFile = __DIR__ . '/pages/404.php';
    }
} else {
    http_response_code(404);
    $seo = get_page_seo('404');
    $pageFile = __DIR__ . '/pages/404.php';
}

$settings = get_site_settings();

require __DIR__ . '/partials/layout/head.php';
require __DIR__ . '/partials/layout/topbar.php';
require __DIR__ . '/partials/layout/navbar.php';
require __DIR__ . '/partials/layout/mobile-menu.php';
require $pageFile;
require __DIR__ . '/partials/layout/footer.php';
