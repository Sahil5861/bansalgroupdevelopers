@php
    $themeConfig = config('frontend_themes');
    $presets = $themeConfig['presets'] ?? [];
    $fonts = $themeConfig['fonts'] ?? [];
    $currentSettings = $settings ?? \App\Models\Setting::first();

    $savedTheme = [
        'preset' => $currentSettings->theme_preset ?? ($themeConfig['default_preset'] ?? 'bansal-classic'),
        'primary' => $currentSettings->theme_primary ?? '#1e4466',
        'accent' => $currentSettings->theme_accent ?? '#2f8f8a',
        'background' => $currentSettings->theme_background ?? '#fcfbf7',
        'text' => $currentSettings->theme_text ?? '#23384c',
        'font' => $currentSettings->theme_font ?? ($themeConfig['default_font'] ?? 'classic-editorial'),
        'layout' => $currentSettings->theme_layout ?? 'full',
        'mode' => $currentSettings->theme_mode ?? 'light',
    ];
@endphp

{{-- Floating Right-Side Theme Toggle Button --}}
<button
    type="button"
    id="themeToggle"
    class="theme-toggle"
    command="show-modal"
    commandfor="themeDrawer"
    aria-label="Open frontend theme customizer"
    title="Frontend Theme Studio">
    <i class="bi bi-palette2"></i>
</button>

