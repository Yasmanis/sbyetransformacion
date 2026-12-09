<template>
    <q-btn-component
        :class="
            filteredBy && filteredBy.length > 0 ? 'animated pulse infinite' : ''
        "
        :color="color"
        :tooltips="$t('tienda.comp.filter')"
        icon="filter_alt"
        @click="showDialog = true"
    >
        <q-badge
            color="primary"
            floating
            transparent
            v-if="currentFilters.length > 0"
        >
            {{ currentFilters.length }}
        </q-badge>
    </q-btn-component>
    <q-dialog
        v-model="showDialog"
        position="right"
        full-height
        @before-show="onBeforeShow"
    >
        <q-card style="width: 320px">
            <dialog-header-component
                icon="filter_alt"
                :title="$t('tienda.comp.filter')"
                closable
                @close="showDialog = false"
            />
            <q-card-section>
                <div
                    class="row"
                    v-for="(f, index) in fields"
                    :key="`filter-${index}`"
                    style="padding-bottom: 10px"
                >
                    <select-field
                        :name="f.name"
                        :label="f.label" :label-key="f.labelKey"
                        :options="f.options"
                        :othersProps="f.othersProps"
                        :modelValue="f.value"
                        :filterable="f.filterable"
                        @update="onUpdate"
                        v-if="f.type === 'select'"
                    />
                    <state-field
                        :country="f.country"
                        :state="f.state"
                        @update="onUpdateState"
                        v-else-if="f.type === 'state'"
                    />
                    <hidden-field
                        :name="f.name"
                        :model-value="f.value"
                        @update="onUpdate"
                        v-else-if="f.type === 'hidden'"
                    />
                    <boolean-select-field
                        :name="f.name"
                        :label="f.label" :label-key="f.labelKey"
                        :modelValue="f.value"
                        @update="onUpdate"
                        v-else-if="f.type === 'boolean'"
                    />
                    <range-field
                        :name="f.name"
                        :label="f.label" :label-key="f.labelKey"
                        :modelValue="f.value"
                        :min="f.min"
                        :max="f.max"
                        @update="onUpdate"
                        v-else-if="f.type === 'range'"
                    />
                    <range-size
                        :name="f.name"
                        :label="f.label" :label-key="f.labelKey"
                        :modelValue="f.value"
                        :min="f.min"
                        :max="f.max"
                        :unitOfMeasurement="f.unitOfMeasurement"
                        @update="onUpdate"
                        v-else-if="f.type === 'range_size'"
                    />
                    <date-range-component
                        :name="f.name"
                        :label="f.label" :label-key="f.labelKey"
                        :modelValue="f.value"
                        @update="onUpdate"
                        v-else-if="f.type === 'date'"
                    />
                    <checkbox-field
                        :name="f.name"
                        :label="f.label" :label-key="f.labelKey"
                        :modelValue="f.value"
                        @update="onUpdate"
                        v-else-if="f.type === 'checkbox'"
                    />
                    <dynamic-cascading-selects
                        ref="cascadingSelectsRef"
                        :fields="f.fields"
                        :model-value="getValuesFromCascadingSelects(f)"
                        @update="onUpdateCascadingSelect"
                        v-else-if="f.type === 'dynamicselects'"
                    />
                </div>
            </q-card-section>
            <q-card-actions align="right">
                <q-btn
                    flat
                    :label="$t('tienda.comp.clear')"
                    color="brown"
                    @click="clear"
                    v-if="currentFilters.length > 0"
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
import { ref, computed, onMounted } from "vue";
import DialogHeaderComponent from "../../base/DialogHeaderComponent.vue";
import QBtnComponent from "../../base/QBtnComponent.vue";
import SelectField from "../../form/input/SelectField.vue";
import StateField from "../../form/input/StateField.vue";
import HiddenField from "../../form/input/HiddenField.vue";
import BooleanSelectField from "../../form/input/BooleanSelectField.vue";
import RangeSize from "../../form/input/RangeSize.vue";
import DateRangeComponent from "../../form/input/DateRangeComponent.vue";
import RangeField from "../../form/input/RangeField.vue";
import CheckboxField from "../../form/input/CheckboxField.vue";
import DynamicCascadingSelects from "../../form/input/DynamicCascadingSelects.vue";
import { usePage } from "@inertiajs/vue3";

