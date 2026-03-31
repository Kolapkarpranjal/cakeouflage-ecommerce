<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;

final class WebController
{
    public function home(): void
    {
        View::render('home', ['title' => 'Cakeouflage | Premium Bakery']);
    }

    public function shop(): void
    {
        View::render('shop', ['title' => 'Shop Cakes', 'breadcrumbs' => [['label' => 'Shop']]]);
    }

    public function course(): void
    {
        View::render('course', ['title' => 'Cake Making Course', 'breadcrumbs' => [['label' => 'Course']]]);
    }

    public function b2b(): void
    {
        View::render('b2b', ['title' => 'Corporate & Bulk Orders', 'breadcrumbs' => [['label' => 'B2B']]]);
    }

    public function contact(): void
    {
        View::render('contact', ['title' => 'Contact', 'breadcrumbs' => [['label' => 'Contact']]]);
    }

    public function login(): void
    {
        View::render('login', ['title' => 'Login', 'breadcrumbs' => [['label' => 'Login']]]);
    }

    public function forgotPassword(): void
    {
        View::render('forgot-password', [
            'title' => 'Forgot Password',
            'breadcrumbs' => [['label' => 'Forgot Password']],
            'pageTitle' => 'Forgot Password',
        ]);
    }

    public function resetPassword(): void
    {
        View::render('reset-password', [
            'title' => 'Reset Password',
            'breadcrumbs' => [['label' => 'Reset Password']],
            'pageTitle' => 'Reset Password',
        ]);
    }

    public function register(): void
    {
        View::render('register', ['title' => 'Register', 'breadcrumbs' => [['label' => 'Register']]]);
    }

    public function faq(): void
    {
        View::render('faq', ['title' => 'FAQ', 'breadcrumbs' => [['label' => 'FAQ']]]);
    }

    public function privacy(): void
    {
        View::render('privacy', ['title' => 'Privacy Policy', 'breadcrumbs' => [['label' => 'Privacy Policy']]]);
    }

    public function terms(): void
    {
        View::render('terms', ['title' => 'Terms', 'breadcrumbs' => [['label' => 'Terms']]]);
    }

    public function shipping(): void
    {
        View::render('shipping', ['title' => 'Shipping & Delivery', 'breadcrumbs' => [['label' => 'Shipping']]]);
    }

    public function category(string $slug): void
    {
        View::render('placeholder', [
            'title' => 'Category',
            'breadcrumbs' => [['label' => 'Category']],
            'pageTitle' => 'Category',
            'pagePath' => '/category/' . $slug,
        ]);
    }

    public function product(string $slug): void
    {
        View::render('product', [
            'title' => 'Product Detail',
            'breadcrumbs' => [['label' => 'Product Detail']],
            'productSlug' => $slug,
        ]);
    }

    public function cart(): void
    {
        View::render('cart', [
            'title' => 'Cart',
            'breadcrumbs' => [['label' => 'Cart']],
        ]);
    }

    public function checkout(): void
    {
        View::render('checkout', [
            'title' => 'Checkout',
            'breadcrumbs' => [['label' => 'Checkout']],
        ]);
    }

    public function account(): void
    {
        View::render('account', [
            'title' => 'My Account',
            'breadcrumbs' => [['label' => 'My Account']],
        ]);
    }

    public function orders(): void
    {
        View::render('orders', [
            'title' => 'Order History',
            'breadcrumbs' => [['label' => 'Order History']],
        ]);
    }

    public function wishlist(): void
    {
        View::render('wishlist', [
            'title' => 'Wishlist',
            'breadcrumbs' => [['label' => 'Wishlist']],
        ]);
    }

    public function about(): void
    {
        View::render('about', [
            'title' => 'About Us',
            'breadcrumbs' => [['label' => 'About Us']],
        ]);
    }

    public function courseDetail(string $slug): void
    {
        View::render('placeholder', [
            'title' => 'Course Detail',
            'breadcrumbs' => [['label' => 'Course Detail']],
            'pageTitle' => 'Course Detail',
            'pagePath' => '/course/' . $slug,
        ]);
    }

    public function adminLogin(): void
    {
        if ($this->hasAdminSession()) {
            header('Location: /admin/dashboard');
            return;
        }

        View::render('admin-login', [
            'title' => 'Admin Login',
            'layout' => 'admin-auth',
        ]);
    }

    public function adminDashboard(): void
    {
        if (!$this->hasAdminSession()) {
            header('Location: /admin/login');
            return;
        }

        View::render('admin-dashboard', [
            'title' => 'Admin Dashboard',
            'layout' => 'admin',
            'adminTitle' => 'Dashboard',
            'adminSubtitle' => 'Retail and B2B operations overview',
        ]);
    }

