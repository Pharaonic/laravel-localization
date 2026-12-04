<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Localization\Exceptions;

use InvalidArgumentException;
use Pharaonic\Laravel\Localization\Support\MessageTranslator;

/**
 * A locale that is not in `localization.supported` was given explicitly.
 */
final class UnsupportedLocaleException extends InvalidArgumentException
{
    /**
     * @param  list<string>  $supported
     */
    public static function make(string $locale, array $supported): self
    {
        return new self(MessageTranslator::get('locale_unsupported', [
            'locale' => mb_substr($locale, 0, 64),
            'supported' => implode(', ', $supported),
        ]));
    }
}
