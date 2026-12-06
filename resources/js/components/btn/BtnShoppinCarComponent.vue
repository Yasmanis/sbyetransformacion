<template>
    <q-btn-component
        :tooltips="tooltips"
        :icon="icon"
        :size="size"
        :disable="disable"
        @click="onClick"
    />
</template>

<script setup>
import QBtnComponent from "../base/QBtnComponent.vue";
import { trans } from "laravel-vue-i18n";
defineOptions({
    name: "BtnShoppinCarComponent",
});

const props = defineProps({
    tooltips: {
        type: String,
        default: trans("componentes.continue_shopping"),
    },
    flat: {
        type: Boolean,
        default: true,
    },
    disable: {
        type: Boolean,
        default: false,
    },
    size: String,
    icon: {
        type: String,
        default: "mdi-cart-variant",
    },
});

const emits = defineEmits(["click"]);

const onClick = () => {
    emits("click");
};
</script>
