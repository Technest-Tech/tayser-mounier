<?php

namespace App\Models\Concerns;

/**
 * Lightweight per-locale attribute resolution backed by companion columns.
 *
 * The original columns (e.g. `title`, `description`) hold the primary-locale
 * content (Arabic). For every other locale we look for a suffixed sibling
 * column (`title_en`, `description_en`, …) and fall back to the original when
 * that translation hasn't been filled in yet. Nothing is ever deleted — the
 * English columns are purely additive and optional per record.
 */
trait HasTranslations
{
    /**
     * The locale stored in the base (unsuffixed) columns.
     */
    protected function baseLocale(): string
    {
        return 'ar';
    }

    /**
     * Value of an attribute in the current app locale, falling back to the
     * base-locale column when the translation is empty.
     */
    public function localized(string $attribute): mixed
    {
        $locale = app()->getLocale();

        if ($locale !== $this->baseLocale()) {
            $translated = $this->getAttribute("{$attribute}_{$locale}");

            if (filled($translated)) {
                return $translated;
            }
        }

        return $this->getAttribute($attribute);
    }
}
