<template>
    <q-btn-component
        :tooltips="tooltips"
        icon="mdi-basket"
        :size="size"
        @click="onClick"
    >
        <slot></slot>
    </q-btn-component>
</template>

<script setup>
import QBtnComponent from "../base/QBtnComponent.vue";
import { trans } from "laravel-vue-i18n";
defineOptions({
    name: "BtnBasketComponent",
});

const props = defineProps({
    tooltips: {
        type: String,
        default: trans("componentes.basket"),
    },
    size: {
        type: String,
        default: "lg",
    },
});

const emits = defineEmits(["click"]);

const onClick = () => {
    emits("click");
};
</script>
