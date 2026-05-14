<?php
declare(strict_types=1);

namespace App\Core;

final class View
{
    /** @param array<string, mixed> $data */
    public static function render(string $page, array $data = []): void
    {
        $title = (string)($data['title'] ?? 'Cakeouflage');
        $layout = (string)($data['layout'] ?? 'public');
        $breadcrumbs = $data['breadcrumbs'] ?? [];
        $brand = [
            'name' => Env::get('BAKERY_NAME', 'Cakeouflage'),
            'tagline' => Env::get('BAKERY_TAGLINE', 'We bake sweet wonderful happy memories'),
        ];
        $csrfToken = Csrf::token();
        $siteConfig = [
            'navLinks' => [
                ['label' => 'Home', 'href' => '/'],
                ['label' => 'Shop', 'href' => '/shop'],
                ['label' => 'Course', 'href' => '/course'],
                ['label' => 'B2B', 'href' => '/b2b'],
                ['label' => 'Contact', 'href' => '/contact'],
            ],
            'footerLinks' => [
                ['label' => 'Privacy Policy', 'href' => 'http://localhost/Cakeouflage-E-commerce/privacy-policy']
              //  ['label' => 'Terms', 'href' => '/terms'],
             //   ['label' => 'Shipping', 'href' => '/shipping-info'],
              //  ['label' => 'FAQ', 'href' => '/faq'],
            ],
            'contact' => [
                'phone' => Env::get('SUPPORT_PHONE', '+91 96735 65935'),
                'email' => Env::get('SUPPORT_EMAIL', 'cakeouflage@gmail.com'),
                'city' => Env::get('BAKERY_CITY', 'Nashik'),
            ],
        ];

        // Inject DB-driven navigation tree for header/mobile-menu partials
        try {
            $navTree = \App\Services\CategoryService::getNavTree();
        } catch (\Throwable $e) {
            $navTree = [];
            // DB unavailable locally — menu will be empty until connected to StackCP
        }

        extract($data, EXTR_SKIP);

        include __DIR__ . '/../Views/partials/head.php';

        if ($layout === 'public') {
            include __DIR__ . '/../Views/partials/header.php';
            include __DIR__ . '/../Views/partials/mobile-menu.php';
            include __DIR__ . '/../Views/partials/breadcrumb.php';
        } elseif ($layout === 'admin') {
            include __DIR__ . '/../Views/partials/admin-shell-start.php';
            include __DIR__ . '/../Views/partials/admin-sidebar.php';
            include __DIR__ . '/../Views/partials/admin-topbar.php';
        } elseif ($layout === 'admin-auth') {
            include __DIR__ . '/../Views/partials/admin-auth-start.php';
        }

        $viewPath = __DIR__ . '/../Views/pages/' . $page . '.php';
        if (is_file($viewPath)) {
            include $viewPath;
        } else {
            include __DIR__ . '/../Views/errors/404.php';
        }

        if ($layout === 'public') {
            include __DIR__ . '/../Views/partials/footer.php';
        } elseif ($layout === 'admin') {
            include __DIR__ . '/../Views/partials/admin-shell-end.php';
        } elseif ($layout === 'admin-auth') {
            include __DIR__ . '/../Views/partials/admin-auth-end.php';
        }

        include __DIR__ . '/../Views/partials/scripts.php';
    }
}
