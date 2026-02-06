@props([
    'responsive' => true,
])

@if($responsive)
    <div class="overflow-x-auto -mx-6 sm:mx-0">
        <div class="inline-block min-w-full align-middle">
            <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    {{ $slot }}
                </table>
            </div>
        </div>
    </div>
@else
    <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            {{ $slot }}
        </table>
    </div>
@endif

