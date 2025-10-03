<sitemap>
    @if (! empty($tag->url))
    <loc>{{ url($tag->url) }}</loc>
    @endif
    @if (! empty($tag->lastModificationDate))
    <lastmod>{{ $tag->lastModificationDate->format(DateTime::ATOM) }}</lastmod>
    @endif
    @if (!empty($tag->changeFrequency))
    <changefreq>{{ $tag->changeFrequency }}</changefreq>
    @endif
    @if (!empty($tag->priority))
    <priority>{{ $tag->priority }}</priority>
    @endif
</sitemap>
