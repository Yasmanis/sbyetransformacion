<template>
    <q-btn :icon="currentFlag" flat round>
        <q-tooltip>{{ $t("language.change") }}</q-tooltip>
        <q-menu>
            <q-list class="q-px-none q-mx-none lang-switch" dense>
                <q-item
                    v-for="l in localeOptions"
                    :key="`locale-${l.value}`"
                    v-close-popup
                    clickable
                    @click="changeLanguage(l.value)"
                >
                    <q-item-section avatar>
                        <q-icon :name="flagIcon(l.value)" />
                    </q-item-section>
                    <q-item-section>
                        <q-item-label>
                            {{ $t(`language.${l.value}`) }}
                        </q-item-label>
                    </q-item-section>
                </q-item>
            </q-list>
        </q-menu>
    </q-btn>
</template>

<script setup>
import { computed, onMounted, ref, watch } from "vue";
import { getActiveLanguage, loadLanguageAsync } from "laravel-vue-i18n";
import { router, usePage } from "@inertiajs/vue3";
import {
    applyQuasarLocale,
    getStoredLocale,
    LOCALE_OPTIONS,
    normalizeLocale,
    persistLocale,
} from "../../plugins/locale";

defineOptions({
    name: "LangSwitcher",
});

const page = usePage();

const localeOptions = LOCALE_OPTIONS;

const flagModules = import.meta.glob("../../assets/flags/*.svg", {
    eager: true,
    query: "?url",
    import: "default",
});

const flagUrls = {};
Object.entries(flagModules).forEach(([path, url]) => {
    const fileName = path.split(/[\\/]/).pop();

    if (fileName?.endsWith(".svg")) {
        flagUrls[fileName.replace(/\.svg$/, "")] = url;
    }
});

const flagIcon = (locale) =>
    flagUrls[locale] ? `img:${flagUrls[locale]}` : "language";

const currentLocale = ref(
    normalizeLocale(getActiveLanguage() || page.props.locale),
);

const currentFlag = computed(() => flagIcon(currentLocale.value));

const changeLanguage = async (lang) => {
    const previous = currentLocale.value;
    const normalized = normalizeLocale(lang);

    if (normalized === previous) return;

    currentLocale.value = normalized;
    persistLocale(normalized);

    try {
        await loadLanguageAsync(normalized);
        applyQuasarLocale(normalized);
    } catch (error) {
        console.error("No se pudo cargar el idioma", normalized, error);

        currentLocale.value = previous;
        persistLocale(previous);
        await loadLanguageAsync(previous);
        applyQuasarLocale(previous);
        return;
    }

    // Solo los usuarios autenticados tienen configuración persistente en BD.
    if (page.props.auth?.user) {
        router.post(
            "/auth/config",
            { key: "locale", value: normalized, silent: true },
            {
                preserveState: true,
                preserveScroll: true,
            },
        );
    }
};

// Si otro proceso (login, cambio desde otro dispositivo, etc.) actualiza
// el idioma en el servidor, mantenemos el selector sincronizado.
watch(
    () => page.props.locale,
    (locale) => {
        if (!locale) return;

        const normalized = normalizeLocale(locale);

        if (normalized === currentLocale.value) return;

        // Para invitados, el valor del servidor puede ser el idioma por
        // defecto si las cookies están bloqueadas. No pisamos su elección.
        if (!page.props.auth?.user && getStoredLocale()) return;

        currentLocale.value = normalized;
        loadLanguageAsync(normalized);
        applyQuasarLocale(normalized);
        persistLocale(normalized);
    },
);

onMounted(() => {
    const locale = normalizeLocale(getActiveLanguage() || page.props.locale);

    currentLocale.value = locale;
    persistLocale(locale);
    applyQuasarLocale(locale);
});
</script>
