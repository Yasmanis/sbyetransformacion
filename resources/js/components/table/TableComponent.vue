<template>
    <q-card flat bordered>
        <q-table
            :rows="rows"
            :columns="columns"
            :grid="$q.screen.lt.sm"
            :loading="loading"
            :visible-columns="visibleColumns"
            :rows-per-page-options="[10, 20, 30, 50, 100]"
            wrap-cells
            row-key="id"
            selection="multiple"
            v-model:selected="selected"
            v-model:pagination="pagination"
            binary-state-sort
            :selected-rows-label="
                (numberOfRows) =>
                    `${numberOfRows} ${
                        numberOfRows > 1
                            ? $t('table.selected_many')
                            : $t('table.selected_one')
                    }`
            "
            :no-data-label="
                $page.props.search
                    ? $t('table.no_search')
                    : $t('table.no_data')
            "
            :rows-per-page-label="$t('table.rows_per_page')"
            :pagination-label="
                (firstRowIndex, endRowIndex, totalRowsNumber) =>
                    `${firstRowIndex} - ${endRowIndex} ${$t('table.of')} ${totalRowsNumber}`
            "
            @request="onRequest"
        >
            <template v-slot:top="props">
                <q-toolbar>
                    <section
                        class="q-my-xs q-mr-sm cursor-pointer text-subtitle1"
                    >
                        <div class="doc-card-title bg-primary text-white">
                            <q-icon
                                :name="
                                    current_module.ico_from_path
                                        ? `img:${$page.props.public_path}${current_module.ico}`
                                        : current_module.ico
                                "
                                size="22px"
                                v-if="current_module"
                            />
                            {{
                                $t(
                                    `modules.${current_module?.plural_label.toLowerCase()}`,
                                )
                            }}
                        </div>
                    </section>
                    <q-space />
                    <div class="col-auto">
                        <slot
                            name="add"
                            :module="current_module"
                            :permissions="{ has_add, has_edit, has_delete }"
                        >
                            <form-component
                                :title="current_module.singular_label"
                                :fields="createFields"
                                :module="current_module"
                                :new-on-create="newOnCreate"
                                size="sm"
                                v-if="createFields.length > 0 && has_add"
                            />
                        </slot>
                        <slot
                            name="top-actions"
                            :props="{ has_add, has_edit, has_delete, selected }"
                        ></slot>
                        <btn-reload-component @click="onRequest" />
                        <visible-columns-component
                            :columns="columns"
                            @change="(vc) => (visibleColumns = vc)"
                        />
                        <filter-component
                            :fields="filterFields"
                            @refresh-data="onRefreshData"
                            v-if="filterFields.length > 0"
                        />
                        <slot name="delete-on-top">
                            <delete-component
                                :objects="selected"
                                :url="current_module.base_url"
                                @deleted="selected = []"
                                v-if="selected.length > 0 && has_delete"
                            />
                        </slot>
                        <q-btn-component
                            :tooltips="$t('table.clear_all')"
                            icon="mdi-eraser"
                            @click="router.get(current_module.base_url)"
                            v-if="
                                pagination.filters ||
                                pagination.search ||
                                pagination.sortBy ||
                                pagination.page > 1
                            "
                        />
                        <q-btn-component
                            :tooltips="
                                props.inFullscreen
                                    ? $t('table.restore')
                                    : $t('table.maximize')
                            "
                            :icon="
                                props.inFullscreen
                                    ? 'fullscreen_exit'
                                    : 'fullscreen'
                            "
                            @click="props.toggleFullscreen"
                        />
                    </div>
                </q-toolbar>
                <div
                    class="row"
                    style="
                        width: 100%;
                        border-top: 1px solid rgba(0, 0, 0, 0.12);
                        padding: 10px;
                    "
                    v-if="searchFields.length > 0 || filterFields.length > 0"
                >
                    <div class="col" v-if="searchFields.length > 0">
                        <search-component
                            :fields="searchFields"
                            @refresh-data="onRefreshData"
                        ></search-component>
                    </div>
                </div>
            </template>

            <template v-slot:header-selection="scope">
                <q-checkbox v-model="scope.selected" size="sm" />
            </template>

            <template v-slot:body-selection="scope">
                <slot name="body-selection" :props="scope"
                    ><q-checkbox v-model="scope.selected" size="sm"
                /></slot>
            </template>
            <template #header-cell="props">
                <q-th
                    :props="props"
                    :align="props.col.align"
                    :class="
                        props?.col?.name === 'actions'
                            ? 'last-column-sticky'
                            : ''
                    "
                    v-if="props.col.type !== 'hidden'"
                    :width="props.col.width"
                >
                    {{
                        props.col.name !== "actions"
                            ? props.col.label ??
                              $t(
                                  props.col.labelKey ??
                                      `fields.${props.col.name}`,
                              )
                            : ""
                    }}
                </q-th>
            </template>

            <template #body-cell="props">
                <q-td
                    :props="props"
                    :align="props.col.align"
                    v-if="props.col.type !== 'hidden'"
                >
                    <slot :name="'body-cell-' + props.col.name" :props="props">
                        <template
                            v-if="
                                props.col.type === 'avatar' ||
                                props.col.type === 'image'
                            "
                        >
                            <q-avatar v-if="props.col.type === 'avatar'">
                                <q-img :src="props.value" loading="lazy" />
                            </q-avatar>
                            <q-img
                                :src="
                                    props.value ??
                                    props.col.othersProps?.default ??
                                    null
                                "
                                loading="lazy"
                                width="70px"
                                v-else
                            />
                        </template>
                        <template v-else-if="props.col.type === 'boolean'">
                            <q-chip
                                dense
                                size="sm"
                                style="max-width: min-content"
                                :color="props.value ? 'black' : 'blue-2'"
                                :text-color="props.value ? 'white' : 'black'"
                                :icon="props.value ? 'check' : 'error'"
                                :label="
                                    $t(props.value ? 'values.yes' : 'values.no')
                                "
                            />
                        </template>
                        <template v-else-if="props.col.type === 'editor'">
                            <text-truncate :text="props.value" />
                        </template>
                        <template v-else>
                            <q-item-label lines="5">
                                <span v-html="props.row[props.col.field]">
                                </span>
                            </q-item-label>
                        </template>
                    </slot>
                </q-td>
            </template>

            <template v-slot:body-cell-actions="props">
                <q-td
                    :props="props"
                    :style="{
                        position: 'sticky',
                        right: 0,
                        width: props.col.width,
                    }"
                    class="actions-def"
                >
                    <slot
                        name="edit"
                        :props="props"
                        :module="current_module"
                        :permissions="{ has_add, has_edit, has_delete }"
                    >
                        <form-component
                            :object="props.row"
                            :title="current_module.singular_label"
                            :fields="updateFields"
                            :module="current_module"
                            :post-on-update="postOnUpdate"
                            :is-field-disabled="isFieldDisabled"
                            size="sm"
                            v-if="updateFields.length > 0 && has_edit"
                        />
                    </slot>
                    <slot name="new-actions-on-row" :props="props"></slot>
                    <slot name="delete-on-row" :props="props"
                        ><delete-component
                            :objects="[props.row]"
                            :url="current_module.base_url"
                            size="sm"
                            v-if="has_delete"
                    /></slot>
                </q-td>
            </template>

            <template v-slot:item="props">
                <div class="q-pa-xs col-xs-12 col-sm-6 col-md-4 col-lg-3">
                    <q-card style="margin-left: 10px; margin-right: 10px">
                        <q-list>
                            <q-item
                                v-for="col in props.cols"
                                :key="col.name"
                                :class="col.type === 'hidden' ? 'hidden' : ''"
                            >
                                <slot
                                    :name="`item-section-${col.name}`"
                                    :props="props"
                                >
                                    <q-item-section
                                        v-if="col.name !== 'actions'"
                                    >
                                        <q-item-label
                                            v-if="col.type !== 'avatar'"
                                        >
                                            {{
                                                col.label ??
                                                $t(
                                                    col.labelKey ??
                                                        `fields.${col.name}`,
                                                )
                                            }}
                                        </q-item-label>
                                        <q-item-label
                                            v-if="
                                                col.type === 'avatar' ||
                                                col.type === 'image'
                                            "
                                            class="text-center"
                                        >
                                            <q-avatar
                                                v-if="col.type === 'avatar'"
                                            >
                                                <q-img
                                                    :src="col.value"
                                                    loading="lazy"
                                                />
                                            </q-avatar>
                                            <q-img
                                                :src="col.value"
                                                loading="lazy"
                                                width="100px"
                                                v-else
                                            />
                                        </q-item-label>
                                        <q-item-label
                                            v-else-if="col.type === 'boolean'"
                                        >
                                            <q-chip
                                                dense
                                                size="sm"
                                                style="max-width: min-content"
                                                :color="
                                                    col.value
                                                        ? 'black'
                                                        : 'blue-2'
                                                "
                                                :text-color="
                                                    col.value
                                                        ? 'white'
                                                        : 'black'
                                                "
                                                :icon="
                                                    col.value
                                                        ? 'check'
                                                        : 'error'
                                                "
                                                :label="
                                                    $t(
                                                        col.value
                                                            ? 'values.yes'
                                                            : 'values.no',
                                                    )
                                                "
                                            />
                                        </q-item-label>
                                        <q-item-label
                                            caption
                                            v-else-if="col.type === 'editor'"
                                        >
                                            <text-truncate :text="col.value" />
                                        </q-item-label>
                                        <q-item-label caption v-else>
                                            <span
                                                v-html="
                                                    col.value ? col.value : ''
                                                "
                                            ></span>
                                        </q-item-label>
                                    </q-item-section>
                                    <q-item-section
                                        v-else-if="col.name === 'actions'"
                                    >
                                        <q-separator />
                                        <div
                                            class="q-pa-sm q-gutter-sm text-right"
                                        >
                                            <slot
                                                name="edit"
                                                :props="props"
                                                :module="current_module"
                                                :permissions="{
                                                    has_add,
                                                    has_edit,
                                                    has_delete,
                                                }"
                                                ><form-component
                                                    :object="props.row"
                                                    :title="
                                                        current_module.singular_label
                                                    "
                                                    :fields="updateFields"
                                                    :module="current_module"
                                                    size="sm"
                                                    v-if="
                                                        updateFields.length >
                                                            0 && has_edit
                                                    "
                                            /></slot>
                                            <slot
                                                name="new-actions-on-row"
                                                :props="props"
                                            ></slot>
                                            <slot name="delete"
                                                ><delete-component
                                                    :objects="[props.row]"
                                                    :url="
                                                        current_module.base_url
                                                    "
                                                    size="sm"
                                                    v-if="has_delete"
                                            /></slot>
                                        </div>
                                    </q-item-section>
                                </slot>
                            </q-item>
                        </q-list>
                    </q-card>
                </div>
            </template>
        </q-table>
    </q-card>
