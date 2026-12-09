<template>
    <q-btn-component
        icon="mdi-image-outline"
        :tooltips="$t('files.cover')"
        :disable="object?.type?.startsWith('image/')"
        @click="showDialog = true"
    />
    <q-dialog
        v-model="showDialog"
        persistent
        :position="position"
        @show="setDefault = !setDefault"
        @hide="onHide"
    >
        <q-card style="width: 350px">
            <dialog-header-component
                icon="mdi-image-outline"
                :title="$t('files.cover')"
                closable
                @close="showDialog = false"
            />
            <q-card-section class="col q-pt-none">
                <q-form class="q-gutter-sm q-mt-sm" greedy>
                    <image-field
                        name="poster"
                        :ratio="16 / 9"
                        ::label="isInTheMedia ? $t('files.public_poster') : null"
                        :modelValue="
                            object.poster
                                ? `${page.props.public_path}storage/${object.poster}`
                                : null
                        "
                        @change="onChangePoster"
                    />
                    <image-field
                        name="poster_2"
                        :label="$t('files.private_poster')"
                        :ratio="16 / 9"
                        :modelValue="
                            object.poster_2
                                ? `${page.props.public_path}storage/${object.poster_2}`
                                : null
                        "
                        @change="onChangePoster"
                        v-if="isInTheMedia"
                    />
                </q-form>
            </q-card-section>
            <q-separator />
            <q-card-actions align="right">
                <btn-save-component @click="save" />
                <btn-cancel-component @click="showDialog = false" />
            </q-card-actions>
        </q-card>
    </q-dialog>
</template>

<script setup>
defineOptions({
    name: "FormComponent",
});

import { computed, ref } from "vue";
import DialogHeaderComponent from "../../base/DialogHeaderComponent.vue";
import QBtnComponent from "../../base/QBtnComponent.vue";
import BtnSaveComponent from "../../btn/BtnSaveComponent.vue";
import BtnCancelComponent from "../../btn/BtnCancelComponent.vue";
import ImageField from "../../form/input/ImageField.vue";
import { usePage, useForm } from "@inertiajs/vue3";

const props = defineProps({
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
    position: {
        type: String,
        default: "right",
    },
});

const emits = defineEmits(["save"]);

const showDialog = ref(false);
const setDefault = ref(false);

const form = useForm({
    poster: null,
    poster_2: null,
});

const page = usePage();

const isInTheMedia = computed(
    () => props.object?.category_str?.toLowerCase() === "en los medios",
);

const onHide = () => {
    setDefault.value = !setDefault.value;
    usePage().props.errors = {};
};

const onChangePoster = (name, image) => {
    form[name] = image;
};

const save = async () => {
    form.post(`/admin/files/poster/${props.object.id}`, {
        onSuccess: () => {
            showDialog.value = false;
        },
    });
};
</script>
