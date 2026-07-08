<?php

namespace Modules\Core\Support\Concerns;

/**
 * For notification classes whose title/body are stored in both locales.
 * Accepts either a plain string (used for every locale) or an array
 * like ['ar' => '...', 'en' => '...'].
 */
trait HasBilingualContent
{
    /**
     * @return array<string, string>
     */
    protected function toTranslations(string|array $value): array
    {
        if (is_string($value)) {
            return ['ar' => $value, 'en' => $value];
        }

        return $value;
    }

    protected function translated(string|array $value, ?string $locale = null): string
    {
        if (is_string($value)) {
            return $value;
        }

        $locale ??= app()->getLocale();

        return $value[$locale]
            ?? $value[config('app.fallback_locale', 'en')]
            ?? (string) reset($value);
    }
}
