<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', $configs['seo_title'] ?? '常州道声') - {{ $configs['company_name'] ?? '常州道声' }}</title>
<meta name="keywords" content="@yield('keywords', $configs['seo_keyword'] ?? '常州音响改装,常州汽车音响')">
<meta name="description" content="@yield('description', $configs['seo_description'] ?? '常州道声主营汽车音响改装、隔音工程')">
<link rel="canonical" href="{{ url()->current() }}">
{{-- GEO 地理位置标签 --}}
<meta name="geo.region" content="{{ $configs['geo_region'] ?? 'CN-JS' }}">
<meta name="geo.placename" content="{{ $configs['geo_placename'] ?? '常州市' }}">
<meta name="geo.position" content="{{ $configs['geo_latitude'] ?? '31.7713' }};{{ $configs['geo_longitude'] ?? '119.9741' }}">
<meta name="ICBM" content="{{ $configs['geo_latitude'] ?? '31.7713' }}, {{ $configs['geo_longitude'] ?? '119.9741' }}">
{{-- Open Graph --}}
<meta property="og:type" content="@yield('og_type', 'website')">
<meta property="og:site_name" content="{{ $configs['company_name'] ?? '常州道声专业汽车音响隔音' }}">
<meta property="og:title" content="@yield('title', $configs['seo_title'] ?? '常州道声')">
<meta property="og:description" content="@yield('description', $configs['seo_description'] ?? '常州道声主营汽车音响改装、隔音工程')">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:locale" content="zh_CN">
@hasSection('og_image')
<meta property="og:image" content="@yield('og_image')">
@endif
@stack('json-ld')
<link rel="stylesheet" href="https://cdn.bootcdn.net/ajax/libs/bootstrap/3.4.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.bootcdn.net/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style>
/* ==============================
   全局变量 & 基础
============================== */
:root{
  --primary:#0ea5e9;
  --primary-dark:#0369a1;
  --primary-light:rgba(14,165,233,.10);
  --dark:#08111c;
  --dark2:#0d1726;
  --text:#dbe7f3;
  --text-muted:#8fa6bf;
  --border:rgba(148,163,184,.16);
  --bg-gray:#0b1220;
  --panel:#0f172a;
  --panel-soft:#111c2f;
  --shadow:0 10px 28px rgba(2,6,23,.18);
  --shadow-hover:0 18px 46px rgba(2,6,23,.28);
  --radius:10px;
  --transition:.25s ease;
}
*{box-sizing:border-box;}
html{scroll-behavior:smooth;overflow-x:hidden;width:100%;}
body{font-family:'Microsoft YaHei',PingFang SC,Helvetica,sans-serif;color:var(--text);background:#07111d;margin:0;font-size:14px;line-height:1.7;overflow-x:hidden;width:100%;}
a{color:var(--text);text-decoration:none;transition:color var(--transition);}
a:hover{color:var(--primary);}
img{max-width:100%;display:block;}

/* ==============================
   顶部信息栏
============================== */
.top-bar{
  background:var(--dark);
  color:#9fb3c8;
  font-size:12px;
  padding:7px 0;
  border-bottom:1px solid rgba(148,163,184,.12);
}
.top-bar a{color:#9fb3c8;}
.top-bar a:hover{color:#fff;}
.top-bar i{margin-right:4px;color:var(--primary);}
.top-contact-links{
  display:flex;
  justify-content:flex-end;
  align-items:center;
  gap:12px;
}
.top-contact-pill{
  display:inline-flex;
  align-items:center;
  gap:8px;
  padding:4px 12px;
  border-radius:999px;
  border:1px solid rgba(255,255,255,.08);
  background:rgba(255,255,255,.03);
  color:#cbd5e1;
}
.top-contact-pill strong{
  color:#fff;
  font-weight:600;
}
.top-contact-pill i{
  margin-right:0;
  color:#22c55e;
}

/* ==============================
   导航栏
============================== */
.navbar-main{
  background:rgba(8,17,28,.92);
  border:none;
  border-bottom:1px solid rgba(14,165,233,.22);
  margin-bottom:0;
  box-shadow:0 10px 30px rgba(2,6,23,.22);
  min-height:66px;
}
.navbar-main .container{position:relative;}
.navbar-main .logo{
  padding:10px 0;
  line-height:1;
}
.navbar-main .logo img{height:46px;max-width:200px;object-fit:contain;}
.navbar-main .logo-text{
  max-width:240px;
  font-size:16px;
  font-weight:700;
  color:var(--primary);
  letter-spacing:.6px;
  line-height:1.35;
  display:block;
  padding:12px 0 0;
}
.navbar-main .navbar-nav>li>a,
.navbar-main .mobile-nav-parent > a{
  color:#c6d6e7;
  font-size:14px;
  padding:22px 13px;
  font-weight:500;
  position:relative;
  display:block;
}
.navbar-main .navbar-nav>li>a::after,
.navbar-main .mobile-nav-parent > a::after{
  content:'';
  position:absolute;
  bottom:-3px;
  left:13px;
  right:13px;
  height:3px;
  background:var(--primary);
  transform:scaleX(0);
  transition:transform var(--transition);
}
.navbar-main .navbar-nav>li>a:hover::after,
.navbar-main .navbar-nav>li.active>a::after,
.navbar-main .navbar-nav>li.active .mobile-nav-parent > a::after,
.navbar-main .mobile-nav-parent > a:hover::after{transform:scaleX(1);}
.navbar-main .navbar-nav>li>a:hover,
.navbar-main .navbar-nav>li.active>a,
.navbar-main .navbar-nav>li.active .mobile-nav-parent > a,
.navbar-main .mobile-nav-parent > a:hover{color:var(--primary);background:transparent;}
.navbar-main .navbar-nav>li>a:focus,
.navbar-main .mobile-nav-parent > a:focus{background:transparent;outline:none;}
.navbar-main .navbar-nav>.open>a,
.navbar-main .navbar-nav>.open>a:hover,
.navbar-main .navbar-nav>.open>a:focus{background:transparent;color:var(--primary);}
.navbar-main .dropdown-menu{
  border:1px solid rgba(148,163,184,.12);
  border-top:2px solid var(--primary);
  border-radius:0 0 var(--radius) var(--radius);
  box-shadow:var(--shadow);
  padding:6px 0;
  min-width:130px;
  background:rgba(8,17,28,.98);
}
.navbar-main .dropdown-menu>li>a{
  padding:9px 18px;
  font-size:13px;
  color:#c6d6e7;
}
.navbar-main .dropdown-menu>li>a:hover{
  background:rgba(14,165,233,.14);
  color:#fff;
}
.navbar-main .mobile-nav-parent{
  display:block;
}
.navbar-main .nav-subtoggle{
  display:none;
}
.navbar-toggle{margin-top:16px;margin-bottom:16px;border-color:rgba(148,163,184,.2);}
.navbar-toggle .icon-bar{background-color:#dbe7f3;}
.navbar-toggle:hover,.navbar-toggle:focus{background:rgba(255,255,255,.05);}

/* 导航搜索框 */
.nav-search{margin:16px 0 16px 8px;}
.nav-search .form-control{
  border-radius:20px 0 0 20px;
  border:1px solid rgba(148,163,184,.18);
  background:rgba(255,255,255,.04);
  height:32px;
  font-size:12px;
  width:120px;
  box-shadow:none;
  color:#dbe7f3;
}
.nav-search .form-control:focus{border-color:var(--primary);box-shadow:none;}
.nav-search .btn{
  border-radius:0 20px 20px 0;
  background:var(--primary);
  color:#fff;
  height:32px;
  border:none;
  padding:0 12px;
  font-size:13px;
}
.nav-search .btn:hover{background:var(--primary-dark);}

/* ==============================
   内页 Banner
============================== */
.inner-banner{
  position:relative;
  overflow:hidden;
  height:240px;
  background:linear-gradient(135deg,#08111c 0%,#0a1e36 50%,#0c2846 100%);
}
.inner-banner--category{height:280px;}
.inner-banner::before{
  content:'';
  position:absolute;
  inset:0;
  background:linear-gradient(135deg,rgba(14,165,233,.12) 0%,transparent 50%,rgba(103,232,249,.08) 100%);
  z-index:1;
  pointer-events:none;
}
.inner-banner::after{
  content:'';
  position:absolute;
  bottom:0;
  left:0;
  right:0;
  height:80px;
  background:linear-gradient(to top,#07111d,transparent);
  z-index:2;
  pointer-events:none;
}
.inner-banner img{
  width:100%;
  height:100%;
  object-fit:cover;
  opacity:.35;
  filter:brightness(.8) saturate(1.2);
}
.inner-banner .caption{
  position:absolute;
  top:50%;
  left:50%;
  transform:translate(-50%,-50%);
  text-align:center;
  color:#fff;
  width:100%;
  padding:0 20px;
  z-index:3;
}
.inner-banner .caption h1{
  font-size:32px;
  margin:0 0 8px;
  text-shadow:0 2px 20px rgba(14,165,233,.35),0 1px 4px rgba(0,0,0,.5);
  font-weight:700;
  letter-spacing:2px;
  background:linear-gradient(135deg,#ffffff 0%,#67e8f9 100%);
  -webkit-background-clip:text;
  -webkit-text-fill-color:transparent;
  background-clip:text;
}
.inner-banner .caption p{
  font-size:14px;
  color:rgba(255,255,255,.7);
  margin:0;
}
.inner-banner--category .caption p{
  font-size:15px;
  color:rgba(203,213,225,.7);
  margin:0;
  max-width:480px;
  margin-left:auto;
  margin-right:auto;
  letter-spacing:.5px;
  line-height:1.6;
}

/* ==============================
   面包屑
============================== */
.breadcrumb-bar{
  background:rgba(11,21,35,.8);
  backdrop-filter:blur(12px);
  -webkit-backdrop-filter:blur(12px);
  padding:12px 0;
  border-bottom:1px solid rgba(14,165,233,.1);
  margin-top:-1px;
  position:relative;
  z-index:4;
}
.breadcrumb{
  background:none;
  padding:0;
  margin:0;
  font-size:13px;
}
.breadcrumb>li+li:before{color:#4a6580;content:'\f105';font-family:FontAwesome;}
.breadcrumb a{color:#8fa6bf;transition:color .2s;}
.breadcrumb a:hover{color:#67e8f9;}
.breadcrumb>.active{color:#e2e8f0;}

/* ==============================
   主内容区
============================== */
.main-content{padding:35px 0 60px;background:#07111d;min-height:50vh;}
.section-title{text-align:center;margin-bottom:40px;}
.section-title h2{
  font-size:28px;
  color:#f8fbff;
  position:relative;
  display:inline-block;
  padding-bottom:14px;
  font-weight:700;
  letter-spacing:.5px;
}
.section-title h2::after{
  content:'';
  position:absolute;
  bottom:0;
  left:50%;
  transform:translateX(-50%);
  width:44px;
  height:3px;
  background:var(--primary);
  border-radius:2px;
}
.section-title p{
  color:#8fa6bf;
  font-size:13px;
  margin-top:12px;
  letter-spacing:.5px;
}

/* ==============================
   文章卡片
============================== */
.article-card{
  display:block;
  margin-bottom:24px;
  background:linear-gradient(180deg,#0f172a,#0c1422);
  border:1px solid var(--border);
  border-radius:14px;
  overflow:hidden;
  transition:all .35s cubic-bezier(.4,0,.2,1);
  position:relative;
}
.article-card::before{
  content:'';
  position:absolute;
  inset:-1px;
  border-radius:15px;
  padding:1px;
  background:linear-gradient(135deg,transparent,rgba(14,165,233,.3),transparent);
  -webkit-mask:linear-gradient(#fff 0 0) content-box,linear-gradient(#fff 0 0);
  -webkit-mask-composite:xor;
  mask-composite:exclude;
  opacity:0;
  transition:opacity .35s;
  pointer-events:none;
  z-index:1;
}
.article-card:hover::before{opacity:1;}
.article-card:hover{
  box-shadow:0 20px 50px rgba(14,165,233,.12),0 0 0 1px rgba(14,165,233,.15);
  transform:translateY(-6px);
  border-color:transparent;
}
.article-card .thumb{
  overflow:hidden;
  aspect-ratio:4/3;
  background:#101827;
  position:relative;
}
.article-card .thumb::after{
  content:'';
  position:absolute;
  inset:0;
  background:linear-gradient(to top,rgba(15,23,42,.6) 0%,transparent 40%);
  z-index:1;
  pointer-events:none;
}
.article-card .thumb img{
  width:100%;
  height:100%;
  object-fit:cover;
  transition:transform .4s ease;
}
.article-card:hover .thumb img{transform:scale(1.06);}
.article-card .thumb .no-img{
  width:100%;
  height:100%;
  display:flex;
  align-items:center;
  justify-content:center;
  background:linear-gradient(135deg,#2a2a2a,#3a3a3a);
}
.article-card .info{padding:14px 16px 16px;}
.article-card .info h3{
  font-size:14px;
  margin:0 0 8px;
  color:#e2e8f0;
  line-height:1.55;
  height:44px;
  overflow:hidden;
  font-weight:600;
  display:-webkit-box;
  -webkit-line-clamp:2;
  -webkit-box-orient:vertical;
}
.article-card .info .summary{
  font-size:12px;
  color:#8fa6bf;
  line-height:1.7;
  height:54px;
  overflow:hidden;
  display:-webkit-box;
  -webkit-line-clamp:3;
  -webkit-box-orient:vertical;
}
.article-card .info .meta{
  font-size:12px;
  color:#7e95ad;
  margin-top:10px;
  display:flex;
  align-items:center;
  gap:12px;
}
.article-card .info .meta i{color:var(--primary);margin-right:3px;}
.article-card:hover .info h3{color:var(--primary);}

/* ==============================
   新闻列表
============================== */
.news-list .news-item{
  display:flex;
  align-items:flex-start;
  padding:16px 0;
  border-bottom:1px solid rgba(148,163,184,.12);
  transition:background var(--transition);
}
.news-list .news-item:last-child{border-bottom:none;}
.news-list .news-item .thumb{
  width:130px;
  min-width:130px;
  height:88px;
  overflow:hidden;
  margin-right:16px;
  border-radius:var(--radius);
  background:#101827;
}
.news-list .news-item .thumb img{
  width:100%;
  height:100%;
  object-fit:cover;
  transition:transform .3s;
}
.news-list .news-item:hover .thumb img{transform:scale(1.05);}
.news-list .news-item .info h3{
  font-size:14px;
  margin:0 0 6px;
  line-height:1.6;
  color:#dbe7f3;
}
.news-list .news-item .info h3 a:hover{color:var(--primary);}
.news-list .news-item .info .summary{
  font-size:12px;
  color:#8fa6bf;
  line-height:1.7;
  height:36px;
  overflow:hidden;
}
.news-list .news-item .info .date{
  font-size:12px;
  color:#7e95ad;
  margin-top:6px;
}

/* ==============================
   侧边栏
============================== */
.sidebar-widget{
  margin-bottom:24px;
  border-radius:14px;
  overflow:hidden;
  box-shadow:0 8px 32px rgba(2,6,23,.25);
  border:1px solid rgba(14,165,233,.1);
  backdrop-filter:blur(6px);
  -webkit-backdrop-filter:blur(6px);
}
.sidebar-widget .widget-title{
  background:linear-gradient(135deg,var(--primary),#0284c7);
  color:#fff;
  padding:13px 18px;
  font-size:14px;
  font-weight:600;
  margin:0;
  letter-spacing:1px;
  position:relative;
  overflow:hidden;
}
.sidebar-widget .widget-title::after{
  content:'';
  position:absolute;
  top:-50%;
  right:-20%;
  width:80px;
  height:80px;
  background:rgba(255,255,255,.08);
  border-radius:50%;
  pointer-events:none;
}
.sidebar-widget .widget-body{
  background:rgba(15,23,42,.85);
  border-top:none;
  padding:14px 16px;
}
.sidebar-cat a{
  display:block;
  padding:10px 12px;
  margin:2px 0;
  border-radius:10px;
  border-bottom:none;
  font-size:13px;
  color:#c2d3e6;
  transition:all var(--transition);
}
.sidebar-cat a:last-child{border-bottom:none;}
.sidebar-cat a:hover{
  color:#67e8f9;
  background:rgba(14,165,233,.06);
  padding-left:16px;
}
.sidebar-cat a.active{
  color:#fff;
  font-weight:600;
  background:linear-gradient(135deg,rgba(14,165,233,.15),rgba(14,165,233,.05));
  border-left:3px solid #67e8f9;
  padding-left:14px;
}
.sidebar-cat a .count{
  float:right;
  font-size:11px;
  color:#ccc;
  background:#0b1523;
  border-radius:10px;
  padding:1px 7px;
}

/* ==============================
   分页
============================== */
.pagination{display:flex;justify-content:center;gap:4px;}
.pagination>li>a,
.pagination>li>span{
  color:#8fa6bf;
  border:1px solid rgba(148,163,184,.12);
  background:rgba(15,23,42,.6);
  margin:0;
  border-radius:10px !important;
  min-width:38px;
  height:38px;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  font-size:13px;
  transition:all .25s;
}
.pagination>li>a:hover{
  background:rgba(14,165,233,.12);
  border-color:rgba(14,165,233,.3);
  color:#67e8f9;
  box-shadow:0 4px 16px rgba(14,165,233,.15);
}
.pagination>.active>a,
.pagination>.active>span,
.pagination>.active>a:hover{
  background:linear-gradient(135deg,var(--primary),#0284c7);
  border-color:transparent;
  color:#fff;
  box-shadow:0 4px 18px rgba(14,165,233,.35);
}

/* ==============================
   文章详情
============================== */
.article-content{
  line-height:1.95;
  font-size:15px;
  color:#cbd5e1;
}
.article-content,
.article-content *:not(a):not(code):not(pre){
  color:#cbd5e1 !important;
}
.article-content img{
  max-width:100%;
  height:auto;
  margin:12px auto;
  border-radius:var(--radius);
  box-shadow:0 2px 12px rgba(0,0,0,.08);
}
.article-content h2{font-size:20px;color:#f8fbff !important;margin:24px 0 12px;border-left:4px solid var(--primary);padding-left:12px;}
.article-content h3{font-size:17px;color:#e2e8f0 !important;margin:20px 0 10px;}
.article-meta{
  color:#8fa6bf;
  font-size:13px;
  padding:12px 16px;
  border:1px solid rgba(14,165,233,.1);
  border-radius:12px;
  background:rgba(14,165,233,.04);
  margin-bottom:24px;
  display:flex;
  flex-wrap:wrap;
  gap:16px;
  align-items:center;
}
.article-meta i{color:#67e8f9;margin-right:4px;}

/* ==============================
   Bootstrap form-control 全局暗色覆盖
============================== */
.form-control{
  color:#dbe7f3;
  background-color:rgba(15,23,42,.6);
  border-color:rgba(148,163,184,.18);
}
.form-control:focus{
  color:#e2e8f0;
  background-color:rgba(15,23,42,.8);
  border-color:var(--primary);
  box-shadow:0 0 0 2px rgba(14,165,233,.12);
}

/* ==============================
   联系表单
============================== */
.contact-form .form-control{
  border-radius:var(--radius);
  border:1px solid rgba(148,163,184,.18);
  background:#0f172a;
  color:#e2e8f0;
  transition:border-color var(--transition),box-shadow var(--transition);
  font-size:14px;
}
.contact-form .form-control:focus{
  border-color:var(--primary);
  box-shadow:0 0 0 2px rgba(14,165,233,.12);
}
.contact-form .btn-submit{
  background:var(--primary);
  color:#fff;
  border:none;
  padding:11px 40px;
  border-radius:var(--radius);
  font-size:15px;
  font-weight:600;
  letter-spacing:.5px;
  transition:background var(--transition),transform var(--transition);
}
.contact-form .btn-submit:hover{
  background:var(--primary-dark);
  transform:translateY(-1px);
}
.contact-info-item{
  display:flex;
  align-items:flex-start;
  margin-bottom:18px;
  line-height:1.6;
}
.contact-info-item .icon{
  color:var(--primary);
  font-size:18px;
  margin-right:12px;
  min-width:22px;
  margin-top:2px;
}

/* ==============================
   内容面板
============================== */
.content-panel{
  background:linear-gradient(180deg,#0f172a,#0b1321);
  border:1px solid var(--border);
  border-radius:18px;
  box-shadow:var(--shadow);
}
.content-panel-body{
  padding:28px;
}
.article-detail,
.page-article{
  background:linear-gradient(180deg,rgba(15,23,42,.95),rgba(11,19,33,.97));
  border:1px solid rgba(14,165,233,.12);
  border-radius:20px;
  box-shadow:0 12px 40px rgba(2,6,23,.3),inset 0 1px 0 rgba(255,255,255,.03);
  padding:32px;
  position:relative;
  overflow:hidden;
}
.article-detail::before,
.page-article::before{
  content:'';
  position:absolute;
  top:0;left:0;right:0;
  height:3px;
  background:linear-gradient(90deg,transparent,var(--primary),#67e8f9,transparent);
  opacity:.6;
}
.article-title{
  margin:0 0 18px;
  color:#f8fbff;
  font-size:30px;
  line-height:1.35;
  font-weight:800;
  position:relative;
}
.article-body{
  color:#cbd5e1;
  font-size:15px;
  line-height:1.95;
}
/* 强制覆盖富文本内联样式 & Bootstrap 默认深色文字，确保暗色背景可读 */
.article-body,
.article-body *:not(a):not(code):not(pre){
  color:#cbd5e1 !important;
}
.article-body p[style],
.article-body span[style],
.article-body div[style]{
  font-size:inherit !important;
  max-width:100% !important;
}
.article-body [style*="background-color"],
.article-body [style*="background:"]{
  background-color:transparent !important;
  background:transparent !important;
}
.article-body a{color:#67e8f9 !important;}
.article-body a:hover{color:#38bdf8 !important;}
.article-body h3{
  font-size:18px;
  color:#67e8f9 !important;
  margin:28px 0 14px;
  padding-bottom:8px;
  border-bottom:2px solid rgba(103,232,249,.2);
  font-weight:700;
}
.article-body h3:first-child{margin-top:0;}
.article-body img{
  width:100%;
  height:auto;
  border-radius:14px;
  box-shadow:0 12px 36px rgba(2,6,23,.3);
  margin:10px auto;
  display:block;
  transition:box-shadow .3s;
  object-fit:cover;
}
.article-body img:hover{
  box-shadow:0 16px 48px rgba(14,165,233,.15);
}
.article-body figure{
  margin:16px 0;
}
.article-body .attachment__caption{
  text-align:center;
  font-size:12px;
  color:#8fa6bf !important;
  margin-top:6px;
}
.article-body .attachment__size{
  display:none;
}
.article-body .attachment__name{
  display:none;
}
.article-body figcaption{
  display:none;
}
.trix-content .attachment__size,
.trix-content .attachment__name,
.trix-content figcaption{
  display:none !important;
}
.article-nav{
  margin-top:32px;
  padding:0;
  display:flex;
  gap:16px;
}
.article-nav div{
  flex:1;
  padding:16px 18px;
  background:rgba(14,165,233,.04);
  border:1px solid rgba(14,165,233,.1);
  border-radius:14px;
  color:#8fa6bf;
  transition:all .25s;
  line-height:1.6;
}
.article-nav div:hover{
  border-color:rgba(14,165,233,.3);
  background:rgba(14,165,233,.08);
  transform:translateY(-2px);
  box-shadow:0 8px 24px rgba(14,165,233,.1);
}
.article-nav span{color:#67e8f9;font-size:12px;}
.article-nav a{display:block;margin-top:4px;color:#e2e8f0;font-size:14px;}
.article-nav a:hover{color:#67e8f9;}
.widget-list{
  list-style:none;
  margin:0;
  padding:0;
}
.widget-list li{
  padding:10px 12px;
  margin:4px 0;
  border-radius:10px;
  border-bottom:none;
  overflow:hidden;
  transition:background .2s;
}
.widget-list li:hover{background:rgba(14,165,233,.06);}
.widget-list a{
  display:block;
  color:#cbd5e1;
  line-height:1.7;
}
.widget-list a:hover{color:#67e8f9;}
.widget-list span{display:block;overflow:hidden;}
.search-head{
  margin-bottom:28px;
  padding:20px 24px;
  border:1px solid rgba(14,165,233,.14);
  border-radius:18px;
  background:linear-gradient(135deg,rgba(14,165,233,.06),rgba(103,232,249,.03));
  color:#cbd5e1;
  font-size:16px;
  position:relative;
  overflow:hidden;
}
.search-head::before{
  content:'';
  position:absolute;
  top:0;left:0;right:0;
  height:2px;
  background:linear-gradient(90deg,transparent,#67e8f9,transparent);
  opacity:.5;
}
.search-head strong{color:#67e8f9;}
.search-head mark{
  background:rgba(14,165,233,.2);
  color:#67e8f9;
  border-radius:3px;
  padding:1px 4px;
}
.empty-state{
  padding:80px 20px;
  text-align:center;
  color:#8fa6bf;
  background:linear-gradient(180deg,rgba(15,23,42,.9),rgba(11,19,33,.95));
  border:1px solid rgba(14,165,233,.1);
  border-radius:20px;
  position:relative;
  overflow:hidden;
}
.empty-state::before{
  content:'';
  position:absolute;
  top:50%;left:50%;
  width:200px;height:200px;
  background:radial-gradient(circle,rgba(14,165,233,.08) 0%,transparent 70%);
  transform:translate(-50%,-50%);
  pointer-events:none;
}
.empty-state i{
  font-size:56px;
  display:block;
  margin-bottom:18px;
  color:#38bdf8;
  text-shadow:0 0 30px rgba(56,189,248,.3);
  position:relative;
}
.filter-chip-row{
  display:flex;
  flex-wrap:wrap;
  gap:8px;
  margin-bottom:18px;
}
.filter-chip{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  min-height:34px;
  padding:7px 14px;
  border-radius:999px;
  border:1px solid rgba(148,163,184,.16);
  background:rgba(255,255,255,.03);
  color:#cbd5e1;
  font-size:12px;
}
.filter-chip:hover{color:#fff;border-color:rgba(14,165,233,.4);background:rgba(14,165,233,.08);}
.filter-chip.is-active{
  background:linear-gradient(135deg,#0ea5e9,#0369a1);
  border-color:transparent;
  color:#fff;
  box-shadow:0 8px 24px rgba(14,165,233,.25);
}

/* ==============================
   分类页 - 水平标签导航
============================== */
.cat-tab-bar{
  display:flex;
  flex-wrap:wrap;
  gap:10px;
  margin-bottom:32px;
  padding:20px 24px;
  background:linear-gradient(180deg,rgba(15,23,42,.8),rgba(11,19,33,.6));
  border:1px solid rgba(14,165,233,.1);
  border-radius:18px;
  backdrop-filter:blur(8px);
  -webkit-backdrop-filter:blur(8px);
}
.cat-tab{
  display:inline-flex;
  align-items:center;
  gap:6px;
  padding:10px 22px;
  border-radius:12px;
  border:1px solid rgba(148,163,184,.12);
  background:rgba(255,255,255,.03);
  color:#c2d3e6;
  font-size:14px;
  font-weight:500;
  transition:all .3s cubic-bezier(.4,0,.2,1);
  letter-spacing:.5px;
}
.cat-tab:hover{
  color:#fff;
  border-color:rgba(14,165,233,.35);
  background:rgba(14,165,233,.08);
  transform:translateY(-1px);
  box-shadow:0 4px 16px rgba(14,165,233,.12);
}
.cat-tab.is-active{
  background:linear-gradient(135deg,#0ea5e9,#0284c7);
  border-color:transparent;
  color:#fff;
  font-weight:600;
  box-shadow:0 8px 28px rgba(14,165,233,.3),inset 0 1px 0 rgba(255,255,255,.15);
}
.cat-tab.is-active:hover{transform:translateY(-1px);}
.cat-tab i{font-size:13px;}

/* ==============================
   分类页 - 底部 CTA
============================== */
.category-cta{
  margin-top:48px;
  margin-bottom:8px;
}
.cta-inner{
  display:flex;
  align-items:center;
  justify-content:space-between;
  flex-wrap:wrap;
  gap:24px;
  padding:32px 36px;
  border-radius:20px;
  background:linear-gradient(135deg,rgba(14,165,233,.08) 0%,rgba(103,232,249,.04) 100%);
  border:1px solid rgba(14,165,233,.15);
  position:relative;
  overflow:hidden;
}
.cta-inner::before{
  content:'';
  position:absolute;
  top:0;left:0;right:0;
  height:2px;
  background:linear-gradient(90deg,transparent,#0ea5e9,#67e8f9,transparent);
  opacity:.6;
}
.cta-inner::after{
  content:'';
  position:absolute;
  bottom:-40px;right:-40px;
  width:200px;height:200px;
  background:radial-gradient(circle,rgba(14,165,233,.1) 0%,transparent 70%);
  pointer-events:none;
}
.cta-text h3{
  font-size:20px;
  color:#f0f9ff;
  margin:0 0 6px;
  font-weight:700;
}
.cta-text p{
  font-size:14px;
  color:#8fa6bf;
  margin:0;
}
.cta-actions{
  display:flex;
  gap:12px;
  flex-shrink:0;
}
.cta-btn{
  display:inline-flex;
  align-items:center;
  gap:8px;
  padding:12px 28px;
  border-radius:12px;
  font-size:15px;
  font-weight:600;
  transition:all .3s;
  letter-spacing:.5px;
}
.cta-btn--primary{
  background:linear-gradient(135deg,#0ea5e9,#0284c7);
  color:#fff;
  box-shadow:0 8px 24px rgba(14,165,233,.3);
}
.cta-btn--primary:hover{
  color:#fff;
  transform:translateY(-2px);
  box-shadow:0 12px 32px rgba(14,165,233,.4);
}
.cta-btn--outline{
  background:transparent;
  color:#67e8f9;
  border:1px solid rgba(14,165,233,.3);
}
.cta-btn--outline:hover{
  color:#fff;
  background:rgba(14,165,233,.1);
  border-color:rgba(14,165,233,.5);
  transform:translateY(-2px);
}

/* ==============================
   增强空状态
============================== */
.empty-state--lg{
  padding:100px 40px;
}
.empty-state--lg .empty-state-icon{
  width:100px;
  height:100px;
  margin:0 auto 24px;
  border-radius:50%;
  background:linear-gradient(135deg,rgba(14,165,233,.12),rgba(103,232,249,.06));
  display:flex;
  align-items:center;
  justify-content:center;
  position:relative;
}
.empty-state--lg .empty-state-icon i{
  font-size:40px;
  display:block;
  margin:0;
  color:#38bdf8;
  text-shadow:0 0 30px rgba(56,189,248,.3);
}
.empty-state--lg h3{
  font-size:22px;
  color:#e2e8f0;
  margin:0 0 8px;
  font-weight:700;
}
.empty-state--lg p{
  font-size:14px;
  color:#8fa6bf;
  margin:0 0 28px;
}
.btn-back-home{
  display:inline-flex;
  align-items:center;
  gap:8px;
  padding:11px 28px;
  border-radius:12px;
  background:linear-gradient(135deg,#0ea5e9,#0284c7);
  color:#fff;
  font-size:14px;
  font-weight:600;
  transition:all .3s;
  box-shadow:0 8px 24px rgba(14,165,233,.25);
}
.btn-back-home:hover{
  color:#fff;
  transform:translateY(-2px);
  box-shadow:0 12px 32px rgba(14,165,233,.4);
}

/* ==============================
   卡片网格
============================== */
.card-grid{margin:0 -10px;}
.card-grid>[class*="col-"]{padding:0 10px;}

/* ==============================
   首页 Section
============================== */
.home-section{padding:65px 0;}
.home-section.gray-bg{background:var(--bg-gray);}

/* ==============================
   底部
============================== */
footer{
  background:#08111c;
  color:#8fa6bf;
  padding:50px 0 0;
  margin-top:0;
}
footer .footer-logo img{height:48px;margin-bottom:16px;}
footer .footer-desc{
  font-size:13px;
  line-height:1.9;
  color:#8fa6bf;
  margin-top:8px;
}
footer h4{
  color:#dbe7f3;
  font-size:14px;
  margin-bottom:18px;
  padding-bottom:10px;
  border-bottom:1px solid rgba(148,163,184,.12);
  font-weight:600;
  letter-spacing:.5px;
}
footer ul{list-style:none;padding:0;margin:0;}
footer ul li{margin-bottom:9px;}
footer ul li a{
  color:#8fa6bf;
  font-size:13px;
  transition:color var(--transition),padding-left var(--transition);
}
footer ul li a:hover{color:var(--primary);padding-left:4px;}
footer .contact-item{
  font-size:13px;
  margin-bottom:10px;
  color:#8fa6bf;
  display:flex;
  align-items:flex-start;
  gap:8px;
  line-height:1.6;
}
footer .contact-item i{color:var(--primary);margin-top:3px;min-width:14px;}
.footer-bottom{
  background:#060d17;
  margin-top:40px;
  padding:16px 0;
  text-align:center;
  font-size:12px;
  color:#7890a9;
  border-top:1px solid rgba(148,163,184,.06);
  position:relative;
}
.footer-bottom::before{
  content:'';
  position:absolute;
  top:0;left:10%;right:10%;
  height:1px;
  background:linear-gradient(90deg,transparent,rgba(14,165,233,.3),transparent);
}
.footer-bottom a{color:#7890a9;}
.footer-bottom a:hover{color:#67e8f9;}

/* ==============================
   悬浮电话
============================== */
.float-call{
  position:fixed;
  right:24px;
  bottom:80px;
  z-index:999;
  background:linear-gradient(135deg,var(--primary),#0284c7);
  color:#fff;
  width:52px;
  height:52px;
  border-radius:50%;
  text-align:center;
  line-height:52px;
  font-size:22px;
  box-shadow:0 6px 22px rgba(14,165,233,.38),0 0 0 0 rgba(14,165,233,.4);
  transition:all var(--transition);
  animation:float-pulse 2s ease-in-out infinite;
}
@keyframes float-pulse{
  0%,100%{box-shadow:0 6px 22px rgba(14,165,233,.38),0 0 0 0 rgba(14,165,233,.4);}
  50%{box-shadow:0 6px 22px rgba(14,165,233,.38),0 0 0 10px rgba(14,165,233,0);}
}
.float-call:hover{
  background:linear-gradient(135deg,#38bdf8,var(--primary));
  color:#fff;
  transform:scale(1.12);
  box-shadow:0 8px 30px rgba(14,165,233,.5);
  animation:none;
}

.mobile-contact-strip{
  display:none;
}

/* ==============================
   响应式
============================== */
@media(min-width:1200px){
  .container{max-width:1180px;}
}
@media(max-width:991px){
  .navbar-main .navbar-nav>li>a{padding:14px 10px;font-size:13px;}
  .nav-search{display:none;}
  .navbar-main .navbar-collapse{
    border-top:1px solid rgba(148,163,184,.12);
    box-shadow:none;
  }
}
@media(max-width:767px){
  body{background:#07111d;}
  .mobile-contact-strip{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    padding:10px 14px;
    background:#08111c;
    border-bottom:1px solid rgba(148,163,184,.1);
    color:#dbe7f3;
    font-size:12px;
    position:sticky;
    top:0;
    z-index:1032;
  }
  .mobile-contact-strip a{color:#67e8f9;}
  .mobile-contact-strip span{
    min-width:0;
    flex:1;
    white-space:nowrap;
    overflow:hidden;
    text-overflow:ellipsis;
  }
  .navbar-main{
    min-height:60px;
    position:sticky;
    top:43px;
    z-index:1031;
    backdrop-filter:blur(12px);
  }
  .navbar-main .container{padding-left:12px;padding-right:12px;}
  .navbar-main .navbar-header{
    display:flex;
    align-items:center;
    justify-content:space-between;
  }
  .navbar-main .logo img{height:38px;}
  .navbar-main .logo-text{
    max-width:160px;
    font-size:12px;
    line-height:1.3;
    padding:8px 0 0;
  }
  .navbar-main .navbar-brand{
    float:none;
    display:flex;
    align-items:center;
    max-width:calc(100% - 58px);
    height:60px;
    padding-top:11px;
    padding-bottom:11px;
  }
  .navbar-main .navbar-collapse{
    background:#08111c;
    margin:0;
    padding:6px 10px 14px;
    max-height:calc(100vh - 103px);
    overflow-y:auto;
    border-top:1px solid rgba(148,163,184,.1);
  }
  .container,
  .container-fluid,
  .row{max-width:100%;}
  .navbar-main .navbar-nav{margin:0;}
  .navbar-main .navbar-nav>li{
    border-bottom:1px solid rgba(148,163,184,.08);
  }
  .navbar-main .navbar-nav>li>a{
    padding:13px 10px;
    border-bottom:none;
  }
  .navbar-main .mobile-nav-parent > a{
    padding:13px 10px;
  }
  .navbar-main .mobile-nav-parent{
    display:flex;
    align-items:center;
    justify-content:space-between;
  }
  .navbar-main .mobile-nav-parent > a{
    flex:1;
    min-width:0;
  }
  .navbar-main .navbar-nav>li:last-child{
    border-bottom:none;
  }
  .navbar-main .navbar-nav>li>a::after,
  .navbar-main .mobile-nav-parent > a::after{display:none;}
  .navbar-main .navbar-nav>li.dropdown .caret{display:none;}
  .navbar-main .nav-subtoggle{
    display:flex;
    align-items:center;
    justify-content:center;
    width:44px;
    min-width:44px;
    height:44px;
    border:none;
    border-left:1px solid rgba(148,163,184,.08);
    background:transparent;
    color:#94a3b8;
    padding:0;
  }
  .navbar-main .nav-subtoggle:focus{
    outline:none;
    color:#fff;
  }
  .navbar-main .nav-subtoggle i{
    font-size:18px;
    transition:transform .2s ease,color .2s ease;
  }
  .navbar-main .navbar-nav>li.is-mobile-open > .mobile-nav-parent .nav-subtoggle i{
    transform:rotate(180deg);
    color:var(--primary);
  }
  .navbar-main .dropdown-menu{
    position:static;
    float:none;
    width:100%;
    display:none;
    box-shadow:none;
    border:none;
    border-left:1px solid rgba(14,165,233,.22);
    margin:0 0 8px 10px;
    padding:4px 0;
    background:transparent;
  }
  .navbar-main .navbar-nav>li.is-mobile-open > .dropdown-menu{
    display:block;
  }
  .navbar-main .dropdown-menu>li>a{
    padding:10px 14px;
  }
  .navbar-toggle{
    margin:0;
    width:30px;
    height:30px;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    gap:4px;
    padding:0;
    border:none;
    background:transparent;
    box-shadow:none;
    opacity:.92;
  }
  .navbar-toggle .icon-bar{
    display:block;
    width:18px;
    height:1.5px;
    margin:0;
    border-radius:999px;
    background-color:rgba(226,232,240,.96);
  }
  .navbar-toggle:hover,
  .navbar-toggle:focus{
    background:transparent;
    opacity:1;
  }
  .navbar-toggle:hover .icon-bar,
  .navbar-toggle:focus .icon-bar{
    background-color:#ffffff;
  }
  .inner-banner{height:160px;}
  .inner-banner--category{height:180px;}
  .inner-banner .caption h1{font-size:22px;letter-spacing:1px;}
  .home-section{padding:40px 0;}
  footer{padding:35px 0 0;}
  .article-card .thumb{aspect-ratio:4/3;}
  .article-card,
  .sidebar-widget,
  .content-panel,
  .article-detail,
  .page-article{max-width:100%;overflow:hidden;}
  .content-panel-body,
  .article-detail,
  .page-article{padding:20px 16px; border-radius:16px;}
  .article-title{font-size:22px;}
  .article-detail,
  .page-article{padding:20px 16px;border-radius:16px;}
  .article-nav{flex-direction:column;gap:10px;}
  .article-nav div{padding:12px 14px;}
  .search-head{padding:14px 16px;font-size:14px;}
  .sidebar-widget{margin-bottom:20px;}
  .top-contact-links{justify-content:flex-start;}
  .top-contact-pill{padding:5px 10px;}
  .float-call{width:46px;height:46px;line-height:46px;font-size:18px;right:16px;bottom:70px;}
  .cat-tab-bar{padding:14px 16px;gap:8px;border-radius:14px;margin-bottom:20px;}
  .cat-tab{padding:8px 16px;font-size:13px;border-radius:10px;}
  .category-cta{margin-top:32px;}
  .cta-inner{padding:24px 20px;flex-direction:column;text-align:center;border-radius:16px;}
  .cta-text h3{font-size:18px;}
  .cta-actions{flex-direction:column;width:100%;}
  .cta-btn{justify-content:center;padding:12px 20px;font-size:14px;}
  .empty-state--lg{padding:60px 20px;}
  .empty-state--lg .empty-state-icon{width:80px;height:80px;}
  .empty-state--lg h3{font-size:18px;}
  .card-grid{margin:0 -8px;}
  .card-grid>[class*="col-"]{padding:0 8px;}
}

@media(min-width:768px){
  .navbar-main .navbar-nav>li.dropdown:hover > .dropdown-menu,
  .navbar-main .navbar-nav>li.dropdown:focus-within > .dropdown-menu{
    display:block;
  }
}
</style>
@stack('head-styles')
</head>
<body>

@include('partials.topbar')
@include('partials.navbar')

@yield('content')

<!-- 悬浮电话 -->
<a class="float-call" href="tel:{{ $configs['hot_tel'] ?? '18796987555' }}" title="电话咨询">
  <i class="fa fa-phone"></i>
</a>

@include('partials.footer')

<script src="https://cdn.bootcdn.net/ajax/libs/jquery/2.2.4/jquery.min.js"></script>
<script src="https://cdn.bootcdn.net/ajax/libs/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<script>
$(function () {
  var mobileBreakpoint = 767;

  function isMobileNav() {
    return window.innerWidth <= mobileBreakpoint;
  }

  function resetMobileDropdowns() {
    $('.navbar-main .navbar-nav > li.dropdown').removeClass('is-mobile-open');
    $('.navbar-main .nav-subtoggle').attr('aria-expanded', 'false');
  }

  $('.navbar-main .nav-subtoggle').on('click', function (event) {
    if (!isMobileNav()) {
      return;
    }

    event.preventDefault();
    event.stopPropagation();

    var item = $(this).closest('li.dropdown');
    var willOpen = !item.hasClass('is-mobile-open');

    item.siblings('.dropdown').removeClass('is-mobile-open')
      .find('.nav-subtoggle').attr('aria-expanded', 'false');

    item.toggleClass('is-mobile-open', willOpen);
    $(this).attr('aria-expanded', willOpen ? 'true' : 'false');
  });

  $('.navbar-main .navbar-nav a').on('click', function () {
    if (!isMobileNav()) {
      return;
    }

    $('#site-nav').collapse('hide');
    resetMobileDropdowns();
  });

  $('#site-nav').on('hidden.bs.collapse', function () {
    resetMobileDropdowns();
  });

  $(window).on('resize', function () {
    if (!isMobileNav()) {
      resetMobileDropdowns();
    }
  });
});
</script>
@stack('scripts')
@if(!empty($configs['analytics_baidu']))
{!! $configs['analytics_baidu'] !!}
@endif
@if(!empty($configs['analytics_ga']))
{!! $configs['analytics_ga'] !!}
@endif
</body>
</html>
