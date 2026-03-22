@extends('layouts.app')

@section('title', $configs['seo_title'] ?? '常州音响改装,常州汽车音响')
@section('keywords', $configs['seo_keyword'] ?? '常州音响改装,常州汽车音响,常州道声')
@section('description', $configs['seo_description'] ?? '常州道声主营汽车音响改装、隔音工程')

@push('json-ld')
@php
  $geoLat = $configs['geo_latitude'] ?? '31.7713';
  $geoLng = $configs['geo_longitude'] ?? '119.9741';
  $bizType = $configs['geo_business_type'] ?? 'AutoRepair';
  $hours = explode('-', $configs['geo_opening_hours'] ?? '08:30-18:00');
  $priceRange = $configs['geo_price_range'] ?? '$$';
@endphp
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "{{ $bizType }}",
  "name": "{{ $configs['company_name'] ?? '常州道声专业汽车音响隔音' }}",
  "description": "{{ $configs['seo_description'] ?? '常州道声主营汽车音响改装、隔音工程' }}",
  "url": "{{ url('/') }}",
  "telephone": "{{ $configs['hot_tel'] ?? '18796987555' }}",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "{{ $configs['address'] ?? '怀德中路275号' }}",
    "addressLocality": "{{ $configs['geo_placename'] ?? '常州市' }}",
    "addressRegion": "江苏省",
    "postalCode": "213000",
    "addressCountry": "CN"
  },
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": {{ $geoLat }},
    "longitude": {{ $geoLng }}
  },
  "openingHoursSpecification": {
    "@type": "OpeningHoursSpecification",
    "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday"],
    "opens": "{{ $hours[0] ?? '08:30' }}",
    "closes": "{{ $hours[1] ?? '18:00' }}"
  },
  "priceRange": "{{ $priceRange }}",
  "image": "{{ url('/uploads/' . ($configs['sj_logo'] ?? '')) }}",
  "sameAs": []
}
</script>
@endpush

@push('head-styles')
<style>
/* ================================================================
   TECH DARK THEME — 首页专属样式
================================================================ */
:root {
  --tb: #07090f;
  --ts: #0d1117;
  --ts2: rgba(255,255,255,0.03);
  --tborder: rgba(255,255,255,0.07);
  --ta: #0ea5e9;
  --ta2: #22d3ee;
  --ttext: #e2e8f0;
  --tmuted: #475569;
  --tdim: #334155;
}

