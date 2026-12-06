<template>
    <q-btn-component
        :tooltips="tooltips"
        icon="mdi-credit-card-sync-outline"
        @click="onClick"
    />
</template>

<script setup>
import QBtnComponent from "../base/QBtnComponent.vue";
import { trans } from "laravel-vue-i18n";
defineOptions({
    name: "BtnReturnSaleComponent",
});

const props = defineProps({
    tooltips: {
        type: String,
        default: trans("componentes.manage_return"),
    },
});

const emits = defineEmits(["click"]);

const onClick = () => {
    emits("click");
};
</script>
