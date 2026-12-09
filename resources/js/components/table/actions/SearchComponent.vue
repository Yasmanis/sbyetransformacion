<template>
    <div class="q-gutter-md flex" v-if="$q.screen.gt.sm">
        <q-select
            v-model="currentColumn"
            dense
            options-dense
            :options="columns"
            :label="$t('search.column')"
            emit-value
            map-options
            option-value="name"
            hide-bottom-space
            :class="columns.length == 1 ? 'hidden' : ''"
            @update:model-value="onChangeSelect"
        />
        <q-select
            v-model="currentCondition"
            dense
            options-dense
            :options="conditions"
            :label="
                columns.length == 1
                    ? columns[0].label
                    : $t('search.condition')
            "
            emit-value
            map-options
            hide-bottom-space
            style="min-width: 80px"
            @update:model-value="onChangeSelect"
        />
        <q-input
            bottom-slots
            v-model="currentQuery"
            :error="querySearchError"
            :error-message="querySearchMsg"
            :label="$t('search.phrase')"
            dense
            hide-bottom-space
            @keyup.enter="search"
            @update:model-value="onChangeQuery"
        >
            <template v-slot:append>
                <q-icon
                    v-if="$page.props.search"
                    name="close"
                    class="cursor-pointer"
                    @click="reset"
                >
                    <q-tooltip-component
                        class="bg-brown"
                        :title="$t('tienda.comp.clear')"
                    />
                </q-icon>
            </template>
            <template v-slot:after>
                <q-btn-component
                    :round="false"
                    :tooltips="$t('search.action')"
                    flat
                    dense
                    size="md"
                    icon="search"
                    @click="search"
                />
            </template>
        </q-input>
    </div>
    <q-btn-group v-else outline>
        <q-btn-component
            :round="false"
            :tooltips="$t('search.action')"
            outline
            icon="search"
            size="md"
            @click="showDialog = true"
        />
        <q-btn
            color="brown"
            icon="close"
            v-if="$page.props.search"
            @click="reset"
        >
            <q-tooltip-component
                class="bg-brown"
                :title="$t('tienda.comp.clear')"
            />
        </q-btn>
    </q-btn-group>

    <q-dialog v-model="showDialog" @before-show="querySearchError = false">
        <q-card>
            <dialog-header-component
                icon="search"
                :title="$t('search.configuration')"
                closable
                @close="showDialog = false"
            />
            <q-card-section class="q-gutter-md">
                <q-select
                    v-model="currentColumn"
                    dense
                    options-dense
                    :options="columns"
                    :label="$t('search.column')"
                    emit-value
                    map-options
                    style="min-width: 150px"
                    :class="columns.length == 1 ? 'hidden' : ''"
                    @update:model-value="onChangeSelect"
                />
                <q-select
                    v-model="currentCondition"
                    dense
                    options-dense
                    :options="conditions"
                    :label="
                        columns.length == 1
                            ? columns[0].label
                            : $t('search.condition')
                    "
                    emit-value
                    map-options
                    style="min-width: 150px"
                    @update:model-value="onChangeSelect"
                />
                <q-input
                    v-model="currentQuery"
                    :label="$t('search.phrase')"
                    dense
                    style="min-width: 150px"
                    :error="querySearchError"
                    :error-message="querySearchMsg"
                    @keyup.enter="search"
                    @update:model-value="onChangeQuery"
                />
            </q-card-section>
            <q-card-actions align="right">
                <q-btn
                    flat
                    color="secondary"
                    :label="$t('search.action')"
                    @click="search()"
                />
                <q-btn
                    flat
                    :label="$t('tienda.comp.clear')"
                    color="brown"
                    @click="reset"
                    v-if="searched"
                />
                <q-btn
                    flat
                    :label="$t('tienda.comp.close')"
                    color="red"
                    v-close-popup
                />
            </q-card-actions>
        </q-card>
    </q-dialog>
</template>

