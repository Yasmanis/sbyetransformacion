<template>
    <q-btn-component :tooltips="tooltips" icon="mdi-plus" @click="onClick" />
</template>

<script setup>
import QBtnComponent from "../base/QBtnComponent.vue";
import { trans } from "laravel-vue-i18n";
defineOptions({
    name: "BtnAddComponent",
});

const props = defineProps({
    tooltips: {
        type: String,
        default: trans("componentes.add"),
    },
});

const emits = defineEmits(["click"]);

const onClick = () => {
    emits("click");
};
</script>
