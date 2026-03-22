<x-filament-panels::page>
    <form wire:submit.prevent="save">
        {{ $this->form }}
        <div class="mt-6 flex items-center gap-3">
            <x-filament::button type="submit" size="lg" icon="heroicon-o-check">
                保存首页配置
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
