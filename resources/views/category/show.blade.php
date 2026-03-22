@extends('layouts.app')

@section('title', ($category->seo_title ?: $category->name) . ' - ' . ($configs['company_name'] ?? '常州道声'))
@section('keywords', $category->seo_keywords ?: ($configs['seo_keyword'] ?? ''))
@section('description', $category->seo_description ?: ($configs['seo_description'] ?? ''))

@push('json-ld')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {"@type": "ListItem", "position": 1, "name": "首页", "item": "{{ url('/') }}"}
    @if($category->parent_id > 0 && $category->parent)
    ,{"@type": "ListItem", "position": 2, "name": "{{ $category->parent->name }}", "item": "{{ route('category.show', $category->parent_id) }}"}
    ,{"@type": "ListItem", "position": 3, "name": "{{ $category->name }}"}
    @else
    ,{"@type": "ListItem", "position": 2, "name": "{{ $category->name }}"}
    @endif
  ]
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CollectionPage",
  "name": "{{ $category->seo_title ?: $category->name }}",
  "description": "{{ $category->seo_description ?: ($configs['seo_description'] ?? '') }}",
  "url": "{{ route('category.show', $category->id) }}",
  "isPartOf": {
    "@type": "WebSite",
    "name": "{{ $configs['company_name'] ?? '常州道声专业汽车音响隔音' }}",
    "url": "{{ url('/') }}"
  }
}
</script>
@endpush

@section('content')

{{-- 内页Banner --}}
<div class="inner-banner inner-banner--category">
  @if(!empty($configs['n_banner']))
    <img src="/uploads/{{ $configs['n_banner'] }}" alt="{{ $category->name }}">
  @endif
  <div class="caption">
    <h1>{{ $category->name }}</h1>
    @if($category->seo_description)
      <p>{{ Str::limit($category->seo_description, 60) }}</p>
    @endif
  </div>
</div>

{{-- 面包屑 --}}
<div class="breadcrumb-bar">
  <div class="container">
    <ol class="breadcrumb">
      <li><a href="/">首页</a></li>
      @if($category->parent_id > 0 && $category->parent)
        <li><a href="{{ route('category.show', $category->parent_id) }}">{{ $category->parent->name }}</a></li>
      @endif
      <li class="active">{{ $category->name }}</li>
    </ol>
  </div>
</div>

<div class="main-content">
  <div class="container">

    {{-- 子分类水平标签导航 --}}
    @if($subCategories->isNotEmpty())
    <div class="cat-tab-bar">
      <a href="{{ route('category.show', $category->id) }}" class="cat-tab {{ !$filterCategoryId ? 'is-active' : '' }}">
        <i class="fa fa-th-large"></i> 全部
      </a>
      @foreach($subCategories as $sub)
        <a href="?cid={{ $sub->id }}" class="cat-tab {{ $filterCategoryId == $sub->id ? 'is-active' : '' }}">
          {{ $sub->name }}
        </a>
      @endforeach
    </div>
    @endif

    {{-- 文章列表 --}}
    @if($articles->isNotEmpty())
      <div class="row card-grid">
        @foreach($articles as $article)
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
          <a class="article-card" href="{{ route('article.show', $article->id) }}">
            <div class="thumb">
              @if($article->image)
                <img src="{{ $article->image_url }}" alt="{{ $article->title }}" loading="lazy">
              @else
                <div style="background:linear-gradient(135deg,#0f172a,#1e293b);height:100%;display:flex;align-items:center;justify-content:center;">
                  <i class="fa fa-music" style="font-size:42px;color:rgba(14,165,233,.2);"></i>
                </div>
              @endif
            </div>
            <div class="info">
              <h3>{{ $article->title }}</h3>
              @if($article->summary)
                <div class="summary">{{ Str::limit(strip_tags($article->summary), 50) }}</div>
              @endif
              <div class="meta"><i class="fa fa-eye"></i> {{ $article->view_count }}</div>
            </div>
          </a>
        </div>
        @endforeach
      </div>

      {{-- 分页 --}}
      <div class="text-center" style="margin-top:32px;">
        {{ $articles->links() }}
      </div>
    @else
      <div class="empty-state empty-state--lg">
        <div class="empty-state-icon">
          <i class="fa fa-inbox"></i>
        </div>
        <h3>暂无内容</h3>
        <p>该分类下暂时还没有文章，敬请期待</p>
        <a href="/" class="btn-back-home"><i class="fa fa-home"></i> 返回首页</a>
      </div>
    @endif

    {{-- 底部联系 CTA --}}
    <div class="category-cta">
      <div class="cta-inner">
        <div class="cta-text">
          <h3>对{{ $category->name }}感兴趣？</h3>
          <p>专业技师团队，为您提供一站式汽车音响改装方案</p>
        </div>
        <div class="cta-actions">
          <a href="tel:{{ $configs['hot_tel'] ?? '18796987555' }}" class="cta-btn cta-btn--primary">
            <i class="fa fa-phone"></i> {{ $configs['hot_tel'] ?? '18796987555' }}
          </a>
          <a href="/about.html" class="cta-btn cta-btn--outline">
            <i class="fa fa-map-marker"></i> 到店咨询
          </a>
        </div>
      </div>
    </div>

  </div>
</div>

@endsection
