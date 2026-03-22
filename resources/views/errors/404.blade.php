@extends('layouts.app')

@section('title', '页面未找到 - ' . ($configs['company_name'] ?? '常州道声'))

@section('content')
<div style="text-align:center;padding:100px 20px;position:relative;min-height:70vh;display:flex;flex-direction:column;align-items:center;justify-content:center;">
  <div style="position:absolute;top:50%;left:50%;width:300px;height:300px;background:radial-gradient(circle,rgba(14,165,233,.06) 0%,transparent 70%);transform:translate(-50%,-50%);pointer-events:none;"></div>
  <div style="font-size:140px;font-weight:900;line-height:1;background:linear-gradient(135deg,rgba(14,165,233,.3),rgba(103,232,249,.2));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;position:relative;letter-spacing:-4px;">404</div>
  <h2 style="color:#e2e8f0;margin:16px 0 8px;font-size:24px;font-weight:700;">哎呀，页面走丢了</h2>
  <p style="color:#8fa6bf;font-size:15px;max-width:400px;line-height:1.7;">您访问的页面可能已被删除或者链接有误，<br>请检查网址或返回首页浏览</p>
  <div style="margin-top:28px;display:flex;gap:12px;flex-wrap:wrap;justify-content:center;">
    <a href="/" style="display:inline-flex;align-items:center;gap:8px;padding:12px 28px;background:linear-gradient(135deg,#0ea5e9,#0284c7);color:#fff;border-radius:12px;font-size:15px;font-weight:600;box-shadow:0 8px 24px rgba(14,165,233,.3);transition:all .25s;">
      <i class="fa fa-home"></i> 返回首页
    </a>
    <a href="javascript:history.back()" style="display:inline-flex;align-items:center;gap:8px;padding:12px 28px;background:rgba(14,165,233,.08);color:#67e8f9;border:1px solid rgba(14,165,233,.2);border-radius:12px;font-size:15px;font-weight:600;transition:all .25s;">
      <i class="fa fa-arrow-left"></i> 返回上页
    </a>
  </div>
</div>
@endsection