/* ── Hero ── */
.hero-tech {
  min-height: 100vh;
  background: var(--tb);
  position: relative;
  overflow: hidden;
  display: flex;
  align-items: center;
}
.hero-tech::before {
  content:'';
  position:absolute;
  inset:0;
  background:
    radial-gradient(circle at 18% 18%, rgba(34,211,238,.12), transparent 28%),
    radial-gradient(circle at 82% 26%, rgba(14,165,233,.1), transparent 32%),
    linear-gradient(180deg, rgba(255,255,255,.03), transparent 22%, transparent 78%, rgba(255,255,255,.02));
  pointer-events:none;
}
.hero-grid {
  position: absolute; inset: 0;
  background-image:
    linear-gradient(rgba(14,165,233,0.05) 1px, transparent 1px),
    linear-gradient(90deg, rgba(14,165,233,0.05) 1px, transparent 1px);
  background-size: 48px 48px;
  mask-image: radial-gradient(ellipse 70% 70% at 50% 40%, black 30%, transparent 100%);
  -webkit-mask-image: radial-gradient(ellipse 70% 70% at 50% 40%, black 30%, transparent 100%);
}
.hero-orb {
  position: absolute; border-radius: 50%;
  filter: blur(90px); pointer-events: none;
}
.orb-blue {
  width:600px; height:600px;
  background:radial-gradient(circle,#0ea5e9,transparent 65%);
  top:-160px; right:-60px; opacity:.18;
  animation: orb-pulse 8s ease-in-out infinite;
}
.orb-purple {
  width:400px; height:400px;
  background:radial-gradient(circle,#7c3aed,transparent 65%);
  bottom:-80px; left:5%; opacity:.12;
  animation: orb-pulse 10s ease-in-out infinite reverse;
}
@keyframes orb-pulse {
  0%,100%{transform:scale(1);opacity:.18;}
  50%{transform:scale(1.15);opacity:.28;}
}
.hero-inner {
  position: relative; z-index: 2;
  text-align: center;
  padding: 120px 20px 80px;
  width: 100%;
}
.hero-scanline {
  position:absolute;
  left:-10%;
  right:-10%;
  top:18%;
  height:1px;
  background:linear-gradient(90deg, transparent, rgba(34,211,238,.7), transparent);
  box-shadow:0 0 18px rgba(34,211,238,.45);
  animation: scan-drift 7s linear infinite;
}
@keyframes scan-drift {
  0% { transform: translateY(-30px); opacity: 0; }
  12% { opacity: .9; }
  50% { opacity: .35; }
  100% { transform: translateY(360px); opacity: 0; }
}
.hero-badge {
  display: inline-flex; align-items: center; gap: 8px;
  background: rgba(14,165,233,0.08);
  border: 1px solid rgba(14,165,233,0.22);
  color: var(--ta);
  font-size: 11px; letter-spacing: 3px;
  padding: 7px 22px; border-radius: 50px;
  margin-bottom: 32px;
}
.badge-dot {
  width:7px; height:7px; border-radius:50%;
  background: var(--ta);
  animation: dot-blink 1.6s ease-in-out infinite;
  box-shadow: 0 0 6px var(--ta);
}
@keyframes dot-blink{0%,100%{opacity:1;}50%{opacity:.15;}}
.hero-title {
  font-size: 72px; font-weight: 900;
  line-height: 1.1; margin: 0 0 20px;
  letter-spacing: -1px;
  background: linear-gradient(135deg,#ffffff 0%,#93c5fd 40%,var(--ta2) 100%);
  -webkit-background-clip: text; -webkit-text-fill-color: transparent;
  background-clip: text;
}
.hero-sub {
  font-size: 16px; color: rgba(255,255,255,0.45);
  letter-spacing: 2px; margin: 0 0 52px; line-height: 2;
}
.hero-sub .sep { color: rgba(14,165,233,0.45); margin: 0 10px; }
.hero-chip-list {
  display:flex;
  justify-content:center;
  flex-wrap:wrap;
  gap:10px;
  margin:-18px 0 34px;
}
.hero-chip {
  display:inline-flex;
  align-items:center;
  gap:8px;
  padding:10px 14px;
  border-radius:999px;
  border:1px solid rgba(148,163,184,.18);
  background:rgba(255,255,255,.04);
  color:#cbd5e1;
  font-size:12px;
  letter-spacing:.4px;
  box-shadow:inset 0 1px 0 rgba(255,255,255,.04), 0 8px 30px rgba(2,8,23,.25);
}
.hero-chip i {
  color:var(--ta2);
}
.hero-btns {
  display: flex; gap: 14px; justify-content: center;
  flex-wrap: wrap; margin-bottom: 72px;
}
.btn-tech {
  display: inline-flex; align-items: center; gap: 8px;
  padding: 14px 38px; font-size: 15px; font-weight: 600;
  border-radius: 5px; letter-spacing: .4px;
  transition: all .28s; border: none; cursor: pointer;
}
.btn-tech-fill {
  background: linear-gradient(135deg,#0ea5e9,#0369a1);
  color: #fff;
  box-shadow: 0 0 24px rgba(14,165,233,0.3);
}
.btn-tech-fill:hover {
  color: #fff;
  background: linear-gradient(135deg,#38bdf8,#0ea5e9);
  box-shadow: 0 6px 32px rgba(14,165,233,0.5);
  transform: translateY(-3px);
}
.btn-tech-outline {
  background: transparent;
  color: rgba(255,255,255,0.75);
  border: 1px solid rgba(255,255,255,0.18) !important;
}
.btn-tech-outline:hover {
  color: #fff; background: rgba(255,255,255,0.06);
  border-color: rgba(255,255,255,0.5) !important;
  transform: translateY(-3px);
}
.hero-stats {
  display: flex; justify-content: center;
  border-top: 1px solid rgba(255,255,255,0.06);
  padding-top: 52px; max-width: 540px; margin: 0 auto;
}
.home-banner-item {
  height: 560px;
  background: #07090f;
}
.hero-lux {
  position:relative;
  max-width:860px;
  margin:0 auto 46px;
  min-height:230px;
}
.hero-lux::before {
  content:'';
  position:absolute;
  left:12%;
  right:12%;
  top:42px;
  bottom:24px;
  background:radial-gradient(circle at center, rgba(14,165,233,.18), rgba(34,211,238,.04) 45%, transparent 72%);
  filter:blur(24px);
}
.lux-orbit {
  position:absolute;
  border-radius:999px;
  border:1px solid rgba(125,211,252,.16);
  box-shadow:inset 0 0 30px rgba(14,165,233,.04), 0 0 30px rgba(14,165,233,.06);
}
.lux-orbit-a {
  inset:18px 120px 18px 120px;
  animation:lux-float 7s ease-in-out infinite;
}
.lux-orbit-b {
  inset:42px 180px 42px 180px;
  border-color:rgba(34,211,238,.18);
  animation:lux-float 9s ease-in-out infinite reverse;
}
.lux-orbit-c {
  width:18px;
  height:18px;
  top:42px;
  left:18%;
  background:radial-gradient(circle, #67e8f9 0%, rgba(103,232,249,.15) 55%, transparent 70%);
  box-shadow:0 0 24px rgba(103,232,249,.45);
  border:none;
  animation:lux-dot 5.6s linear infinite;
}
@keyframes lux-float {
  0%, 100% { transform:translateY(0) scale(1); opacity:.95; }
  50% { transform:translateY(8px) scale(1.01); opacity:.72; }
}
@keyframes lux-dot {
  0% { transform:translate(0, 0); opacity:1; }
  25% { transform:translate(36px, 18px); opacity:.8; }
  50% { transform:translate(110px, 68px); opacity:.35; }
  75% { transform:translate(200px, 22px); opacity:.8; }
  100% { transform:translate(300px, 86px); opacity:1; }
}
.lux-center {
  position:relative;
  z-index:2;
  width:420px;
  max-width:100%;
  margin:0 auto;
  padding:28px 28px 24px;
  border-radius:28px;
  border:1px solid rgba(148,163,184,.16);
  background:linear-gradient(180deg, rgba(15,23,42,.66), rgba(2,6,23,.74));
  box-shadow:0 24px 80px rgba(2,6,23,.44), inset 0 1px 0 rgba(255,255,255,.06);
  backdrop-filter:blur(12px);
}
.lux-kicker {
  color:#7dd3fc;
  font-size:11px;
  letter-spacing:3.2px;
  margin-bottom:12px;
}
.lux-title {
  color:#f8fafc;
  font-size:20px;
  font-weight:700;
  letter-spacing:.4px;
  margin-bottom:18px;
}
.lux-spectrum {
  height:84px;
  display:flex;
  align-items:flex-end;
  justify-content:center;
  gap:8px;
  margin-bottom:18px;
}
.lux-spectrum span {
  width:10px;
  border-radius:999px;
  background:linear-gradient(180deg, #67e8f9 0%, #0ea5e9 55%, rgba(14,165,233,.18) 100%);
  box-shadow:0 0 12px rgba(34,211,238,.22);
  animation:bar-rise 2.4s ease-in-out infinite;
}
.lux-spectrum span:nth-child(1) { height:26px; animation-delay:-1.6s; }
.lux-spectrum span:nth-child(2) { height:52px; animation-delay:-.7s; }
.lux-spectrum span:nth-child(3) { height:72px; animation-delay:-1.1s; }
.lux-spectrum span:nth-child(4) { height:44px; animation-delay:-1.9s; }
.lux-spectrum span:nth-child(5) { height:68px; animation-delay:-.3s; }
.lux-spectrum span:nth-child(6) { height:34px; animation-delay:-1.4s; }
.lux-spectrum span:nth-child(7) { height:58px; animation-delay:-.9s; }
.lux-spectrum span:nth-child(8) { height:24px; animation-delay:-1.8s; }
@keyframes bar-rise {
  0%, 100% { transform:scaleY(.7); opacity:.58; }
  50% { transform:scaleY(1.08); opacity:1; }
}
.lux-track {
  display:flex;
  justify-content:space-between;
  gap:10px;
  flex-wrap:wrap;
  color:#94a3b8;
  font-size:11px;
  letter-spacing:1.2px;
}
.lux-card {
  position:absolute;
  z-index:2;
  width:220px;
  padding:18px 18px 16px;
  border-radius:20px;
  border:1px solid rgba(148,163,184,.13);
  background:rgba(15,23,42,.52);
  box-shadow:0 18px 44px rgba(2,6,23,.26);
  backdrop-filter:blur(10px);
  text-align:left;
}
.lux-card strong {
  display:block;
  color:#f8fafc;
  font-size:15px;
  font-weight:700;
  margin-bottom:8px;
}
.lux-card span {
  display:block;
  color:#94a3b8;
  font-size:12px;
  line-height:1.85;
}
.lux-card-left {
  left:0;
  bottom:18px;
  animation:lux-card-left 5.5s ease-in-out infinite;
}
.lux-card-right {
  right:0;
  top:18px;
  animation:lux-card-right 6.2s ease-in-out infinite;
}
.lux-card-right .wx-id {
  color:#67e8f9;
  font-size:20px;
  font-weight:700;
  letter-spacing:.6px;
  margin-top:4px;
}
@keyframes lux-card-left {
  0%, 100% { transform:translateY(0); }
  50% { transform:translateY(-7px); }
}
@keyframes lux-card-right {
  0%, 100% { transform:translateY(0); }
  50% { transform:translateY(9px); }
}
.stat-it { flex:1; text-align:center; padding:0 16px; border-right:1px solid rgba(255,255,255,.06); }
.stat-it:last-child { border-right:none; }
.stat-num {
  font-size: 40px; font-weight: 800; line-height: 1;
  background: linear-gradient(135deg,#fff,var(--ta));
  -webkit-background-clip:text; -webkit-text-fill-color:transparent;
  background-clip:text; margin-bottom:8px;
}
.stat-lbl { font-size:11px; color:var(--tdim); letter-spacing:1px; }

/* ── Features ── */
.features-tech {
  background: var(--ts);
  position: relative; overflow: hidden;
}
.features-tech::after {
  content:''; position:absolute; left:0; right:0; bottom:0; height:1px;
  background:linear-gradient(90deg,transparent,rgba(14,165,233,.15),transparent);
}
.feat-strip { display:flex; }
.feat-card {
  flex:1; padding:44px 28px; text-align:center;
  border-right:1px solid var(--tborder);
  position:relative; overflow:hidden;
  transition:background .3s;
}
.feat-card:last-child { border-right:none; }
.feat-card::before {
  content:''; position:absolute; top:0; left:0; right:0; height:2px;
  background:linear-gradient(90deg,transparent,var(--ta),transparent);
  opacity:0; transition:opacity .3s;
}
.feat-card:hover::before { opacity:1; }
.feat-card:hover { background:rgba(14,165,233,.04); }
.feat-icon {
  width:70px; height:70px; border-radius:50%;
  margin:0 auto 20px;
  background:rgba(14,165,233,.08);
  border:1px solid rgba(14,165,233,.14);
  display:flex; align-items:center; justify-content:center;
  transition:all .3s;
}
.feat-card:hover .feat-icon {
  background:rgba(14,165,233,.16);
  border-color:rgba(14,165,233,.38);
  box-shadow:0 0 22px rgba(14,165,233,.2);
  transform:scale(1.1);
}
.feat-icon i { font-size:26px; color:var(--ta); }
.feat-card h4 { font-size:15px; font-weight:700; color:var(--ttext); margin:0 0 10px; }
.feat-card p  { font-size:13px; color:var(--tmuted); margin:0; line-height:1.75; }

/* ── Douyin Promo ── */
.dy-promo {
  max-width:720px;margin:0 auto;
}
.dy-promo-inner {
  display:flex;align-items:flex-start;gap:32px;
  background:linear-gradient(135deg,rgba(14,165,233,.06),rgba(254,44,85,.06));
  border:1px solid rgba(255,255,255,.08);
  border-radius:16px;padding:36px 40px;
  position:relative;overflow:hidden;
}
.dy-promo-inner::before {
  content:'';position:absolute;top:-40px;right:-40px;
  width:120px;height:120px;border-radius:50%;
  background:radial-gradient(circle,rgba(254,44,85,.15),transparent 70%);
  pointer-events:none;
}
.dy-icon {
  flex-shrink:0;width:72px;height:72px;
  display:flex;align-items:center;justify-content:center;
  background:rgba(255,255,255,.05);border-radius:16px;
  border:1px solid rgba(255,255,255,.08);
}
.dy-title {
  font-size:20px;font-weight:700;color:#f1f5f9;margin:0 0 4px;
}
.dy-subtitle {
  font-size:13px;color:var(--ta);margin:0 0 12px;letter-spacing:.5px;
}
.dy-desc {
  font-size:14px;color:#94a3b8;line-height:1.7;margin:0 0 20px;
}
.dy-info-tags { display:flex;gap:10px;flex-wrap:wrap;margin:0 0 14px; }
.dy-tag {
  display:inline-flex;align-items:center;gap:5px;
  padding:4px 12px;border-radius:6px;
  font-size:13px;font-weight:600;
}
.dy-tag--price { background:rgba(254,44,85,.12);color:#fe6b8a; }
.dy-tag--rank { background:rgba(251,191,36,.12);color:#fbbf24; }
.dy-tip { font-size:12px;color:#64748b;margin:12px 0 0;opacity:.8; }
.dy-btns { display:flex;gap:12px;flex-wrap:wrap; }
.dy-btn {
  display:inline-flex;align-items:center;gap:6px;
  padding:10px 22px;border-radius:8px;
  font-size:14px;font-weight:600;
  cursor:pointer;transition:all .28s;
  text-decoration:none !important;
}
.dy-btn--primary {
  background:linear-gradient(135deg,#FE2C55,#d91a40);
  color:#fff;border:none;
  box-shadow:0 4px 16px rgba(254,44,85,.3);
}
.dy-btn--primary:hover {
  background:linear-gradient(135deg,#ff4d6d,#FE2C55);
  box-shadow:0 8px 28px rgba(254,44,85,.45);
  transform:translateY(-2px);color:#fff;
}
.dy-btn--outline {
  background:transparent;
  border:1px solid rgba(14,165,233,.3);
  color:#67e8f9;
}
.dy-btn--outline:hover {
  background:rgba(14,165,233,.1);
  border-color:rgba(14,165,233,.5);
  color:#67e8f9;
}
@media(max-width:767px){
  .dy-promo-inner { flex-direction:column;align-items:center;text-align:center;padding:28px 20px; }
  .dy-title { font-size:18px; }
  .dy-info-tags { justify-content:center; }
  .dy-btns { justify-content:center; }
  .dy-btn { padding:10px 18px;font-size:13px; }
  .dy-tip { text-align:center; }
}

/* ── Section Common ── */
.sec { padding:88px 0; }
.sec-dark { background:var(--tb); }
.sec-surf { background:var(--ts); }
.sec-hd { text-align:center; margin-bottom:60px; }
.sec-label {
  font-size:11px; letter-spacing:4px; color:var(--ta);
  text-transform:uppercase; display:block; margin-bottom:12px;
}
.sec-h2 {
  font-size:30px; font-weight:800; color:#f1f5f9;
  margin:0 0 18px; letter-spacing:-.5px;
}
.sec-line {
  width:36px; height:2px; margin:0 auto;
  background:linear-gradient(90deg,var(--ta),var(--ta2));
  border-radius:2px; box-shadow:0 0 8px rgba(14,165,233,.5);
}

/* ── Cases ── */
.home-case-grid {
  display:flex; flex-wrap:wrap;
}
.home-case-grid > [class*="col-"] {
  display:flex;
}
.home-news-grid {
  display:flex; flex-wrap:wrap;
}
.home-news-grid > [class*="col-"] {
  display:flex;
}
.case-card {
  display:flex; flex-direction:column; border-radius:8px; overflow:hidden;
  margin-bottom:24px; width:100%;
  background:var(--ts);
  border:1px solid var(--tborder);
  transition:all .32s;
}
.case-card:hover {
  border-color:rgba(14,165,233,.3);
  box-shadow:0 10px 36px rgba(14,165,233,.12);
  transform:translateY(-5px);
}
.case-card .c-thumb {
  height:200px; overflow:hidden; position:relative; background:#111;
}
.case-card .c-thumb img { width:100%;height:100%;object-fit:cover;transition:transform .5s; }
.case-card:hover .c-thumb img { transform:scale(1.08); }
.case-card .c-thumb-over {
  position:absolute; inset:0;
  background:linear-gradient(to top,rgba(7,9,15,.75) 0%,transparent 55%);
}
.no-img-tech {
  width:100%;height:100%;
  background:linear-gradient(135deg,#0d1117,#111827);
  display:flex;align-items:center;justify-content:center;
}
.no-img-tech i { font-size:40px;color:#1e3a5f; }
.case-card .c-body { padding:16px 18px; flex:1; }
.case-card .c-body h3 {
  font-size:14px;font-weight:600;color:#cbd5e1;line-height:1.5;
  margin:0 0 6px;
  display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;
}
.case-card:hover .c-body h3 { color:var(--ta); }
.case-card .c-body .c-sum {
  font-size:12px;color:var(--tdim);line-height:1.65;
  display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;
}
.btn-more {
  display:inline-flex;align-items:center;gap:8px;
  padding:11px 36px;
  border:1px solid rgba(14,165,233,.28);
  color:var(--ta);font-size:14px;font-weight:600;
  border-radius:4px;letter-spacing:.5px;
  background:rgba(14,165,233,.05);
  transition:all .28s;margin-top:16px;
}
.btn-more:hover {
  background:var(--ta);color:#fff;
  border-color:var(--ta);
  box-shadow:0 6px 22px rgba(14,165,233,.35);
  transform:translateY(-2px);
}

/* ── News ── */
.news-card-tech {
  display:flex;
  border:1px solid var(--tborder);
  border-radius:8px;overflow:hidden;
  margin-bottom:20px;
  background:var(--ts2);
  transition:all .28s;position:relative;
}
.news-card-tech::before {
  content:'';position:absolute;left:0;top:0;bottom:0;width:2px;
  background:linear-gradient(180deg,var(--ta),var(--ta2));
  opacity:0;transition:opacity .28s;
}
.news-card-tech:hover::before { opacity:1; }
.news-card-tech:hover {
  border-color:rgba(14,165,233,.2);
  box-shadow:0 4px 20px rgba(14,165,233,.08);
  transform:translateX(4px);
  background:rgba(14,165,233,.03);
}
.news-card-tech .n-thumb {
  width:130px;min-width:130px;height:100px;
  overflow:hidden;flex-shrink:0;background:#0d1117;
}
.news-card-tech .n-thumb img { width:100%;height:100%;object-fit:cover;transition:transform .4s; }
.news-card-tech:hover .n-thumb img { transform:scale(1.08); }
.n-nophoto {
  width:100%;height:100%;
  background:linear-gradient(135deg,#0d1117,#111827);
  display:flex;align-items:center;justify-content:center;
}
.n-nophoto i { font-size:26px;color:#1e3a5f; }
.news-card-tech .n-info {
  padding:14px 16px;flex:1;overflow:hidden;
  display:flex;flex-direction:column;justify-content:space-between;
}
.news-card-tech .n-info h3 {
  font-size:14px;font-weight:600;color:#cbd5e1;margin:0 0 6px;
  line-height:1.55;
  display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;
}
.news-card-tech:hover .n-info h3 { color:#38bdf8; }
.n-sum {
  font-size:12px;color:var(--tdim);line-height:1.7;flex:1;
  display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;
}
.n-meta { font-size:11px;color:var(--tdim);margin-top:8px;display:flex;gap:12px; }
.n-meta i { color:var(--ta);margin-right:3px; }

/* ── Contact ── */
.contact-tech {
  background:var(--ts);position:relative;overflow:hidden;
}
.ct-grid {
  position:absolute;inset:0;
  background-image:
    linear-gradient(rgba(14,165,233,.03) 1px,transparent 1px),
    linear-gradient(90deg,rgba(14,165,233,.03) 1px,transparent 1px);
  background-size:30px 30px;
}
.ct-inner { position:relative;z-index:1; }
.contact-tech .form-control {
  background:rgba(255,255,255,.04);
  border:1px solid rgba(255,255,255,.08);
  color:#e2e8f0;border-radius:6px;
  font-size:14px;padding:12px 16px;height:auto;
}
.contact-tech .form-control:focus {
  background:rgba(14,165,233,.06);
  border-color:rgba(14,165,233,.4);
  box-shadow:0 0 0 3px rgba(14,165,233,.1);
  color:#fff;outline:none;
}
.contact-tech .form-control::placeholder { color:#334155; }
.btn-tech-sub {
  width:100%;padding:14px;
  background:linear-gradient(135deg,#0ea5e9,#0369a1);
  color:#fff;border:none;border-radius:6px;
  font-size:15px;font-weight:600;letter-spacing:.5px;
  cursor:pointer;transition:all .28s;
  box-shadow:0 4px 18px rgba(14,165,233,.28);
}
.btn-tech-sub:hover {
  background:linear-gradient(135deg,#38bdf8,#0ea5e9);
  box-shadow:0 8px 30px rgba(14,165,233,.45);
  transform:translateY(-2px);
}
.ci-tech-list { margin-top:8px; }
.ci-row {
  display:flex;align-items:flex-start;gap:16px;
  padding:18px 0;border-bottom:1px solid rgba(255,255,255,.04);
}
.ci-row:last-child { border-bottom:none; }
.ci-ic {
  width:42px;height:42px;min-width:42px;
  border-radius:8px;
  background:rgba(14,165,233,.1);
  border:1px solid rgba(14,165,233,.15);
  display:flex;align-items:center;justify-content:center;
}
.ci-ic i { color:var(--ta);font-size:16px; }
.ci-lbl { font-size:10px;color:var(--tdim);letter-spacing:1.5px;margin-bottom:3px;text-transform:uppercase; }
.ci-val { font-size:14px;color:#94a3b8; }

/* 微信二维码区块 */
.wechat-qr-box {
  display:flex;align-items:flex-start;gap:20px;
  background:rgba(14,165,233,.04);
  border:1px solid rgba(14,165,233,.12);
  border-radius:12px;padding:20px;
  margin-top:20px;
}
.wechat-qr-box .qr-img {
  width:110px;height:110px;flex-shrink:0;
  border-radius:8px;
  border:2px solid rgba(14,165,233,.2);
  object-fit:cover;
  background:#111;
}
.wechat-qr-box .qr-placeholder {
  width:110px;height:110px;flex-shrink:0;
  border-radius:8px;border:2px dashed rgba(14,165,233,.2);
  background:rgba(14,165,233,.04);
  display:flex;align-items:center;justify-content:center;
}
.wechat-qr-box .qr-placeholder i { font-size:32px;color:rgba(14,165,233,.3); }
.wechat-qr-info strong {
  display:block;color:#38bdf8;
  font-size:15px;font-weight:700;margin-bottom:8px;
}
.wechat-qr-info .wid {
  font-size:18px;font-weight:700;
  color:#e2e8f0;letter-spacing:.5px;
  margin-bottom:8px;
}
.wechat-qr-info .wdesc {
  font-size:12px;color:var(--tdim);line-height:1.8;
}

/* ── Responsive ── */
@media(max-width:991px) {
  .hero-title { font-size:46px; }
  .hero-lux { min-height:auto; padding-bottom:8px; }
  .lux-orbit-a { inset:16px 52px 36px 52px; }
  .lux-orbit-b { inset:38px 92px 62px 92px; }
  .lux-card {
    position:relative;
    width:auto;
    margin:16px auto 0;
    left:auto;
    right:auto;
    top:auto;
    bottom:auto;
    max-width:420px;
    animation:none;
  }
  .feat-strip { flex-wrap:wrap; }
  .feat-card { width:50%;border-bottom:1px solid var(--tborder); }
  .feat-card:nth-child(2n) { border-right:none; }
}
@media(max-width:767px) {
  #home-banner .carousel-indicators { bottom: 8px; }
  .home-banner-item { height: 210px; }
  #home-banner .carousel-control { width: 40px; }
  .hero-tech { min-height:auto; }
  .hero-inner { padding:72px 16px 46px; }
  .hero-badge {
    margin-bottom:24px;
    padding:6px 16px;
    font-size:10px;
    letter-spacing:2px;
  }
  .hero-title {
    font-size:28px;
    line-height:1.18;
    margin-bottom:16px;
  }
  .hero-sub {
    font-size:13px;
    letter-spacing:0;
    line-height:1.75;
    margin-bottom:28px;
  }
  .hero-sub .sep {
    display:block;
    margin:2px 0;
    font-size:0;
    color:transparent;
  }
  .hero-chip-list {
    margin:0 0 24px;
    gap:8px;
    display:grid;
    grid-template-columns:repeat(2, minmax(0, 1fr));
  }
  .hero-chip {
    padding:10px 12px;
    font-size:11px;
    max-width:100%;
    justify-content:center;
    text-align:center;
    min-height:42px;
  }
  .hero-chip:nth-child(3) { grid-column:1 / -1; }
  .hero-btns {
    gap:10px;
    margin-bottom:28px;
    display:grid;
    grid-template-columns:1fr;
  }
  .btn-tech { width:100%; max-width:320px; justify-content:center; padding:13px 18px; }
  .hero-lux {
    min-height: 0;
    margin-bottom:26px;
    display:flex;
    flex-direction:column;
    gap:14px;
    max-width:100%;
  }
  .lux-orbit-a,
  .lux-orbit-b,
  .lux-orbit-c,
  .hero-scanline,
  .hero-orb { display:none; }
  .lux-center { width:100%; padding:18px 16px 16px; border-radius:20px; }
  .lux-title { font-size:16px; }
  .lux-track {
    justify-content:center;
    gap:8px 14px;
    font-size:10px;
  }
  .lux-card { width:100%; max-width:none; }
  .hero-stats {
    max-width:none;
    display:grid;
    grid-template-columns:repeat(3, minmax(0, 1fr));
    gap:10px;
    padding-top:24px;
    border-top:none;
  }
  .stat-it {
    min-width:0;
    border:none;
    border-bottom:none;
    padding:14px 8px 12px;
    border-radius:18px;
    background:rgba(255,255,255,.03);
    box-shadow:inset 0 1px 0 rgba(255,255,255,.04);
  }
  .stat-it:last-child { padding-bottom:12px; }
  .stat-num { font-size:24px; }
  .stat-lbl {
    font-size:10px;
    letter-spacing:.6px;
    line-height:1.5;
  }
  .sec { padding:48px 0; }
  .sec-h2 { font-size:22px; }
  .feat-strip {
    display:grid;
    grid-template-columns:repeat(2, minmax(0, 1fr));
  }
  .feat-card {
    width:auto;
    border-right:1px solid var(--tborder);
    border-bottom:1px solid var(--tborder);
    padding:28px 16px;
  }
  .feat-card:nth-child(2n) { border-right:none; }
  .feat-card:nth-last-child(-n+2) { border-bottom:none; }
  .feat-icon {
    width:56px;
    height:56px;
    margin-bottom:14px;
  }
  .feat-icon i { font-size:22px; }
  .feat-card h4 { font-size:14px; }
  .feat-card p { font-size:12px; line-height:1.7; }
  .home-case-grid > div:nth-child(n+5),
  .home-news-grid > div:nth-child(n+5) { display:none; }
  .case-card .c-thumb { height: 180px; }
  .case-card .c-body { padding:14px 14px 16px; }
  .news-card-tech {
    flex-direction:column;
    overflow:hidden;
  }
  .news-card-tech .n-thumb { width:100%;min-width:100%;height:160px; }
  .news-card-tech .n-info { padding:14px; }
  .n-sum {
    line-clamp:3;
    -webkit-line-clamp:3;
  }
  .n-meta { flex-wrap:wrap; gap:6px 12px; }
  .contact-tech .sec-h2 { margin-bottom:10px; }
  .contact-side { padding-top:24px !important; }
  .contact-tech .form-control { font-size:16px; }
  .ci-row { gap:12px; }
  .ci-ic {
    width:38px;
    height:38px;
    min-width:38px;
  }
  .ci-val { font-size:13px; line-height:1.75; }
  .wechat-qr-box {
    flex-direction:column;
    align-items:center;
    text-align:center;
    padding:18px 14px;
    border-radius:18px;
  }
  .wechat-qr-info .wid { font-size:16px; }
}

/* ── Location / Map ── */
.location-sec {
  background:var(--tb);position:relative;overflow:hidden;
  border-top:1px solid rgba(255,255,255,.04);
}
.loc-grid {
  display:grid;grid-template-columns:1fr 1fr;gap:0;
  min-height:420px;
}
.loc-map {
  position:relative;overflow:hidden;
  background:#0a0f1a;
}
.loc-map iframe {
  width:100%;height:100%;min-height:420px;
  border:none;filter:invert(90%) hue-rotate(180deg) brightness(1.1) contrast(.9);
}
.loc-info {
  display:flex;flex-direction:column;justify-content:center;
  padding:48px 40px;
}
.loc-info .sec-label {
  text-align:left;display:block;margin-bottom:8px;
}
.loc-info .sec-h2 {
  text-align:left;margin-bottom:20px;font-size:26px;
}
.loc-addr {
  font-size:15px;color:#cbd5e1;line-height:1.8;margin-bottom:24px;
}
.loc-addr i {
  color:var(--ta);margin-right:8px;width:18px;text-align:center;
}
.loc-nav-btns {
  display:flex;gap:12px;flex-wrap:wrap;
}
.loc-nav-btn {
  display:inline-flex;align-items:center;gap:8px;
  padding:12px 24px;border-radius:8px;
  font-size:14px;font-weight:600;letter-spacing:.3px;
  cursor:pointer;transition:all .28s;
  text-decoration:none !important;
}
.loc-nav-btn--primary {
  background:linear-gradient(135deg,#0ea5e9,#0369a1);
  color:#fff;border:none;
  box-shadow:0 4px 16px rgba(14,165,233,.3);
}
.loc-nav-btn--primary:hover {
  background:linear-gradient(135deg,#38bdf8,#0ea5e9);
  box-shadow:0 8px 28px rgba(14,165,233,.45);
  transform:translateY(-2px);color:#fff;
}
.loc-nav-btn--outline {
  background:transparent;
  border:1px solid rgba(14,165,233,.3);
  color:#67e8f9;
}
.loc-nav-btn--outline:hover {
  background:rgba(14,165,233,.1);
  border-color:rgba(14,165,233,.5);
  color:#67e8f9;
}
.loc-hours {
  margin-top:24px;padding-top:20px;
  border-top:1px solid rgba(255,255,255,.06);
  font-size:13px;color:#64748b;
}
.loc-hours strong { color:#94a3b8; }
@media(max-width:991px){
  .loc-grid { grid-template-columns:1fr; }
  .loc-map iframe { min-height:280px; }
  .loc-info { padding:32px 20px; }
  .loc-info .sec-h2 { font-size:22px; }
  .loc-nav-btns { flex-direction:column; }
  .loc-nav-btn { justify-content:center; }
}
</style>
@endpush

@section('content')

{{-- ════════════════ HERO BANNER ════════════════ --}}
@if($banners->isNotEmpty())
<section style="position:relative;overflow:hidden;background:#07090f;">
  <div id="home-banner" class="carousel slide" data-ride="carousel" data-interval="4500"
       style="overflow:hidden;">
    <ol class="carousel-indicators">
      @foreach($banners as $banner)
      <li data-target="#home-banner" data-slide-to="{{ $loop->index }}"
          class="{{ $loop->first ? 'active' : '' }}"></li>
      @endforeach
    </ol>
    <div class="carousel-inner" role="listbox">
      @foreach($banners as $banner)
      <div class="item home-banner-item {{ $loop->first ? 'active' : '' }}">
        @if($banner->link)
          <a href="{{ $banner->link }}">
            <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}"
                 style="width:100%;height:100%;object-fit:cover;opacity:.75;">
          </a>
        @else
          <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}"
               style="width:100%;height:100%;object-fit:cover;opacity:.75;">
        @endif
      </div>
      @endforeach
    </div>
    <a class="left carousel-control" href="#home-banner" role="button" data-slide="prev"
       style="background:rgba(0,0,0,.3);width:50px;opacity:.7;">
      <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
    </a>
    <a class="right carousel-control" href="#home-banner" role="button" data-slide="next"
       style="background:rgba(0,0,0,.3);width:50px;opacity:.7;">
      <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
    </a>
  </div>
</section>
@else
<section class="hero-tech">
  <div class="hero-grid"></div>
  <div class="hero-orb orb-blue"></div>
  <div class="hero-orb orb-purple"></div>
  <div class="hero-scanline"></div>
  <div class="container">
    <div class="hero-inner">
      <div class="hero-badge">
        <span class="badge-dot"></span>
        HIGH-END SOUND LAB
      </div>
      <h1 class="hero-title">{{ $configs['home_hero_title'] ?? '常州道声专业汽车音响隔音' }}</h1>
      <p class="hero-sub">
        @php
          $sub = $configs['home_hero_subtitle'] ?? '专业汽车音响改装 · 隔音工程 · 魔乐歌 · 布鲁斯';
          $parts = array_map('trim', explode('·', $sub));
        @endphp
        @foreach($parts as $part)
          {{ $part }}@if(!$loop->last)<span class="sep">·</span>@endif
        @endforeach
      </p>
      <div class="hero-chip-list">
        <span class="hero-chip"><i class="fa fa-microchip"></i> DSP 精细调校</span>
        <span class="hero-chip"><i class="fa fa-volume-up"></i> 声场定位优化</span>
        <span class="hero-chip"><i class="fa fa-shield"></i> 原车位无损升级</span>
      </div>
      <div class="hero-btns">
        <a href="{{ route('category.show', 1) }}" class="btn-tech btn-tech-fill">
          {{ $configs['home_hero_btn1'] ?? '查看改装案例' }} <i class="fa fa-arrow-right"></i>
        </a>
        <a href="#contact" class="btn-tech btn-tech-outline">
          <i class="fa fa-phone"></i> {{ $configs['home_hero_btn2'] ?? '免费预约咨询' }}
        </a>
      </div>
      <div class="hero-lux">
        <div class="lux-orbit lux-orbit-a"></div>
        <div class="lux-orbit lux-orbit-b"></div>
        <div class="lux-orbit lux-orbit-c"></div>
        <div class="lux-card lux-card-left">
          <strong>按车型定制方案</strong>
          <span>根据车厢结构、预算与听感偏好做系统搭配，不做生硬套装堆砌。</span>
        </div>
        <div class="lux-center">
          <div class="lux-kicker">PREMIUM ACOUSTIC EXPERIENCE</div>
          <div class="lux-title">更安静的车厢底噪，更稳定的人声结像，更通透的高频层次</div>
          <div class="lux-spectrum">
            <span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span>
          </div>
          <div class="lux-track">
            <span>声场定位</span>
            <span>低频控制</span>
            <span>人声密度</span>
            <span>高频延展</span>
          </div>
        </div>
        <div class="lux-card lux-card-right">
          <strong>微信直连</strong>
          <span>咨询方案、预约试听、发送车型与预算，直接沟通更高效。</span>
          <div class="wx-id">{{ $configs['wechat_id'] ?? '18915833160' }}</div>
        </div>
      </div>
      <div class="hero-stats">
        <div class="stat-it">
          <div class="stat-num">{{ $configs['home_stat1_num'] ?? '15+' }}</div>
          <div class="stat-lbl">{{ $configs['home_stat1_label'] ?? '年专业经验' }}</div>
        </div>
        <div class="stat-it">
          <div class="stat-num">{{ $configs['home_stat2_num'] ?? '3000+' }}</div>
          <div class="stat-lbl">{{ $configs['home_stat2_label'] ?? '改装案例' }}</div>
        </div>
        <div class="stat-it">
          <div class="stat-num">{{ $configs['home_stat3_num'] ?? '10+' }}</div>
          <div class="stat-lbl">{{ $configs['home_stat3_label'] ?? '合作品牌' }}</div>
        </div>
      </div>
    </div>
  </div>
</section>
@endif

{{-- ════════════════ FEATURES ════════════════ --}}
<section class="features-tech">
  <div class="container-fluid" style="padding:0;">
    <div class="feat-strip">
      <div class="feat-card">
        <div class="feat-icon"><i class="fa {{ $configs['home_feat1_icon'] ?? 'fa-trophy' }}"></i></div>
        <h4>{{ $configs['home_feat1_title'] ?? '专业品牌' }}</h4>
        <p>{{ $configs['home_feat1_desc'] ?? '魔乐歌、布鲁斯等顶级品牌官方授权' }}</p>
      </div>
      <div class="feat-card">
        <div class="feat-icon"><i class="fa {{ $configs['home_feat2_icon'] ?? 'fa-cog' }}"></i></div>
        <h4>{{ $configs['home_feat2_title'] ?? '专业施工' }}</h4>
        <p>{{ $configs['home_feat2_desc'] ?? '原车位无损安装，不破坏任何内饰' }}</p>
      </div>
      <div class="feat-card">
        <div class="feat-icon"><i class="fa {{ $configs['home_feat3_icon'] ?? 'fa-headphones' }}"></i></div>
        <h4>{{ $configs['home_feat3_title'] ?? '专业调音' }}</h4>
        <p>{{ $configs['home_feat3_desc'] ?? 'MECA赛事冠军调音师坐镇，极致音质' }}</p>
      </div>
      <div class="feat-card">
        <div class="feat-icon"><i class="fa {{ $configs['home_feat4_icon'] ?? 'fa-check-circle' }}"></i></div>
        <h4>{{ $configs['home_feat4_title'] ?? '品质保障' }}</h4>
        <p>{{ $configs['home_feat4_desc'] ?? '正品行货，施工全程质保无忧' }}</p>
      </div>
    </div>
  </div>
</section>

{{-- ════════════════ DOUYIN GROUP BUY ════════════════ --}}
@if(!empty($configs['douyin_url']))
<section class="sec sec-surf">
  <div class="container">
    <div class="sec-hd">
      <span class="sec-label">EXCLUSIVE DEALS</span>
      <h2 class="sec-h2">抖音团购优惠</h2>
      <div class="sec-line"></div>
    </div>
    <div class="dy-promo">
      <div class="dy-promo-inner">
        <div class="dy-icon">
          <svg viewBox="0 0 48 48" width="56" height="56" fill="none">
            <path d="M21.6 7.2c1.2 4.8 4.8 8.4 9.6 9v5.4c-3.6-.6-6.6-2.4-8.4-4.8v16.8c0 7.2-6 12.6-13.2 11.4C3 43.2-.6 36.6 1.8 30.6c1.8-4.8 7.2-7.8 12-6v5.4c-3.6-.6-6.6 1.2-7.2 4.2-.6 3 1.2 6 4.2 6.6 3 .6 6-1.2 6.6-4.2.12-.6.12-1.2.12-1.8V7.2h4.08z" fill="url(#dy-grad)"/>
            <defs>
              <linearGradient id="dy-grad" x1="0" y1="0" x2="48" y2="48">
                <stop stop-color="#25F4EE"/>
                <stop offset=".5" stop-color="#FE2C55"/>
                <stop offset="1" stop-color="#FE2C55"/>
              </linearGradient>
            </defs>
          </svg>
        </div>
        <div class="dy-content">
          <h3 class="dy-title">{{ $configs['douyin_title'] ?? '常州道声汽车音响' }}</h3>
          <p class="dy-subtitle">{{ $configs['douyin_subtitle'] ?? '钟楼区汽修保养人气榜 · 抖音官方团购' }}</p>
          @if(!empty($configs['douyin_price']))
          <div class="dy-info-tags">
            <span class="dy-tag dy-tag--price"><i class="fa fa-tag"></i> 人均 ¥{{ $configs['douyin_price'] }}</span>
            @if(!empty($configs['douyin_rank']))
            <span class="dy-tag dy-tag--rank"><i class="fa fa-trophy"></i> {{ $configs['douyin_rank'] }}</span>
            @endif
          </div>
          @endif
          <p class="dy-desc">{{ $configs['douyin_desc'] ?? '长按复制口令，打开抖音APP搜索即可查看门店详情与团购套餐！' }}</p>
          <div class="dy-btns">
            @if(!empty($configs['douyin_kouling']))
            <button type="button" class="dy-btn dy-btn--primary" onclick="dyKouling(this)" data-kouling="{{ $configs['douyin_kouling'] }}">
              <i class="fa fa-copy"></i> <span>复制口令 · 打开抖音</span>
            </button>
            @else
            <a href="{{ $configs['douyin_url'] }}" target="_blank" rel="noopener noreferrer" class="dy-btn dy-btn--primary">
              <i class="fa fa-external-link"></i> 打开抖音团购
            </a>
            @endif
            <a href="tel:{{ $configs['hot_tel'] ?? '18796987555' }}" class="dy-btn dy-btn--outline">
              <i class="fa fa-phone"></i> 电话咨询
            </a>
          </div>
          @if(!empty($configs['douyin_kouling']))
          <p class="dy-tip">复制口令后打开抖音APP，自动跳转到门店页面</p>
          @endif
        </div>
      </div>
    </div>
  </div>
</section>
<script>
function dyKouling(btn){
  var kl=btn.getAttribute('data-kouling');
  var full=kl+'  长按复制此条消息，打开抖音搜索，查看详情';
  if(navigator.clipboard){
    navigator.clipboard.writeText(full).then(function(){
      btn.querySelector('span').textContent='已复制！打开抖音即可查看';
      btn.style.background='linear-gradient(135deg,#10b981,#059669)';
      setTimeout(function(){btn.querySelector('span').textContent='复制口令 · 打开抖音';btn.style.background='';},3000);
    });
  }else{
    var ta=document.createElement('textarea');ta.value=full;ta.style.position='fixed';ta.style.left='-9999px';
    document.body.appendChild(ta);ta.select();document.execCommand('copy');document.body.removeChild(ta);
    btn.querySelector('span').textContent='已复制！打开抖音即可查看';
    btn.style.background='linear-gradient(135deg,#10b981,#059669)';
    setTimeout(function(){btn.querySelector('span').textContent='复制口令 · 打开抖音';btn.style.background='';},3000);
  }
}
</script>
@endif

{{-- ════════════════ CASES ════════════════ --}}
@if($featuredCases->isNotEmpty())
<section class="sec sec-dark">
  <div class="container">
    <div class="sec-hd">
      <span class="sec-label">PROFESSIONAL CASES</span>
      <h2 class="sec-h2">改装案例</h2>
      <div class="sec-line"></div>
    </div>
    <div class="row home-case-grid">
      @foreach($featuredCases->take(8) as $case)
      <div class="col-lg-3 col-md-3 col-sm-4 col-xs-12">
        <a class="case-card" href="{{ route('article.show', $case->id) }}">
          <div class="c-thumb">
            @if($case->image)
              <img src="{{ $case->image_url }}" alt="{{ $case->title }}" loading="lazy">
            @else
              <div class="no-img-tech"><i class="fa fa-car"></i></div>
            @endif
            <div class="c-thumb-over"></div>
          </div>
          <div class="c-body">
            <h3>{{ $case->title }}</h3>
            @if($case->summary)
              <div class="c-sum">{{ Str::limit(strip_tags($case->summary), 55) }}</div>
            @endif
          </div>
        </a>
      </div>
      @endforeach
    </div>
    <div class="text-center">
      <a href="{{ route('category.show', 1) }}" class="btn-more">
        查看更多案例 <i class="fa fa-arrow-right"></i>
      </a>
    </div>
  </div>
</section>
@endif

{{-- ════════════════ CONTACT ════════════════ --}}
<section class="sec contact-tech" id="contact">
  <div class="ct-grid"></div>
  <div class="container ct-inner">
    <div class="row">
      <div class="col-md-5 col-sm-12">
        <span class="sec-label" style="text-align:left;display:block;">BOOK A CONSULTATION</span>
        <h2 class="sec-h2" style="text-align:left;margin-bottom:8px;">预约改装咨询</h2>
        <p style="color:var(--tmuted);font-size:14px;margin-bottom:32px;">
          专业顾问一对一为您定制最优改装方案
        </p>
        <form action="/contact" method="post">
          @csrf
          <div class="form-group">
            <input type="tel" name="phone" class="form-control" placeholder="您的联系电话 *" required>
          </div>
          <div class="form-group">
            <input type="text" name="car_brand" class="form-control" placeholder="您的车型（如：宝马5系 2022款）">
          </div>
          <div class="form-group">
            <textarea name="content" class="form-control" rows="3"
              placeholder="您的需求（音响升级 / 隔音工程 / 导航改装...）" required></textarea>
          </div>
          @if(session('contact_success'))
            <div class="alert alert-success"
                 style="background:rgba(16,185,129,.12);border:1px solid rgba(16,185,129,.3);color:#6ee7b7;border-radius:6px;font-size:13px;padding:10px 16px;">
              <i class="fa fa-check-circle"></i> {{ session('contact_success') }}
            </div>
          @endif
          <button type="submit" class="btn-tech-sub">
            立即预约 <i class="fa fa-arrow-right"></i>
          </button>
        </form>
      </div>

      <div class="col-md-6 col-md-offset-1 col-sm-12 contact-side" style="padding-top:60px;">
        <div class="ci-tech-list">
          <div class="ci-row">
            <div class="ci-ic"><i class="fa fa-phone"></i></div>
            <div>
              <div class="ci-lbl">咨询热线</div>
              <div class="ci-val" style="font-size:18px;font-weight:700;color:#e2e8f0;letter-spacing:.5px;">
                {{ $configs['hot_tel'] ?? '18796987555' }}
              </div>
            </div>
          </div>
          <div class="ci-row">
            <div class="ci-ic"><i class="fa fa-map-marker"></i></div>
            <div>
              <div class="ci-lbl">店铺地址</div>
              <div class="ci-val">{{ $configs['address'] ?? '江苏省常州市钟楼区怀德中路275号（新奇特怀德店）' }}</div>
            </div>
          </div>
          <div class="ci-row">
            <div class="ci-ic"><i class="fa fa-clock-o"></i></div>
            <div>
              <div class="ci-lbl">营业时间</div>
              <div class="ci-val">周一至周日 &nbsp; 09:00 – 18:00</div>
            </div>
          </div>
        </div>

        {{-- 微信二维码 --}}
        <div class="wechat-qr-box">
          @if(!empty($configs['wechat_qr']))
            @php $qrUrl = str_starts_with($configs['wechat_qr'], 'http') ? $configs['wechat_qr'] : url($configs['wechat_qr']); @endphp
            <img class="qr-img" src="{{ $qrUrl }}" alt="微信二维码">
          @else
            <div class="qr-placeholder"><i class="fa fa-qrcode"></i></div>
          @endif
          <div class="wechat-qr-info">
            <strong><i class="fa fa-wechat" style="margin-right:6px;"></i>微信扫码联系</strong>
            <div class="wid">{{ $configs['wechat_id'] ?? '18915833160' }}</div>
            <div class="wdesc">
              扫描左侧二维码或搜索微信号直接添加<br>
              <span style="color:rgba(14,165,233,.5);">音悦传真车改联盟 · 常州道声旗舰店</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- 地址与导航 --}}
@php
  $navLat = $configs['geo_latitude'] ?? '31.7713';
  $navLng = $configs['geo_longitude'] ?? '119.9741';
  $navAddr = $configs['address'] ?? '江苏省常州市钟楼区怀德中路275号';
  $navName = $configs['company_name'] ?? '常州道声专业汽车音响隔音';
  $navTel  = $configs['hot_tel'] ?? '18796987555';
@endphp
<section class="location-sec" id="location">
  <div class="loc-grid">
    <div class="loc-map">
      <iframe
        src="https://uri.amap.com/marker?position={{ $navLng }},{{ $navLat }}&address={{ urlencode($navAddr) }}&name={{ urlencode($navName) }}&src=czdsyx&callnative=0"
        loading="lazy"
        title="店铺位置"
        allowfullscreen></iframe>
    </div>
    <div class="loc-info">
      <span class="sec-label">FIND US</span>
      <h2 class="sec-h2">到店导航</h2>
      <div class="loc-addr">
        <p><i class="fa fa-map-marker"></i> {{ $navAddr }}</p>
        <p><i class="fa fa-phone"></i> {{ $navTel }}</p>
        <p><i class="fa fa-clock-o"></i> 周一至周日 {{ $configs['geo_opening_hours'] ?? '08:30-18:00' }}</p>
      </div>
      <div class="loc-nav-btns">
        <a class="loc-nav-btn loc-nav-btn--primary"
           href="https://uri.amap.com/navigation?to={{ $navLng }},{{ $navLat }},{{ urlencode($navName) }}&mode=car&src=czdsyx"
           target="_blank" rel="noopener">
          <i class="fa fa-location-arrow"></i> 高德地图导航
        </a>
        <a class="loc-nav-btn loc-nav-btn--outline"
           href="https://api.map.baidu.com/marker?location={{ $navLat }},{{ $navLng }}&title={{ urlencode($navName) }}&content={{ urlencode($navAddr) }}&output=html&src=czdsyx"
           target="_blank" rel="noopener">
          <i class="fa fa-map"></i> 百度地图导航
        </a>
        <a class="loc-nav-btn loc-nav-btn--outline"
           href="tel:{{ $navTel }}">
          <i class="fa fa-phone"></i> 电话咨询
        </a>
      </div>
      <div class="loc-hours">
        <strong><i class="fa fa-info-circle"></i> 温馨提示：</strong>建议提前电话预约，确保技师为您预留工位。导航搜索“{{ $navName }}”即可到达。
      </div>
    </div>
  </div>
</section>

@endsection
