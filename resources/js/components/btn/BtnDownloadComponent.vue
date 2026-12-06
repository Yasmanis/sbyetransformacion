<template>
    <q-btn-component
        :tooltips="tooltips"
        :icon="`img:${$page.props.public_path}images/icon/${
            Dark.isActive ? 'white' : 'black'
        }-download.png`"
        @click="onClick"
    />
</template>

<script setup>
import { Dark } from "quasar";
import QBtnComponent from "../base/QBtnComponent.vue";
import { trans } from "laravel-vue-i18n";
defineOptions({
    name: "BtnDownloadComponent",
});

const props = defineProps({
    tooltips: {
        type: String,
        default: trans("componentes.download"),
    },
});

const emits = defineEmits(["click"]);

const onClick = () => {
    emits("click");
};
</script>
