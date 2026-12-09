<template>
    <q-separator class="q-mt-lg q-mb-sm" v-if="btnDelete" />
    <name-component
        v-model="formData.name"
        :label="label"
        :name="name"
        :othersProps="{
            required: true,
        }"
        :modelValue="formData.name"
        :btnDelete="btnDelete"
        :publication-type="publicationType"
        @update="
            (name, val) => {
                formData.name = val;
            }
        "
        @remove="onRemove"
    />
    <select-field
        name="subcategory_id"
        :model-value="formData.subcategory_id"
        :label="$t('fields.subcategory_id')"
        :othersProps="{
            url_to_options: `/publications-categories/${$page.props.category.id}`,
        }"
        @update="
            (name, val) => {
                formData[name] = val;
            }
        "
    />
    <div class="row q-my-md q-ml-sm">
        <div
            class="col-xs-12"
            :class="{
                'col-sm-6 q-pa-md': isInTheMedia,
                'col-sm-4': !isInTheMedia,
            }"
            :style="{
                padding: isInTheMedia ? '20px' : '0px',
            }"
        >
            <image-field
                name="poster"
                ::label="isInTheMedia ? $t('files.public_poster') : null"
                :modelValue="
                    formData.poster
                        ? `${$page.props.public_path}storage/${formData.poster}`
                        : null
                "
                @change="
                    (name, img) => {
                        formData[name] = img;
                    }
                "
            />
        </div>
        <div
            class="col-xs-12 col-sm-6"
            style="padding: 20px"
            v-if="isInTheMedia"
        >
            <image-field
                name="poster_2"
                :label="$t('files.private_poster')"
                :modelValue="
                    formData.poster_2
                        ? `${$page.props.public_path}storage/${formData.poster_2}`
                        : null
                "
                @change="
                    (name, img) => {
                        formData[name] = img;
                    }
                "
            />
        </div>
        <div
            class="col-xs-12"
            :class="{
                'col-sm-8': !isInTheMedia,
            }"
        >
            <div
                class="row"
                :class="screen.xs || screen.sm ? 'q-mt-sm' : 'q-ml-md'"
            >
                <q-list
                    dense
                    class="full-width"
                    v-if="ppalVideo && !changePrincipalVideo"
                >
                    <q-item style="padding: 2px 0px">
                        <q-item-section avatar>
                            <q-icon
                                name="mdi-file-video-outline"
                                v-if="ppalVideo.file_type === 'video'"
                            />
                            <q-icon
                                name="mdi-file-image-outline"
                                v-else-if="ppalVideo.file_type === 'image'"
                            />
                            <q-icon name="mdi-file-document-outline" v-else />
                        </q-item-section>
                        <q-item-section>
                            <q-item-label lines="1">
                                {{ ppalVideo.name }}
                            </q-item-label>
                        </q-item-section>
                        <q-item-section avatar>
                            <btn-edit-component
                                :tooltips="`cambiar ${principalFileTitle}`"
                                @click="changePrincipalVideo = true"
                            />
                        </q-item-section>
                    </q-item>
                </q-list>
                <div
                    class="row full-width"
                    :class="screen.xs || screen.sm ? '' : 'q-ml-md'"
                    v-if="!ppalVideo || changePrincipalVideo"
                >
                    <file-field
                        name="file"
                        :label="
                            changePrincipalVideo
                                ? `cambiar ${principalFileTitle}`
                                : principalFileTitle
                        "
                        :othersProps="{
                            required: true,
                            accept: 'image/*, video/*',
                        }"
                        @update="(name, val) => (formData[name] = val)"
                    />
                </div>
                <text-field
                    name="link"
                    :label="$t('fields.link')"
                    :othersProps="{
                        type: 'url',
                    }"
                    :model-value="formData.link"
                    @update="(name, val) => (formData[name] = val)"
                    v-if="isInTheMedia"
                />

                <date-field
                    name="public_date"
                    label="fecha publicacion"
                    v-model="formData.public_date"
                    v-if="
                        $page.props.category?.name?.toLowerCase() ===
                        'newsletters'
                    "
                />
                <q-list
                    dense
                    class="full-width"
                    :class="!ppalVideo || changePrincipalVideo ? 'q-mt-sm' : ''"
                    v-if="attachments.length > 0 || topic.id !== null"
                >
                    <q-item
                        style="padding: 2px 0px"
                        v-for="(r, index) in attachments"
                        :key="`index-resource-${index}`"
                    >
                        <q-item-section avatar>
                            <q-icon name="mdi-attachment fa-rotate-90" />
                        </q-item-section>
                        <q-item-section>
                            <q-item-label lines="1">
                                {{ r.name }}
                            </q-item-label>
                        </q-item-section>
                        <q-item-section avatar>
                            <btn-delete-component
                                tooltips="eliminar adjunto"
                                @click="
                                    () => {
                                        currentAttachment = r;
                                        confirm = true;
                                    }
                                "
                            />
                        </q-item-section>
                    </q-item>
                    <q-item
                        style="padding: 2px 0px"
                        v-if="attachments.length !== 0 && !addNewAttachments"
                    >
                        <q-item-section avatar>
                            <btn-add-component
                                tooltips="adicionar adjuntos"
                                @click="addNewAttachments = true"
                            />
                        </q-item-section>
                    </q-item>
                </q-list>
            </div>
            <div
                class="row q-mt-sm"
                :class="screen.xs || screen.sm ? '' : 'q-ml-md'"
                v-if="attachments.length === 0 || addNewAttachments"
            >
                <uploader-field
                    :label="$t('componentes.attachments')"
                    :formFields="[
                        {
                            name: 'parent_id',
                            value: formData.id,
                        },
                        {
                            name: 'principal',
                            value: 0,
                        },
                        {
                            name: 'category_id',
                            value: formData.category_id,
                        },
                        {
                            name: 'section_id',
                            value: formData.section_id,
                        },
                    ]"
                    :upload="upload"
                    :noThumbnails="true"
                    :errorWhenEmpty="false"
                    :changeFromTopic="addNewAttachments"
                    url="/admin/plattforms/add-file-to-publication"
                    @change-files="
                        (files) => {
                            totalFiles = files;
                        }
                    "
                    @finish="(info, principal) => onFinishUploaded(info, false)"
                    @cancel="addNewAttachments = false"
                />
            </div>
        </div>
    </div>

    <checkbox-field
        name="fixed"
        label="fijar/destacar"
        :model-value="formData.fixed"
        @update="(name, val) => (formData[name] = val)"
    />

    <div>
        <checkbox-field
            v-model="addDescription"
            label="añadir descripcion"
            name="add_description"
            class="q-my-sm"
            :modelValue="addDescription"
            @update="
                (name, val) => {
                    addDescription = val;
                    formData.description = null;
                }
            "
        />

        <editor-field
            v-model="formData.description"
            name="description"
            :rows="3"
            :modelValue="formData.description"
            :othersProps="{
                required: true,
            }"
            @update="
                (name, val) => {
                    formData.description = val;
                }
            "
            v-if="addDescription"
        />
    </div>

    <confirm-component
        :show="confirm"
        @ok="removeAttachment"
        title="confirmar eliminacion"
        :message="
            currentAttachment?.principal
                ? 'seguro que deseas eliminar el video principal'
                : 'seguro que deseas eliminar este adjunto'
        "
        @hide="confirm = false"
    />
