<x-filament-panels::page>
    <form wire:submit.prevent="save">
        {{ $this->form }}
        <div class="mt-6 flex items-center gap-3">
            <x-filament::button type="submit" size="lg" icon="heroicon-o-check">
                保存设置
            </x-filament::button>
        </div>
    </form>

    <div class="mt-6 p-4 bg-gray-50 dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700">
        <p class="text-sm text-gray-500 dark:text-gray-400">
            <strong>提示：</strong>
            sitemap.xml 地址为 <a href="{{ url('/sitemap.xml') }}" target="_blank" class="text-primary-600 underline">{{ url('/sitemap.xml') }}</a>，
            可在百度站长平台和 Google Search Console 中提交。
        </p>
    </div>
</x-filament-panels::page>
