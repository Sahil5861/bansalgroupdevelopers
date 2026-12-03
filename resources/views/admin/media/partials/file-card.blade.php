@foreach($files as $file)

    @php
        $fileUrl = asset('storage') . '/' . $file->file_path;
        $isImage = str_starts_with($file->file_type ?? '', 'image/');
        $ext     = strtolower($file->extension ?? '');

        $kind = match (true) {
            $isImage                                          => 'image',
            $ext === 'pdf'                                    => 'pdf',
            in_array($ext, ['doc', 'docx'])                   => 'word',
            in_array($ext, ['xls', 'xlsx', 'csv'])            => 'excel',
            in_array($ext, ['mp4', 'mov', 'avi', 'mkv', 'webm']) => 'video',
            in_array($ext, ['zip', 'rar', '7z'])              => 'archive',
            default                                           => 'default',
        };

        $icon = [
            'pdf'     => 'bi-file-earmark-pdf-fill',
            'word'    => 'bi-file-earmark-word-fill',
            'excel'   => 'bi-file-earmark-excel-fill',
            'video'   => 'bi-camera-video-fill',
            'archive' => 'bi-file-earmark-zip-fill',
            'default' => 'bi-file-earmark-text-fill',
        ][$kind] ?? 'bi-file-earmark-text-fill';

        $bytes = (int) ($file->file_size ?? 0);
        $size  = $bytes >= 1048576
            ? number_format($bytes / 1048576, 2) . ' MB'
            : number_format($bytes / 1024, 1) . ' KB';

        $typeLabel = strtoupper($ext ?: 'FILE');
    @endphp

    <div class="file-card"
         style="--i: {{ $loop->index % 12 }}"
         data-name="{{ strtolower($file->name) }}"
         data-type="{{ $ext }}">

        {{-- ================= CARD VIEW ================= --}}
        <div class="file-grid-content">

            <div class="file-preview">
                @if($isImage)
                    <img src="{{ $fileUrl }}" alt="{{ $file->name }}" loading="lazy"
                         class="preview-trigger"
                         data-url="{{ $fileUrl }}" data-name="{{ $file->name }}">
                @else
                    <div class="file-type-icon kind-{{ $kind }}">
                        <i class="bi {{ $icon }}"></i>
                    </div>
                @endif

                <div class="file-overlay">
                    @if($isImage)
                        <button type="button" class="file-action-btn preview-trigger" title="Preview"
                                data-url="{{ $fileUrl }}" data-name="{{ $file->name }}">
                            <i class="bi bi-eye"></i>
                        </button>
                    @else
                        <a href="{{ $fileUrl }}" target="_blank" class="file-action-btn" title="Open">
                            <i class="bi bi-eye"></i>
                        </a>
                    @endif

                    <a href="{{ $fileUrl }}" download="{{ $file->file_name ?? $file->name }}"
                       class="file-action-btn" title="Download">
                        <i class="bi bi-download"></i>
                    </a>

                    <form action="{{ route('admin.media.file.delete', $file->id) }}" method="POST"
                          onsubmit="return confirm('Delete this file?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="file-action-btn delete" title="Delete">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div class="file-info">
                <div class="file-name" title="{{ $file->name }}">{{ $file->name }}</div>
                <div class="file-meta">
                    <span class="file-badge">{{ $typeLabel }}</span>
                    <span>{{ $size }}</span>
                </div>
            </div>

        </div>

        {{-- ================= TABLE VIEW ================= --}}
        <div class="file-table-content">

            <div class="table-serial"></div>

            <div class="table-file-name">
                @if($isImage)
                    <img src="{{ $fileUrl }}" alt="" loading="lazy"
                         class="preview-trigger"
                         data-url="{{ $fileUrl }}" data-name="{{ $file->name }}">
                @else
                    <div class="file-type-icon kind-{{ $kind }}">
                        <i class="bi {{ $icon }}"></i>
                    </div>
                @endif

                <span title="{{ $file->name }}">{{ $file->name }}</span>
            </div>

            <div class="table-file-type">{{ $typeLabel }}</div>
            <div class="table-file-size">{{ $size }}</div>

            <div class="file-actions">
                @if($isImage)
                    <button type="button" class="file-action-btn preview-trigger" title="Preview"
                            data-url="{{ $fileUrl }}" data-name="{{ $file->name }}">
                        <i class="bi bi-eye"></i>
                    </button>
                @else
                    <a href="{{ $fileUrl }}" target="_blank" class="file-action-btn" title="Open">
                        <i class="bi bi-eye"></i>
                    </a>
                @endif

                <a href="{{ $fileUrl }}" download="{{ $file->file_name ?? $file->name }}"
                   class="file-action-btn" title="Download">
                    <i class="bi bi-download"></i>
                </a>

                <form action="{{ route('admin.media.file.delete', $file->id) }}" method="POST"
                      onsubmit="return confirm('Delete this file?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="file-action-btn delete" title="Delete">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </div>

        </div>

    </div>

@endforeach