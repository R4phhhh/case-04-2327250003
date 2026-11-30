import '../css/app.css';
import Alpine from 'alpinejs';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Alpine = Alpine;
Alpine.start();

// Notifikasi session Laravel menggunakan alert browser.
(window.grandstayFlash || []).forEach((message) => {
    alert(message);
});

// WebSocket: Pusher Channels atau Laravel Reverb.
const broadcastDriver = import.meta.env.VITE_BROADCAST_CONNECTION || 'pusher';
const pusherKey = import.meta.env.VITE_PUSHER_APP_KEY;
const pusherCluster = import.meta.env.VITE_PUSHER_APP_CLUSTER;
const reverbKey = import.meta.env.VITE_REVERB_APP_KEY;
const reverbHost = import.meta.env.VITE_REVERB_HOST;

if (broadcastDriver === 'pusher' && pusherKey && pusherCluster) {
    window.Pusher = Pusher;

    window.Echo = new Echo({
        broadcaster: 'pusher',
        key: pusherKey,
        cluster: pusherCluster,
        forceTLS: true,
        enabledTransports: ['ws', 'wss'],
    });

} else if (broadcastDriver === 'reverb' && reverbKey && reverbHost) {
    window.Pusher = Pusher;

    window.Echo = new Echo({
        broadcaster: 'reverb',
        key: reverbKey,
        wsHost: reverbHost,
        wsPort: Number(import.meta.env.VITE_REVERB_PORT || 80),
        wssPort: Number(import.meta.env.VITE_REVERB_PORT || 443),
        forceTLS: (import.meta.env.VITE_REVERB_SCHEME || 'https') === 'https',
        enabledTransports: ['ws', 'wss'],
    });
}

// Notifikasi realtime.
if (window.Echo) {
    const currentUser = window.grandstayUser;

    // Notifikasi untuk pengguna.
    if (currentUser?.role === 'user') {
        window.Echo.private(`user.${currentUser.id}`)

            .listen('.booking.status.updated', (event) => {
                alert(event.message);

                document.querySelectorAll(
                    `[data-booking-status="${event.booking_id}"]`
                ).forEach((element) => {
                    element.textContent =
                        event.status.charAt(0).toUpperCase() +
                        event.status.slice(1);
                });

                if (window.location.pathname.startsWith('/bookings')) {
                    window.location.reload();
                }
            })

            .listen('.payment.status.updated', (event) => {
                alert(event.message);

                document.querySelectorAll(
                    `[data-payment-status="${event.payment_id}"]`
                ).forEach((element) => {
                    element.textContent =
                        event.status.charAt(0).toUpperCase() +
                        event.status.slice(1);
                });

                if (window.location.pathname.startsWith('/bookings')) {
                    window.location.reload();
                }
            });
    }

    // Notifikasi untuk admin.
    if (currentUser?.role === 'admin') {
        const adminChannel = window.Echo.private('admin');

        adminChannel.subscribed(() => {
            console.log('Berhasil subscribe ke private-admin');
        });

        adminChannel.error((error) => {
            console.error('Gagal subscribe private-admin:', error);
        });

        // Pemesanan baru.
        adminChannel.listen('.booking.created', (event) => {
            console.log('Pemesanan baru:', event);

            alert(event.message);

            // Perbarui dashboard dan halaman pemesanan.
            if (window.location.pathname.startsWith('/admin')) {
                window.location.reload();
            }
        });

        // Bukti pembayaran baru.
        adminChannel.listen('.payment.submitted', (event) => {
            console.log('Pembayaran baru:', event);

            alert(event.message);

            // Perbarui dashboard dan halaman pembayaran.
            if (window.location.pathname.startsWith('/admin')) {
                window.location.reload();
            }
        });
    }
}