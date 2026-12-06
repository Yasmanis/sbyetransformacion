<template>
    <q-dialog v-model="showDialog" persistent @hide="emits('hide')">
        <q-card
            :style="{
                width: `${width} !important`,
                'max-width': `${width / 10 + 1}vw`,
            }"
        >
            <dialog-header-component
                :icon="iconHeader"
                :title="title"
                :separator="false"
                closable
                @close="showDialog = false"
                v-if="header"
            />
            <q-card-section
                class="column items-center scroll"
                style="max-height: 50vh"
            >
                <div class="column items-center">
                    <q-icon
                        :name="
                            iconBody ??
                            `img:${$page.props.public_path}images/icon/blue-ligth-alert.png`
                        "
                        class="text-custom-blue"
                        size="160px"
                        style=""
                    />
                    <p
                        style="font-size: 20px"
                        class="text-center"
                        v-html="question"
                    ></p>
                    <span v-html="message" class="text-center"></span>
                </div>
            </q-card-section>
            <q-card-actions align="center">
                <btn-confirm-component
                    :icon="iconConfirm"
                    :size="iconConfirmSize"
                    :tooltips="iconConfirmTooltips"
                    @click="onOk"
                />
                <btn-cancel-component
                    :cancel="true"
                    @click="showDialog = false"
                    v-if="cancel"
                />
            </q-card-actions>
        </q-card>
    </q-dialog>
</template>

<script setup>
import DialogHeaderComponent from "./DialogHeaderComponent.vue";
import BtnConfirmComponent from "../btn/BtnConfirmComponent.vue";
import BtnCancelComponent from "../btn/BtnCancelComponent.vue";
import { watch, ref } from "vue";
import { trans } from "laravel-vue-i18n";

defineOptions({
    name: "ConfirmComponent",
});

const props = defineProps({
    show: {
        type: Boolean,
        default: false,
    },
    header: {
        type: Boolean,
        default: true,
    },
    cancel: {
        type: Boolean,
        default: false,
    },
    closeOnOk: {
        type: Boolean,
        default: false,
    },
    question: {
        type: String,
        default: trans("componentes.confirm.question"),
    },
    message: {
        type: String,
        default: trans("componentes.confirm.message"),
    },
    iconHeader: {
        type: String,
        default: "mdi-trash-can-outline",
    },
    iconBody: String,
    title: {
        type: String,
        default: trans("componentes.confirm.title"),
    },
    width: {
        type: String,
        default: "400px",
    },
    iconConfirm: String,
    iconConfirmSize: String,
    iconConfirmTooltips: String,
});

const emits = defineEmits(["ok", "hide"]);

const showDialog = ref(false);

watch(
    () => props.show,
    (n, o) => {
        showDialog.value = n;
    },
);

const onOk = () => {
    if (props.closeOnOk) {
        showDialog.value = false;
    }
    emits("ok");
};
</script>
