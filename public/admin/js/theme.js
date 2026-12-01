    document.addEventListener('DOMContentLoaded', function() {

        const toggle = document.getElementById('themeToggle');
        const drawer = document.getElementById('themeDrawer');
        const overlay = document.getElementById('themeOverlay');
        const closeBtn = document.getElementById('themeClose');
        const applyBtn = document.getElementById('themeApply');
        const resetBtn = document.getElementById('themeReset');
        const iframe = document.getElementById('themePreviewFrame');

        const config = window.BANSAL_THEME_CONFIG || {};

        if (!drawer || !overlay || !closeBtn) {
            console.error('Theme customizer elements not found.');
            return;
        }

        const presets = config.presets || {};

        console.log('presets : ', presets);

        const fonts = config.fonts || {};

        const defaultPreset = config.defaultPreset || 'bansal-classic';
        const defaultFont = config.defaultFont || 'classic-editorial';

        const saved = config.saved || {};

        console.log('saved : ', saved);


        // --------------------------------------------------
        // INITIAL THEME
        // --------------------------------------------------

        function getPreset(key) {
            return presets[key] || presets[defaultPreset] || {};
        }

        const initialPresetKey = saved.theme_preset || saved.preset || defaultPreset;

        const initialPreset = getPreset(initialPresetKey);

        const saved_theme_colors = saved.theme.colors;
        const saved_logo = saved.theme.logo;

        window.draftTheme = {
            id: saved.id,
            preset: initialPresetKey,

            logo: saved_logo,

            primary: saved.theme_primary || saved.primary || initialPreset.primary || '#1e4466',
            primarydeep: saved_theme_colors.primary_deep || initialPreset.colors.primary_deep,
            surface : saved_theme_colors.surface,
            mist : saved_theme_colors.mist,
            sand : saved_theme_colors.sand,
            mint : saved_theme_colors.mint,
            mint_soft : saved_theme_colors.mint_soft,
            line : saved_theme_colors.line,
            strip_bg : saved_theme_colors.strip_bg,
            gold : saved_theme_colors.gold,


            accent: saved.theme_accent || saved.accent || initialPreset.accent || '#2f8f8a',
            background: saved.theme_background || saved.background || initialPreset.background || '#fcfbf7',
            text: saved.theme_text || saved.text || initialPreset.text || '#23384c',

            font: saved.theme_font || saved.font || defaultFont,

            layout: saved.theme_layout || saved.layout || 'full',
            mode: saved.theme_mode || saved.mode || initialPreset.mode || 'light'
        };

        // --------------------------------------------------
        // DRAWER
        // --------------------------------------------------

        function openDrawer() {

            drawer.classList.add('active');
            overlay.classList.add('active');

            drawer.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';

            console.log(window.draftTheme);
            

            syncControls(window.draftTheme);

            updatePreview(window.draftTheme);
        }

        function closeDrawer() {

            drawer.classList.remove('active');
            overlay.classList.remove('active');

            drawer.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }

        if (toggle) {
            toggle.addEventListener('click', openDrawer);
        }

        closeBtn.addEventListener('click', closeDrawer);
        overlay.addEventListener('click', closeDrawer);

        document.addEventListener('keydown', function(e) {

            if (e.key === 'Escape' && drawer.classList.contains('active')) {
                closeDrawer();
            }

        });

        // --------------------------------------------------
        // CONTROL SYNC
        // --------------------------------------------------

        function setInputValue(id, value) {

            const element = document.getElementById(id);

            if (element && value !== undefined && value !== null) {
                element.value = value;
            }
        }

        function setRadioValue(name, value) {

            const element = document.querySelector(
                '[name="' + name + '"][value="' + value + '"]'
            );

            if (element) {
                element.checked = true;
            }
        }

        function syncControls(theme) {

            setInputValue('themePrimary', theme.primary);
            setInputValue('themeAccent', theme.accent);
            setInputValue('themeBackground', theme.background);
            setInputValue('themeText', theme.text);
            setInputValue('themeFont', theme.font);

            setRadioValue('theme_layout', theme.layout);
            setRadioValue('theme_mode', theme.mode);

            const fontSelect = document.querySelector('[name="theme_font"]');

            if (fontSelect) {
                fontSelect.value = theme.font;
            }

            const presetSelect = document.querySelector('[name="theme_preset"]');

            if (presetSelect) {
                presetSelect.value = theme.preset;
            }

            // updateSelectedPresetCard(presetKey);
            updatePresetDetails(theme, theme.preset)

            updateSelectedPresetCard(theme.preset);

        }

        // --------------------------------------------------
        // LIVE PREVIEW
        // --------------------------------------------------

        // --------------------------------------------------
        // THEME PREVIEW
        // --------------------------------------------------


        window.updatePreview = function(theme) {

            if (!iframe || !iframe.contentWindow) {
                console.warn('Theme preview iframe not found.');
                return;
            }

            iframe.contentWindow.postMessage({
                type: 'LIVE_THEME_UPDATE',
                theme: theme
            }, window.location.origin);
        };


        // Reapply theme when iframe finishes loading
        if (iframe) {
            iframe.addEventListener('load', function() {
                window.updatePreview(window.draftTheme);
            });
        }


        // --------------------------------------------------
        // THEME DETAILS
        // --------------------------------------------------

        function updatePresetDetails(theme, preset) {

            const nameElement = document.getElementById('themePresetName');
            const descriptionElement = document.getElementById('themePresetDescription');

            if (nameElement) {
                nameElement.textContent = preset.name || theme.preset || 'Selected Theme';
            }

            if (descriptionElement) {
                descriptionElement.textContent =
                    preset.description || 'A curated color palette for your website.';
            }

            function updateColor(id, value, valueId) {

                const colorElement = document.getElementById(id);
                const textElement = document.getElementById(valueId);

                if (colorElement) {
                    colorElement.style.backgroundColor = value;
                }

                if (textElement) {
                    textElement.textContent = value;
                }
            }


            console.log('theme : ',theme);
            

            updateColor('detailPrimary', theme.primary, 'detailPrimaryValue');
            updateColor('detailPrimarydeep', theme.primarydeep, 'detailPrimarydeepValue');
            updateColor('detailPrimaryDeep', theme.primary, 'detailPrimaryDeepValue');

            updateColor('detailSurface', theme.primary, 'detailSurfaceValue');
            updateColor('detailMist', theme.mist, 'detailMistValue');
            updateColor('detailSand', theme.sand, 'detailSandValue');
            updateColor('detailMint', theme.mint, 'detailMintValue');

            updateColor('detailline', theme.line, 'detaillineValue');
            updateColor('detailgold', theme.gold, 'detailgoldValue');
            updateColor('detailStripbg', theme.strip_bg, 'detailStripbgValue');





            updateColor('detailAccent', theme.accent, 'detailAccentValue');
            updateColor('detailBackground', theme.background, 'detailBackgroundValue');
            updateColor('detailText', theme.text, 'detailTextValue');

            const primaryButton = document.getElementById('detailPrimaryButton');
            const accentButton = document.getElementById('detailAccentButton');

            if (primaryButton) {
                primaryButton.style.backgroundColor = theme.primary;
                primaryButton.style.color = preset.primary_text || '#ffffff';
            }

            if (accentButton) {
                accentButton.style.backgroundColor = theme.accent;
                accentButton.style.color = preset.accent_text || '#ffffff';
            }

            const modeElement = document.getElementById('detailMode');
            const secondaryElement = document.getElementById('detailSecondary');

            if (modeElement) {
                modeElement.textContent = (theme.mode || preset.mode || 'light')
                    .toUpperCase() + ' MODE';
            }

            if (secondaryElement) {
                secondaryElement.textContent =
                    'Secondary: ' + (preset.secondary || theme.accent);
            }
        }


        // --------------------------------------------------
        // SELECTED CARD
        // --------------------------------------------------

        function updateSelectedPresetCard(presetKey) {

            document.querySelectorAll('[data-preset]').forEach(function(button) {

                button.classList.toggle(
                    'active',
                    button.dataset.preset === presetKey
                );

            });
        }


        // --------------------------------------------------
        // PRESET SELECTION
        // --------------------------------------------------

        // document.querySelectorAll('[data-preset]').forEach(function(button) {

        //     button.addEventListener('click', function() {

        //         const presetKey = this.dataset.preset;
        //         const selectedPreset = presets[presetKey];

        //         if (!selectedPreset) {
        //             console.warn('Preset not found:', presetKey);
        //             return;
        //         }

        //         // Update draft only - no DB save
        //         window.draftTheme = {
        //             ...window.draftTheme,

        //             preset: presetKey,

        //             primary: selectedPreset.primary,
        //             accent: selectedPreset.accent,
        //             background: selectedPreset.background,
        //             text: selectedPreset.text,

        //             font: window.draftTheme.font || defaultFont,
        //             layout: window.draftTheme.layout || 'full',
        //             mode: selectedPreset.mode || 'light'
        //         };

        //         // Sync controls if they still exist
        //         syncControls(window.draftTheme);

        //         // Highlight selected card
        //         updateSelectedPresetCard(presetKey);

        //         // Update theme information panel
        //         updatePresetDetails(window.draftTheme, selectedPreset);

        //         // Immediately update live iframe
        //         window.updatePreview(window.draftTheme);

        //     });

        // });
        // --------------------------------------------------
        // UPDATE DRAFT
        // --------------------------------------------------

        function updateDraft(key, value) {

            window.draftTheme[key] = value;

            if (['primary', 'accent', 'background', 'text'].includes(key)) {
                window.draftTheme.preset = 'custom';
            }

            syncControls(window.draftTheme);
            updatePreview(window.draftTheme);
        }

        // --------------------------------------------------
        // COLOR INPUTS
        // --------------------------------------------------

        const colorFields = {
            themePrimary: 'primary',
            themeAccent: 'accent',
            themeBackground: 'background',
            themeText: 'text'
        };

        Object.entries(colorFields).forEach(function([id, key]) {

            const element = document.getElementById(id);

            if (!element) return;

            element.addEventListener('input', function() {
                updateDraft(key, this.value);
            });

        });

        // --------------------------------------------------
        // FONT
        // --------------------------------------------------

        const fontSelect = document.getElementById('themeFont') ||
            document.querySelector('[name="theme_font"]');

        if (fontSelect) {

            fontSelect.addEventListener('change', function() {
                updateDraft('font', this.value);
            });

        }

        // --------------------------------------------------
        // MODE
        // --------------------------------------------------

        document.querySelectorAll('[name="theme_mode"]').forEach(function(input) {

            input.addEventListener('change', function() {

                if (this.checked) {
                    updateDraft('mode', this.value);
                }

            });

        });

        // --------------------------------------------------
        // LAYOUT
        // --------------------------------------------------

        document.querySelectorAll('[name="theme_layout"]').forEach(function(input) {

            input.addEventListener('change', function() {

                if (this.checked) {
                    updateDraft('layout', this.value);
                }

            });

        });

        // --------------------------------------------------
        // PRESETS
        // --------------------------------------------------

        document.querySelectorAll('[data-preset]').forEach(function(button) {

            button.addEventListener('click', function() {

                const presetKey = this.dataset.preset;
                const selectedPreset = presets[presetKey];

                console.log('selected : ', selectedPreset);
                

                if (!selectedPreset) {
                    console.warn('Preset not found:', presetKey);
                    return;
                }


            
                

                window.draftTheme.preset = presetKey;
                window.draftTheme.id = selectedPreset.id;
                window.draftTheme.logo = selectedPreset.logo;


                window.draftTheme.primary = selectedPreset.primary;
                window.draftTheme.primarydeep = selectedPreset.primary_deep;
                window.draftTheme.sand = selectedPreset.sand;
                window.draftTheme.mist = selectedPreset.mist;
                window.draftTheme.mint = selectedPreset.mint;
                window.draftTheme.mint_soft = selectedPreset.mint_soft;
                window.draftTheme.line = selectedPreset.line;
                window.draftTheme.strip_bg = selectedPreset.strip_bg;
                window.draftTheme.gold = selectedPreset.gold;
                
                window.draftTheme.accent = selectedPreset.accent;
                window.draftTheme.background = selectedPreset.background;
                window.draftTheme.text = selectedPreset.text;

                window.draftTheme.mode = selectedPreset.mode || 'light';

                console.log('draft theme : ', window.draftTheme);

                updateSelectedPresetCard(presetKey);
                syncControls(window.draftTheme);
                updatePreview(window.draftTheme);

            });

        });

        // --------------------------------------------------
        // RESET
        // --------------------------------------------------

        if (resetBtn) {

            resetBtn.addEventListener('click', function() {

                const resetPreset = getPreset(defaultPreset);

                window.draftTheme = {
                    preset: defaultPreset,

                    primary: resetPreset.primary || '#1e4466',
                    accent: resetPreset.accent || '#2f8f8a',
                    background: resetPreset.background || '#fcfbf7',
                    text: resetPreset.text || '#23384c',

                    font: defaultFont,

                    layout: 'full',
                    mode: resetPreset.mode || 'light'
                };

                syncControls(window.draftTheme);
                updatePreview(window.draftTheme);

            });

        }

        // --------------------------------------------------
        // SAVE THEME - DATABASE ONLY
        // --------------------------------------------------

        window.saveTheme = function(theme) {

            if (!config.updateUrl || !config.csrfToken) {
                console.error('Theme update URL or CSRF token is missing.');
                alert('Theme configuration is missing.');
                return;
            }

            if (applyBtn) {
                applyBtn.disabled = true;
                applyBtn.textContent = 'Saving...';
            }

            const payload = {
                _token: config.csrfToken,

                theme_id  : theme.id,
                theme_preset: theme.preset || 'custom',

                theme_primary: theme.primary,
                theme_accent: theme.accent,
                theme_background: theme.background,
                theme_text: theme.text,

                theme_font: theme.font || defaultFont,

                theme_layout: theme.layout || 'full',
                theme_mode: theme.mode || 'light'
            };


            console.log('paylaod : ', payload);
            // return;
            

            $.ajax({

                url: config.updateUrl,
                method: 'POST',

                data: payload,

                success: function(response) {

                    if (response.status) {

                        // alert(response.message || 'Theme saved successfully.');

                        UI.toast(response.message || 'Theme saved successfully.');

                        // Update draft from server response.
                        if (response.theme) {

                            window.draftTheme = {
                                preset: response.theme.preset || theme.preset,

                                primary: response.theme.primary,
                                accent: response.theme.accent,
                                background: response.theme.background,
                                text: response.theme.text,

                                font: response.theme.font,
                                layout: response.theme.layout,
                                mode: response.theme.mode
                            };

                            syncControls(window.draftTheme);
                            updatePreview(window.draftTheme);
                        }

                    } else {

                        // alert(response.message || 'Unable to save theme.');
                        UI.toast(response.message || 'Unable to save theme.', {
                            type: 'error'
                        })

                    }

                },

                error: function(xhr) {

                    console.error('Theme save error:', xhr.responseJSON || xhr.responseText);

                    if (xhr.status === 422) {
                        console.error('Validation errors:', xhr.responseJSON?.errors);
                    }

                    alert('Failed to save theme. Check console for details.');

                },

                complete: function() {

                    if (applyBtn) {
                        applyBtn.disabled = false;
                        applyBtn.textContent = 'Apply Theme';
                    }

                }

            });

        };

        // --------------------------------------------------
        // APPLY BUTTON
        // --------------------------------------------------

        if (applyBtn) {

            applyBtn.addEventListener('click', function() {

                window.saveTheme(window.draftTheme);

            });

        }

        // --------------------------------------------------
        // INITIALIZE
        // --------------------------------------------------

        syncControls(window.draftTheme);



        // modal
        // Theme modal elements
        const themeCreateOverlay = document.getElementById('themeCreateOverlay');
        const addThemeBtn = document.getElementById('addThemeBtn');
        const editThemeBtn = document.getElementById('editThemeBtn');
        const themeModalClose = document.getElementById('themeModalClose');
        const themeModalCancel = document.getElementById('themeModalCancel');
        const themeCreateForm = document.getElementById('themeCreateForm');

        const themeModalTitle = document.getElementById('themeModalTitle');
        const themeEditKey = document.getElementById('themeEditKey');

        const newThemeName = document.getElementById('newThemeName');
        const newThemeSubtitle = document.getElementById('newThemeSubtitle');
        const newThemeMode = document.getElementById('newThemeMode');

        const colorFields2 = [{
                picker: 'newThemePrimary',
                hex: 'newThemePrimaryHex'
            },
            {
                picker: 'newThemeAccent',
                hex: 'newThemeAccentHex'
            },
            {
                picker: 'newThemeBackground',
                hex: 'newThemeBackgroundHex'
            },
            {
                picker: 'newThemeText',
                hex: 'newThemeTextHex'
            }
        ];

        // Color picker <-> Hex input sync
        colorFields2.forEach(function(field) {

            const picker = document.getElementById(field.picker);
            const hex = document.getElementById(field.hex);

            picker.addEventListener('input', function() {
                hex.value = this.value;
            });

            hex.addEventListener('input', function() {

                const value = this.value.trim();

                if (/^#[0-9a-fA-F]{6}$/.test(value)) {
                    picker.value = value;
                }

            });

        });

        // Modal open
        function openThemeModal(theme = null) {

            themeCreateOverlay.classList.add('active');

            if (theme) {

                themeModalTitle.textContent = 'Edit Theme';

                themeEditKey.value = theme.key;
                newThemeName.value = theme.name || '';
                newThemeSubtitle.value = theme.subtitle || '';
                newThemeMode.value = theme.mode || 'light';

                document.getElementById('newThemePrimary').value =
                    theme.primary || '#1e4466';

                document.getElementById('newThemePrimaryHex').value =
                    theme.primary || '#1e4466';

                document.getElementById('newThemeAccent').value =
                    theme.accent || '#2f8f8a';

                document.getElementById('newThemeAccentHex').value =
                    theme.accent || '#2f8f8a';

                document.getElementById('newThemeBackground').value =
                    theme.background || '#fcfbf7';

                document.getElementById('newThemeBackgroundHex').value =
                    theme.background || '#fcfbf7';

                document.getElementById('newThemeText').value =
                    theme.text || '#23384c';

                document.getElementById('newThemeTextHex').value =
                    theme.text || '#23384c';

            } else {

                themeModalTitle.textContent = 'Create New Theme';

                themeCreateForm.reset();
                themeEditKey.value = '';

                document.getElementById('newThemePrimaryHex').value = '#1e4466';
                document.getElementById('newThemeAccentHex').value = '#2f8f8a';
                document.getElementById('newThemeBackgroundHex').value = '#fcfbf7';
                document.getElementById('newThemeTextHex').value = '#23384c';

            }

        }

        // Modal close
        function closeThemeModal() {
            themeCreateOverlay.classList.remove('active');
        }

        addThemeBtn.addEventListener('click', function() {
            openThemeModal();
        });

        editThemeBtn.addEventListener('click', function() {

            const selectedTheme = presets[window.draftTheme.preset];

            if (!selectedTheme) {
                console.warn('Selected theme not found');
                return;
            }

            openThemeModal({
                ...selectedTheme,
                key: window.draftTheme.preset
            });

        });

        themeModalClose.addEventListener('click', closeThemeModal);
        themeModalCancel.addEventListener('click', closeThemeModal);

        themeCreateOverlay.addEventListener('click', function(e) {
            if (e.target === themeCreateOverlay) {
                closeThemeModal();
            }
        });

    });