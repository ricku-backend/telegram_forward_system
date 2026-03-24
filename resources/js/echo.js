import Echo from 'laravel-echo';
import Pusher from 'pusher-js';
window.Pusher = Pusher;

const pageUsesHttps = window.location.protocol === 'https:';
const envHost = import.meta.env.VITE_REVERB_HOST;
const envPort = Number(import.meta.env.VITE_REVERB_PORT ?? 8080);
const localhostHosts = ['localhost', '127.0.0.1', '::1'];
const isLoopbackHost = localhostHosts.includes(envHost);

const wsHost = pageUsesHttps && isLoopbackHost ? window.location.hostname : envHost;
const socketPort = pageUsesHttps ? 443 : envPort;
const transports = pageUsesHttps ? ['wss'] : ['ws'];

window.Echo = new Echo({
    broadcaster: 'reverb',
    key: import.meta.env.VITE_REVERB_APP_KEY,
    wsHost,
    wsPort: socketPort,
    wssPort: socketPort,
    forceTLS: pageUsesHttps,
    enabledTransports: transports,
});
