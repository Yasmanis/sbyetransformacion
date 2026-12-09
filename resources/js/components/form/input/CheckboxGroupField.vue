<template>
    <label for="" v-if="resolvedLabel">{{ resolvedLabel }}</label>
    <q-option-group
        :type="toggle ? 'toggle' : 'checkbox'"
        v-model="model"
        :options="options"
        :left-label="leftLabel"
        :inline="inline"
        :dense="dense"
        @update:model-value="onUpdate"
    />
</template>
<script setup>
import { fieldLabel } from "../../../helpers/fieldLabel";
import { computed, ref, onMounted, watch } from "vue";

defineOptions({
    name: "CheckboxGroupField",
});

const props = defineProps({
    labelKey: String,
    modelValue: {
        type: Array,
        default: [],
    },
    name: {
        type: String,
        required: true,
    },
    label: {
        type: String,
        default: "",
    },
    leftLabel: {
        type: Boolean,
        default: false,
    },
    inline: {
        type: Boolean,
        default: false,
    },
    toggle: {
        type: Boolean,
        default: false,
    },
    dense: {
        type: Boolean,
        default: false,
    },
    options: {
        type: Array,
        required: true,
        default: () => [],
    },
});

const emits = defineEmits(["update"]);

const model = ref([]);

onMounted(() => {
    model.value = props.modelValue ? props.modelValue : [];
});

watch(
    () => props.modelValue,
    (n) => {
        model.value = n ?? [];
    },
);

const onUpdate = (val) => {
    emits("update", props.name, val);
};
const resolvedLabel = computed(() =>
    fieldLabel({
        name: props.name,
        label: props.label,
        labelKey: props.labelKey,
    }),
);
</script>
