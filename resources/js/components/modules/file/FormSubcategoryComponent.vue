<template>
    <q-btn-component
        size="11px"
        icon="mdi-sitemap"
        :color="Dark.isActive ? 'white' : 'black'"
        :tooltips="$t('file.add_to_subcategory')"
        :disable="!allSameCategory"
        @click="showDialog = true"
    />

    <q-dialog
        v-model="showDialog"
        persistent
        allow-focus-outside
        @before-show="onBeforeShowDialog"
    >
        <q-card style="width: 800px">
            <dialog-header-component
                :title="$t('file.add_to_subcategory')"
                icon="mdi-sitemap"
                closable
                @close="showDialog = false"
            />
            <q-card-section class="col q-pt-none">
                <q-form ref="formRef" greedy class="q-gutter-y-sm q-mt-sm">
                    <select-field
                        name="subcategory_id"
                        :model-value="formData.subcategory_id"
                        :label="$t('fields.subcategory_id')"
                        :others-props="{
                            url_to_options: `/publications-categories/${files[0]?.category_id}`,
                            required: true,
                        }"
                        @update="onChangeSubcategory"
                    />
                    <checkbox-group-field
                        name="files"
                        :model-value="formData.files"
                        :options="
                            allFiles.map((c) => {
                                return {
                                    label: c.name,
                                    value: c.id,
                                };
                            })
                        "
                        @update="(name, val) => (formData[name] = val)"
                    />
                </q-form>
            </q-card-section>
            <q-separator />
            <q-card-actions align="right">
                <q-btn-component
                    :tooltips="$t('componentes.save')"
                    icon="mdi-content-save-outline"
                    class="r-position"
                    @click="store"
                />
                <btn-cancel-component @click="showDialog = false" />
            </q-card-actions>
        </q-card>
    </q-dialog>
</template>

<script setup>
import { computed, ref } from "vue";
import DialogHeaderComponent from "../../base/DialogHeaderComponent.vue";
import QBtnComponent from "../../base/QBtnComponent.vue";
import BtnCancelComponent from "../../btn/BtnCancelComponent.vue";
import CheckboxGroupField from "../../form/input/CheckboxGroupField.vue";
import SelectField from "../../form/input/SelectField.vue";
import { useForm, usePage } from "@inertiajs/vue3";
import { errorValidation } from "../../../helpers/notifications.js";
import { Dark } from "quasar";
import axios from "axios";

defineOptions({
    name: "SectionAddComponent",
});

const props = defineProps({
    files: {
        type: Array,
        default: [],
    },
});

const formRef = ref(null);

const emits = defineEmits(["created"]);
const showDialog = ref(false);

const allFiles = ref([]);

const formData = ref({
    subcategory_id: null,
    files: [],
});

const allSameCategory = computed(() => {
    const list = props.files;
    if (!list.length) return false;
    const firstId = list[0].category_id;
    return list.every((item) => item.category_id === firstId);
});

const onBeforeShowDialog = () => {
    allFiles.value = [...props.files];
    formData.value.files = props.files.map((s) => s.id);
    formData.value.subcategory_id = null;
};

const onChangeSubcategory = async (name, val, full) => {
    formData.value[name] = val;
    if (val) {
        await axios
            .get(`/admin/publication-subcategories/${val}/files`)
            .then((res) => {
                if (res.data.length > 0) {
                    res.data.forEach((f) => {
                        const found = allFiles.value.find((a) => a.id === f.id);
                        if (!found) {
                            allFiles.value.push(f);
                            formData.value.files.push(f.id);
                        }
                    });
                } else {
                    allFiles.value = [...props.files];
                    formData.value.files = props.files.map((s) => s.id);
                }
            });
    } else {
        allFiles.value = [...props.files];
        formData.value.files = props.files.map((s) => s.id);
    }
};

const store = async () => {
    const valid = await formRef.value.validate();
    if (!valid) {
        errorValidation();
        return;
    }
    const send = useForm({ files: formData.value.files });
    send.post(
        `/admin/publication-subcategories/${formData.value.subcategory_id}/add-files`,
        {
            onSuccess: () => {
                showDialog.value = false;
            },
        },
    );
};
</script>
