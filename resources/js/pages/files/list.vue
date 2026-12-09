<template>
    <Layout>
        <q-page>
            <table-component
                :columns="columns"
                :searchFields="searchFields"
                :filterFields="filterFields"
                :updateFields="fields"
            >
            </table-component>
        </q-page>
    </Layout>
</template>

<script setup>
import Layout from "../../layouts/PublicationsLayout.vue";
import TableComponent from "../../components/modules/file/TableComponent.vue";

defineOptions({
    name: "ListPage",
});

const category = {
    field: "category_str",
    name: "category_str",
    align: "left",
};

const subcategory = {
    field: "subcategory_str",
    name: "subcategory_str",
    align: "left",
};

const cascading = {
    type: "dynamicselects",
    fields: [
        {
            name: "category_id",
            dependsOn: [],
            url: "/categories",
            method: "get",
            options: [],
            value: null,
            loading: false,
            disabled: false,
            resets: ["subcategory_id"],
            type: "select",
            scope: "whereCategory",
            rules: ["required"],
            othersProps: {
                required: true,
            },
        },
        {
            name: "subcategory_id",
            dependsOn: ["category_id"],
            url: "/publications-categories",
            method: "post",
            options: [],
            value: null,
            loading: false,
            disabled: true,
            resets: [],
            type: "select",
            scope: "whereSubcategory",
            rules: ["required"],
        },
    ],
};

const name = {
    field: "name",
    name: "name",
    align: "left",
    sortable: true,
    type: "text",
    required: true,
    othersProps: {
        required: true,
    },
};

const link = {
    field: "link",
    name: "link",
    align: "left",
    sortable: true,
    type: "text",
    required: true,
    othersProps: {
        required: true,
    },
};

const type = {
    field: "type",
    name: "type",
    align: "left",
    sortable: true,
    type: "text",
};

const size = {
    field: "size_str",
    name: "size_str",
    align: "left",
    sortable: true,
    type: "text",
    width: "130px",
};

const public_access = {
    field: "public_access",
    name: "public_access",
    labelKey: "fields.public_access_column",
    align: "center",
    type: "boolean",
};
const public_date = {
    field: "public_date",
    name: "public_date",
    type: "date",
    sortable: true,
    align: "left",
};

const fileChange = {
    field: "file",
    name: "file",
    type: "file",
    sortable: true,
    align: "left",
    othersProps: {
        icon: "mdi-file-outline",
        change: true,
        helpCheck:
            "marque esta casilla si desea reemplazar el fichero existente",
    },
};

const description = {
    field: "description",
    name: "description",
    type: "editor",
    sortable: true,
    align: "left",
};

const searchFields = [name];

const columns = [
    name,
    type,
    size,
    category,
    subcategory,
    public_access,
    public_date,
    description,
    {
        field: "actions",
        name: "actions",
        type: "actions",
        width: "190px",
    },
];

const fields = [
    name,
    link,
    cascading,

    {
        field: "public_access",
        name: "public_access",
        align: "center",
        type: "boolean",
        othersProps: {
            help: [
                "marque esta casilla si desea que el/los fichero(s) tengan acceso publico",
            ],
        },
    },
    public_date,
    fileChange,
    description,
];

const filterFields = [
    {
        type: "dynamicselects",
        fields: [
            {
                name: "category_id",
                dependsOn: [],
                url: "/categories",
                method: "get",
                options: [],
                value: null,
                loading: false,
                disabled: false,
                resets: ["subcategory_id"],
                type: "select",
                scope: "whereCategory",
            },
            {
                name: "subcategory_id",
                dependsOn: ["category_id"],
                url: "/publications-categories",
                method: "post",
                options: [],
                value: null,
                loading: false,
                disabled: true,
                resets: [],
                type: "select",
                scope: "whereSubcategory",
            },
        ],
    },
    {
        field: "type_scope",
        name: "type_scope",
        type: "select",
        scope: "typeOfFile",
        othersProps: {
            url_to_options: "/type-of-files",
        },
    },
    {
        field: "size",
        name: "size",
        type: "range_size",
    },
    public_access,
    public_date,
];
</script>
