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
            >
                <template #body-cell-message="props">
                    <text-truncate :text="props.props.row.message" />
                </template>
                <template #item-section-message="props">
                    <text-truncate :text="props.props.row.message" />
                </template>
                <template #new-actions-on-row="props">
                    <btn-go-component
                        tooltips="ir al chat"
                        :href="`/admin/${props.props.row.segment}#chat-${props.props.row.id}-${props.props.row.topicable_id}-${props.props.row.section_id}`"
                    />
                </template>
            </table-component>
        </q-page>
    </Layout>
</template>

<script setup>
import Layout from "../../layouts/AdminLayout.vue";
import TableComponent from "../../components/table/TableComponent.vue";
import TextTruncate from "../../components/others/TextTruncate.vue";
import BtnGoComponent from "../../components/btn/BtnGoComponent.vue";
import { usePage } from "@inertiajs/vue3";
import { computed, onMounted, ref } from "vue";

defineOptions({
    name: "ListPage",
});

const page = usePage();

const react_range = computed(() => {
    return (
        page.props.react_range ?? {
            min: 0,
            max: 0,
        }
    );
});

const highligth_range = computed(() => {
    return (
        page.props.highligth_range ?? {
            min: 0,
            max: 0,
        }
    );
});

const response_range = computed(() => {
    return (
        page.props.response_range ?? {
            min: 0,
            max: 0,
        }
    );
});

const message = {
    field: "message",
    name: "message",
    align: "left",
    sortable: true,
    type: "editor",
    required: true,
    othersProps: {
        required: true,
    },
};

const created_at = {
    field: "created_at",
    name: "created_at",
    align: "left",
    sortable: true,
    type: "date",
};

const from_str = {
    field: "from_name",
    name: "from_name",
    align: "left",
    sortable: false,
    type: "text",
};

const module_str = {
    field: "module_str",
    name: "module_str",
    align: "left",
    sortable: false,
    type: "text",
};

const submodule_str = {
    field: "submodule_str",
    name: "submodule_str",
    align: "left",
    sortable: false,
    type: "text",
};

const section_str = {
    field: "section_str",
    name: "section_str",
    align: "left",
    sortable: false,
    type: "text",
};

const topic_str = {
    field: "topic_str",
    name: "topic_str",
    align: "left",
    sortable: false,
    type: "text",
};

const searchFields = [message];

const columns = [
    message,
    created_at,
    from_str,
    module_str,
    submodule_str,
    section_str,
    topic_str,
    {
        field: "actions",
        name: "actions",
        type: "actions",
        width: "190px",
    },
];

const fields = [message];

const filterFields = ref([
    created_at,
    {
        field: "from_id",
        name: "from_id",
        type: "select",
        othersProps: {
            url_to_options: "/users",
        },
    },
    {
        type: "dynamicselects",
        fields: [
            {
                name: "module",
                dependsOn: [],
                url: "/chat-modules",
                method: "get",
                options: [],
                value: null,
                loading: false,
                disabled: false,
                resets: ["submodule"],
                type: "select",
                scope: "whereModule",
            },
            {
                name: "submodule",
                dependsOn: ["module"],
                url: "/submodules",
                method: "post",
                options: [],
                value: null,
                loading: false,
                disabled: true,
                resets: [],
                type: "select",
                scope: "whereSubmodule",
            },
            {
                name: "section",
                dependsOn: ["submodule"],
                url: "/chat-module-sections",
                method: "post",
                options: [],
                value: null,
                loading: false,
                disabled: true,
                resets: [],
                type: "select",
                scope: "whereSection",
            },
            {
                name: "topic",
                dependsOn: ["section", "module"],
                url: "/chat-section-topics",
                method: "post",
                options: [],
                value: null,
                loading: false,
                disabled: true,
                resets: [],
                type: "select",
                scope: "whereTopic",
            },
        ],
    },
    {
        name: "response",
        type: "checkbox",
        modelValue: false,
        scope: "whereResponses",
    },
]);

onMounted(() => {
    if (react_range.value.min !== 0 || react_range.value.max !== 0) {
        filterFields.value.push({
            name: "react",
            type: "range",
            scope: "whereReact",
            value: null,
            ...react_range.value,
        });
    }
    if (highligth_range.value.min !== 0 || highligth_range.value.max !== 0) {
        filterFields.value.push({
            name: "highligth",
            type: "range",
            scope: "whereHighligth",
            value: null,
            ...highligth_range.value,
        });
    }
});
</script>
