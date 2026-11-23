@props(['article', 'query' => null])

@php
    $highlight = function (string $text) use ($query): string {
        $terms = \App\Support\SearchQuery::terms($query);
        usort($terms, fn (string $a, string $b) => mb_strlen($b) <=> mb_strlen($a));

        if ($terms === []) {
            return e($text);
        }

        $pattern = '/('.implode('|', array_map(function (string $term) {
            $characters = preg_split('//u', $term, -1, PREG_SPLIT_NO_EMPTY) ?: [];

            return implode('[\s\-]*', array_map(fn (string $character) => preg_quote($character, '/'), $characters));
        }, $terms)).')/iu';
        $parts = preg_split($pattern, $text, -1, PREG_SPLIT_DELIM_CAPTURE);

        if ($parts === false) {
            return e($text);
        }

        $highlighted = '';

        foreach ($parts as $index => $part) {
            $highlighted .= $index % 2 === 1 ? '<mark>'.e($part).'</mark>' : e($part);
        }

        return $highlighted;
    };
@endphp

<article class="article-row">
    <div class="article-row-main">
        <div class="article-row-meta">
            <span class="kb-tag"><x-icon :name="$article->category?->icon" class="kb-tag-icon" />{{ $article->category?->name }}</span>
            <span class="meta-dot" aria-hidden="true"></span>
            <span>{{ $article->created_at->format('d M Y') }}</span>
            <span class="meta-dot" aria-hidden="true"></span>
            <span>{{ number_format($article->views_count, 0, ',', '.') }} dilihat</span>
        </div>
        <h3 class="article-row-title">
            <a href="{{ route('articles.show', $article->slug) }}" class="stretched-link">{{ $article->title }}</a>
        </h3>
        @if ($article->excerpt)
            <p class="article-row-excerpt">{!! $highlight(Str::limit($article->excerpt, 120)) !!}</p>
        @endif
        @if ($article->tags->isNotEmpty())
            <div class="article-row-tags">
                @foreach ($article->tags->take(3) as $tag)
                    <a href="{{ route('articles.index', array_merge(request()->except(['tag', 'page']), ['tag' => $tag->slug])) }}" class="kb-tag">{{ $tag->name }}</a>
                @endforeach
                @if ($article->tags->count() > 3)
                    <span class="kb-tag">+{{ $article->tags->count() - 3 }}</span>
                @endif
            </div>
        @endif
    </div>
    <x-icon name="chevron-right" class="article-row-arrow" />
</article>