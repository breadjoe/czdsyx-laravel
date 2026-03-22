{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
  <url>
    <loc>{{ url('/') }}</loc>
    <changefreq>daily</changefreq>
    <priority>1.0</priority>
  </url>
  @foreach($categories as $cat)
  <url>
    <loc>{{ route('category.show', $cat->id) }}</loc>
    <lastmod>{{ $cat->updated_at->toW3cString() }}</lastmod>
    <changefreq>weekly</changefreq>
    <priority>0.8</priority>
  </url>
  @endforeach
  @foreach($articles as $article)
  <url>
    <loc>{{ route('article.show', $article->id) }}</loc>
    <lastmod>{{ ($article->updated_at ?: $article->published_at)->toW3cString() }}</lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.6</priority>
  </url>
  @endforeach
</urlset>
