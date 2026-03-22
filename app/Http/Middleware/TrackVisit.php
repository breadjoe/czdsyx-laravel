<?php

namespace App\Http\Middleware;

use App\Models\VisitLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class TrackVisit
{
    /**
     * 排除的路径前缀（静态资源、后台、API等不记录）
     */
    private array $excludePrefixes = [
        '/admin', '/livewire', '/filament', '/storage', '/uploads',
        '/favicon.ico', '/robots.txt', '/sitemap.xml',
    ];

    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // 仅记录前台 GET 请求，排除静态/后台等
        if ($request->method() !== 'GET') {
            return $response;
        }

        $path = '/' . ltrim($request->path(), '/');
        foreach ($this->excludePrefixes as $prefix) {
            if (str_starts_with($path, $prefix)) {
                return $response;
            }
        }

        try {
            // 同一 IP + 同一路径 5 分钟内不重复记录
            $ip = $request->ip();
            $cacheKey = 'visit:' . md5($ip . $path);
            if (Cache::has($cacheKey)) {
                return $response;
            }
            Cache::put($cacheKey, true, 300);

            // 异步写入（dispatch after response）
            app()->terminating(function () use ($request, $ip, $path) {
                try {
                    $this->recordVisit($request, $ip, $path);
                } catch (\Throwable $e) {
                    // 静默忽略，不影响响应
                }
            });
        } catch (\Throwable $e) {
            // 访问追踪失败不应影响页面正常访问
        }

        return $response;
    }

    private function recordVisit(Request $request, string $ip, string $path): void
    {
        $ua = $request->userAgent() ?? '';
        $parsed = $this->parseUserAgent($ua);
        $geo = $this->getIpGeo($ip);

        VisitLog::create([
            'ip'         => $ip,
            'path'       => mb_substr($path, 0, 500),
            'method'     => 'GET',
            'user_agent' => mb_substr($ua, 0, 1000),
            'referer'    => mb_substr($request->header('referer', ''), 0, 1000) ?: null,
            'country'    => $geo['country'] ?? null,
            'region'     => $geo['region'] ?? null,
            'city'       => $geo['city'] ?? null,
            'isp'        => $geo['isp'] ?? null,
            'device'     => $parsed['device'],
            'browser'    => $parsed['browser'],
            'os'         => $parsed['os'],
            'visited_at' => now(),
        ]);
    }

    private function getIpGeo(string $ip): array
    {
        // 内网 IP 不查询
        if (in_array($ip, ['127.0.0.1', '::1']) || str_starts_with($ip, '10.') || str_starts_with($ip, '192.168.')) {
            return ['country' => '本地', 'region' => '', 'city' => '', 'isp' => ''];
        }

        // 缓存 IP 查询结果 24 小时
        $cacheKey = 'ip_geo:' . $ip;
        return Cache::remember($cacheKey, 86400, function () use ($ip) {
            return $this->queryIpApi($ip);
        });
    }

    private function queryIpApi(string $ip): array
    {
        try {
            $ctx = stream_context_create(['http' => ['timeout' => 3]]);
            // 使用太平洋网络 IP 查询（国内可用）
            $url = "https://whois.pconline.com.cn/ipJson.jsp?ip=" . urlencode($ip) . "&json=true";
            $raw = @file_get_contents($url, false, $ctx);
            if ($raw) {
                // 响应可能是 GBK 编码
                $json = mb_detect_encoding($raw, 'UTF-8', true) ? $raw : mb_convert_encoding($raw, 'UTF-8', 'GBK');
                $data = json_decode($json, true);
                if (!$data) return ['country' => '', 'region' => '', 'city' => '', 'isp' => ''];
                $addr = trim($data['addr'] ?? '');
                $err = $data['err'] ?? '';

                if (empty($err)) {
                    // 国内 IP：从 addr 中提取 ISP（格式："江苏省常州市 电信"）
                    $isp = '';
                    if ($addr && preg_match('/\s+(.+)$/', $addr, $m)) {
                        $isp = trim($m[1]);
                    }
                    return [
                        'country' => '中国',
                        'region'  => $data['pro'] ?? '',
                        'city'    => $data['city'] ?? '',
                        'isp'     => $isp,
                    ];
                }

                // 海外 IP（err=noprovince）：从 addr 解析国家和机构
                if ($addr) {
                    // addr 格式如 "美国Microsoft公司" 或 "日本"
                    return [
                        'country' => $addr,
                        'region'  => '',
                        'city'    => '',
                        'isp'     => '',
                    ];
                }
            }
        } catch (\Throwable $e) {
            // 查询失败静默处理
        }
        return ['country' => '', 'region' => '', 'city' => '', 'isp' => ''];
    }

    private function parseUserAgent(string $ua): array
    {
        // 设备
        $device = 'Desktop';
        if (preg_match('/Mobile|Android|iPhone|iPad/i', $ua)) {
            $device = preg_match('/iPad|Tablet/i', $ua) ? 'Tablet' : 'Mobile';
        } elseif (preg_match('/bot|crawl|spider|GPTBot|ChatGPT|Perplexity|ClaudeBot/i', $ua)) {
            $device = 'Bot';
        }

        // 浏览器
        $browser = 'Other';
        if (preg_match('/MicroMessenger/i', $ua))       $browser = '微信';
        elseif (preg_match('/Alipay/i', $ua))            $browser = '支付宝';
        elseif (preg_match('/QQBrowser/i', $ua))         $browser = 'QQ浏览器';
        elseif (preg_match('/UCBrowser/i', $ua))         $browser = 'UC浏览器';
        elseif (preg_match('/Edg\//i', $ua))             $browser = 'Edge';
        elseif (preg_match('/Chrome\/(\S+)/i', $ua, $m)) $browser = 'Chrome ' . explode('.', $m[1])[0];
        elseif (preg_match('/Firefox\/(\S+)/i', $ua, $m))$browser = 'Firefox ' . explode('.', $m[1])[0];
        elseif (preg_match('/Safari/i', $ua) && !preg_match('/Chrome/i', $ua)) $browser = 'Safari';
        elseif (preg_match('/GPTBot|ChatGPT/i', $ua))    $browser = 'GPTBot';
        elseif (preg_match('/Perplexity/i', $ua))        $browser = 'PerplexityBot';
        elseif (preg_match('/ClaudeBot/i', $ua))         $browser = 'ClaudeBot';
        elseif (preg_match('/Baiduspider/i', $ua))       $browser = '百度蜘蛛';
        elseif (preg_match('/Googlebot/i', $ua))         $browser = 'Googlebot';
        elseif (preg_match('/bingbot/i', $ua))           $browser = 'Bingbot';

        // OS
        $os = 'Other';
        if (preg_match('/Windows NT 10/i', $ua))         $os = 'Windows 10+';
        elseif (preg_match('/Windows/i', $ua))           $os = 'Windows';
        elseif (preg_match('/Mac OS X (\d+[\._]\d+)/i', $ua, $m)) $os = 'macOS ' . str_replace('_', '.', $m[1]);
        elseif (preg_match('/iPhone OS (\d+)/i', $ua, $m)) $os = 'iOS ' . $m[1];
        elseif (preg_match('/Android (\d+)/i', $ua, $m))   $os = 'Android ' . $m[1];
        elseif (preg_match('/Linux/i', $ua))             $os = 'Linux';

        return compact('device', 'browser', 'os');
    }
}
