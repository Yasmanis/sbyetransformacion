<template>
    <q-table
        :rows="rows"
        :columns="columns"
        :row-key="rowKey"
        :title="resolvedLabel"
        :loading="loading"
        :filter="filter"
        color="primary"
        dense
        wrap-cells
        selection="multiple"
        v-model:selected="selectedRows"
        class="q-pa-sm"
        table-class="q-pt-xs"
    >
        <template v-slot:top-left>
            <span>{{ resolvedLabel }}</span>
        </template>
        <template v-slot:top-right>
            <q-input
                dense
                debounce="300"
                v-model="filter"
                placeholder="filtrar..."
                class="q-mb-xs"
            >
                <template v-slot:append>
                    <q-icon name="search" />
                </template>
            </q-input>
        </template>
    </q-table>
</template>

<script setup>
import { fieldLabel } from "../../../helpers/fieldLabel";
import { computed, ref, watch, onBeforeMount } from "vue";

defineOptions({
    name: "TableField",
});

const props = defineProps({
    labelKey: String,
    name: {
        type: String,
        required: true,
    },
    label: String,
    rows: {
        type: Array,
        default: [],
    },
    columns: {
        type: Array,
        default: [],
    },
    rowKey: {
        type: String,
        default: "id",
    },
    loading: Boolean,
});

const model = defineModel({
    type: Array,
    default: () => [],
});

let initialSelected = [];

const filter = ref(null);

const selectedRows = ref([]);
let syncingFromParent = false;

onBeforeMount(() => {
    initialSelected = model.value ?? [];
});

watch(
    () => props.rows,
    (newRows) => {
        const ids = initialSelected ?? [];
        syncingFromParent = true;
        selectedRows.value = newRows.filter((r) =>
            ids.includes(r[props.rowKey]),
        );

        model.value = selectedRows.value.map((s) => s[props.rowKey]);
    },
    { immediate: true },
);

watch(selectedRows, (rowsSelected) => {
    const ids = rowsSelected.map((r) => r[props.rowKey]);
    if (sameIds(ids, model.value)) return;
    model.value = ids;
});

function sameIds(a, b) {
    if (!a || !b) return false;
    if (a.length !== b.length) return false;
    const setB = new Set(b);
    return a.every((id) => setB.has(id));
}
const resolvedLabel = computed(() =>
    fieldLabel({
        name: props.name,
        label: props.label,
        labelKey: props.labelKey,
    }),
);
</script>
