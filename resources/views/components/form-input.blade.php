@props([
    'label' => null,
    'name' => null,
    'type' => 'text',
    'required' => false,
    'help' => null,
])

<div>
    @if($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-gray-700 mb-1.5">
            {{ $label }}
            @if($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif
    
    {{ $slot }}
    
    @if($help)
        <p class="mt-1.5 text-xs text-gray-500">{{ $help }}</p>
    @endif
    
    @error($name)
        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
    @enderror
</div>

