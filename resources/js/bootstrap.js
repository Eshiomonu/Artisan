import Echo from "laravel-echo";
import Pusher from "pusher-js";

window.Pusher = Pusher;
Pusher.logToConsole = true;

window.Echo = new Echo({
    broadcaster: "pusher",
    key: process.env.MIX_PUSHER_APP_KEY,
    cluster: process.env.MIX_PUSHER_APP_CLUSTER ?? "mt1",
    wsHost: "https://dev.artisanoga.com",
    wsPort: 443,
    wssPort: 443,
    forceTLS: true,          // ❌ disable this
    encrypted: true,          // ✅ use this instead
    disableStats: true,
    authEndpoint: "/api/broadcasting/auth",
    enabledTransports: ["ws", "wss"],
    auth: {
        headers: {
            Authorization: `Bearer ${localStorage.getItem("auth_token")}`,
        },
    },
});
