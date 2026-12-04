<?php
/**
 * UpskillsCert — Per-Page SEO Metadata & JSON-LD Helper
 */

function get_page_seo(string $pageKey): array
{
    $defaults = [
        'title' => 'UpskillsCert — Professional Certification Training (Global, USA & India)',
        'description' => 'Practical, instructor-led PMP certification training and 39+ professional courses across the USA, India, Canada, and 30+ countries.',
        'canonical' => SITE_URL . '/',
    ];

    $map = [
        'home' => [
            'title' => 'UpskillsCert — Global Certification Training & PMP® Exam Prep',
            'description' => 'Empowering professionals across the USA, India, Canada, and 30+ countries with live online, classroom, and self-paced certification training.',
            'canonical' => SITE_URL . '/',
        ],
        'pmp-training' => [
            'title' => 'PMP® Certification Training — Live Online & Classroom | UpskillsCert',
            'description' => 'Comprehensive 35+ hour live online and classroom PMP certification exam preparation across US (ET–PT), India (IST), and global batches.',
            'canonical' => SITE_URL . '/pmp-certification-training/',
        ],
        'online-pmp' => [
            'title' => 'Online PMP® Training — Live Interactive Courses | UpskillsCert',
            'description' => 'Join live online PMP training with experienced instructors, mock exams, and flexible weekday & weekend batches worldwide.',
            'canonical' => SITE_URL . '/online-pmp-training/',
        ],
        'pmp-curriculum' => [
            'title' => 'PMP Course Curriculum — Modules & Learning Outcomes | UpskillsCert',
            'description' => 'Explore the complete PMP course curriculum covering People, Process, Business Environment, and Agile/Hybrid approaches.',
            'canonical' => SITE_URL . '/pmp-course-curriculum/',
        ],
        'pmp-schedule' => [
            'title' => 'Training Schedule — USA (ET–PT), India (IST) & Global Batches | UpskillsCert',
            'description' => 'View upcoming live online training batches in Eastern, Central, Mountain, Pacific, and India (IST) time zones.',
            'canonical' => SITE_URL . '/pmp-training-schedule/',
        ],
        'courses' => [
            'title' => 'All Certification Courses | UpskillsCert',
            'description' => 'Explore 39+ certification courses across Project Management, AI, SAFe, Agile, Lean Six Sigma, Cloud, DevOps, and Cybersecurity.',
            'canonical' => SITE_URL . '/courses/',
        ],
        'csa-training' => [
            'title' => 'CSA Certification Training — Agile & Scrum | UpskillsCert',
            'description' => 'Live online Certified ScrumMaster (CSA) training for Agile teams and project leaders globally.',
            'canonical' => SITE_URL . '/csa-certification-training/',
        ],
        'lssgb-training' => [
            'title' => 'Lean Six Sigma Green Belt Training | UpskillsCert',
            'description' => 'Master DMAIC and process improvement with live online Lean Six Sigma Green Belt training.',
            'canonical' => SITE_URL . '/lean-six-sigma-green-belt/',
        ],
        'corporate-training' => [
            'title' => 'Corporate Training Solutions — Global Teams | UpskillsCert',
            'description' => 'Empowering organizations across the USA, India, and worldwide with future-ready corporate certification training.',
            'canonical' => SITE_URL . '/corporate-training/',
        ],
        'about' => [
            'title' => 'About UpskillsCert — Committed to Professionals’ Excellence',
            'description' => 'Learn about UpskillsCert’s vision, mission, and global training approach across the USA, India, Canada, and 30+ countries.',
            'canonical' => SITE_URL . '/about-us/',
        ],
        'trainers' => [
            'title' => 'Our Trainers — Industry Experts & Practitioners | UpskillsCert',
            'description' => 'Meet the experienced project management, SAFe, Agile, and Lean Six Sigma trainers behind UpskillsCert.',
            'canonical' => SITE_URL . '/our-trainers/',
        ],
        'reviews' => [
            'title' => 'Student Reviews & Success Stories | UpskillsCert',
            'description' => 'Read verified student testimonials and certification outcomes from UpskillsCert learners worldwide.',
            'canonical' => SITE_URL . '/student-reviews/',
        ],
        'blog' => [
            'title' => 'PMP® & Career Certification Blog & Guides | UpskillsCert',
            'description' => 'Helpful guides on PMP certification requirements, exam cost, study plans, and career growth.',
            'canonical' => SITE_URL . '/blog/',
        ],
        'contact' => [
            'title' => 'Contact Us — USA, Canada, India & Global Support | UpskillsCert',
            'description' => 'Get in touch with UpskillsCert for course schedules, corporate quotes, trainer enquiries, or advisor callbacks.',
            'canonical' => SITE_URL . '/contact-us/',
        ],
        'privacy-policy' => [
            'title' => 'Privacy Policy | UpskillsCert',
            'description' => 'Privacy Policy for Upskills Certifications LLC (UpskillsCert.com).',
            'canonical' => SITE_URL . '/privacy-policy/',
        ],
        'terms' => [
            'title' => 'Terms & Conditions | UpskillsCert',
            'description' => 'SMS Terms & Conditions for Upskills Certifications LLC (UpskillsCert.com).',
            'canonical' => SITE_URL . '/terms/',
        ],
        'sitemap' => [
            'title' => 'Sitemap — All Courses, Pages & Guides | UpskillsCert',
            'description' => 'Browse all UpskillsCert certification courses, training schedules, company pages, and PMP study guides.',
            'canonical' => SITE_URL . '/sitemap/',
        ],
        '404' => [
            'title' => 'Page Not Found (404) | UpskillsCert',
            'description' => 'The requested page could not be found on UpskillsCert.',
            'canonical' => '',
            'noindex' => true,
        ],
    ];

    return $map[$pageKey] ?? $defaults;
}
