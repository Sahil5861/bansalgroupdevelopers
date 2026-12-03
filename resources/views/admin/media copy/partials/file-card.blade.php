@foreach($files as $file)

    @php
        $fileUrl = asset('storage').'/'.$file->file_path;
        $isImage = str_starts_with($file->file_type ?? '', 'image/');
    @endphp

    <div class="file-card"
         data-name="{{ strtolower($file->name) }}"
         data-type="{{ strtolower($file->extension) }}">

        {{-- GRID VIEW --}}
        <div class="file-grid-content">

            <div class="file-preview">
                @if($isImage)
                    <img src="{{ $fileUrl }}" alt="{{ $file->name }}">
                @else
                    <i class="bi bi-file-earmark-text"></i>
                @endif
            </div>

            <div class="file-info">
                <div class="file-name">{{ $file->name }}</div>
                <small>
                    {{ strtoupper($file->extension ?? 'FILE') }}
                    · {{ number_format($file->file_size / 1048576, 2) }} MB
                </small>
            </div>

        </div>

        {{-- TABLE VIEW --}}
        <div class="file-table-content">

            <div class="table-serial"></div>

            <div class="table-file-name">
                @if($isImage)
                    <img src="{{ $fileUrl }}" alt="">
                @else
                    <i class="bi bi-file-earmark-text file-type-icon"></i>
                @endif

                <span title="{{ $file->name }}">{{ $file->name }}</span>
            </div>

            <div class="table-file-type">
                {{ strtoupper($file->extension ?? 'FILE') }}
            </div>

            <div class="table-file-size">
                {{ number_format($file->file_size / 1048576, 2) }} MB
            </div>

            <div class="table-actions">
                <a href="{{ $fileUrl }}" target="_blank"
                   class="file-action-btn" title="Preview">
                    <i class="bi bi-eye"></i>
                </a>

                <a href="{{ $fileUrl }}" download="{{ $file->file_name }}"
                   class="file-action-btn" title="Download">
                    <i class="bi bi-download"></i>
                </a>

                <form action="{{ route('admin.media.file.delete', $file->id) }}"
                      method="POST"
                      onsubmit="return confirm('Delete this file?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="file-action-btn delete"
                            title="Delete">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </div>

        </div>

    </div>

@endforeach