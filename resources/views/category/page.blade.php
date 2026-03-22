@extends('layouts.app')

@section('title', ($category->seo_title ?: $category->name) . ' - ' . ($configs['company_name'] ?? '常州道声'))
@section('keywords', $category->seo_keywords ?: ($configs['seo_keyword'] ?? ''))
@section('description', $category->seo_description ?: ($configs['seo_description'] ?? ''))

@section('content')

{{-- 内页Banner --}}
<div class="inner-banner">
  @if(!empty($configs['n_banner']))
    <img src="/uploads/{{ $configs['n_banner'] }}" alt="{{ $category->name }}">
  @endif
  <div class="caption"><h1>{{ $category->name }}</h1></div>
</div>

{{-- 面包屑 --}}
<div class="breadcrumb-bar">
  <div class="container">
    <ol class="breadcrumb">
      <li><a href="/">首页</a></li>
      <li class="active">{{ $category->name }}</li>
    </ol>
  </div>
</div>

<div class="main-content">
  <div class="container">
    @if($article)
      <div class="row">
        <div class="col-md-9 col-sm-8">
          <div class="page-article">
            <h2 class="article-title" style="font-size:26px;">{{ $article->title }}</h2>
            <div class="article-body">
              {!! $article->content !!}
            </div>
          </div>
        </div>
        <div class="col-md-3 col-sm-4 hidden-xs">
          <div class="sidebar-widget">
            <div class="widget-title"><i class="fa fa-phone" style="margin-right:6px;"></i>联系我们</div>
            <div class="widget-body" style="font-size:13px;">
              <p style="margin-bottom:10px;"><i class="fa fa-phone" style="color:#67e8f9;margin-right:6px;"></i> <strong style="color:#e2e8f0;">{{ $configs['hot_tel'] ?? '18796987555' }}</strong></p>
              <p style="color:#8fa6bf;line-height:1.6;"><i class="fa fa-map-marker" style="color:#67e8f9;margin-right:6px;"></i> {{ $configs['address'] ?? '' }}</p>
            </div>
          </div>
        </div>
      </div>
    @else
      <div class="empty-state">内容暂未发布，请稍后再来。</div>
    @endif
  </div>
</div>

@endsection
