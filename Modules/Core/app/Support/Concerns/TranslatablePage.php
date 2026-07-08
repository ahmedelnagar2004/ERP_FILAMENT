<?php

namespace Modules\Core\Support\Concerns;

use Illuminate\Support\Str;
use UnitEnum;

/**
 * Translates a Filament page's navigation label, title, and group through
 * the JSON lang files, using the English strings as lookup keys.
 */
trait TranslatablePage
{
    public static function getNavigationLabel(): string
    {
        return __(static::$navigationLabel
            ?? static::$title
            ?? Str::headline(class_basename(static::class)));
    }

    public function getTitle(): string
    {
        return static::getNavigationLabel();
    }

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return is_string(static::$navigationGroup)
            ? __(static::$navigationGroup)
            : static::$navigationGroup;
    }
}
