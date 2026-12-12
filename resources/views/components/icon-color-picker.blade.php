@props([
    'iconValue' => '',
    'colorValue' => '#7C4DFF',
    'iconName' => 'icon',
    'colorName' => 'color',
    'labelPrefix' => '',
])

@php
    $presetIcons = [
        'wallet', 'credit-card', 'landmark', 'banknote', 'smartphone', 'piggy-bank',
        'shopping-bag', 'utensils', 'car', 'home', 'heart', 'briefcase',
        'graduation-cap', 'gift', 'plane', 'gamepad-2', 'zap', 'tag',
        'trending-up', 'sparkles',
    ];

    $presetColors = [
        '#7C4DFF', '#6366F1', '#3B82F6', '#06B6D4', '#10B981',
        '#F59E0B', '#F43F5E', '#EC4899', '#8B5CF6', '#64748B',
    ];

    $currentIcon = old($iconName, $iconValue) ?: 'wallet';
    $currentColor = old($colorName, $colorValue) ?: '#7C4DFF';
@endphp

<div class="aurora-picker-wrapper full-width" data-picker-group>
    <div class="aurora-picker-block">
        <label>{{ $labelPrefix ? $labelPrefix . ' - ' : '' }}Pilih Ikon</label>
        <input type="hidden" name="{{ $iconName }}" value="{{ old($iconName, $iconValue) }}" data-icon-input>

        <div class="aurora-icon-grid">
            @foreach ($presetIcons as $presetIcon)
                <button
                    type="button"
                    class="aurora-icon-option {{ $currentIcon === $presetIcon ? 'selected' : '' }}"
                    data-icon-choice="{{ $presetIcon }}"
                    title="{{ $presetIcon }}"
                    aria-label="Pilih ikon {{ $presetIcon }}">
                    <i data-lucide="{{ $presetIcon }}"></i>
                </button>
            @endforeach
        </div>
    </div>

    <div class="aurora-picker-block">
        <label>{{ $labelPrefix ? $labelPrefix . ' - ' : '' }}Pilih Warna</label>
        <div class="aurora-color-picker-row">
            <div class="aurora-swatch-grid">
                @foreach ($presetColors as $presetColor)
                    <button
                        type="button"
                        class="aurora-color-option {{ strtoupper($currentColor) === strtoupper($presetColor) ? 'selected' : '' }}"
                        style="background-color: {{ $presetColor }};"
                        data-color-choice="{{ $presetColor }}"
                        title="{{ $presetColor }}"
                        aria-label="Pilih warna {{ $presetColor }}">
                    </button>
                @endforeach
            </div>

            <div class="aurora-custom-color">
                <input
                    type="color"
                    name="{{ $colorName }}"
                    value="{{ $currentColor }}"
                    data-color-input
                    aria-label="Warna kustom">
                <span data-color-hex>{{ strtoupper($currentColor) }}</span>
            </div>
        </div>
    </div>
</div>
