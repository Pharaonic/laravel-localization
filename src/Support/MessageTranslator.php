<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Localization\Support;

use Illuminate\Container\Container;
use Illuminate\Contracts\Translation\Translator;
use Illuminate\Support\Arr;

/**
 * Translates the package's own messages (`localization::messages.*`) in the
 * current locale. Falls back to the bundled English text when the translator
 * is not available yet or the line is missing, so a message is never a bare key.
 *
 * @internal
 */
final class MessageTranslator
{
    public const NAMESPACE = 'localization';

    /**
     * @param  array<string, string|int>  $replace
     */
    public static function get(string $key, array $replace = []): string
    {
        $line = self::NAMESPACE.'::messages.'.$key;
        $container = Container::getInstance();

        if ($container->bound('translator')) {
            $translator = $container->make('translator');

            if ($translator instanceof Translator) {
                $message = $translator->get($line, $replace);

                if (is_string($message) && $message !== $line) {
                    return $message;
                }
            }
        }

        $messages = require __DIR__.'/../../resources/lang/en/messages.php';
        $message = is_array($messages) ? Arr::get($messages, $key) : null;

        if (! is_string($message)) {
            return $line;
        }

        $pairs = [];

        foreach ($replace as $name => $value) {
            $pairs[':'.$name] = (string) $value;
        }

        return strtr($message, $pairs);
    }
}