<script setup>
import { ref, onBeforeMount, computed, watch } from "vue";
import DialogHeaderComponent from "../../base/DialogHeaderComponent.vue";
import QBtnComponent from "../../base/QBtnComponent.vue";
import QTooltipComponent from "../../base/QTooltipComponent.vue";
import { useQuasar } from "quasar";
import { errorValidation } from "../../../helpers/notifications";
import { usePage } from "@inertiajs/vue3";
import { trans } from "laravel-vue-i18n";
import { fieldLabel } from "../../../helpers/fieldLabel";
defineOptions({
    name: "SearchComponent",
});

const props = defineProps({
    fields: {
        type: Array,
        required: true,
        default: () => [],
    },
});

const $q = useQuasar();

const emit = defineEmits(["refresh-data"]);

const searched = ref(false);

const showDialog = ref(false);

const page = usePage();

const conditions = computed(() => [
    {
        label: trans("search.equals"),
        value: "=",
    },
    {
        label: trans("search.not_equals"),
        value: "!=",
    },
    {
        label: trans("search.starts_with"),
        value: "start",
    },
    {
        label: trans("search.ends_with"),
        value: "end",
    },
    {
        label: trans("search.contains"),
        value: "like",
    },
    {
        label: trans("search.not_contains"),
        value: "not like",
    },
]);
const columns = computed(() =>
    props.fields.map((f) => ({
        label: fieldLabel({
            name: f.name,
            label: f.label,
            labelKey: f.labelKey,
        }),
        value: f.name,
    })),
);
const currentColumn = ref(null);
const currentCondition = ref(
    conditions.value.find((c) => c.value === "like"),
);
const currentQuery = ref(null);

const querySearchError = ref(false);
const querySearchMsg = computed(() => trans("search.required"));

const searchProps = computed(() => {
    return page.props.search;
});

watch(searchProps, (n) => {
    setValuesOnLoad();
});

onBeforeMount(() => {
    setValuesOnLoad();
});

watch(columns, (cols) => {
    if (!currentColumn.value) return;
    const name =
        typeof currentColumn.value === "object"
            ? currentColumn.value.value
            : currentColumn.value;
    const found = cols.find((c) => c.value === name);
    if (found) currentColumn.value = found;
});

watch(conditions, (list) => {
    if (!currentCondition.value) return;
    const value =
        typeof currentCondition.value === "object"
            ? currentCondition.value.value
            : currentCondition.value;
    const found = list.find((c) => c.value === value);
    if (found) currentCondition.value = found;
});

const initDefaultValue = () => {
    currentColumn.value = columns.value[0];
    currentQuery.value = null;
    querySearchError.value = false;
    currentCondition.value = conditions.value.find((c) => c.value === "like");
};

const setValuesOnLoad = () => {
    if (page.props.search) {
        const { column, condition, query, fullCondition } = page.props.search;
        currentColumn.value = columns.value.find((c) => c.value === column);
        currentQuery.value = query.toString().replaceAll("%", "");
        currentCondition.value = conditions.value.find(
            (c) =>
                c.value ===
                (fullCondition["value"]
                    ? fullCondition["value"]
                    : fullCondition),
        );
    } else {
        initDefaultValue();
    }
};

const onChangeQuery = () => {
    querySearchError.value = false;
};

const onChangeSelect = () => {
    if (
        page.props.search &&
        currentQuery.value &&
        currentQuery.value.trim() !== ""
    ) {
        search();
    }
};

function search() {
    if (currentQuery.value && currentQuery.value.trim() !== "") {
        let c = currentCondition.value.value
            ? currentCondition.value.value
            : currentCondition.value;
        let q = currentQuery.value;
        if (c === "start") {
            c = "like";
            q = `${q}%`;
        } else if (c === "end") {
            c = "like";
            q = `%${q}`;
        } else if (c === "like" || c === "not like") {
            q = `%${q}%`;
        }
        emit("refresh-data", "search", {
            column: currentColumn.value.value
                ? currentColumn.value.value
                : currentColumn.value,
            condition: c,
            fullCondition: currentCondition.value,
            query: `${q}`,
        });
        searched.value = true;
    } else {
        querySearchError.value = true;
        errorValidation();
    }
}
function reset() {
    initDefaultValue();
    emit("refresh-data", "search");
}
</script>
