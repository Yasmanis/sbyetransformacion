<template>
    <select-field
        :label="resolvedLabel"
        :name="name"
        :model-value="modelValue"
        :others-props="{
            required: required,
            url_to_options: '/countries',
        }"
        @update="(name, val, full) => emits('update', name, val, full)"
    />
</template>

<script setup>
import { computed } from "vue";
import { fieldLabel } from "../../../helpers/fieldLabel";
import SelectField from "./SelectField.vue";

defineOptions({
    name: "SelectField",
});

const props = defineProps({
    labelKey: String,
    modelValue: Array | Number | Boolean | String,
    name: {
        type: String,
        default: "country_id",
    },
    label: {
        type: String,
        default: "pais",
    },
    required: Boolean,
});

const emits = defineEmits(["update"]);
const resolvedLabel = computed(() =>
    fieldLabel({
        name: props.name,
        label: props.label,
        labelKey: props.labelKey,
    }),
);
</script>