</template>

<script setup>
import { onBeforeMount, ref, watch, computed } from "vue";
import NameComponent from "./NameComponent.vue";
import ImageField from "../../../form/input/ImageField.vue";
import FileField from "../../../form/input/FileField.vue";
import TextField from "../../../form/input/TextField.vue";
import DateField from "../../../form/input/DateField.vue";
import UploaderField from "../../../form/input/UploaderField.vue";
import BtnDeleteComponent from "../../../btn/BtnDeleteComponent.vue";
import BtnEditComponent from "../../../btn/BtnEditComponent.vue";
import BtnAddComponent from "../../../btn/BtnAddComponent.vue";
import ConfirmComponent from "../../../base/ConfirmComponent.vue";
import SelectField from "../../../form/input/SelectField.vue";
import CheckboxField from "../../../form/input/CheckboxField.vue";
import EditorField from "../../../form/input/EditorField.vue";
import axios from "axios";
import { useQuasar } from "quasar";
import { useForm, usePage } from "@inertiajs/vue3";

defineOptions({
    name: "TopicComponent",
});

const props = defineProps({
    topic: {
        type: Object,
        default: () => ({}),
    },
    label: {
        type: String,
        default: "tema",
    },
    name: {
        type: String,
        default: "name",
    },
    btnDelete: {
        type: Boolean,
        default: false,
    },
    save: {
        type: Boolean,
        default: false,
    },
    segment: String,
    skip: {
        type: Array,
        default: [],
    },
    principalFileTitle: {
        type: String,
        default: "publicacion principal",
    },
    publicationType: {
        type: String,
        default: "publicacion",
    },
});

