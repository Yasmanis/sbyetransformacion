<template>
    <q-btn-component
        size="11px"
        :color="Dark.isActive ? 'white' : 'black'"
        :tooltips="$t('publication_subcategory.group_families')"
        :disable="!allSameCategory"
        @click="showDialog = true"
    >
        <q-icon>
            <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 512 512"
                fill="none"
                stroke="currentColor"
                stroke-width="50"
            >
                <rect x="16" y="16" width="128" height="128" rx="8" />
                <rect x="192" y="16" width="128" height="128" rx="8" />
                <rect x="368" y="16" width="128" height="128" rx="8" />
                <line x1="80" y1="176" x2="80" y2="272" />
                <polyline points="48,240 80,272 112,240" />
                <line x1="256" y1="176" x2="256" y2="272" />
                <polyline points="224,240 256,272 288,240" />
                <line x1="432" y1="176" x2="432" y2="272" />
                <polyline points="400,240 432,272 464,240" />
                <rect x="16" y="320" width="480" height="176" rx="8" />
            </svg>
        </q-icon>
    </q-btn-component>

    <q-dialog
        v-model="showDialog"
        persistent
        allow-focus-outside
        @before-show="onBeforeShowDialog"
        @hide="onHide"
    >
        <q-card style="width: 800px">
            <dialog-header-component
                :title="$t('publication_subcategory.group_families')"
                closable
                @close="showDialog = false"
            >
                <template #icon>
                    <q-icon>
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 512 512"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="50"
                        >
                            <rect
                                x="16"
                                y="16"
                                width="128"
                                height="128"
                                rx="8"
                            />
                            <rect
                                x="192"
                                y="16"
                                width="128"
                                height="128"
                                rx="8"
                            />
                            <rect
                                x="368"
                                y="16"
                                width="128"
                                height="128"
                                rx="8"
                            />
                            <line x1="80" y1="176" x2="80" y2="272" />
                            <polyline points="48,240 80,272 112,240" />
                            <line x1="256" y1="176" x2="256" y2="272" />
                            <polyline points="224,240 256,272 288,240" />
                            <line x1="432" y1="176" x2="432" y2="272" />
                            <polyline points="400,240 432,272 464,240" />
                            <rect
                                x="16"
                                y="320"
                                width="480"
                                height="176"
                                rx="8"
                            />
                        </svg>
                    </q-icon>
                </template>
            </dialog-header-component>
            <q-card-section class="col q-pt-none">
                <q-form ref="formRef" greedy class="q-gutter-y-sm q-mt-sm">
                    <checkbox-group-field
                        name="subcategories"
                        :model-value="formData.subcategories"
                        :options="
                            allSubcategories.map((c) => {
                                return {
                                    label: c.name,
                                    value: c.id,
                                };
                            })
                        "
                        dense
                        @update="(name, val) => (formData[name] = val)"
                    />

                    <select-field
                        name="family_id"
                        :label="$t('publication_subcategory.family')"
                        option-label="name"
                        option-value="id"
                        :model-value="formData.family_id"
                        :othersProps="{
                            required: true,
                            url_to_options: `/selects/families/${props.subcategories[0].category_id}`,
                        }"
                        @update="onChangeFamily"
                        v-if="hasFamilies && !newFam"
                    >
                        <template #after>
                            <btn-add-component @click="onAlternateFam" />
                        </template>
                    </select-field>

                    <template v-else>
                        <text-field
                            name="name"
                            :label="$t('publication_subcategory.family')"
                            :model-value="formData.name"
                            :othersProps="{
                                required: true,
                            }"
                            @update="(name, val) => (formData[name] = val)"
                        >
                            <template #after v-if="hasFamilies">
                                <q-btn-component
                                    :tooltips="$t('publication_subcategory.back')"
                                    icon="mdi-keyboard-backspace"
                                    @click="onAlternateFam"
                                />
                            </template>
                        </text-field>

                        <editor-field
                            name="description"
                            :label="$t('fields.description')"
                            :model-value="formData.description"
                            @update="(name, val) => (formData[name] = val)"
                        />
                    </template>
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
import TextField from "../../form/input/TextField.vue";
import EditorField from "../../form/input/EditorField.vue";
import SelectField from "../../form/input/SelectField.vue";
import BtnAddComponent from "../../btn/BtnAddComponent.vue";
import { useForm, usePage } from "@inertiajs/vue3";
import { errorValidation } from "../../../helpers/notifications.js";
import { Dark } from "quasar";

defineOptions({
    name: "SectionAddComponent",
});

const props = defineProps({
    subcategories: {
        type: Array,
        default: [],
    },
});

const formRef = ref(null);
const page = usePage();

const emits = defineEmits(["created"]);
const showDialog = ref(false);
const newFam = ref(false);

const allSubcategories = ref([]);

const formData = ref({
    category_id: null,
    family_id: null,
    name: null,
    description: null,
    subcategories: [],
});

const families = computed(() => page.props.othersProps.families ?? []);

const hasFamilies = computed(() => families.value.length > 0);

const allSameCategory = computed(() => {
    const list = props.subcategories;
    if (!list.length) return false;
    const firstId = list[0].category_id;
    return list.every((item) => item.category_id === firstId);
});

const onBeforeShowDialog = () => {
    allSubcategories.value = [...props.subcategories];
    formData.value.subcategories = props.subcategories.map((s) => s.id);
    formData.value.category_id = props.subcategories[0].category_id;
    newFam.value = false;
};

const onChangeFamily = (name, val, full) => {
    formData.value[name] = val;
    full.subcategories.forEach((s) => {
        const found = allSubcategories.value.find((a) => a.id === s.id);
        if (!found) {
            allSubcategories.value.push(s);
            formData.value.subcategories.push(s.id);
        }
    });
};

const onAlternateFam = () => {
    newFam.value = !newFam.value;
    formData.value.family_id = null;
    formData.value.name = null;
    formData.value.description = null;
};

const onHide = () => {
    formData.value = {
        family_id: null,
        name: null,
        description: null,
        subcategories: [],
    };
};

const store = async () => {
    const valid = await formRef.value.validate();
    if (!valid) {
        errorValidation();
        return;
    }
    const send = useForm(formData.value);
    send.post("/admin/families", {
        onSuccess: (data) => {
            emits("created", data.props.object);
            showDialog.value = false;
        },
    });
};
</script>