defineOptions({
    name: "FilterComponent",
});

const props = defineProps({
    fields: {
        type: Array,
        required: true,
        default: () => [],
    },
    filteredBy: {
        type: Array,
        default: () => [],
    },
    color: String,
});

const emit = defineEmits(["refresh-data"]);

const page = usePage();

const showDialog = ref(false);

const filters = ref([]);

const cascadingSelectsRef = ref(null);

const currentFilters = computed(() => {
    return page.props.filters
        ? page.props.filters.filter((f) => f.name !== "id")
        : [];
});

const getValuesFromCascadingSelects = (cascade) => {
    let selects = new Set(cascade.fields.map((f) => f.name));
    let values = null;
    let exists = currentFilters.value.filter((f) => selects.has(f.name));
    if (exists.length > 0) {
        values = {};
        exists.forEach((e) => {
            values[e.name] = e.value;
        });
    }
    return values;
};

const onBeforeShow = () => {
    filters.value = [];
    props.fields.forEach((f) => {
        if (f.type !== "dynamicselects") {
            filters.value.push(f);
        } else {
            f.fields.forEach((d) => {
                filters.value.push(d);
            });
        }
    });

    if (currentFilters.value.length > 0) {
        filters.value.forEach((f) => {
            if (f.type === "hidden") {
                setExcludesValue(f);
            } else {
                let exist = currentFilters.value.find(
                    (ff) => ff.name === f.name,
                );
                f.value = exist ? exist.value : null;
            }
        });
    } else {
        let state = filters.value.find((ff) => ff.type === "state");
        if (state) {
            state.country.modelValue = null;
            state.state.modelValue = null;
        }
    }
};

const setExcludesValue = (f) => {
    let state = filters.value.find((ff) => ff.type === "state");
    if (f.name === "country_id") {
        state.country.modelValue = f.value;
    } else if (f.name === "state_id") {
        state.state.modelValue = f.value;
    }
};

function clear() {
    filters.value.forEach((f) => {
        f.value = null;
    });
    if (cascadingSelectsRef.value && cascadingSelectsRef.value[0]) {
        cascadingSelectsRef.value[0].resetAll();
    }
    emit("refresh-data", "filters");
}

const onUpdateState = (name, val, full) => {
    let current = filters.value.find((f) => f.name === name);
    current.value = val;
    if (val === null && name === "country_id") {
        filters.value.find((f) => f.name === "state_id").value = null;
        filters.value.find((ff) => ff.type === "state").state.modelValue = null;
    }
    setFilters();
};

const onUpdate = (name, val) => {
    let current = valueToFilters(name, val);
    if (current.type !== "hidden") {
        setFilters();
    }
};

const valueToFilters = (name, val) => {
    let current = filters.value.find((f) => f.name === name);
    current["value"] = val
        ? current.type === "select"
            ? Array.isArray(val)
                ? val
                : [val]
            : val
        : null;
    return current;
};

const setFilters = () => {
    let currentFilters = filters.value.filter(
        (f) => f.value !== undefined && f.value !== null,
    );
    if (currentFilters.length > 0) {
        currentFilters = currentFilters.map((f) => {
            return {
                name: f.name,
                type: f.type,
                value: f.value,
                scope: f.scope,
            };
        });
    }
    emit(
        "refresh-data",
        "filters",
        currentFilters.length > 0 ? currentFilters : null,
    );
};

const onUpdateCascadingSelect = (values) => {
    Object.keys(values).forEach((key) => {
        valueToFilters(key, values[key].value);
    });
    setFilters();
};
</script>
