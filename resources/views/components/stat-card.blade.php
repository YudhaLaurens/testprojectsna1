@props([
    'label' => null,
    'value' => null,
    'iconBg' => 'bg-indigo-100',
    'iconColor' => 'text-indigo-600',
    'trend' => null,
])

<div class="bg-white rounded-2xl shadow-sm p-6 transition-all duration-150 hover:-translate-y-0.5 hover:shadow-md border border-slate-200">
    <div class="flex items-center justify-between">
        <div class="flex-1 min-w-0">
            <p class="text-xs font-medium text-slate-500 uppercase tracking-wide mb-1">{{ $label }}</p>
            <p class="text-2xl font-semibold text-slate-900">{{ $value }}</p>
            @if($trend)
                <p class="mt-1 text-xs text-slate-400">{{ $trend }}</p>
            @endif
        </div>
        @if(isset($icon))
            <div class="flex-shrink-0 ml-4">
                <div class="w-14 h-14 {{ $iconBg }} rounded-xl flex items-center justify-center shadow-sm">
                    <div class="{{ $iconColor }}">
                        {{ $icon }}
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
