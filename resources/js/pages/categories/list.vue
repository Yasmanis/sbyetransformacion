<template>
    <Layout>
        <q-page>
            <table-component
                :columns="columns"
                :searchFields="searchFields"
                :filterFields="filterFields"
                :createFields="fields"
                :updateFields="fields"
                :has_delete="false"
            ></table-component>
        </q-page>
    </Layout>
</template>

<script setup>
import Layout from "../../layouts/PublicationsLayout.vue";
import TableComponent from "../../components/modules/category/TableComponent.vue";

defineOptions({
    name: "ListPage",
});

const name = {
    field: "name",
    name: "name",
    align: "left",
    sortable: true,
    type: "text",
    required: true,
    othersProps: {
        required: true,
        help: ["unico"],
    },
};

const subtitle = {
    field: "subtitle",
    name: "subtitle",
    align: "left",
    sortable: true,
    type: "text",
};

const description = {
    field: "description",
    name: "description",
    align: "left",
    sortable: true,
    type: "editor",
};

const publicAccess = {
    field: "public_access",
    name: "public_access",
    align: "center",
    type: "boolean",
};

const sortFiles = {
    field: "sort_files",
    name: "sort_files",
    align: "center",
    type: "select",
    options: [
        {
            label: "ascendente",
            value: "asc",
        },
        {
            label: "descendente",
            value: "desc",
        },
    ],
};

const privateArea = {
    field: "private_area",
    name: "private_area",
    align: "center",
    type: "boolean",
};

const searchFields = [name, subtitle];

const filterFields = [publicAccess, privateArea, sortFiles];

const columns = [
    name,
    subtitle,
    description,
    publicAccess,
    privateArea,
    {
        field: "actions",
        name: "actions",
        type: "actions",
        width: 200,
    },
];

const fields = [
    name,
    subtitle,
    description,
    publicAccess,
    privateArea,
    sortFiles,
];
</script>
