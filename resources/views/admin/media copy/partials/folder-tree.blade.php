@foreach($folders as $folder)
    <div class="tree-item">

        <div class="tree-row {{ $currentFolder?->id == $folder->id ? 'active' : '' }}">

            @if($folder->childrenRecursive->count())
                <button type="button" class="tree-toggle">
                    <i class="bi bi-chevron-right"></i>
                </button>
            @else
                <span class="tree-spacer"></span>
            @endif

            <a href="{{ route('admin.media.index', ['folder_id' => $folder->id]) }}"
               class="tree-link">
                <i class="bi bi-folder-fill folder-icon"></i>
                <span>{{ $folder->name }}</span>
            </a>

        </div>

        @if($folder->childrenRecursive->count())
            <div class="tree-children">
                @include('admin.media.partials.folder-tree', [
                    'folders' => $folder->childrenRecursive,
                    'currentFolder' => $currentFolder
                ])
            </div>
        @endif

    </div>
@endforeach