// import './bootstrap';
import Echo from "laravel-echo";
import Pusher from "pusher-js";
import GlobalComponentsData from "./helpers/GlobalComponentsData";
import { message } from "laravel-mix/src/Log";
import { ucfirst, ucwords } from "@js/helpers/StringHelper";
import 'animate.css'

window.ucfirst = ucfirst;
window.ucwords = ucwords;

window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: "reverb",
    key: "u1xx3mslybjcxx9sfpy1",
    wsHost: window.location.hostname,
    // wsHost: "127.0.0.1",
    // wsHost: null,
    wsPort: 8001,
    wssPort: 8001,
    forceTLS: false,
    enabledTransports: ["ws"],
    disableStats: true,
});

window.Echo.private(
    `push-notification.${GlobalComponentsData.userData.id}`
).listen("PushNotification", (e) => {
    window.dispatchEvent(
        new CustomEvent("notificationListener", {
            detail: { message: e.message },
        })
    );
});
