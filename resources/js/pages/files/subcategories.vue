<template>
    <Layout>
        <q-page>
            <table-component
                :columns="columns"
                :searchFields="searchFields"
                :filterFields="[filterFields]"
                :createFields="fields"
                :updateFields="fields"
                :has_delete="true"
                v-model:selected="selected"
            >
                <template #add="{ module, permissions }">
                    <form-component
                        :title="module.singular_label"
                        :fields="fields"
                        :module="module"
                        size="sm"
                        @update-field="onUpdateField"
                        @before-show="onBeforeShow()"
                        v-if="fields.length > 0 && permissions.has_add"
                    />
                </template>
                <template #body-cell-families_str="{ props }">
                    <ul class="guion-list">
                        <li
                            v-for="fam in props.row.families_str"
                            :key="`fam-${fam}`"
                        >
                            {{ fam }}
                        </li>
                    </ul>
                </template>
                <template #top-actions="{ props }">
                    <form-family-component
                        :subcategories="selected"
                        @created="selected = []"
                    />
                    <view-family-component />
                    <sort-elements-component
                        model="PublicationSubcategory"
                        tooltips="ordenar subcategorias"
                        :filter-columns="sortFilterColumns"
                        v-if="props.has_edit"
                    >
                        <template #top>
                            <select-field
                                :model-value="sortFilterColumns['category_id']"
                                name="category_id"
                                :label="$t('fields.category_id')"
                                :othersProps="{
                                    url_to_options: '/categories',
                                }"
                                @update="onChangeCategory"
                            />
                        </template>
                    </sort-elements-component>
                </template>

                <template #edit="{ props, module, permissions }">
                    <form-component
                        :object="props.row"
                        title="editar subcategoria"
                        :fields="fields"
                        :module="module"
                        size="sm"
                        @before-show="onBeforeShow(props.row)"
                        @update-field="onUpdateField"
                        v-if="fields.length > 0 && permissions.has_edit"
                    />
                </template>
            </table-component>
        </q-page>
    </Layout>
</template>

<script setup>
import Layout from "../../layouts/PublicationsLayout.vue";
import TableComponent from "../../components/table/TableComponent.vue";
import SortElementsComponent from "../../components/others/SortElementsComponent.vue";
import SelectField from "../../components/form/input/SelectField.vue";

import FormFamilyComponent from "../../components/modules/publication_subcategory/FormFamilyComponent.vue";
import ViewFamilyComponent from "../../components/modules/publication_subcategory/ViewFamilyComponent.vue";

import FormComponent from "../../components/form/FormComponent.vue";

import { ref } from "vue";
import axios from "axios";

defineOptions({
    name: "ListPage",
});

const selected = ref([]);

const sortFilterColumns = ref({});
const currentObject = ref(null);

const name = {
    field: "name",
    name: "name",
    label: "nombre",
    align: "left",
    sortable: true,
    type: "text",
    required: true,
    othersProps: {
        required: true,
        help: ["unico"],
    },
};

const description = {
    field: "description",
    name: "description",
    label: "descripcion",
    align: "left",
    sortable: true,
    type: "editor",
};

const categoryStr = {
    field: "category_str",
    name: "category_str",
    label: "categoria",
    align: "left",
    sortable: false,
    type: "text",
};

const families = {
    field: "families_str",
    name: "families_str",
    label: "familias",
    align: "left",
    sortable: false,
    type: "list",
};

const category = {
    name: "category_id",
    label: "categoria",
    dependsOn: [],
    url: "/categories",
    method: "get",
    options: [],
    value: null,
    loading: false,
    disabled: false,
    resets: ["family"],
    type: "select",
    scope: "whereCategory",
};

const searchFields = [name];

const filterFields = {
    type: "dynamicselects",
    name: "families",
    fields: [
        {
            ...category,
        },
        {
            name: "family",
            label: "familia",
            dependsOn: ["category_id"],
            url: "/selects/families",
            method: "get",
            options: [],
            value: null,
            loading: false,
            disabled: true,
            resets: [],
            type: "select",
            scope: "whereFamily",
            optionValue: "id",
            optionLabel: "name",
        },
    ],
};

const columns = [
    name,
    categoryStr,
    families,
    description,
    {
        field: "actions",
        name: "actions",
        label: "Acciones",
        type: "actions",
        width: "160px",
    },
];

const fields = ref([
    name,
    {
        type: "dynamicselects",
        name: "families",
        fields: [
            {
                ...category,
                othersProps: {
                    required: true,
                },
            },
            {
                name: "families_id",
                label: "familia",
                dependsOn: ["category_id"],
                url: "/selects/families",
                method: "get",
                options: [],
                value: null,
                loading: false,
                disabled: true,
                resets: [],
                type: "select",
                scope: "whereFamily",
                optionValue: "id",
                optionLabel: "name",
                multiple: true,
            },
        ],
    },
    {
        type: "tablefield",
        name: "files_id",
        label: "publicaciones",
        columns: [
            {
                name: "name",
                field: "name",
                label: "nombre",
                align: "left",
            },
            {
                name: "subcategory_str",
                field: "subcategory_str",
                label: "subcategoria",
                align: "left",
            },
        ],
        rows: [],
        loading: false,
    },
    description,
]);

const onChangeCategory = (name, val) => {
    sortFilterColumns.value[name] = val;
};

const onBeforeShow = (row = null) => {
    currentObject.value = row;
    const found = fields.value.find((f) => f.name === "files_id");
    if (found) {
        if (row) {
            loadFiles(row.category_id);
        } else {
            found.rows = [];
        }
    }
};

const loadFiles = async (categoryId) => {
    const found = fields.value.find((f) => f.name === "files_id");
    if (found) {
        found.loading = true;
    }
    await axios
        .get(`/admin/categories/${categoryId}/files`)
        .then(({ data }) => {
            if (found) {
                found.rows = data;
            }
        })
        .catch(() => {
            if (found) {
                found.rows = [];
            }
        })
        .finally(() => {
            if (found) {
                found.loading = false;
            }
        });
};

const onUpdateField = async (name, val) => {
    if (name === "category_id") {
        await loadFiles(val);
    }
};
</script>