</template>

<script setup>
import { ref, onBeforeMount, onMounted, computed, watch } from "vue";
import { useQuasar } from "quasar";
import FormComponent from "../form/FormComponent.vue";
import DeleteComponent from "./actions/DeleteComponent.vue";
import VisibleColumnsComponent from "./actions/VisibleColumnsComponent.vue";
import BtnReloadComponent from "../btn/BtnReloadComponent.vue";
import QBtnComponent from "../base/QBtnComponent.vue";
import SearchComponent from "./actions/SearchComponent.vue";
import FilterComponent from "./actions/FilterComponent.vue";
import TextTruncate from "../others/TextTruncate.vue";
import { router, usePage } from "@inertiajs/vue3";
import { getActiveModule } from "../../services/current_module";

defineOptions({
    name: "TableComponent",
});

const props = defineProps({
    columns: {
        type: Array,
        default: () => [],
    },
    searchFields: {
        type: Array,
        default: () => [],
    },
    filterFields: {
        type: Array,
        default: () => [],
    },
    updateFields: {
        type: Array,
        default: () => [],
    },
    createFields: {
        type: Array,
        default: () => [],
    },
    postOnUpdate: {
        type: Boolean,
        default: false,
    },
    newOnCreate: {
        type: Boolean,
        default: true,
    },
    isRowDisabled: {
        type: Function,
        default: () => false,
    },
    isFieldDisabled: {
        type: Function,
        default: () => false,
    },
    clearSelected: Boolean,
});

