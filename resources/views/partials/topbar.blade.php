<div class="mobile-contact-strip visible-xs">
  <span><i class="fa fa-weixin"></i> 微信 {{ $configs['wechat_id'] ?? '18915833160' }}</span>
  <a href="tel:{{ $configs['hot_tel'] ?? '18796987555' }}"><i class="fa fa-phone"></i> 电话咨询</a>
</div>

<!-- 顶部信息栏 -->
<div class="top-bar hidden-xs">
  <div class="container">
    <div class="row">
      <div class="col-sm-6">
        <i class="fa fa-phone"></i> 咨询热线：<strong>{{ $configs['hot_tel'] ?? '18796987555' }}</strong>
        &nbsp;&nbsp;
        <i class="fa fa-map-marker"></i> {{ $configs['address'] ?? '江苏省常州市钟楼区怀德中路275号' }}
      </div>
      <div class="col-sm-6 text-right">
        <div class="top-contact-links">
          <span class="top-contact-pill">
            <i class="fa fa-weixin"></i>
            微信：<strong>{{ $configs['wechat_id'] ?? '18915833160' }}</strong>
          </span>
          <span><i class="fa fa-envelope-o"></i> {{ $configs['email'] ?? 'service@czdsyx.com' }}</span>
        </div>
      </div>
    </div>
  </div>
</div>