const $q = useQuasar();
const $page = usePage();

const emits = defineEmits([
    "add",
    "update",
    "remove",
    "change-files",
    "save",
    "is-ok",
]);

const upload = ref(false);
const totalFiles = ref(0);
const finishVideo = ref(false);
const finishResources = ref(false);
const addNewAttachments = ref(false);
const changePrincipalVideo = ref(false);
const formData = ref({});
const ppalVideo = ref(null);
const addDescription = ref(false);
const attachments = ref([]);
const confirm = ref(false);
const currentAttachment = ref(null);

onBeforeMount(() => {
    let {
        id,
        name,
        description,
        poster,
        poster_2,
        section_id,
        category_id,
        subcategory_id,
        fixed,
        link,
        public_date,
    } = props.topic;
    let resources = props.topic.childs || [];
    ppalVideo.value = props.topic?.id ? props.topic : null;
    formData.value = {
        id,
        name,
        description,
        poster,
        poster_2,
        section_id,
        category_id,
        subcategory_id,
        principalVideo: false,
        principal: 1,
        fixed,
        link,
        public_date,
    };

    addDescription.value =
        props.topic && props.topic.description !== null ? true : false;
    attachments.value = resources;
});

watch(
    () => props.save,
    (n, o) => {
        if (n) {
            if (formData.value.id !== null) update();
            else {
                formData.value.section_id = props.topic.section_id;
                store();
            }
        }
    },
);

const screen = computed(() => {
    return $q.screen;
});

const isInTheMedia = computed(
    () => $page.props.category?.name?.toLowerCase() === "en los medios",
);

const onRemove = () => {
    emits("remove");
};

const store = async () => {
    await axios
        .post(
            "/admin/plattforms/add-file-to-publication",
            {
                ...formData.value,
                principal: 1,
            },
            {
                headers: {
                    "Content-Type": "multipart/form-data",
                },
            },
        )
        .then((response) => {
            formData.value.id = response.data.id;
            setTimeout(() => {
                upload.value = true;
            }, 1000);
            if (!formData.value.principalVideo && totalFiles.value === 0) {
                emits(
                    "save",
                    {
                        uploaded: 0,
                        failed: 0,
                        total: 0,
                    },
                    true,
                );
            }
        })
        .catch(() => {});
};

const update = async () => {
    let {
        name,
        description,
        poster,
        poster_2,
        file,
        subcategory_id,
        fixed,
        link,
        public_date,
    } = formData.value;
    const send = useForm({
        name,
        description,
        poster,
        poster_2,
        file,
        subcategory_id,
        fixed,
        link,
        public_date,
        _method: "put",
        excludeFlash: totalFiles.value > 0 || formData.value.principalVideo,
    });

    send.post(`/admin/files/${formData.value.id}`, {
        onSuccess: () => {
            if (totalFiles.value === 0 && !formData.value.principalVideo) {
                emits("update");
            } else {
                upload.value = true;
            }
        },
        onError: () => {
            emits("error");
        },
    });
};

const onFinishUploaded = (info, principal) => {
    if (principal) {
        finishVideo.value = true;
    } else {
        finishResources.value = true;
    }
    if (
        (finishVideo.value && finishResources.value) ||
        (!formData.value.principalVideo && finishResources.value) ||
        (finishVideo.value && totalFiles.value === 0)
    ) {
        emits("save", info, formData.value.id === null);
    }
};

const removeAttachment = () => {
    const send = useForm({});
    send.delete(`/admin/files/${currentAttachment.value.id}`, {
        onSuccess: () => {
            if (currentAttachment.value.principal) {
                ppalVideo.value = null;
            } else {
                attachments.value = attachments.value.filter(
                    (r) => r.id !== currentAttachment.value.id,
                );
            }
            confirm.value = false;
        },
    });
};
</script>
