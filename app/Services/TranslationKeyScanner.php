<?php

namespace App\Services;

use Illuminate\Support\Facades\File;

/**
 * Finds every translatable string used in the code — __('…'), @lang('…'),
 * trans('…') — so keys added to views after the translations were seeded
 * show up in the translation editor instead of silently staying English.
 */
class TranslationKeyScanner
{
    private const CALL_PATTERN = '/(?:__|@lang|trans|trans_choice)\(\s*(\'(?:[^\'\\\\]|\\\\.)*\'|"(?:[^"\\\\]|\\\\.)*")/s';

    /** @return array<int, string> */
    public function keys(): array
    {
        $keys = [];

        foreach ([...File::allFiles(resource_path('views')), ...File::allFiles(app_path())] as $file) {
            if (! str_ends_with($file->getFilename(), '.php')) {
                continue;
            }

            preg_match_all(self::CALL_PATTERN, $file->getContents(), $matches);

            foreach ($matches[1] as $literal) {
                $key = $this->unquote($literal);

                if ($key !== null) {
                    $keys[$key] = true;
                }
            }
        }

        ksort($keys);

        return array_keys($keys);
    }

    private function unquote(string $literal): ?string
    {
        $quote = $literal[0];
        $body = substr($literal, 1, -1);

        // Double-quoted strings with variables can't be a fixed key.
        if ($quote === '"' && str_contains($body, '$')) {
            return null;
        }

        $key = $quote === "'"
            ? str_replace(["\\'", '\\\\'], ["'", '\\'], $body)
            : stripcslashes($body);

        // Skip empty strings and file-group keys like validation.required,
        // which come from lang/*.php files rather than the database.
        if ($key === '' || preg_match('/^[a-z0-9_-]+\.[a-z0-9_.-]+$/', $key)) {
            return null;
        }

        return $key;
    }
}