{{-- Native Top-Layer Side Drawer Modal --}}
<dialog id="themeDrawer" class="theme-drawer" closedby="any" aria-labelledby="themeDrawerTitle">
    {{-- Header --}}
    <div class="theme-drawer-header">
        <div class="theme-header-title-wrap">
            <h1 id="themeDrawerTitle" class="theme-drawer-title">
                <i class="bi bi-palette2"></i>
                Frontend Theme Studio
            </h1>
            <span id="themeStatusBadge" class="theme-status-badge is-saved">
                <i class="bi bi-check-circle-fill"></i>
                <span>Saved in Database</span>
            </span>
        </div>

        <button
            type="button"
            id="themeClose"
            class="theme-close-btn"
            command="close"
            commandfor="themeDrawer"
            aria-label="Close theme customizer">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    {{-- Main Split Body --}}
    <div class="theme-customizer-content">

        {{-- Left Side: Frontend Home Page Live Preview --}}
        <div class="theme-preview-area">
            <div class="theme-preview-toolbar">
                <div class="theme-preview-heading">
                    <span class="preview-live-dot" aria-hidden="true"></span>
                    <span>Live Preview &middot; Frontend Home Page</span>
                </div>

                <div class="theme-preview-actions">
                    <div class="preview-viewport-group" role="group" aria-label="Preview viewport size">
                        <button type="button" class="preview-vp-btn active" data-viewport="desktop" title="Desktop view">
                            <i class="bi bi-laptop"></i>
                            <span>Desktop</span>
                        </button>
                        <button type="button" class="preview-vp-btn" data-viewport="tablet" title="Tablet view">
                            <i class="bi bi-tablet"></i>
                            <span>Tablet</span>
                        </button>
                        <button type="button" class="preview-vp-btn" data-viewport="mobile" title="Mobile view">
                            <i class="bi bi-phone"></i>
                            <span>Mobile</span>
                        </button>
                    </div>

                    <button type="button" id="themeRefreshPreview" class="preview-tool-btn" title="Reload preview">
                        <i class="bi bi-arrow-clockwise"></i>
                    </button>

                    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="preview-tool-btn" title="Open customer website in new tab">
                        <i class="bi bi-box-arrow-up-right"></i>
                    </a>
                </div>
            </div>

            <div class="theme-preview-stage" id="themePreviewStage" data-viewport="desktop">
                <div class="theme-preview-loader" id="themePreviewLoader">
                    <div class="spinner-border spinner-border-sm text-secondary" role="status"></div>
                    <span>Loading frontend home page preview...</span>
                </div>
                <iframe
                    id="themePreviewFrame"
                    class="theme-preview-frame"
                    title="Frontend Home Page Live Preview"
                    data-src="{{ route('home') }}?theme_preview=1">
                </iframe>
            </div>
        </div>

        {{-- Right Side: Theme & Typography Controls --}}
        <div class="theme-controls-area">

            {{-- Storage Workflow Feedback --}}
            <div class="theme-sync-note" id="themeSyncNote">
                <i class="bi bi-hdd-stack"></i>
                <div>
                    <strong>Local Storage &rarr; Database</strong>
                    <small id="themeSyncText">Changes save to your browser Local Storage first for live preview, then click Apply &amp; Save to publish to customer pages.</small>
                </div>
            </div>

            {{-- Presets --}}
            <div class="theme-section">
                <div class="theme-section-head">
                    <h2>Real Estate Themes</h2>
                    <span class="theme-section-hint">{{ count($presets) }} curated</span>
                </div>

                <div class="theme-presets-grid" id="themePresetsGrid">
                    @foreach ($presets as $key => $preset)
                        <button
                            type="button"
                            class="theme-preset-card {{ $savedTheme['preset'] === $key ? 'is-active' : '' }}"
                            data-preset="{{ $key }}">
                            <div class="preset-swatches" aria-hidden="true">
                                <span style="background: {{ $preset['background'] }}; border-color: rgba(100,116,139,.35);"></span>
                                <span style="background: {{ $preset['primary'] }};"></span>
                                <span style="background: {{ $preset['accent'] }};"></span>
                            </div>
                            <div class="preset-meta">
                                <strong>{{ $preset['name'] }}</strong>
                                <small>{{ $preset['subtitle'] }}</small>
                            </div>
                            <span class="preset-mode-pill {{ $preset['mode'] === 'dark' ? 'is-dark' : '' }}">
                                {{ ucfirst($preset['mode']) }}
                            </span>
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Font Family --}}
            <div class="theme-section">
                <div class="theme-section-head">
                    <h2>Font Family</h2>
                    <span class="theme-section-hint">Headings &amp; Body</span>
                </div>

                <select id="themeFont" class="theme-font-select" aria-label="Choose frontend font family">
                    @foreach ($fonts as $fontKey => $font)
                        <option value="{{ $fontKey }}" {{ $savedTheme['font'] === $fontKey ? 'selected' : '' }}>
                            {{ $font['name'] }} ({{ $font['pair'] }})
                        </option>
                    @endforeach
                </select>

                <div class="theme-font-specimen" id="themeFontSpecimen">
                    <span class="specimen-display">Luxury Properties &amp; Modern Spaces</span>
                    <span class="specimen-body">Clean, readable typography for property listings and inquiries.</span>
                </div>
            </div>

            {{-- Appearance Mode & Layout --}}
            <div class="theme-section theme-section-split">
                <div>
                    <div class="theme-section-head">
                        <h2>Appearance</h2>
                    </div>
                    <div class="theme-segmented" role="radiogroup" aria-label="Appearance mode">
                        <label class="seg-option">
                            <input type="radio" name="theme_mode" value="light" {{ $savedTheme['mode'] === 'light' ? 'checked' : '' }}>
                            <span><i class="bi bi-sun"></i> Light</span>
                        </label>
                        <label class="seg-option">
                            <input type="radio" name="theme_mode" value="dark" {{ $savedTheme['mode'] === 'dark' ? 'checked' : '' }}>
                            <span><i class="bi bi-moon-stars"></i> Dark</span>
                        </label>
                    </div>
                </div>

                <div>
                    <div class="theme-section-head">
                        <h2>Layout</h2>
                    </div>
                    <div class="theme-segmented" role="radiogroup" aria-label="Page layout">
                        <label class="seg-option">
                            <input type="radio" name="theme_layout" value="full" {{ $savedTheme['layout'] === 'full' ? 'checked' : '' }}>
                            <span><i class="bi bi-arrows-fullscreen"></i> Full</span>
                        </label>
                        <label class="seg-option">
                            <input type="radio" name="theme_layout" value="boxed" {{ $savedTheme['layout'] === 'boxed' ? 'checked' : '' }}>
                            <span><i class="bi bi-bounding-box"></i> Boxed</span>
                        </label>
                    </div>
                </div>
            </div>

            {{-- Custom Colors --}}
            <div class="theme-section">
                <div class="theme-section-head">
                    <h2>Custom Colors</h2>
                    <span class="theme-section-hint">Fine-tune</span>
                </div>

                <div class="theme-color-grid">
                    <label class="color-picker-field">
                        <span>Primary</span>
                        <div class="color-input-wrap">
                            <input type="color" id="themePrimary" value="{{ $savedTheme['primary'] }}">
                            <code id="themePrimaryHex">{{ $savedTheme['primary'] }}</code>
                        </div>
                    </label>

                    <label class="color-picker-field">
                        <span>Accent</span>
                        <div class="color-input-wrap">
                            <input type="color" id="themeAccent" value="{{ $savedTheme['accent'] }}">
                            <code id="themeAccentHex">{{ $savedTheme['accent'] }}</code>
                        </div>
                    </label>

                    <label class="color-picker-field">
                        <span>Background</span>
                        <div class="color-input-wrap">
                            <input type="color" id="themeBackground" value="{{ $savedTheme['background'] }}">
                            <code id="themeBackgroundHex">{{ $savedTheme['background'] }}</code>
                        </div>
                    </label>

                    <label class="color-picker-field">
                        <span>Body Text</span>
                        <div class="color-input-wrap">
                            <input type="color" id="themeText" value="{{ $savedTheme['text'] }}">
                            <code id="themeTextHex">{{ $savedTheme['text'] }}</code>
                        </div>
                    </label>
                </div>
            </div>

        </div>
    </div>

    {{-- Footer --}}
    <div class="theme-drawer-footer">
        <div id="themeToast" class="theme-toast" role="status" aria-live="polite"></div>

        <div class="theme-footer-buttons">
            <button type="button" id="themeReset" class="theme-btn-secondary" title="Revert unsaved draft back to saved database theme">
                <i class="bi bi-arrow-counterclockwise"></i>
                Reset
            </button>
            <button type="button" id="themeDefault" class="theme-btn-secondary" title="Load Bansal Classic default into preview">
                Default
            </button>
            <button type="button" id="themeApply" class="theme-btn-primary">
                <i class="bi bi-check2-circle"></i>
                <span>Apply &amp; Save to Site</span>
            </button>
        </div>
    </div>
</dialog>

@php
    $bansalThemeConfig = [
        'saved' => $savedTheme,
        'presets' => $presets,
        'fonts' => $fonts,
        'defaultPreset' => $themeConfig['default_preset'] ?? 'bansal-classic',
        'defaultFont' => $themeConfig['default_font'] ?? 'classic-editorial',
        'updateUrl' => route('frontend.theme.update'),
        'csrfToken' => csrf_token(),
    ];
@endphp

<script>
    window.BANSAL_THEME_CONFIG = {{ Js::from($bansalThemeConfig) }};
</script>