const $q = useQuasar();

const page = usePage();

const loading = ref(false);

const current_module = ref(null);

const pagination = ref({
    descending: false,
    page: 1,
    rowsPerPage: 20,
    rowsNumber: 1,
    search: null,
    filters: null,
});

const selected = defineModel("selected", {
    type: Array,
    default: [],
});

const visibleColumns = ref([]);

const properties = computed(() => {
    return page.props;
});

const emits = defineEmits(["change-selected"]);

const rows = ref([]);

const has_add = ref(false);
const has_edit = ref(false);
const has_delete = ref(false);

watch(
    properties,
    (val) => {
        const data = val.data;
        rows.value = data.data;
        pagination.value.rowsNumber = data.total;
        pagination.value.rowsPerPage = data.per_page;
        pagination.value.page = data.current_page;
        if (val.sort) {
            pagination.value.sortBy = val.sort.sortBy;
            pagination.value.descending = val.sort.sortDirection === "DESC";
        }
        pagination.value.search = val.search
            ? JSON.stringify(val.search)
            : null;
        pagination.value.filters = val.filters
            ? JSON.stringify(val.filters)
            : null;
    },
    {
        immediate: true,
        deep: true,
    },
);

watch(
    () => props.clearSelected,
    (n) => {
        if (n) {
            selected.value = [];
        }
    },
);

