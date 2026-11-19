import { ref } from "vue";
import { date } from "quasar";

export const originalData = ref(null);
export const formData = ref({});

/**
 * Formatea una fecha "pura" (sin hora) proveniente de Laravel.
 * Acepta:
 *   - "2026-11-26T00:00:00.000000Z"  (ISO con Z)
 *   - "2026-11-26 00:00:00"          (MySQL)
 *   - "2026-11-26"                   (fecha pura)
 *   - Date
 * Devuelve el día tal cual, sin desplazamiento por TZ.
 */
export function formatDateOnly(value, mask = "DD/MM/YYYY") {
    if (!value) return "-";

    // Extraer YYYY-MM-DD sin pasar por new Date(string)
    let ymd = null;

    if (value instanceof Date) {
        if (isNaN(value)) return "-";
        ymd = {
            y: value.getFullYear(),
            m: value.getMonth() + 1,
            d: value.getDate(),
        };
    } else {
        const s = String(value).trim();
        const match = s.match(/^(\d{4})-(\d{2})-(\d{2})/);
        if (match) {
            ymd = {
                y: Number(match[1]),
                m: Number(match[2]),
                d: Number(match[3]),
            };
        }
    }

    if (!ymd) return "-";

    const local = new Date(ymd.y, ymd.m - 1, ymd.d);
    return date.formatDate(local, mask);
}
