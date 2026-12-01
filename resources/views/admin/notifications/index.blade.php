@extends('admin.app')

@section('section_name', 'Notifications')

@section('content')

<style>
    .notification-layout {
        display: grid;
        grid-template-columns: 230px minmax(0, 1fr);
        gap: 20px;
    }

    .notification-filter-card,
    .notification-list-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        overflow: hidden;
    }

    .notification-filter-head,
    .notification-list-head {
        padding: 15px 18px;
        border-bottom: 1px solid #e5e7eb;
    }

    .notification-filter-head h5,
    .notification-list-head h5 {
        margin: 0;
        font-size: 17px;
    }

    .notification-filter-list {
        padding: 10px;
    }

    .notification-filter-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 12px;
        border-radius: 7px;
        text-decoration: none;
        color: #334155;
        font-size: 14px;
        margin-bottom: 4px;
    }

    .notification-filter-item:hover {
        background: #f1f5f9;
    }

    .notification-filter-item.active {
        background: #e8f1ff;
        color: #1d4ed8;
        font-weight: 600;
    }

    .filter-count {
        font-size: 12px;
        background: #f1f5f9;
        color: #475569;
        padding: 3px 8px;
        border-radius: 20px;
    }

    .notification-filter-item.active .filter-count {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .notification-row {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 15px 18px;
        border-bottom: 1px solid #f1f1f1;
        transition: background .2s;
    }

    .notification-row:last-child {
        border-bottom: none;
    }

    .notification-row:hover {
        background: #fafafa;
    }

    .notification-row.is-unread {
        background: #f8fbff;
    }

    .notification-icon {
        width: 38px;
        height: 38px;
        min-width: 38px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eff6ff;
        color: #2563eb;
        font-size: 17px;
    }

    .notification-content {
        flex: 1;
        min-width: 0;
    }

    .notification-title {
        font-size: 14px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 3px;
    }

    .notification-message {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 7px;
    }

    .notification-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        font-size: 11px;
        color: #94a3b8;
    }

    .notification-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 8px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .notification-status.unread {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .notification-status.read {
        background: #f1f5f9;
        color: #64748b;
    }

    .notification-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .notification-open-btn {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e2e8f0;
        background: #fff;
        border-radius: 7px;
        color: #475569;
        text-decoration: none;
    }

    .notification-open-btn:hover {
        background: #f1f5f9;
    }

    .notification-delete-btn {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #fee2e2;
        background: #fff;
        border-radius: 7px;
        color: #dc2626;
    }

    .notification-delete-btn:hover {
        background: #fef2f2;
    }

    .notification-empty {
        padding: 45px 20px;
        text-align: center;
        color: #94a3b8;
    }

    .notification-empty i {
        font-size: 35px;
        display: block;
        margin-bottom: 10px;
    }

    @media(max-width: 768px) {
        .notification-layout {
            grid-template-columns: 1fr;
        }

        .notification-filter-list {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }

        .notification-filter-item {
            margin: 0;
        }

        .notification-row {
            padding: 12px;
        }
    }
</style>

<div class="notification-layout">

    {{-- LEFT FILTER --}}
    <div class="notification-filter-card">

        <div class="notification-filter-head">
            <h5>Filter Notifications</h5>
        </div>

        <div class="notification-filter-list">

            {{-- All --}}
            <a href="{{ route('admin.notifications.index') }}"
               class="notification-filter-item {{ request('type') ? '' : 'active' }}">

                <span>
                    <i class="bi bi-bell me-2"></i>
                    All Notifications
                </span>

                <span class="filter-count">
                    {{ $totalCount }}
                </span>


                
            </a>

            {{-- Dynamic Types --}}
            @foreach($types as $type)

                <a href="{{ route('admin.notifications.index', ['type' => $type->type]) }}"
                   class="notification-filter-item {{ request('type') == $type->type ? 'active' : '' }}">

                    <span>
                        @php
                            $icons = [
                                'enquiry'  => 'bi-chat-dots',
                                'property'  => 'bi-building',
                                'payment'   => 'bi-credit-card',
                                'user'      => 'bi-person',
                                'system'    => 'bi-gear',
                            ];

                            $icon = $icons[$type->type] ?? 'bi-bell';
                        @endphp

                        <i class="bi {{ $icon }} me-2"></i>

                        {{ ucfirst($type->type) }}
                    </span>

                    <span class="filter-count">
                        {{ $type->total }}
                    </span>

                </a>

            @endforeach

        </div>

    </div>


    {{-- RIGHT NOTIFICATION LIST --}}
    <div class="notification-list-card">

        <div class="notification-list-head d-flex justify-content-between align-items-center flex-wrap gap-2">

            <div>
                <h5>
                    {{ request('type') ? ucfirst(request('type')) . ' Notifications' : 'All Notifications' }}
                </h5>

                <small class="text-muted">
                    {{ $notifications->total() }} notifications
                    @if($unreadCount > 0)
                        · {{ $unreadCount }} unread
                    @endif
                </small>
            </div>

            <div class="text-right">
                <a href="javascript:void(0)"
                    class="btn btn-navy"
                    id="markSeenAllBtn"
                    title="Mark Seen All">

                        <i class="bi bi-check2-all"></i>
                    </a>
            </div>

        </div>


        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <div class="alert alert-success m-3 mb-0">
                {{ session('success') }}
            </div>
        @endif


        {{-- NOTIFICATIONS --}}
        @forelse($notifications as $notification)

            @php
                $icons = [
                    'enquiry'  => 'bi-chat-dots',
                    'property'  => 'bi-building',
                    'payment'   => 'bi-credit-card',
                    'user'      => 'bi-person',
                    'system'    => 'bi-gear',
                ];

                $icon = $icons[$notification->type] ?? 'bi-bell';
            @endphp

            <div id="notification-row-{{ $notification->id }}" class="notification-row {{ $notification->read_at ? '' : 'is-unread' }}">

                {{-- ICON --}}
                <div class="notification-icon">
                    <i class="bi {{ $icon }}"></i>
                </div>


                {{-- CONTENT --}}
                <div class="notification-content">

                    <div class="notification-title">
                        {{ $notification->title }}
                    </div>

                    <div class="notification-message">
                        {{ $notification->message }}
                    </div>

                    <div class="notification-meta">

                        <span>
                            <i class="bi bi-clock me-1"></i>
                            {{ $notification->created_at->format('d M Y, h:i A') }}
                        </span>

                        <span class="notification-status {{ $notification->read_at ? 'read' : 'unread' }}">

                            @if($notification->read_at)
                                <i class="bi bi-check-circle"></i>
                                Read
                            @else
                                <i class="bi bi-circle-fill"></i>
                                Unread
                            @endif

                        </span>

                    </div>

                </div>


                {{-- ACTIONS --}}
                <div class="notification-actions">

                    {{-- OPEN --}}
                    <a href="{{ route('admin.notifications.open', $notification->id) }}"
                       class="notification-open-btn"
                       title="Open notification">

                        <i class="bi bi-arrow-up-right"></i>

                    </a>


                    {{-- DELETE --}}
                    <button type="button"
                            class="notification-delete-btn"
                            title="Delete notification"
                            onclick="deleteNotification({{ $notification->id }})">

                        <i class="bi bi-trash"></i>

                    </button>

                </div>

            </div>

        @empty

            <div class="notification-empty">

                <i class="bi bi-bell-slash"></i>

                <h6>No notifications found</h6>

                <p class="mb-0">
                    There are no notifications in this category.
                </p>

            </div>

        @endforelse


        {{-- PAGINATION --}}
        @if($notifications->hasPages())

            <div class="p-3 border-top">
                {{ $notifications->links() }}
            </div>

        @endif

    </div>

</div>

@endsection

@push('js')

<script>
    $('#markSeenAllBtn').on('click', function () {

        const btn = $(this);

        $.ajax({
            url: "{{ route('admin.notifications.mark-seen-all') }}",
            type: 'POST',

            data: {
                _token: "{{ csrf_token() }}"
            },

            beforeSend: function () {
                btn.prop('disabled', true);
            },

            success: function (response) {

                if (response.status) {

                    // Remove unread row styling
                    $('.notification-row.is-unread')
                        .removeClass('is-unread');

                    // Update all unread status labels
                    $('.notification-status.unread')
                        .removeClass('unread')
                        .addClass('read')
                        .html('<i class="bi bi-check-circle"></i> Read');

                    // Update unread count in header
                    $('.notification-list-head small').html(
                        $('.notification-list-head small')
                            .text()
                            .split('·')[0]
                            .trim()
                    );

                    UI.toast(response.message);

                }
            },

            error: function () {
                UI.toast('Something went wrong!', {
                    type: 'error'
                });
            },

            complete: function () {
                btn.prop('disabled', false);
            }
        });

    });
</script>

<script>
    window.deleteNotification = function(id){

        UI.Popup.confirm({
            title: 'Delete Notification?',
            message: 'Do you want to delete this notification?',
            tone: 'danger',

            onConfirm: () => {

                $.ajax({
                    url: "{{ route('admin.notifications.destroy', ':id') }}".replace(':id', id),
                    type: 'DELETE',

                    data: {
                        _token: "{{ csrf_token() }}"
                    },

                    success: function(response){

                        if (response.status == true) {
                            UI.toast('Notification deleted successfully');
                            $('#notification-row-' + id).fadeOut(400, function(){
                                $(this).remove();
                            });
                        }
                        // window.location.reload();
                    },

                    error: function(xhr){

                        UI.toast('Something went wrong!', {
                            type: 'error'
                        });
                    }
                });

            }
        });

    };
</script>

@endpush