watch(selected, (n) => {
    const filters = n.filter((row) => !props.isRowDisabled(row));
    if (filters.length !== n.length) {
        selected.value = filters;
    }
    emits("change-selected", filters);
});

onBeforeMount(() => {
    current_module.value = getActiveModule();
    const permissions = current_module.value.permissions.map((p) => p.name);
    const modelName = current_module.value.model.toLowerCase();
    has_add.value = permissions.includes(`add_${modelName}`);
    has_edit.value = permissions.includes(`edit_${modelName}`);
    has_delete.value = permissions.includes(`delete_${modelName}`);
});

onMounted(() => {
    visibleColumns.value = props.columns
        .filter((c) => c.type !== "hidden" && !c.required)
        .map((c) => c.field);
});

const onRefreshData = (prop, data) => {
    pagination.value[prop] =
        data !== undefined && data !== null ? JSON.stringify(data) : null;
    pagination.value.page = 1;
    onRequest();
};

const onRequest = async (attrs) => {
    const { page, rowsPerPage, descending, sortBy, search, filters } = attrs
        ? attrs.pagination
        : pagination.value;
    const sortDirection = descending ? "DESC" : "ASC";
    router.get(
        "",
        { page, rowsPerPage, search, filters, sortBy, sortDirection },
        {
            preserveState: true,
        },
    );
};
</script>
<style>
.q-table__top {
    padding: 0px !important;
    border-bottom: 1px solid rgba(0, 0, 0, 0.12);
}

.q-table__top .q-btn {
    margin-left: 5px;
}

th:nth-child(1),
tbody > tr > td:nth-child(1) {
    left: 0;
}

.q-table td.actions-def,
th:nth-child(1),
tbody > tr > td:nth-child(1),
.q-table th.last-column-sticky {
    position: sticky;
    z-index: 99;
    background-color: #fff;
}

.q-table--dark td.actions-def,
.q-table--dark th:nth-child(1),
.q-table--dark th.last-column-sticky,
.q-table--dark tbody > tr > td:nth-child(1) {
    background-color: #1d222e;
}

td.actions-def > .q-btn {
    margin-right: 3px;
}

.q-table th.last-column-sticky {
    right: 0;
}
</style>
