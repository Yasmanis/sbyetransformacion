<template>
    <Layout>
        <q-page padding>
            <table-component
                :columns="columns"
                :searchFields="searchFields"
                :filterFields="filterFields"
                :createFields="fields"
                :updateFields="fields"
                :has_delete="false"
                :isRowDisabled="isDisabled"
                :is-field-disabled="checkFieldDisabled"
            >
                <template #delete-on-row="props">
                    <btn-delete-component
                        disable
                        v-if="isDisabled(props.props.row)"
                    />
                </template>
                <template #body-selection="props">
                    <q-checkbox
                        v-model="props.props.selected"
                        size="sm"
                        disable
                        v-if="isDisabled(props.props.row)"
                    />
                </template>
            </table-component>
        </q-page>
    </Layout>
</template>

<script setup>
import Layout from "../../layouts/AdminLayout.vue";
import TableComponent from "../../components/table/TableComponent.vue";
import BtnDeleteComponent from "../../components/btn/BtnDeleteComponent.vue";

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

const description = {
    field: "description",
    name: "description",
    align: "left",
    sortable: true,
    type: "text",
    autogrow: true,
};

const permissions = {
    field: "permissions",
    name: "permissions",
    type: "select",
    othersProps: {
        multiple: true,
        url_to_options: "/permissions",
    },
};

const is_sbye = {
    field: "is_sbye",
    name: "is_sbye",
    align: "center",
    type: "boolean",
};

const searchFields = [name];

const filterFields = [is_sbye];

const columns = [
    name,
    description,
    is_sbye,
    {
        field: "actions",
        name: "actions",
        type: "actions",
        width: "100px",
    },
];

const fields = [name, description, is_sbye, permissions];

const isDisabled = (row) => {
    return [
        "usuario",
        "gestor",
        "facilitador",
        "administrador",
        "contacto",
    ].includes(row?.name?.toLowerCase());
};

const checkFieldDisabled = (item, fieldName) => {
    return isDisabled(item) && fieldName === "name";
};
</script>
