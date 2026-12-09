<template>
    <template v-if="!fromMenu">
        <q-item clickable @click="showDialog = true" v-if="message">
            <q-item-section
                avatar
                style="padding-right: 5px !important; min-width: 0px !important"
            >
                <q-icon
                    name="mdi-arrow-up-right fa-rotate-270"
                    size="22px"
                ></q-icon>
            </q-item-section>

            <q-item-section>responder</q-item-section>
        </q-item>
        <q-btn-component
            icon="mdi-chat-processing-outline"
            tooltips="usar chat"
            flat
            size="md"
            padding="5px"
            @click="showDialog = true"
            v-else
        />
    </template>

    <q-dialog
        v-model="showDialog"
        persistent
        allow-focus-outside
        draggable
        :maximized="maximizedToggle"
        @before-show="getHelp('help_chat_everybody')"
        @hide="onHide"
    >
        <q-card>
            <dialog-header-component
                icon="mdi-chat-processing-outline"
                title="escribir en el chat"
                maximizeable
                closable
                @fullsize="(s) => (maximizedToggle = s)"
                @close="showDialog = false"
            />
            <q-card-section
                :style="{
                    'max-height': maximizedToggle ? '' : '50vh',
                }"
                class="scroll"
            >
                <div>
                    <q-inner-loading
                        :showing="showInnerLoading"
                        label-class="text-primary"
                        color="primary"
                        size="xs"
                        style="z-index: 99999"
                    ></q-inner-loading>

                    <btn-conf-component
                        size="md"
                        @click="helpEdit = true"
                        class="absolute-top-right"
                        style="z-index: 1; margin-top: 30px; margin-right: 30px"
                    />
                    <editor-field
                        v-model="help"
                        :saveBtn="true"
                        :cancelBtn="true"
                        :readonly="!helpEdit"
                        :name="
                            formData.to === 'todos'
                                ? 'help_chat_everybody'
                                : 'help_chat_sbyedieta'
                        "
                        @save="saveHelp"
                        @cancel="
                            (name, val) => {
                                helpEdit = false;
                                help = val;
                            }
                        "
                    />
                </div>
                <q-form class="q-gutter-sm q-mt-sm" ref="form" greedy>
                    <select-field
                        :modelValue="formData.to"
                        :clearable="false"
                        :filterable="false"
                        name="to"
                        label="destinatario"
                        :othersProps="{ required: true }"
                        :options="[
                            { label: 'todos', value: 'todos' },
                            {
                                label: 'sbye-transformacion',
                                value: 'sbye_transformacion',
                            },
                        ]"
                        @update="onUpdateTo"
                        v-if="!props.message"
                    />
                    <select-field
                        :modelValue="formData.publish"
                        :clearable="false"
                        :filterable="false"
                        name="publish"
                        label="tu usuario para publicar"
                        :othersProps="{
                            required: true,
                        }"
                        :options="[
                            { label: 'visible', value: 'visible' },
                            {
                                label: 'oculto',
                                value: 'oculto',
                            },
                        ]"
                        @update="onUpdateField"
                    />
                    <editor-field
                        v-model="formData.message"
                        name="message"
                        :label="$t('fields.message')"
                        @update="onUpdateField"
                    />
                    <uploader-field
                        :label="$t('componentes.attachments')"
                        :formFields="[
                            {
                                name: 'msg',
                                value: currentMessage?.id,
                            },
                        ]"
                        :upload="upload"
                        :noThumbnails="true"
                        url="/admin/schooltopics/add-attachment-message"
                        @change-files="
                            (files) => {
                                totalFiles = files;
                            }
                        "
                        @finish="onFinishUploaded"
                    />
                </q-form>
            </q-card-section>

            <q-separator />

            <q-card-actions align="right">
                <btn-send-component @click="save" />
                <btn-cancel-component
                    :cancel="true"
                    @click="showDialog = false"
                />
            </q-card-actions>
        </q-card>
    </q-dialog>
</template>

<script setup>
import { ref, onBeforeMount, watch } from "vue";
import DialogHeaderComponent from "../../../base/DialogHeaderComponent.vue";
import QBtnComponent from "../../../base/QBtnComponent.vue";
import BtnCancelComponent from "../../../btn/BtnCancelComponent.vue";
import SelectField from "../../../form/input/SelectField.vue";
import TextField from "../../../form/input/TextField.vue";
import EditorField from "../../../form/input/EditorField.vue";
import UploaderField from "../../../form/input/UploaderField.vue";
import BtnSendComponent from "../../../btn/BtnSendComponent.vue";
import BtnConfComponent from "../../../btn/BtnConfComponent.vue";
import { router, useForm } from "@inertiajs/vue3";
import {
    error,
    errorValidation,
    success,
} from "../../../../helpers/notifications";
import axios from "axios";
import { Loading } from "quasar";

defineOptions({
    name: "HelpChatComponent",
});

const props = defineProps({
    topic: Object,
    topicableType: String,
    message: Object,
    show: Boolean,
    fromMenu: Boolean,
});

const emits = defineEmits(["hide-menu", "reload"]);

const showDialog = ref(false);
const help = ref(null);
const helpEdit = ref(false);
const formData = useForm({
    to: "todos",
    publish: "oculto",
    message: null,
    topicable_type: props.topicableType,
});
const totalFiles = ref(0);
const upload = ref(false);
const form = ref(null);
const currentMessage = ref(null);
const showInnerLoading = ref(false);
const maximizedToggle = ref(false);

watch(
    () => props.show,
    (n) => {
        showDialog.value = n;
    },
);

const getHelp = async (h) => {
    showInnerLoading.value = true;
    await axios
        .get(`/admin/configuration/index/${h}`)
        .then((data) => {
            help.value = data.data.value ?? "";
        })
        .catch(() => {})
        .finally(() => {
            showInnerLoading.value = false;
        });
};

const saveHelp = async (keyName, keyValue) => {
    const form = useForm({
        keyName,
        keyValue,
    });
    form.post("/admin/configuration/save", {
        onSuccess: () => {
            helpEdit.value = false;
        },
    });
};

const onUpdateField = (name, val) => {
    formData[name] = val;
};

const onUpdateTo = (name, val) => {
    formData[name] = val;
    getHelp(val === "todos" ? "help_chat_everybody" : "help_chat_sbyedieta");
};

const onFinishUploaded = (info) => {
    success("mensaje enviado correctamente");
    Loading.hide();
    showDialog.value = false;
    emits("reload");
};

const save = async () => {
    form.value.validate().then(async (success) => {
        if (success) {
            Loading.show();
            await axios
                .post(
                    `/admin/schooltopics/add-message/${
                        props.message
                            ? props.message.topicable_id
                            : props.topic.id
                    }`,
                    {
                        ...formData.data(),
                        replyTo: props.message?.id,
                    },
                )
                .then((response) => {
                    currentMessage.value = response.data;
                    if (totalFiles.value === 0) {
                        onFinishUploaded();
                    } else {
                        setTimeout(() => {
                            upload.value = true;
                        }, 1000);
                    }
                })
                .catch(() => {
                    Loading.hide();
                });
        } else {
            errorValidation();
        }
    });
};

const onHide = () => {
    formData.to = "todos";
    formData.publish = "oculto";
    formData.message = null;
    helpEdit.value = false;
    maximizedToggle.value = false;
    totalFiles.value = 0;
    if (props.message) {
        emits("hide-menu");
    }
};
</script>
