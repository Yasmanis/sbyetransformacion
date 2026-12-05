import { Lang } from "quasar";
import langEs from "quasar/lang/es";
import langEn from "quasar/lang/en-US";

export const SUPPORTED_LOCALES = ["es", "en"];

export const LOCALE_OPTIONS = [
    { value: "es", label: "Español" },
    { value: "en", label: "English" },
];

const QUASAR_LANGS = {
    es: langEs,
    en: langEn,
};

/**
 * Normaliza variantes como "en-US", "en_US" o "ES" a "en" / "es".
 */
export const normalizeLocale = (locale) => {
    const base = String(locale || "")
        .toLowerCase()
        .split(/[-_]/)[0];

    return SUPPORTED_LOCALES.includes(base) ? base : "es";
};

/**
 * Devuelve el idioma guardado en cookie o localStorage.
 * La cookie es la que puede leer Laravel en la primera carga.
 */
export const getStoredLocale = () => {
    if (typeof window === "undefined") return null;

    let cookieLocale = null;
    let storageLocale = null;

    try {
        cookieLocale = document.cookie
            .split("; ")
            .find((row) => row.startsWith("locale="))
            ?.split("=")[1];
    } catch (error) {
        cookieLocale = null;
    }

    try {
        storageLocale = window.localStorage.getItem("locale");
    } catch (error) {
        storageLocale = null;
    }

    return cookieLocale || storageLocale || null;
};

/**
 * Guarda el idioma en localStorage y en una cookie legible por Laravel.
 * La cookie "locale" está excluida de EncryptCookies en el backend.
 */
export const persistLocale = (locale) => {
    if (typeof window === "undefined") return;

    const normalized = normalizeLocale(locale);

    try {
        window.localStorage.setItem("locale", normalized);
    } catch (error) {
        // localStorage puede no estar disponible en modo privado.
    }

    try {
        document.cookie = `locale=${normalized};path=/;max-age=31536000;SameSite=Lax${
            window.location.protocol === "https:" ? ";Secure" : ""
        }`;
    } catch (error) {
        // Sin cookie, el idioma seguirá funcionando en memoria.
    }

    // Mantiene el atributo lang del documento en el idioma activo.
    try {
        document.documentElement.lang = normalized;
    } catch (error) {
        // Sin DOM no hay nada que actualizar.
    }
};

/**
 * Devuelve el paquete de idioma de Quasar para pasarlo a `lang` en app.js.
 */
export const getQuasarLang = (locale) =>
    QUASAR_LANGS[normalizeLocale(locale)] ?? langEs;

/**
 * Cambia el idioma de Quasar en tiempo de ejecución.
 */
export const applyQuasarLocale = (locale) => {
    Lang.set(getQuasarLang(locale));
};
