<?php

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function linesToArray(string $string): array
{
    $lines = preg_split('/\R/u', $string) ?: [];

    return array_values(array_filter(
        array_map('trim', $lines),
        static fn (string $line): bool => $line !== ''
    ));
}

function slugify(string $text, string $divider = '-'): string
{
    $text = preg_replace('~[^\pL\d]+~u', $divider, $text) ?? '';
    $transliterated = iconv('utf-8', 'us-ascii//TRANSLIT//IGNORE', $text);
    $text = $transliterated !== false ? $transliterated : $text;
    $text = preg_replace('~[^-\w]+~', '', $text) ?? '';
    $text = trim($text, $divider);
    $text = preg_replace('~-+~', $divider, $text) ?? '';
    $text = strtolower($text);

    return $text !== '' ? $text : 'n-a';
}
