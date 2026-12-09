import { trans } from "laravel-vue-i18n";

/**
 * Resuelve la etiqueta visible de un campo.
 *
 * Prioridad:
 *   1. labelKey (desambigua campos con el mismo `name`)
 *   2. fields.<name> (convención del proyecto)
 *   3. label literal recibido
 *
 * No se cae al `name` crudo: los inputs sin etiqueta (checkboxes de tabla,
 * editores sin título, etc.) deben seguir sin mostrar texto.
 *
 * `trans` devuelve la propia clave cuando no existe, por eso se compara.
 */
export function fieldLabel({ name, label, labelKey } = {}) {
    if (labelKey) {
        const translated = trans(labelKey);
        if (translated && translated !== labelKey) return translated;
    }

    // Etiqueta vacía explícita: no mostrar nada (checkbox de tabla, etc.).
    if (label === "") return "";

    if (name) {
        const key = `fields.${name}`;
        const translated = trans(key);
        if (translated && translated !== key) return translated;
    }

    return label ?? "";
}
