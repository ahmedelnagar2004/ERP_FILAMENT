<?php

namespace Modules\Core\Support\Concerns;

use Illuminate\Support\Str;
use UnitEnum;

/**
 * Translates a Filament resource's labels through the JSON lang files.
 *
 * The lookup keys are the English strings themselves (model name, plural,
 * navigation label/group), so adding a resource only requires adding its
 * English strings as keys in lang/ar.json.
 */
trait TranslatableResource
{
    public static function getModelLabel(): string
    {
        return __(static::$modelLabel ?? Str::headline(class_basename(static::getModel())));
    }

    public static function getPluralModelLabel(): string
    {
        return __(static::$pluralModelLabel ?? Str::plural(Str::headline(class_basename(static::getModel()))));
    }

    public static function getNavigationLabel(): string
    {
        return filled(static::$navigationLabel)
            ? __(static::$navigationLabel)
            : static::getPluralModelLabel();
    }

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return is_string(static::$navigationGroup)
            ? __(static::$navigationGroup)
            : static::$navigationGroup;
    }
}
