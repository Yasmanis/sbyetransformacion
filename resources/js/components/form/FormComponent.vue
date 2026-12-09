<template>
    <btn-copy-component @click="showDialog = true" v-if="duplicate" />
    <btn-add-component @click="showDialog = true" v-else-if="!object?.id" />
    <btn-edit-component @click="showDialog = true" v-else />
    <q-dialog
        v-model="showDialog"
        persistent
        allow-focus-outside
        :position="position"
        :full-hight="fullHeight"
        @before-show="onBeforeShow"
        @show="onShow"
        @hide="onHide"
    >
        <q-card class="scroll">
            <dialog-header-component
                :icon="icon"
                :title="fullTitle"
                closable
                @close="onBeforeClose"
            />
            <slot name="body">
                <form-body
                    :object="currentObject"
                    :fields="fields"
                    :module="module"
                    :post-on-update="postOnUpdate"
                    :new-on-create="newOnCreate"
                    :axios-request="axiosRequest"
                    :is-field-disabled="isFieldDisabled"
                    @created="onCreated"
                    @updated="onUpdated"
                    @cancel="showDialog = false"
                    @update-field="
                        (name, val) => emits('update-field', name, val)
                    "
                />
            </slot>
        </q-card>
    </q-dialog>

    <confirm-component
        :show="showConfirm"
        :cancel="true"
        iconHeader="mdi-check-circle-outline"
        :message="$t('componentes.unsaved_confirm')"
        @hide="showConfirm = false"
        @ok="
            {
                showConfirm = false;
                showDialog = false;
            }
        "
    />
</template>

<script setup>
defineOptions({
    name: "FormComponent",
});

import { computed, ref, onMounted, watch } from "vue";
import { trans } from "laravel-vue-i18n";
import DialogHeaderComponent from "../base/DialogHeaderComponent.vue";
import BtnAddComponent from "../btn/BtnAddComponent.vue";
import BtnEditComponent from "../btn/BtnEditComponent.vue";
import BtnCopyComponent from "../btn/BtnCopyComponent.vue";
import FormBody from "./FormBody.vue";
import ConfirmComponent from "../base/ConfirmComponent.vue";
import { usePage } from "@inertiajs/vue3";
import { Dark } from "quasar";
import { formData, originalData } from "../../helpers/formData";
import { isEqual } from "lodash";
import { normalizeMenuBarConfig } from "ckeditor5";

const props = defineProps({
    module: {
        type: Object,
        default: () => {},
    },
    fields: {
        type: Array,
        default: () => [],
    },
    size: {
        type: String,
        default: "xs",
    },
    object: {
        type: Object,
        default: null,
    },
    fieldToStr: {
        type: String,
        default: "id",
    },
    title: {
        type: String,
        default: "Object",
    },
    fields: {
        type: Array,
        default: () => [],
    },
    position: {
        type: String,
        default: "right",
    },
    fullHeight: {
        type: Boolean,
        default: true,
    },
    postOnUpdate: {
        type: Boolean,
        default: false,
    },
    newOnCreate: {
        type: Boolean,
        default: true,
    },
    axiosRequest: Boolean,
    duplicate: Boolean,
    closeConfirm: Boolean,
    show: Boolean,
    isFieldDisabled: {
        type: Function,
        default: () => false,
    },
});

const emits = defineEmits([
    "created",
    "updated",
    "update-field",
    "before-show",
    "show",
    "hide",
]);

const fullTitle = computed(() => {
    const module = props.module;

    if (props.object?.id) {
        const label =
            props.object[module.to_str] ?? module.singular_label.toLowerCase();

        return props.duplicate
            ? `${trans("componentes.duplicate")} ${label}`
            : `${trans("componentes.edit")} ${label}`;
    }

    return `${trans("componentes.add")} ${module.singular_label.toLowerCase()}`;
});
const icon = ref(null);
const showDialog = ref(false);
const setDefault = ref(false);
const page = usePage();
const currentObject = ref(null);
const showConfirm = ref(false);

onMounted(() => {
    if (props.object?.id) {
        icon.value = `img:${page.props.public_path}images/icon/${
            Dark.isActive ? "white" : "black"
        }-edit.png`;

        currentObject.value = { ...props.object };

        if (props.duplicate) {
            delete currentObject.value.id;
            icon.value = "mdi-content-copy";
        }
    } else {
        icon.value = "mdi-plus";
    }
});

watch(
    () => props.object,
    (n) => {
        if (n?.id) {
            currentObject.value = { ...n };
            if (props.duplicate) {
                delete currentObject.value.id;
            }
        }
    },
    { deep: true },
);

watch(
    () => props.show,
    (n) => {
        showDialog.value = n;
    },
);

const onBeforeClose = () => {
    if (!props.closeConfirm || isEqual(formData.value, originalData.value)) {
        showDialog.value = false;
    } else {
        showConfirm.value = true;
    }
};

const onBeforeShow = () => {
    emits("before-show");
};

const onShow = () => {
    setDefault.value = !setDefault.value;
    emits("show");
};

const onHide = () => {
    setDefault.value = !setDefault.value;
    page.props.errors = {};
    emits("hide");
};

const onCreated = (object, close) => {
    emits("created", object);
    if (close) {
        showDialog.value = false;
    }
};

const onUpdated = (object) => {
    emits("updated", object);
    showDialog.value = false;
};
</script>
