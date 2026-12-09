<template>
    <Layout>
        <q-page
            ><table-component
                :columns="columns"
                :searchFields="searchFields"
                :filter-fields="filterFields"
                :createFields="fields"
                :updateFields="fields"
                :has_delete="false"
                post-on-update
            ></table-component
        ></q-page>
    </Layout>
</template>

<script setup>
import Layout from "../../layouts/ShoppingLayout.vue";
import TableComponent from "../../components/modules/products/TableComponent.vue";
import { usePage } from "@inertiajs/vue3";
import { Dark } from "quasar";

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

const price = {
    field: "price",
    name: "price",
    align: "left",
    sortable: true,
    type: "number",
    required: true,
    othersProps: {
        required: true,
    },
};

const description = {
    field: "description",
    name: "description",
    align: "left",
    sortable: true,
    type: "editor",
    autogrow: true,
};

const image = {
    field: "image_path",
    name: "image_path",
    align: "left",
    type: "image",
};

const valoration = {
    field: "valoration",
    name: "valoration",
    align: "center",
    type: "rating",
    othersProps: {
        defaultValue: 5,
    },
};

const publicF = {
    field: "public",
    name: "public",
    align: "center",
    type: "boolean",
};

const clientsValoration = {
    field: "clients_valoration",
    name: "clients_valoration",
    align: "center",
    type: "boolean",
};

const informationToLanding = {
    field: "information_to_landing",
    name: "information_to_landing",
    align: "center",
    type: "boolean",
};

const subtitles = {
    field: "subtitles",
    name: "subtitles",
    type: "subtitles",
};

const depends = {
    type: "dynamicselects",
    fields: [
        {
            name: "category_id",
            dependsOn: [],
            url: "/product-categories",
            method: "get",
            options: [],
            value: null,
            loading: false,
            disabled: false,
            resets: ["subcategory_id"],
            type: "select",
            scope: "whereCategory",
            rules: ["required"],
        },
        {
            name: "subcategory_id",
            dependsOn: ["category_id"],
            url: "/product-subcategories",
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

const course = {
    field: "course_id",
    name: "course_id",
    type: "select",
    othersProps: {
        url_to_options: "/product-courses",
        required: true,
    },
};

const searchFields = [name];

const filterFields = [
    depends,
    publicF,
    clientsValoration,
    informationToLanding,
    course,
];

const columns = [
    {
        type: "image",
        field: "image_path",
        name: "image_path",
        labelKey: "fields.image_column",
        align: "center",
        sortable: false,
        width: "100px",
        othersProps: {
            default: `${usePage().props.public_path}images/logo/${
                Dark.isActive ? "1" : "2"
            }.png`,
        },
    },
    name,
    {
        field: "price",
        name: "price",
        labelKey: "fields.price_real",
        align: "left",
        sortable: true,
        type: "number",
    },
    {
        field: "final_price",
        name: "final_price",
        align: "left",
        sortable: false,
        type: "number",
    },
    valoration,
    clientsValoration,
    informationToLanding,
    {
        field: "category_str",
        name: "category_str",
        align: "left",
        sortable: false,
        type: "text",
    },
    {
        field: "subcategory_str",
        name: "subcategory_str",
        align: "left",
        sortable: false,
        type: "text",
    },
    {
        field: "course_str",
        name: "course_str",
        align: "left",
        sortable: false,
        type: "text",
    },
    description,
    publicF,
    {
        field: "actions",
        name: "actions",
        type: "actions",
        width: "130px",
    },
];

const fields = [
    {
        name: "id",
    },
    name,
    price,
    {
        field: "clients_valoration",
        name: "clients_valoration",
        labelKey: "fields.enable_clients_valoration",
        align: "center",
        type: "boolean",
    },
    valoration,
    depends,
    course,
    description,
    subtitles,
    {
        field: "information_to_landing",
        name: "information_to_landing",
        labelKey: "fields.link_landing_more_info",
        align: "center",
        type: "boolean",
    },
    image,
    publicF,
    {
        field: "planes",
        name: "planes",
        type: "planes",
    },
];
</script>
