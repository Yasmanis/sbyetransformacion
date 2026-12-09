<template>
    <q-select
        ref="modelRef"
        v-model="model"
        :dense="dense"
        :options-dense="dense"
        :name="name"
        :label="resolvedLabel"
        :disable="disable"
        :multiple="multiple"
        :clearable="clearable"
        :options="currentOptions"
        :use-input="filterable"
        :use-chips="multiple && chips"
        :rules="fieldRules"
        :error="errorMsg !== null"
        :error-message="errorMsg"
        :loading="loading"
        :option-label="optionLabel"
        :option-value="optionValue"
        lazy-rules
        reactive-rules
        input-debounce="0"
        hide-bottom-space
        emit-value
        map-options
        class="full-width"
        @filter="filterFn"
        @update:model-value="updateModel"
    >
        <template #label v-if="resolvedLabel">
            {{ resolvedLabel }}
            <span class="text-red" v-if="othersProps?.required">*</span>
        </template>
        <template v-slot:selected-item="scope">
            <q-item-label lines="1" style="margin-top: 5px">
                <q-chip
                    removable
                    @remove="scope.removeAtIndex(scope.index)"
                    :tabindex="scope.tabindex"
                    v-if="multiple"
                    >{{ scope.opt[optionLabel] }}</q-chip
                >
                <span v-else>
                    {{ scope.opt[optionLabel] }}
                </span>
            </q-item-label>
        </template>
        <template v-slot:after v-if="$slots.after">
            <slot name="after"></slot>
        </template>
        <template #hint v-if="fieldHelp?.length > 0">
            <ul style="padding: 0; margin-top: 0px; margin-bottom: 0px">
                <li
                    v-for="(h, index) in fieldHelp"
                    :key="`help-${index}`"
                    style="list-style: none"
                >
                    {{ h }}
                </li>
            </ul>
        </template>
    </q-select>
</template>

<script setup>
import { fieldLabel } from "../../../helpers/fieldLabel";
import { ref, onMounted, watch, computed, onBeforeMount } from "vue";
import { validations } from "../../../helpers/validations";
import axios from "axios";
import { usePage } from "@inertiajs/vue3";

defineOptions({
    name: "SelectField",
});

const props = defineProps({
    labelKey: String,
    modelValue: Array | Number | Boolean | String,
    dense: {
        type: Boolean,
        default: true,
    },
    clearable: {
        type: Boolean,
        default: true,
    },
    filterable: {
        type: Boolean,
        default: true,
    },
    hidde_bottom_space: {
        type: Boolean,
        default: true,
    },
    name: {
        type: String,
    },
    label: {
        type: String,
    },
    multiple: {
        type: Boolean,
        default: false,
    },
    disable: {
        type: Boolean,
        default: false,
    },
    chips: {
        type: Boolean,
        default: true,
    },
    options: {
        type: Array,
        default: () => [],
    },
    optionValue: {
        type: String,
        default: "value",
    },
    optionLabel: {
        type: String,
        default: "label",
    },
    othersProps: {
        type: Object,
        default: () => ({}),
    },
    newObject: Object,
});

const emits = defineEmits(["add", "update", "error", "loaded-options"]);

const page = usePage();
const model = ref(null);
const modelRef = ref(null);

const currentOptions = ref([]);
const allOptions = ref([]);

const fieldRules = ref([]);
const fieldHelp = ref([]);
const loading = ref(false);

onBeforeMount(() => {
    const { rules, help } = validations.getRules(props.othersProps);
    fieldRules.value = rules;
    fieldHelp.value = help;
});

onMounted(() => {
    setData();
});

watch(
    () => props.modelValue,
    (n, o) => {
        setModelValue();
    },
);

watch(
    () => props.newObject,
    (n, o) => {
        if (n) {
            currentOptions.value.push(n);
            model.value = n;
        }
    },
);

watch(
    () => props.options,
    (n, o) => {
        setData();
    },
);

watch(
    () => props.othersProps?.url_to_options,
    (n, o) => {
        setData();
    },
);

const errorMsg = computed(() => {
    return page.props.errors
        ? page.props.errors[props.name]
            ? page.props.errors[props.name]
            : null
        : null;
});

const setData = async () => {
    currentOptions.value = props.options ?? [];
    await setDataFromServer();
    allOptions.value = currentOptions.value;
    emits("loaded-options", allOptions.value);
    setModelValue();
};

const setDataFromServer = async () => {
    if (props?.othersProps?.url_to_options) {
        loading.value = true;
        await axios
            .get(props.othersProps.url_to_options)
            .then((response) => {
                currentOptions.value = response.data.options;
            })
            .catch((error) => {
                currentOptions.value = [];
            })
            .finally(() => {
                loading.value = false;
            });
    }
};

const setModelValue = async () => {
    if (props.modelValue) {
        if (props.multiple) {
            model.value = [];
            props.modelValue.forEach((o) => {
                let option = currentOptions.value.find(
                    (opt) => opt[props.optionValue] === o,
                );
                if (option) {
                    model.value.push(option);
                }
            });
        } else {
            let option = await currentOptions.value.find(
                (opt) =>
                    opt[props.optionValue] ===
                    (Array.isArray(props.modelValue)
                        ? props.modelValue[0]
                        : props.modelValue),
            );
            if (option) {
                model.value = option;
            }
        }
    } else {
        model.value = null;
    }
};

const filterFn = (val, update, abort) => {
    setTimeout(() => {
        update(
            () => {
                if (val === "") {
                    currentOptions.value = allOptions.value;
                } else {
                    const needle = val.toLowerCase();
                    const label = props.optionLabel;
                    currentOptions.value = allOptions.value.filter((v) =>
                        v[label]
                            ? v[label].toLowerCase().indexOf(needle) > -1
                            : v.toLowerCase().indexOf(needle) > -1,
                    );
                }
            },
            (ref) => {
                if (
                    val !== "" &&
                    ref.options.length > 0 &&
                    ref.getOptionIndex() === -1
                ) {
                    ref.moveOptionSelection(1, true);
                    ref.toggleOption(ref.options[ref.optionIndex], true);
                }
            },
        );
    }, 100);
};

const updateModel = (val) => {
    let selected = null;
    if (val) {
        if (props.multiple) {
            selected = [];
            val.forEach((v) => {
                if (v["value"] !== undefined && v["value"] !== null) {
                    selected.push(v["value"]);
                } else {
                    selected.push(v);
                }
            });
        } else {
            if (val["value"] !== undefined && val["value"] !== null) {
                selected = val["value"];
            } else {
                selected = val;
            }
        }
    }
    let full_option = null;
    if (selected) {
        if (props.multiple) {
            full_option = [];
            selected.forEach((s) => {
                let opt = currentOptions.value.find(
                    (o) => o[props.optionValue] === s,
                );
                if (opt) {
                    full_option.push(opt);
                }
            });
        } else {
            full_option = currentOptions.value.find(
                (o) => o[props.optionValue] === val,
            );
        }
    }
    emits("update", props.name, selected, full_option);
};
const resolvedLabel = computed(() =>
    fieldLabel({
        name: props.name,
        label: props.label,
        labelKey: props.labelKey,
    }),
);
</script>
