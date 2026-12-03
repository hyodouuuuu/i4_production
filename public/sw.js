// Service Worker for Push Notifications
self.addEventListener('push', function(event) {
    const data = event.data ? event.data.json() : {};
    const title = data.title || 'I4 Indonesia';
    const options = {
        body: data.body || 'Anda memiliki pesan baru',
        icon: data.icon || '/images/logoi4.png',
        badge: '/images/logoi4.png',
        vibrate: [200, 100, 200],
        tag: data.tag || 'inbox-notification',
        requireInteraction: false,
        actions: [
            {
                action: 'open',
                title: 'Buka Inbox'
            },
            {
                action: 'close',
                title: 'Tutup'
            }
        ]
    };

    event.waitUntil(
        self.registration.showNotification(title, options)
    );
});

self.addEventListener('notificationclick', function(event) {
    event.notification.close();

    if (event.action === 'open') {
        event.waitUntil(
            clients.openWindow('/member/inbox')
        );
    }
});
