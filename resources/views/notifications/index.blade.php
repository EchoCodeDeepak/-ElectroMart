@extends('layouts.app')

@section('title', 'My Notifications - ElectroMart')

@section('content')
<!-- Breadcrumb -->
<div class="bg-gray-100 py-4">
    <div class="container mx-auto px-4">
        <nav class="flex items-center text-sm">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-secondary">Home</a>
            <span class="mx-2 text-gray-400">/</span>
            <span class="text-gray-800 font-medium">Notifications</span>
        </nav>
    </div>
</div>

<!-- Notifications Section -->
<section class="py-12">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto">
            <!-- Header -->
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Notifications</h1>
                    <p class="text-gray-600 mt-1">Stay updated with your orders and activity</p>
                </div>
                <div class="flex gap-3">
                    @if($unreadCount > 0)
                    <button onclick="markAllAsRead()" class="px-4 py-2 bg-secondary text-white rounded-lg hover:bg-blue-700 transition font-medium">
                        <i class="fas fa-check-double mr-2"></i>Mark All Read
                    </button>
                    @endif
                    <button onclick="clearReadNotifications()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium">
                        <i class="fas fa-trash mr-2"></i>Clear Read
                    </button>
                </div>
            </div>

            <!-- Notifications List -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                @forelse($notifications as $notification)
                <div class="notification-item flex items-start gap-4 p-5 border-b border-gray-100 hover:bg-gray-50 transition {{ is_null($notification->read_at) ? 'bg-blue-50/50' : '' }}"
                    data-notification-id="{{ $notification->id }}">
                    <!-- Icon -->
                    <div class="flex-shrink-0 w-12 h-12 rounded-full {{ $notification->color }} flex items-center justify-center">
                        <i class="fas {{ $notification->icon }} text-lg"></i>
                    </div>

                    <!-- Content -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="font-semibold text-gray-900 {{ is_null($notification->read_at) ? '' : 'text-gray-600' }}">
                                    {{ $notification->data['title'] ?? 'Notification' }}
                                </h3>
                                <p class="text-gray-600 mt-1">{{ $notification->data['message'] ?? '' }}</p>
                                <p class="text-sm text-gray-400 mt-2">
                                    <i class="fas fa-clock mr-1"></i>
                                    {{ $notification->created_at->diffForHumans() }}
                                </p>
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center gap-2 flex-shrink-0">
                                @if(is_null($notification->read_at))
                                <button onclick="markAsRead({{ $notification->id }})" class="p-2 text-gray-400 hover:text-secondary hover:bg-gray-100 rounded-full transition" title="Mark as read">
                                    <i class="fas fa-check"></i>
                                </button>
                                @endif
                                <a href="{{ $notification->data['link'] ?? '#' }}" class="p-2 text-gray-400 hover:text-secondary hover:bg-gray-100 rounded-full transition" title="View">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                                <button onclick="deleteNotification({{ $notification->id }})" class="p-2 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-full transition" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Unread indicator -->
                    @if(is_null($notification->read_at))
                    <div class="flex-shrink-0 w-2 h-2 bg-secondary rounded-full mt-2"></div>
                    @endif
                </div>
                @empty
                <div class="p-12 text-center">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-bell-slash text-gray-400 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">No Notifications</h3>
                    <p class="text-gray-500">You're all caught up! Check back later for updates.</p>
                </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($notifications->hasPages())
            <div class="mt-6">
                {{ $notifications->links() }}
            </div>
            @endif
        </div>
    </div>
</section>

<script>
    // Mark notification as read
    function markAsRead(id) {
        fetch(`/api/notifications/${id}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const item = document.querySelector(`[data-notification-id="${id}"]`);
                    if (item) {
                        item.classList.remove('bg-blue-50/50');
                        item.classList.add('opacity-60');
                        const indicator = item.querySelector('.bg-secondary');
                        if (indicator) indicator.remove();
                        const actions = item.querySelector('.fa-check');
                        if (actions) actions.closest('button').remove();
                    }
                    updateNavbarNotificationCount(data.unread_count);
                    showNotification('Notification marked as read', 'success');
                }
            });
    }

    // Mark all notifications as read
    function markAllAsRead() {
        fetch('/api/notifications/read-all', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.querySelectorAll('.notification-item').forEach(item => {
                        item.classList.remove('bg-blue-50/50');
                        item.classList.add('opacity-60');
                        const indicator = item.querySelector('.bg-secondary');
                        if (indicator) indicator.remove();
                    });
                    updateNavbarNotificationCount(0);
                    showNotification('All notifications marked as read', 'success');
                    // Reload page to update UI
                    setTimeout(() => location.reload(), 500);
                }
            });
    }

    // Delete notification
    function deleteNotification(id) {
        if (!confirm('Are you sure you want to delete this notification?')) return;

        fetch(`/api/notifications/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const item = document.querySelector(`[data-notification-id="${id}"]`);
                    if (item) {
                        item.style.transform = 'translateX(100%)';
                        item.style.opacity = '0';
                        setTimeout(() => item.remove(), 300);
                    }
                    updateNavbarNotificationCount(data.unread_count);
                    showNotification('Notification deleted', 'success');
                }
            });
    }

    // Clear read notifications
    function clearReadNotifications() {
        if (!confirm('Are you sure you want to delete all read notifications?')) return;

        fetch('/api/notifications/clear-read', {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('Read notifications cleared', 'success');
                    setTimeout(() => location.reload(), 500);
                }
            });
    }

    // Update navbar notification count
    function updateNavbarNotificationCount(count) {
        const badge = document.getElementById('notification-badge');
        if (badge) {
            if (count > 0) {
                badge.textContent = count > 9 ? '9+' : count;
                badge.classList.remove('hidden');
                badge.classList.add('flex');
            } else {
                badge.classList.add('hidden');
                badge.classList.remove('flex');
            }
        }
    }

    // Show notification toast
    function showNotification(message, type = 'success') {
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 z-50 ${type === 'success' ? 'bg-green-500' : type === 'info' ? 'bg-blue-500' : 'bg-red-500'} text-white px-6 py-3 rounded-lg shadow-lg`;
        notification.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'info' ? 'fa-info-circle' : 'fa-exclamation-circle'} mr-2"></i>${message}`;
        document.body.appendChild(notification);
        setTimeout(() => notification.remove(), 3000);
    }
</script>
@endsection