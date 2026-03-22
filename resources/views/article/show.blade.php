@extends('layouts.app')

@section('title', ($article->seo_title ?: $article->title) . ' - ' . ($configs['company_name'] ?? '常州道声'))
@section('keywords', $article->seo_keywords ?: ($configs['seo_keyword'] ?? ''))
@section('description', $article->seo_description ?: ($article->summary ? Str::limit(strip_tags($article->summary), 150) : ($configs['seo_description'] ?? '')))
@section('og_type', 'article')
@if($article->image)
@section('og_image', url($article->image_url))
@endif

@push('json-ld')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "{{ $article->title }}",
  "description": "{{ $article->seo_description ?: Str::limit(strip_tags($article->summary ?: $article->content), 200) }}",
  "url": "{{ route('article.show', $article->id) }}",
  @if($article->image)"image": "{{ url($article->image_url) }}",@endif
  "datePublished": "{{ ($article->published_at ?: $article->created_at)->toIso8601String() }}",
  "dateModified": "{{ $article->updated_at->toIso8601String() }}",
  "author": {
    "@type": "Organization",
    "name": "{{ $configs['company_name'] ?? '常州道声专业汽车音响隔音' }}",
    "url": "{{ url('/') }}"
  },
  "publisher": {
    "@type": "Organization",
    "name": "{{ $configs['company_name'] ?? '常州道声专业汽车音响隔音' }}",
    "url": "{{ url('/') }}"
  },
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "{{ route('article.show', $article->id) }}"
  }
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {"@type": "ListItem", "position": 1, "name": "首页", "item": "{{ url('/') }}"}
    @if($category)
    @if($category->parent_id > 0 && $category->parent)
    ,{"@type": "ListItem", "position": 2, "name": "{{ $category->parent->name }}", "item": "{{ route('category.show', $category->parent_id) }}"}
    ,{"@type": "ListItem", "position": 3, "name": "{{ $category->name }}", "item": "{{ route('category.show', $category->id) }}"}
    ,{"@type": "ListItem", "position": 4, "name": "{{ $article->title }}"}
    @else
    ,{"@type": "ListItem", "position": 2, "name": "{{ $category->name }}", "item": "{{ route('category.show', $category->id) }}"}
    ,{"@type": "ListItem", "position": 3, "name": "{{ $article->title }}"}
    @endif
    @endif
  ]
}
</script>
@endpush

@section('content')

{{-- 内页banner --}}
<div class="inner-banner">
  @if($article->image)
    <img src="{{ $article->image_url }}" alt="{{ $article->title }}">
  @elseif(!empty($configs['n_banner']))
    <img src="/uploads/{{ $configs['n_banner'] }}" alt="{{ $article->title }}">
  @endif
  <div class="caption">
    @if($category)
      <h1>{{ $category->name }}</h1>
    @endif
  </div>
</div>

{{-- 面包屑 --}}
<div class="breadcrumb-bar">
  <div class="container">
    <ol class="breadcrumb">
      <li><a href="/">首页</a></li>
      @if($category)
        @if($category->parent_id > 0 && $category->parent)
          <li><a href="{{ route('category.show', $category->parent_id) }}">{{ $category->parent->name }}</a></li>
        @endif
        <li><a href="{{ route('category.show', $category->id) }}">{{ $category->name }}</a></li>
      @endif
      <li class="active">{{ Str::limit($article->title, 30) }}</li>
    </ol>
  </div>
</div>

<div class="main-content">
  <div class="container">
    <div class="row">

      {{-- 主内容 --}}
      <div class="col-md-9 col-sm-8">
        <div class="article-detail">
          <h1 class="article-title">{{ $article->title }}</h1>
          <div class="article-meta">
            <span><i class="fa fa-calendar-o"></i>
              {{ $article->published_at ? $article->published_at->format('Y年m月d日') : $article->created_at->format('Y年m月d日') }}
            </span>
            @if($category)
              <span><i class="fa fa-folder-open-o"></i>
                <a href="{{ route('category.show', $category->id) }}" style="color:#67e8f9;">{{ $category->name }}</a>
              </span>
            @endif
            <span><i class="fa fa-eye"></i> {{ $article->view_count }} 次浏览</span>
          </div>
          <div class="article-body">
            {!! $article->content !!}
          </div>

          {{-- 上一篇 / 下一篇 --}}
          @if($prev || $next)
          <div class="article-nav">
            @if($prev)
              <div>
                <span>← 上一篇</span>
                <a href="{{ route('article.show', $prev->id) }}">{{ $prev->title }}</a>
              </div>
            @endif
            @if($next)
              <div>
                <span>下一篇 →</span>
                <a href="{{ route('article.show', $next->id) }}">{{ $next->title }}</a>
              </div>
            @endif
          </div>
          @endif
        </div>
      </div>

      {{-- 侧边栏 --}}
      <div class="col-md-3 col-sm-4 hidden-xs">

        {{-- 相关文章 --}}
        @if($related->isNotEmpty())
        <div class="sidebar-widget">
          <div class="widget-title"><i class="fa fa-th-list" style="margin-right:6px;"></i>相关内容</div>
          <ul class="widget-list">
            @foreach($related as $r)
              <li>
                <a href="{{ route('article.show', $r->id) }}" style="display:flex;align-items:center;gap:10px;">
                  @if($r->image)
                    <img src="{{ $r->image_url }}" alt="{{ $r->title }}" style="width:64px;height:48px;object-fit:cover;border-radius:8px;flex-shrink:0;">
                  @endif
                  <span style="font-size:13px;line-height:1.5;">{{ Str::limit($r->title, 28) }}</span>
                </a>
              </li>
            @endforeach
          </ul>
        </div>
        @endif

        {{-- 联系方式 --}}
        <div class="sidebar-widget">
          <div class="widget-title"><i class="fa fa-phone" style="margin-right:6px;"></i>联系我们</div>
          <div class="widget-body" style="font-size:13px;">
            <p style="margin-bottom:10px;"><i class="fa fa-phone" style="color:#67e8f9;margin-right:6px;"></i> <strong style="color:#e2e8f0;">{{ $configs['hot_tel'] ?? '18796987555' }}</strong></p>
            <p style="color:#8fa6bf;line-height:1.6;margin-bottom:10px;"><i class="fa fa-map-marker" style="color:#67e8f9;margin-right:6px;"></i> {{ $configs['address'] ?? '' }}</p>
            @php
              $articleQr = $configs['wechat_qr'] ?? ($configs['ewm'] ?? '');
              $articleQrUrl = '';
              if (!empty($articleQr)) {
                  $articleQrUrl = str_starts_with($articleQr, 'http') ? $articleQr : (str_starts_with($articleQr, '/uploads/') ? $articleQr : '/uploads/' . ltrim($articleQr, '/'));
              }
            @endphp
            @if(!empty($articleQrUrl))
              <img src="{{ $articleQrUrl }}" alt="微信二维码" style="width:100%;max-width:150px;margin-top:10px;border-radius:12px;">
            @endif
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

@endsection
