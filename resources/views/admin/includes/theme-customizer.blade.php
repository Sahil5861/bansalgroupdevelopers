@php
    // $themeConfig = config('frontend_themes');
    $themeConfig = config('frontend_themes');
    $presets = \App\Models\ThemePreset::where('is_active', true)->orderBy('sort_order')->get();

    $fonts = \App\Models\ThemeFont::where('is_active', true)->orderBy('sort_order')->get();

    $currentSettings = $settings ?? \App\Models\Setting::first();

    $theme_id = $currentSettings->theme_id ?? 1;
    $theme = \App\Models\ThemePreset::where('id', $currentSettings->theme_id)->first();

    $savedTheme = [
        'id' => $theme_id,
        'theme' =>$theme,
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
<button type="button" id="themeToggle" class="theme-toggle" command="show-modal" commandfor="themeDrawer"
    aria-label="Open frontend theme customizer" title="Frontend Theme Studio">
    <i class="bi bi-palette2"></i>
</button>

<div id="themeOverlay" class="theme-overlay"></div>
<div id="themeDrawer" class="theme-drawer" aria-hidden="true">

    <div class="theme-drawer-header">
        <h4 id="themeDrawerTitle">Theme Settings</h4>

        <button type="button" id="themeClose" class="theme-close">
            &times;
        </button>
    </div>

    <div class="theme-drawer-body">

        <div class="theme-customizer-content">

            <div class="theme-preview-area">
                <h6>Live Preview</h6>

                <iframe id="themePreviewFrame" class="theme-preview-frame" src="{{ route('home') }}?theme_preview=1"
                    title="Website live preview">
                </iframe>
            </div>

            <div class="theme-controls-area">
                {{-- Presets --}}
                <div class="theme-section">
                    <div class="theme-section-head">
                        <h2>Real Estate Themes</h2>

                        <div class="theme-head-actions">
                            <span class="theme-section-hint">{{ $presets->count() }} curated</span>

                            {{-- <button type="button" class="theme-add-btn" id="addThemeBtn" title="Add New Theme">
                                <i class="bi bi-plus-lg"></i>
                            </button> --}}
                        </div>
                    </div>

                    <div class="theme-preset-grid" id="themePresetGrid">

                        @foreach ($presets as $theme)
                            <button type="button" class="theme-preset-card" data-preset="{{ $theme->key }}"
                                title="{{ $theme->name }}" aria-label="{{ $theme->name }}"
                                style="--preset-color: {{ $theme->colors['primary'] ?? '#1e4466' }}">

                                <span class="theme-preset-swatch"></span>

                                <span class="theme-preset-selected">
                                    <i class="bi bi-check-lg"></i>
                                </span>
                            </button>
                        @endforeach

                    </div>
                </div>

                <div id="themePresetDetails" class="theme-preset-details">
                    <div class="theme-detail-head">
                        <div>
                            <h6 id="themePresetName">Selected Theme</h6>
                            <p id="themePresetDescription"></p>
                        </div>

                        {{-- <button type="button" id="editThemeBtn" class="theme-edit-btn">
                            <i class="bi bi-pencil"></i>
                            Edit
                        </button> --}}
                    </div>

                    <div class="theme-color-details">

                        <div class="theme-color-detail">
                            <span class="theme-color-preview" id="detailPrimary"></span>
                            <div>
                                <small>Primary</small>
                                <strong id="detailPrimaryValue"></strong>
                            </div>
                        </div>


                        <div class="theme-color-detail">
                            <span class="theme-color-preview" id="detailPrimarydeep"></span>
                            <div>
                                <small>Primary Deep</small>
                                <strong id="detailPrimarydeepValue"></strong>
                            </div>
                        </div>

                        <div class="theme-color-detail">
                            <span class="theme-color-preview" id="detailSurface"></span>
                            <div>
                                <small>Surface</small>
                                <strong id="detailSurfaceValue"></strong>
                            </div>
                        </div>


                        <div class="theme-color-detail">
                            <span class="theme-color-preview" id="detailMist"></span>
                            <div>
                                <small>Mist</small>
                                <strong id="detailMistValue"></strong>
                            </div>
                        </div>

                        <div class="theme-color-detail">
                            <span class="theme-color-preview" id="detailSand"></span>
                            <div>
                                <small>Sand</small>
                                <strong id="detailSandValue"></strong>
                            </div>
                        </div>


                        <div class="theme-color-detail">
                            <span class="theme-color-preview" id="detailMint"></span>
                            <div>
                                <small>Mint</small>
                                <strong id="detailMintValue"></strong>
                            </div>
                        </div>




                        <div class="theme-color-detail">
                            <span class="theme-color-preview" id="detailAccent"></span>
                            <div>
                                <small>Accent</small>
                                <strong id="detailAccentValue"></strong>
                            </div>
                        </div>

                        <div class="theme-color-detail">
                            <span class="theme-color-preview" id="detailline"></span>
                            <div>
                                <small>Line</small>
                                <strong id="detaillineValue"></strong>
                            </div>
                        </div>

                        <div class="theme-color-detail">
                            <span class="theme-color-preview" id="detailgold"></span>
                            <div>
                                <small>Gold</small>
                                <strong id="detailgoldValue"></strong>
                            </div>
                        </div>



                        <div class="theme-color-detail">
                            <span class="theme-color-preview" id="detailText"></span>
                            <div>
                                <small>Text</small>
                                <strong id="detailTextValue"></strong>
                            </div>
                        </div>

                    </div>

                    <div class="theme-preview-buttons d-none">
                        <button type="button" id="detailPrimaryButton">
                            Primary Button
                        </button>

                        <button type="button" id="detailAccentButton">
                            Accent Button
                        </button>
                    </div>

                    <div class="theme-preset-meta">
                        <span id="detailMode"></span>
                        <span id="detailSecondary"></span>
                    </div>
                </div>

                <div class="d-flex justify-content-center gap-3">
                    <button type="button" id="themeReset">Reset</button>
                    <button type="button" class="btn btn-navy" style="background: var(--c-navy); color: #fff;" id="themeApply">Apply Theme</button>
                </div>

            </div>

        </div>

    </div>

    {{-- <div class="theme-drawer-footer">
        <button type="button" id="themeReset">Reset</button>
        <button type="button" id="themeApply">Apply Theme</button>
    </div> --}}



    {{-- <div class="theme-modal-overlay" id="themeCreateOverlay">
        <div class="theme-create-modal">

            <div class="theme-modal-head">
                <div>
                    <h4 id="themeModalTitle">Create New Theme</h4>
                    <p>Create your own website color theme.</p>
                </div>

                <button type="button" id="themeModalClose" class="theme-modal-close">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <form id="themeCreateForm">

                <input type="hidden" id="themeEditKey">

                <div class="theme-modal-body">

                    <div class="theme-form-group">
                        <label for="newThemeName">Theme Name</label>
                        <input type="text" id="newThemeName" placeholder="e.g. Royal Blue" required>
                    </div>

                    <div class="theme-form-group">
                        <label for="newThemeSubtitle">Subtitle</label>
                        <input type="text" id="newThemeSubtitle" placeholder="e.g. Blue & Silver">
                    </div>

                    <div class="theme-form-group">
                        <label for="newThemeMode">Mode</label>
                        <select id="newThemeMode">
                            <option value="light">Light</option>
                            <option value="dark">Dark</option>
                        </select>
                    </div>

                    <div class="theme-modal-colors">

                        <div class="theme-form-group">
                            <label for="newThemePrimary">Primary Color</label>
                            <div class="theme-color-input">
                                <input type="color" id="newThemePrimary" value="#1e4466">
                                <input type="text" id="newThemePrimaryHex" value="#1e4466">
                            </div>
                        </div>

                        <div class="theme-form-group">
                            <label for="newThemeAccent">Accent Color</label>
                            <div class="theme-color-input">
                                <input type="color" id="newThemeAccent" value="#2f8f8a">
                                <input type="text" id="newThemeAccentHex" value="#2f8f8a">
                            </div>
                        </div>

                        <div class="theme-form-group">
                            <label for="newThemeBackground">Background Color</label>
                            <div class="theme-color-input">
                                <input type="color" id="newThemeBackground" value="#fcfbf7">
                                <input type="text" id="newThemeBackgroundHex" value="#fcfbf7">
                            </div>
                        </div>

                        <div class="theme-form-group">
                            <label for="newThemeText">Text Color</label>
                            <div class="theme-color-input">
                                <input type="color" id="newThemeText" value="#23384c">
                                <input type="text" id="newThemeTextHex" value="#23384c">
                            </div>
                        </div>

                    </div>

                </div>

                <div class="theme-modal-footer">
                    <button type="button" id="themeModalCancel" class="theme-modal-cancel">
                        Cancel
                    </button>

                    <button type="submit" id="themeModalSave" class="theme-modal-save">
                        <i class="bi bi-check-lg"></i>
                        Save Theme
                    </button>
                </div>

            </form>

        </div>
    </div> --}}

</div>

@php

    $presets = $presets->mapWithKeys(function ($theme) {
        return [
            $theme->key => array_merge($theme->colors ?? [], [
                'name' => $theme->name,
                'subtitle' => $theme->subtitle,
                'mode' => $theme->mode,
                'id' => $theme->id,
                'logo' => $theme->logo,
            ]),
        ];
    });

    $fonts = $fonts->mapWithKeys(function ($font) {
        return [
            $font->key => [
                'name' => $font->name,
                'pair' => $font->pair,
                'display' => $font->display,
                'body' => $font->body,
                'logo' => $font->logo,
                'google_query' => $font->google_query,
            ],
        ];
    });

    $bansalThemeConfig = [
        'saved' => $savedTheme,
        'presets' => $presets,
        'fonts' => $fonts,

        'defaultPreset' => $presets->has($savedTheme['preset'])
            ? $savedTheme['preset']
            : $presets->keys()->first() ?? 'bansal-classic',

        'defaultFont' => $fonts->has($savedTheme['font'])
            ? $savedTheme['font']
            : $fonts->keys()->first() ?? 'classic-editorial',

        'updateUrl' => route('frontend.theme.update'),
        'csrfToken' => csrf_token(),
    ];

@endphp

<script>
    window.BANSAL_THEME_CONFIG = {{ Js::from($bansalThemeConfig) }};
</script>