    public function adminProducts(): void
    {
        if (!$this->hasAdminSession()) {
            header('Location: /admin/login');
            return;
        }

        View::render('admin-products', [
            'title' => 'Product Management',
            'layout' => 'admin',
            'adminTitle' => 'Products',
            'adminSubtitle' => 'Create and manage catalog products and pricing variants',
        ]);
    }

    public function adminCategories(): void
    {
        if (!$this->hasAdminSession()) {
            header('Location: /admin/login');
            return;
        }

        View::render('admin-categories', [
            'title' => 'Category Management',
            'layout' => 'admin',
            'adminTitle' => 'Categories',
            'adminSubtitle' => 'Manage parent collections and subcategories',
        ]);
    }

    public function adminBulkImport(): void
    {
        if (!$this->hasAdminSession()) {
            header('Location: /admin/login');
            return;
        }

        View::render('admin-bulk-import', [
            'title' => 'Bulk Import',
            'layout' => 'admin',
            'adminTitle' => 'Bulk Product Import',
            'adminSubtitle' => 'Upload CSV, validate rows, and inspect failed logs',
        ]);
    }

    public function adminMedia(): void
    {
        if (!$this->hasAdminSession()) {
            header('Location: /admin/login');
            return;
        }

        View::render('admin-media', [
            'title' => 'Media Manager',
            'layout' => 'admin',
            'adminTitle' => 'Media Manager',
            'adminSubtitle' => 'Upload, compress, and organize product images',
        ]);
    }

    public function adminOrders(): void
    {
        if (!$this->hasAdminSession()) {
            header('Location: /admin/login');
            return;
        }

        View::render('admin-orders', [
            'title' => 'Order Management',
            'layout' => 'admin',
            'adminTitle' => 'Orders',
            'adminSubtitle' => 'Track retail and custom fulfilment updates',
        ]);
    }

    public function adminFinanceDashboard(): void
    {
        if (!$this->hasAdminSession()) {
            header('Location: /admin/login');
            return;
        }

        View::render('admin-finance-dashboard', [
            'title' => 'Finance Dashboard',
            'layout' => 'admin',
            'adminTitle' => 'Finance Dashboard',
            'adminSubtitle' => 'Receivables, overdue invoices, and payment verification overview',
        ]);
    }

    public function adminInvoices(): void
    {
        if (!$this->hasAdminSession()) {
            header('Location: /admin/login');
            return;
        }

        View::render('admin-invoices', [
            'title' => 'Invoice Management',
            'layout' => 'admin',
            'adminTitle' => 'Invoices',
            'adminSubtitle' => 'Track invoice status, payment proofs, and manual settlements',
        ]);
    }

    public function adminComms(): void
    {
        if (!$this->hasAdminSession()) {
            header('Location: /admin/login');
            return;
        }

        View::render('admin-communications', [
            'title' => 'Communication Settings',
            'layout' => 'admin',
            'adminTitle' => 'Communication Hub',
            'adminSubtitle' => 'SMTP, WhatsApp, templates, logs, and resend workflow',
        ]);
    }

    public function adminWhatsAppMeta(): void
    {
        if (!$this->hasAdminSession()) {
            header('Location: /admin/login');
            return;
        }

        View::render('admin-whatsapp-meta', [
            'title' => 'Meta Integration',
            'layout' => 'admin',
            'adminTitle' => 'Meta WhatsApp Integration',
            'adminSubtitle' => 'WABA connection, status sync, and approval dashboard',
        ]);
    }

    public function adminWhatsAppTemplates(): void
    {
        if (!$this->hasAdminSession()) {
            header('Location: /admin/login');
            return;
        }

        View::render('admin-whatsapp-templates', [
            'title' => 'WhatsApp Template Management',
            'layout' => 'admin',
            'adminTitle' => 'WhatsApp Templates',
            'adminSubtitle' => 'Draft builder, preview, approval, and test send',
        ]);
    }

    public function adminWhatsAppMappings(): void
    {
        if (!$this->hasAdminSession()) {
            header('Location: /admin/login');
            return;
        }

        View::render('admin-whatsapp-mappings', [
            'title' => 'WhatsApp Template Mapping',
            'layout' => 'admin',
            'adminTitle' => 'Template Mapping',
            'adminSubtitle' => 'Map approved templates to live business events',
        ]);
    }

