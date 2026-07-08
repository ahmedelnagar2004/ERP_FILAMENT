<?php

namespace Modules\Pages\Enums;

use Filament\Support\Contracts\HasLabel;

enum PageEnum: string implements HasLabel
{
    case AboutUs = 'about-us';
    case PrivacyPolicy = 'privacy-policy';
    case TermsAndConditions = 'terms-and-conditions';
    case Faq = 'faq';
    case ContactUs = 'contact-us';

    public function getLabel(): string
    {
        return __(match ($this) {
            self::AboutUs => __('AboutUs'),
            self::PrivacyPolicy => __('PrivacyPolicy'),
            self::TermsAndConditions => __('TermsAndConditions'),
            self::Faq => __('Faq'),
            self::ContactUs => __('ContactUs'),
        });
    }

    /**
     * Default seed titles per locale.
     *
     * @return array{ar: string, en: string}
     */
    public function defaultTitle(): array
    {
        return match ($this) {
            self::AboutUs => ['ar' => 'من نحن', 'en' => 'About Us'],
            self::PrivacyPolicy => ['ar' => 'سياسة الخصوصية', 'en' => 'Privacy Policy'],
            self::TermsAndConditions => ['ar' => 'الشروط والأحكام', 'en' => 'Terms & Conditions'],
            self::Faq => ['ar' => 'الأسئلة الشائعة', 'en' => 'FAQ'],
            self::ContactUs => ['ar' => 'تواصل معنا', 'en' => 'Contact Us'],
        };
    }
}
