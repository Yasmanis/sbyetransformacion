<template>
    <q-input
        :ref="modelRef"
        :name="props.name"
        :label="resolvedLabel"
        :rules="fieldRules"
        :error="errorMsg !== null"
        :error-message="errorMsg"
        :dense="dense"
        :clearable="clearable"
        type="number"
        :autogrow="autogrow"
        lazy-rules
        reactive-rules
        hide-bottom-space
        bottom-slots
        v-model.number="model"
        class="full-width"
        @update:model-value="(val) => update(val)"
    >
        <template #label v-if="resolvedLabel">
            {{ resolvedLabel }}
            <span class="text-red" v-if="othersProps?.required">*</span>
        </template>
        <template v-slot:before v-if="$slots.before">
            <slot name="before"></slot>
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
    </q-input>
</template>

<script setup>
import { fieldLabel } from "../../../helpers/fieldLabel";
import { onBeforeMount, onMounted, ref, watch, computed } from "vue";
import { validations } from "../../../helpers/validations";
import { usePage } from "@inertiajs/vue3";

defineOptions({
    name: "TextField",
});

const props = defineProps({
    labelKey: String,
    modelValue: Number,
    name: {
        type: String,
        required: true,
    },
    label: String,
    dense: {
        type: Boolean,
        default: true,
    },
    clearable: {
        type: Boolean,
        default: true,
    },
    autogrow: {
        type: Boolean,
        default: false,
    },
    othersProps: {
        type: Object,
        default: () => ({}),
    },
    type: {
        type: String,
        default: "text",
    },
});

const emits = defineEmits(["update"]);

const page = usePage();

const model = ref("");
const modelRef = ref(null);
const fieldRules = ref([]);
const fieldHelp = ref([]);

onBeforeMount(() => {
    const { rules, help } = validations.getRules(props.othersProps);
    fieldRules.value = rules;
    fieldHelp.value = help;
});

onMounted(() => {
    model.value = props.modelValue;
});

watch(
    () => props.modelValue,
    (n, o) => {
        model.value = n;
    }
);

const errorMsg = computed(() => {
    return page.props.errors
        ? page.props.errors[props.name]
            ? page.props.errors[props.name]
            : null
        : null;
});

function update(val) {
    model.value = val;
    emits("update", props.name, model.value);
}
const resolvedLabel = computed(() =>
    fieldLabel({
        name: props.name,
        label: props.label,
        labelKey: props.labelKey,
    }),
);
</script>
