@extends('layouts.app')

@section('title', '搜索："' . $keyword . '" - ' . ($configs['company_name'] ?? '常州道声'))

@section('content')

<div class="breadcrumb-bar" style="margin-top:20px;">
  <div class="container">
    <ol class="breadcrumb">
      <li><a href="/">首页</a></li>
      <li class="active">搜索结果</li>
    </ol>
  </div>
</div>

<div class="main-content">
  <div class="container">
    <div class="search-head">
      搜索 “<strong>{{ $keyword }}</strong>”，共找到 {{ method_exists($articles, 'total') ? $articles->total() : $articles->count() }} 条结果
    </div>

    @if($articles->isNotEmpty())
      <div class="row">
        @foreach($articles as $article)
        <div class="col-md-4 col-sm-6 col-xs-12">
          <a class="article-card" href="{{ route('article.show', $article->id) }}">
            <div class="thumb">
              @if($article->image)
                <img src="{{ $article->image_url }}" alt="{{ $article->title }}" loading="lazy">
              @else
                <div style="background:linear-gradient(135deg,#0f172a,#1e293b);height:100%;display:flex;align-items:center;justify-content:center;">
                  <i class="fa fa-search" style="font-size:42px;color:rgba(14,165,233,.15);"></i>
                </div>
              @endif
            </div>
            <div class="info">
              <h3>{!! str_replace($keyword, '<mark>'.$keyword.'</mark>', e($article->title)) !!}</h3>
            </div>
          </a>
        </div>
        @endforeach
      </div>
      <div class="text-center" style="margin-top:20px;">
        {{ $articles->appends(['q' => $keyword])->links() }}
      </div>
    @else
      <div class="empty-state">
        <i class="fa fa-search"></i>
        未找到与"{{ $keyword }}"相关的内容，请换个关键词试试。<br>
        <a href="/" class="filter-chip is-active" style="margin-top:20px;">返回首页</a>
      </div>
    @endif
  </div>
</div>
@endsection
