<header class="topbar">
    <div class="tb-left">
        <button class="menu-btn" type="button" aria-label="Open menu"><i class="bi bi-list"></i></button>
        <h1>@yield('section_name')</h1>
    </div>
    <div class="tb-right">
        {{-- <div class="dd bell">
            <button class="btn-ico" data-dd aria-label="Notifications"><i class="bi bi-bell"></i><span
                    class="pip"></span></button>
            <div class="dd-menu" style="min-width:300px">
                <div class="dd-head"><b>Notifications</b><small>3 new</small></div>
                <div class="notif"><i class="bi bi-chat-dots"></i>
                    <div>New inquiry from the Miller family<small>2 min ago</small></div>
                </div>
                <div class="notif"><i class="bi bi-calendar-check"></i>
                    <div>Viewing booked for Heron Point Villa<small>1 hour ago</small></div>
                </div>
                <div class="notif"><i class="bi bi-exclamation-circle"></i>
                    <div>Domain renewal is overdue<small>Yesterday</small></div>
                </div>
            </div>
        </div> --}}
        <div class="dd bell">

            <button class="btn-ico" data-dd aria-label="Notifications">
        
                <i class="bi bi-bell"></i>
        
                @if($headerUnreadCount > 0)
                    <span class="notification-badge">
                        {{ $headerUnreadCount > 99 ? '99+' : $headerUnreadCount }}
                    </span>
                @endif
        
            </button>
        
            <div class="dd-menu" style="min-width:320px">
        
                <div class="dd-head">
                    <b>Notifications</b>
                    <small>{{ $headerUnreadCount }} unread</small>
                </div>
        
                @forelse($headerNotifications as $notification)
        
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
        
                    <a href="{{ route('admin.notifications.open', $notification->id) }}"
                       class="notif {{ $notification->read_at ? '' : 'unread' }}"
                       style="text-decoration:none;color:inherit">
        
                        <i class="bi {{ $icon }}"></i>
        
                        <div>
                            <strong>{{ $notification->title }}</strong>
        
                            <p class="text-sm" style="font-size: 12px;">{{ $notification->message }}</p>
        
                            <small>
                                {{ $notification->created_at->diffForHumans() }}
                            </small>
                        </div>
        
                    </a>
        
                @empty
        
                    <div class="notif">
                        <i class="bi bi-bell"></i>
                        <div>No notifications yet.</div>
                    </div>
        
                @endforelse
        
                <div class="dd-footer">
                    <a href="{{ route('admin.notifications.index') }}">
                        View All Notifications
                    </a>
                </div>
        
            </div>
        
        </div>
        <div class="dd">
            <button class="profile-btn" data-dd aria-label="Account menu"><span class="av c1 js-user-init">
                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                </span><span class="nm js-user-name">{{ Auth::user()->name }}</span><i
                    class="bi bi-chevron-down small-x muted"></i></button>
            <div class="dd-menu">
                <div class="dd-head"><b class="js-user-name">Admin</b><small class="js-user-email"></small></div>
                <a class="dd-item" href="{{ route('admin.profile.index') }}"><i class="bi bi-check2-square"></i>My
                    Profile</a>
                <a class="dd-item" href="../index.html" target="_blank" rel="noopener"><i class="bi bi-globe2"></i>View
                    website</a>
                <button class="dd-item danger" type="button" data-logout><i class="bi bi-box-arrow-right"></i>Log
                    out</button>
            </div>
        </div>
    </div>
</header>
