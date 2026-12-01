{{--
    Reusable rich text field.

    <x-rich-editor name="description" label="Description" :value="$location->description ?? null"
                   directory="location" height="280" placeholder="Add location details..." />

    Props: name, value, label, directory (profile key in config/editor.php), height, placeholder,
           uploadUrl (defaults to route 'admin.editor.image-upload'), required
--}}
@props([
    'name',
    'id',
    'value' => null,
    'label' => null,
    'directory' => 'default',
    'height' => 320,
    'placeholder' => 'Start writing…',
    'uploadUrl' => null,
    'required' => false,
])
@php
    // $fieldId = $attributes->get('id', 'ce_' . preg_replace('/[^A-Za-z0-9_]+/', '_', $name));
    $fieldId = $attributes->get('id', 'ce_' . preg_replace('/[^A-Za-z0-9_]+/', '_', $name));
    $uploadUrl = $uploadUrl ?? route('admin.editor.image-upload');
@endphp

<div {{ $attributes->only('class')->merge(['class' => 'mb-3']) }}>
    @if ($label)
        <label for="{{ $fieldId }}" class="form-label">
            {{ $label }}@if ($required)<span class="text-danger">*</span>@endif
        </label>
    @endif

    <textarea
        name="{{ $name }}"
        {{-- id="{{ $fieldId }}" --}}
        id="{{ $id }}"
        class="custom-editor @error($name) is-invalid @enderror"
        data-upload-url="{{ $uploadUrl }}"
        data-upload-directory="{{ $directory }}"
        data-height="{{ $height }}"
        data-placeholder="{{ $placeholder }}"
        @if ($required) required @endif
    >{{ old($name, $value) }}</textarea>

    @error($name)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>
