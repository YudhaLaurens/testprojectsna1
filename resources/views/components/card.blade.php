@props([
    'title' => null,
    'subtitle' => null,
    'action' => null,
])

<div {{ $attributes->merge(['class' => 'bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden']) }}>
    @if($title || $subtitle || $action)
        <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50">
            <div class="flex items-center justify-between">
                <div>
                    @if($title)
                        <h3 class="text-lg font-semibold text-slate-900">{{ $title }}</h3>
                    @endif
                    @if($subtitle)
                        <p class="mt-0.5 text-xs text-slate-500">{{ $subtitle }}</p>
                    @endif
                </div>
                @if($action)
                    <div>{{ $action }}</div>
                @endif
            </div>
        </div>
    @endif
    <div class="p-6">
        {{ $slot }}
    </div>
</div>
