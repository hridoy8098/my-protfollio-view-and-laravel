<?php

namespace App\Support;

class Normalize
{
    /**
     * Clean an arbitrary list input into a list of non-empty trimmed strings.
     *
     * @param  mixed  $values
     * @return array<int, string>
     */
    public static function stringList(mixed $values): array
    {
        if (! is_array($values)) {
            return [];
        }

        $clean = [];
        foreach ($values as $value) {
            if (! is_scalar($value)) {
                continue;
            }
            $text = trim((string) $value);
            if ($text !== '') {
                $clean[] = $text;
            }
        }

        return array_values($clean);
    }

    /**
     * Clean label/value fact pairs.
     *
     * @param  mixed  $pairs
     * @return array<int, array{label: string, value: string}>
     */
    public static function factPairs(mixed $pairs): array
    {
        if (! is_array($pairs)) {
            return [];
        }

        $clean = [];
        foreach ($pairs as $pair) {
            if (! is_array($pair)) {
                continue;
            }
            $label = trim((string) ($pair['label'] ?? ''));
            $value = trim((string) ($pair['value'] ?? ''));
            if ($label !== '' || $value !== '') {
                $clean[] = ['label' => $label, 'value' => $value];
            }
        }

        return $clean;
    }
}
