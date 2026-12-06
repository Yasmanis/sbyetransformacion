import "@quasar/extras/material-icons/material-icons.css";
import "@quasar/extras/mdi-v6/mdi-v6.css";
import "@quasar/extras/fontawesome-v6/fontawesome-v6.css";
import "@quasar/extras/animate/animate-list.js";
import "@quasar/extras/animate/fadeInLeft.css";
import "quasar/src/css/index.sass";
import "../css/app.css";
import "animate.css";
import { createInertiaApp, router, usePage } from "@inertiajs/vue3";
import { resolvePageComponent } from "laravel-vite-plugin/inertia-helpers";
import { CkeditorPlugin } from "@ckeditor/ckeditor5-vue";
import {
    Quasar,
    Loading,
    Notify,
    QSpinnerFacebook,
    Dialog,
    Meta,
    AppFullscreen,
    date,
} from "quasar";
import quasarIconSet from "quasar/icon-set/svg-mdi-v6";
import { createApp, h } from "vue";
import {
    getQuasarLang,
    getStoredLocale,
    normalizeLocale,
    persistLocale,
} from "./plugins/locale";
import permissions from "./plugins/permissions";
import VueGates from "vue-gates";
import { ZiggyVue } from "ziggy-js";
import { success, error, errorValidation } from "./helpers/notifications";
import * as PusherPushNotifications from "@pusher/push-notifications-web";
import Echo from "laravel-echo";
import Pusher from "pusher-js";
import Swal from "sweetalert2";
import axios from "axios";

import { i18nVue, reset } from "laravel-vue-i18n";

createInertiaApp({
    title: (title) => "SBYE-transformacion",
    progress: false,
    resolve: (name) =>
        resolvePageComponent(
            `./pages/${name}.vue`,
            import.meta.glob("./pages/**/*.vue"),
        ),

    setup({ el, App, props, plugin }) {
        const app = createApp({ render: () => h(App, props) });

        // El idioma del usuario autenticado manda; para invitados se usa
        // la cookie/localStorage y, por último, el idioma compartido por Laravel.
        const serverLocale = props.initialPage.props?.locale;
        const userLocale =
            props.initialPage.props?.auth?.user?.configuration?.locale;
        const locale = normalizeLocale(
            userLocale || getStoredLocale() || serverLocale || "es",
        );

        persistLocale(locale);

        app.use(plugin)
            .use(VueGates)
            .use(permissions)
            .use(ZiggyVue)
            .use(CkeditorPlugin)
            .use(Quasar, {
                plugins: {
                    Loading,
                    Notify,
                    Dialog,
                    Meta,
                    AppFullscreen,
                },
                iconSet: quasarIconSet,
                lang: getQuasarLang(locale),
            });

        // `createApp` puede crear la instancia compartida de i18n antes de
        // instalar el plugin real, dejando cacheado el idioma fallback vacío.
        // La descartamos para que el plugin cargue los mensajes de verdad.
        reset();

        app.use(i18nVue, {
            lang: locale,
            fallbackLang: "en",
            fallbackMissingTranslations: true,
            resolve: async (lang) => {
                const langs = import.meta.glob("../../lang/*.json");
                return await langs[`../../lang/${lang}.json`]();
            },
        });

        app.mount(el);

        setTimeout(() => {
            document.getElementById("app").removeAttribute("data-page");
        }, 0);
    },
});

const page = usePage();

router.on("success", () => {
    const page = usePage();
    if (!page.props.exclude_flash) {
        handleFlashMessages(page);
    }
});

router.on("error", () => handleFlashMessages(usePage()));

router.on("start", (event) => {
    const routes = ["/admin/schooltopics/update-video-percentaje-to-user"];
    if (!routes.includes(event.detail.visit.url.pathname)) {
        Loading.show();
    }
});

router.on("finish", () => Loading.hide());

const handleFlashMessages = (page) => {
    if (page.props.flash_error) {
        error(page.props.flash_error);
    } else if (page.props.flash_success) {
        success(page.props.flash_success);
    } else if (Object.keys(page.props.errors || {}).length > 0) {
        errorValidation();
    }
};

var pusher = new Pusher(import.meta.env.VITE_PUSHER_APP_KEY, {
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
    channelAuthorization: {
        endpoint: "/pusher/auth",
    },
    // userAuthentication: {
    //     endpoint: "/pusher/user-auth",
    // },
});

var channel = pusher.subscribe("my-channel");

channel.bind("pusher:subscription_succeeded", () => {
    console.log("subscription_succeeded");
});

channel.bind("pusher:subscription_error", (error) => {
    console.log("subscription_error", error);
});

channel.bind("my-event", function (data) {
    let auth = page.props.auth;
    if (auth) {
        showPush(data);
    }
});

const showPush = (data) => {
    if (!("Notification" in window)) {
        Notify.create({
            message: "este navegador no soporta notificaciones",
            position: "top-right",
            color: "negative",
            timeout: 0,
            actions: [
                {
                    label: "cerrar",
                    color: "white",
                    handler: () => {
                        // Acción al cerrar la notificación
                    },
                },
            ],
        });
    } else if (Notification.permission === "granted") {
        showAlert(data);
    } else if (Notification.permission !== "denied") {
        Notification.requestPermission(function (permission) {
            if (permission === "granted") {
                showAlert(data);
            }
        });
    }
};

const showAlert = (data) => {
    // Swal.fire({
    //     title: data.title,
    //     text: data.text,
    //     icon: data.icon,
    //     confirmButtonText: "ok",
    //     position: "top-end",
    // });

    Notify.create({
        message: `${data.title} <br> ${data.text}`,
        position: "top-right",
        color: "negative",
        html: true,
        timeout: 0,
        caption: date.formatDate(new Date(data.sent_at), "MMMM DD, YYYY"),
        avatar: "https://cdn.quasar.dev/img/boy-avatar.png",
        actions: [
            {
                icon: "close",
                color: "white",
                handler: () => {
                    // Acción al cerrar la notificación
                },
            },
        ],
    });

    Notify.create({
        message: `${data.title} <br> ${data.text}`,
        position: "top-right",
        html: true,
        timeout: 0,
        caption: "hace 2 minutos",
        avatar: "https://cdn.quasar.dev/img/boy-avatar.png",
        actions: [
            {
                icon: "close",
                color: "white",
                handler: () => {
                    // Acción al cerrar la notificación
                },
            },
        ],
    });
};
