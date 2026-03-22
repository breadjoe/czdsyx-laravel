<!-- 底部 -->
<footer>
  <div class="container">
    <div class="row">
      <div class="col-md-4 col-sm-6">
        @if(!empty($configs['sj_logo']))
          <div class="footer-logo"><img src="/uploads/{{ $configs['sj_logo'] }}" alt=""></div>
        @else
          <h3 style="color:#fff;margin-top:0;">{{ $configs['company_name'] ?? '常州道声' }}</h3>
        @endif
        <p class="footer-desc">{{ $configs['seo_description'] ?? '常州道声主营汽车音响改装、隔音工程，提供奔驰宝马大众奥迪专车专用音响方案。' }}</p>
      </div>
      <div class="col-md-4 col-sm-6">
        <h4>联系我们</h4>
        <div class="contact-item"><i class="fa fa-phone"></i>{{ $configs['hot_tel'] ?? '18796987555' }}</div>
        <div class="contact-item"><i class="fa fa-envelope-o"></i>{{ $configs['email'] ?? 'service@czdsyx.com' }}</div>
        <div class="contact-item"><i class="fa fa-map-marker"></i>{{ $configs['address'] ?? '江苏省常州市钟楼区怀德中路275号' }}</div>
        <div class="contact-item"><i class="fa fa-weixin"></i>{{ $configs['wechat_id'] ?? '18915833160' }}</div>
      </div>
      <div class="col-md-3 col-sm-6">
        @php
          $footerQr = $configs['wechat_qr'] ?? ($configs['ewm'] ?? '');
          $footerQrUrl = '';
          if (!empty($footerQr)) {
              $footerQrUrl = str_starts_with($footerQr, 'http') ? $footerQr : (str_starts_with($footerQr, '/uploads/') ? $footerQr : '/uploads/' . ltrim($footerQr, '/'));
          }
        @endphp
        @if(!empty($footerQrUrl))
          <h4>扫码关注</h4>
          <img src="{{ $footerQrUrl }}" alt="二维码" style="width:120px;">
        @endif
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="container">
      {{ $configs['copyright'] ?? '2009-2026 常州道声-车内音响隔音方案解决供应商!' }}
      &nbsp;&nbsp;
      <a href="https://beian.miit.gov.cn/" target="_blank" rel="nofollow">{{ $configs['beian'] ?? '苏ICP备19020526号-4' }}</a>
    </div>
  </div>
</footer>
