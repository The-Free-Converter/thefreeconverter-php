<?php

namespace TheFreeConverter;

/**
 * Text and JSON formatting utilities.
 * https://thefreeconverter.com/text-tools
 */
class Formatters
{
    /**
     * Deduplicate an array of lines while preserving order.
     */
    public static function deduplicateLines(array $lines, bool $caseSensitive = true, bool $trimWhitespace = true): array
    {
        $seen = [];
        $unique = [];

        foreach ($lines as $line) {
            $processed = $trimWhitespace ? trim($line) : $line;
            $key = $caseSensitive ? $processed : strtolower($processed);

            if (!isset($seen[$key])) {
                $seen[$key] = true;
                $unique[] = $processed;
            }
        }
        return $unique;
    }

    /**
     * Prettify JSON string.
     */
    public static function formatJson(string $rawJson): string
    {
        $decoded = json_decode($rawJson, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \InvalidArgumentException('Invalid JSON provided: ' . json_last_error_msg());
        }
        return json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
}
