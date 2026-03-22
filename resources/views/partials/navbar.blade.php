<!-- 导航栏 -->
<nav class="navbar navbar-main navbar-static-top">
  <div class="container">
    <div class="navbar-header">
      <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#site-nav">
        <span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span>
      </button>
      <a class="navbar-brand logo" href="/">
        @if(!empty($configs['logo']))
          <img src="/uploads/{{ $configs['logo'] }}" alt="{{ $configs['company_name'] ?? '常州道声' }}">
        @else
          <span class="logo-text">{{ $configs['company_name'] ?? '常州道声专业汽车音响隔音' }}</span>
        @endif
      </a>
    </div>
    <div class="collapse navbar-collapse" id="site-nav">
      <ul class="nav navbar-nav navbar-right">
        <li class="{{ request()->is('/') ? 'active' : '' }}"><a href="/">首页</a></li>
        @foreach($navItems as $nav)
          @php
            // 当前导航项及其子分类的所有 ID
            $navIds = $nav->children->pluck('id')->push($nav->id);
            // 从 URL 中提取当前分类 ID（兼容 /category/5.html 和 /category/5 格式）
            $currentCatId = null;
            if (request()->is('category/*')) {
                $seg = request()->segment(2);
                $currentCatId = (int) str_replace('.html', '', $seg);
            }
            $isActive = $currentCatId && $navIds->contains($currentCatId);
          @endphp
          @if($nav->children->isNotEmpty())
            <li class="dropdown {{ $isActive ? 'active' : '' }}">
              <div class="mobile-nav-parent">
                <a href="{{ route('category.show', $nav->id) }}">
                  {{ $nav->name }} <span class="caret hidden-xs"></span>
                </a>
                <button type="button" class="nav-subtoggle visible-xs-inline-flex" aria-expanded="false" aria-label="展开{{ $nav->name }}子菜单">
                  <i class="fa fa-angle-down"></i>
                </button>
              </div>
              <ul class="dropdown-menu">
                @foreach($nav->children as $sub)
                  <li><a href="{{ route('category.show', $sub->id) }}">{{ $sub->name }}</a></li>
                @endforeach
              </ul>
            </li>
          @else
            <li class="{{ $isActive ? 'active' : '' }}">
              <a href="{{ $nav->slug ? route('category.slug', $nav->slug) : route('category.show', $nav->id) }}">{{ $nav->name }}</a>
            </li>
          @endif
        @endforeach
        <li>
          <form class="nav-search navbar-form" action="/search" method="get">
            <div class="input-group">
              <input type="text" name="q" class="form-control" placeholder="搜索..." value="{{ request('q') }}">
              <span class="input-group-btn">
                <button class="btn" type="submit"><i class="fa fa-search"></i></button>
              </span>
            </div>
          </form>
        </li>
      </ul>
    </div>
  </div>
</nav>
