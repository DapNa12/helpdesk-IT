<?php

namespace App\Support;

final class SearchQuery
{
    public static function normalize(?string $keyword): string
    {
        return mb_substr(trim(preg_replace('/\s+/u', ' ', (string) $keyword) ?? ''), 0, 120);
    }

    public static function terms(?string $keyword): array
    {
        $keyword = self::normalize($keyword);

        if ($keyword === '') {
            return [];
        }

        $terms = array_map(
            fn (string $term) => str_replace('-', '', $term),
            explode(' ', $keyword)
        );

        return array_slice(
            array_values(array_unique(array_filter($terms, fn (string $term) => $term !== ''))),
            0,
            10
        );
    }

    public static function pattern(string $term): string
    {
        return '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $term).'%';
    }

    public static function normalizedColumn(string $column): string
    {
        return "REPLACE(REPLACE({$column}, ' ', ''), '-', '')";
    }
}
