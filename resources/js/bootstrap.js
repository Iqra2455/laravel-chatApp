import Echo from 'laravel-echo';
import Pusher from 'pusher-js';


// ✅ Setup Pusher if not already in bootstrap.js
window.Pusher = require('pusher-js');

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
    wsHost: 'ws-pusher.com',
    wsPort: 6001,
    forceTLS: true,
    disableStats: true,
});
