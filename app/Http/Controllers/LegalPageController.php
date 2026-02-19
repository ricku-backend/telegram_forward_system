<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;

class LegalPageController extends Controller
{
    public function terms()
    {
        $content = SiteSetting::get('legal_terms_content', $this->getDefaultTerms());
        $lastUpdated = SiteSetting::get('legal_terms_updated_at', now()->format('Y-m-d'));

        return view('legal.show', [
            'title' => 'Terms & Conditions',
            'icon' => 'terms',
            'content' => $content,
            'lastUpdated' => $lastUpdated,
            'siteName' => SiteSetting::siteName(),
            'logoUrl' => SiteSetting::logoUrl(),
        ]);
    }

    public function privacy()
    {
        $content = SiteSetting::get('legal_privacy_content', $this->getDefaultPrivacy());
        $lastUpdated = SiteSetting::get('legal_privacy_updated_at', now()->format('Y-m-d'));

        return view('legal.show', [
            'title' => 'Privacy Policy',
            'icon' => 'privacy',
            'content' => $content,
            'lastUpdated' => $lastUpdated,
            'siteName' => SiteSetting::siteName(),
            'logoUrl' => SiteSetting::logoUrl(),
        ]);
    }

    public function getDefaultTerms(): string
    {
        return <<<'HTML'
<h2>1. Acceptance of Terms</h2>
<p>By accessing and using this service, you accept and agree to be bound by the terms and provision of this agreement. If you do not agree to these terms, please do not use our service.</p>

<h2>2. Use of Service</h2>
<p>You agree to use the service only for lawful purposes and in accordance with these Terms. You agree not to use the service in any way that violates any applicable local, national, or international laws or regulations.</p>

<h2>3. User Accounts</h2>
<p>When you create an account with us, you must provide information that is accurate, complete, and current at all times. Failure to do so constitutes a breach of the Terms, which may result in immediate termination of your account.</p>
<p>You are responsible for safeguarding the password that you use to access the service and for any activities or actions under your password.</p>

<h2>4. Intellectual Property</h2>
<p>The service and its original content, features, and functionality are and will remain the exclusive property of the company. The service is protected by copyright, trademark, and other laws.</p>

<h2>5. Termination</h2>
<p>We may terminate or suspend your account immediately, without prior notice or liability, for any reason whatsoever, including without limitation if you breach the Terms. Upon termination, your right to use the service will cease immediately.</p>

<h2>6. Limitation of Liability</h2>
<p>In no event shall the company, nor its directors, employees, partners, agents, suppliers, or affiliates, be liable for any indirect, incidental, special, consequential or punitive damages, including without limitation, loss of profits, data, use, goodwill, or other intangible losses.</p>

<h2>7. Changes to Terms</h2>
<p>We reserve the right, at our sole discretion, to modify or replace these Terms at any time. It is your responsibility to check these Terms periodically for changes. Your continued use of the service following the posting of any changes constitutes acceptance of those changes.</p>

<h2>8. Contact Us</h2>
<p>If you have any questions about these Terms, please contact us through the application.</p>
HTML;
    }

    public function getDefaultPrivacy(): string
    {
        return <<<'HTML'
<h2>1. Information We Collect</h2>
<p>We collect information you provide directly to us, such as when you create an account, use our services, or contact us for support. This includes your name, email address, and any other information you choose to provide.</p>

<h2>2. How We Use Your Information</h2>
<p>We use the information we collect to provide, maintain, and improve our services, to communicate with you, to monitor and analyze trends, and to protect the security of our platform and users.</p>

<h2>3. Data Storage &amp; Security</h2>
<p>We implement appropriate technical and organizational security measures to protect your personal data against unauthorized access, alteration, disclosure, or destruction. All data is encrypted in transit and at rest.</p>

<h2>4. Data Sharing</h2>
<p>We do not sell, trade, or otherwise transfer your personal information to outside parties. This does not include trusted third parties who assist us in operating our service, so long as those parties agree to keep this information confidential.</p>

<h2>5. Telegram Data</h2>
<p>Messages processed through our forwarding service are handled securely. We store message metadata for audit logging purposes. Message content may be temporarily processed but is not permanently stored unless explicitly configured by an administrator.</p>

<h2>6. Cookies</h2>
<p>We use cookies to maintain session state and remember your preferences (such as dark mode and theme settings). These are essential cookies required for the service to function properly.</p>

<h2>7. Your Rights</h2>
<p>You have the right to access, update, or delete your personal information at any time through your profile settings. You may also request a complete deletion of your account and all associated data.</p>

<h2>8. Changes to This Policy</h2>
<p>We may update this Privacy Policy from time to time. We will notify you of any changes by updating the "Last Updated" date at the top of this page.</p>

<h2>9. Contact Us</h2>
<p>If you have any questions about this Privacy Policy, please contact us through the application.</p>
HTML;
    }
}