    public function adminWhatsAppLogs(): void
    {
        if (!$this->hasAdminSession()) {
            header('Location: /admin/login');
            return;
        }

        View::render('admin-whatsapp-logs', [
            'title' => 'WhatsApp Logs & Monitoring',
            'layout' => 'admin',
            'adminTitle' => 'WhatsApp Logs',
            'adminSubtitle' => 'Sync logs, approval logs, send logs, failed queue, and usage report',
        ]);
    }

    public function adminAutomation(): void
    {
        if (!$this->hasAdminSession()) {
            header('Location: /admin/login');
            return;
        }

        View::render('admin-automation', [
            'title' => 'Automation Rules',
            'layout' => 'admin',
            'adminTitle' => 'Automation & Reminders',
            'adminSubtitle' => 'Manage trigger rules, reminders, and queue monitor',
        ]);
    }

    public function adminBirthdays(): void
    {
        if (!$this->hasAdminSession()) {
            header('Location: /admin/login');
            return;
        }

        View::render('admin-birthdays', [
            'title' => 'Upcoming Birthdays',
            'layout' => 'admin',
            'adminTitle' => 'Birthday Pipeline',
            'adminSubtitle' => 'Upcoming DOB reminders and campaign follow-up list',
        ]);
    }

    public function adminCustomers(): void
    {
        if (!$this->hasAdminSession()) {
            header('Location: /admin/login');
            return;
        }

        View::render('admin-customers', [
            'title' => 'Customers',
            'layout' => 'admin',
            'adminTitle' => 'Customers & CRM',
            'adminSubtitle' => 'Profiles, tags, lifecycle markers, and birthday intelligence',
        ]);
    }

    public function adminB2bAccounts(): void
    {
        if (!$this->hasAdminSession()) {
            header('Location: /admin/login');
            return;
        }

        View::render('admin-b2b-accounts', [
            'title' => 'B2B Accounts',
            'layout' => 'admin',
            'adminTitle' => 'B2B Accounts',
            'adminSubtitle' => 'Approvals, pricing tiers, and account health',
        ]);
    }

    public function adminB2bQuotes(): void
    {
        if (!$this->hasAdminSession()) {
            header('Location: /admin/login');
            return;
        }

        View::render('admin-b2b-quotes', [
            'title' => 'B2B Quotes',
            'layout' => 'admin',
            'adminTitle' => 'B2B Quotes',
            'adminSubtitle' => 'Track quote workflows and convert approved quotes to orders',
        ]);
    }

    public function adminB2bOrders(): void
    {
        if (!$this->hasAdminSession()) {
            header('Location: /admin/login');
            return;
        }

        View::render('admin-b2b-orders', [
            'title' => 'B2B Orders',
            'layout' => 'admin',
            'adminTitle' => 'B2B Orders',
            'adminSubtitle' => 'Bulk fulfilment, settlement, and account-level delivery planning',
        ]);
    }

    public function adminContent(): void
    {
        if (!$this->hasAdminSession()) {
            header('Location: /admin/login');
            return;
        }

        View::render('admin-content', [
            'title' => 'Content Pages',
            'layout' => 'admin',
            'adminTitle' => 'Content Management',
            'adminSubtitle' => 'Edit static pages, SEO copy, and policy content',
        ]);
    }

    public function adminBanners(): void
    {
        if (!$this->hasAdminSession()) {
            header('Location: /admin/login');
            return;
        }

        View::render('admin-banners', [
            'title' => 'Banners',
            'layout' => 'admin',
            'adminTitle' => 'Banner Management',
            'adminSubtitle' => 'Homepage, course, and B2B banner placements',
        ]);
    }

    public function adminReports(): void
    {
        if (!$this->hasAdminSession()) {
            header('Location: /admin/login');
            return;
        }

        View::render('admin-reports', [
            'title' => 'Reports',
            'layout' => 'admin',
            'adminTitle' => 'Reports & Monitoring',
            'adminSubtitle' => 'Retail, B2B, finance, and communication performance summary',
        ]);
    }

    private function hasAdminSession(): bool
    {
        return (int)($_SESSION['admin_id'] ?? 0) > 0;
    }

    public function placeholder(): void
    {
        $title = 'Page';
        View::render('placeholder', [
            'title' => $title,
            'breadcrumbs' => [['label' => $title]],
            'pageTitle' => $title,
            'pagePath' => $_SERVER['REQUEST_URI'] ?? '',
        ]);
    }

    private function placeholderPage(string $title): void
    {
        View::render('placeholder', [
            'title' => $title,
            'breadcrumbs' => [['label' => $title]],
            'pageTitle' => $title,
            'pagePath' => $_SERVER['REQUEST_URI'] ?? '',
        ]);
    }
}
