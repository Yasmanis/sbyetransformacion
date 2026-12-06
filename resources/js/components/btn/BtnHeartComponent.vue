<template>
    <q-btn-component
        :tooltips="tooltips"
        :size="size"
        icon="mdi-heart"
        @click="onClick"
    />
</template>

<script setup>
import QBtnComponent from "../base/QBtnComponent.vue";
import { trans } from "laravel-vue-i18n";
defineOptions({
    name: "BtnHeartComponent",
});

const props = defineProps({
    tooltips: {
        type: String,
        default: trans("componentes.remove_wish"),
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
