<template>
    <q-card flat bordered>
        <q-table
            :rows="rows"
            :columns="columns"
            :grid="$q.screen.lt.sm"
            :loading="loading"
            :visible-columns="visibleColumns"
            :rows-per-page-options="[10, 20, 30, 50, 100]"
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
                            <q-icon :name="current_module?.ico" size="22px" />
                            {{ $t(`modules.${current_module?.plural_label.toLowerCase()}`) }}
                        </div>
                    </section>
                    <q-space />
                    <div class="col-auto">
                        <btn-add-component
                            @click="router.get(`/admin/users/create`)"
                            v-if="has_add"
                        />
                        <highlighted-component
                            :column="currentColumn"
                            :show="showHighlight"
                            size="11px"
                            @hide="showHighlight = false"
                            v-if="has_edit"
                        />
                        <form-note-component
                            :notables="selected"
                            :model="current_module.model"
                            @created="selected = []"
                            v-if="has_edit"
                        />
                        <users-select-dialog-component
                            name="facilitator"
                            label="facilitador de procesos"
                            icon="fas fa-user-plus"
                            icon-size="11px"
                            :multiple="false"
                            :required="false"
                            :show-label-when-selected="false"
                            :has-input="false"
                            :disable="selected.length === 0"
                            tooltips="asignar/cambiar facilitador"
                            selected-role="facilitador"
                            @update="onUpdate"
                            v-if="has_edit"
                        />
                        <users-select-dialog-component
                            name="manager"
                            label="gestor"
                            :icon="`img:${$page.props.public_path}images/icon/${
                                Dark.isActive ? 'white' : 'black'
                            }-manager.png`"
                            icon-size="12px"
                            :multiple="false"
                            :required="false"
                            :show-label-when-selected="false"
                            :has-input="false"
                            :disable="selected.length === 0"
                            tooltips="asignar/cambiar gestor"
                            selected-role="gestor"
                            @update="onUpdate"
                            v-if="has_edit"
                        />
                        <lock-unlock-component
                            :status="true"
                            :objects="selected"
                            v-if="has_edit"
                        />
                        <lock-unlock-component
                            :status="false"
                            :objects="selected"
                            v-if="has_edit"
                        />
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
                        <delete-component
                            :objects="
                                selected.filter((s) => s.username !== 'sa')
                            "
                            :url="current_module.base_url"
                            @deleted="selected = []"
                            v-if="selected.length > 0 && has_delete"
                        />
                        <btn-clear-component
                            @click="router.get(current_module.base_url)"
                            v-if="
                                pagination.filters ||
                                pagination.search ||
                                pagination.sortBy ||
                                pagination.page > 1
                            "
                        />
                        <btn-full-screen-component
                            :full="props.inFullscreen"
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
                <q-checkbox v-model="scope.selected" size="sm" />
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
                            ? (props.col.label ??
                              $t(
                                  props.col.labelKey ??
                                      `fields.${props.col.name}`,
                              ))
                            : ""
                    }}
                </q-th>
            </template>

            <template #body-cell="props">
                <q-td
                    :props="props"
                    :align="props.col.align"
                    :style="{
                        'background-color': getCellColor(props, 'bColor'),
                        color: getCellColor(props, 'tColor'),
                    }"
                    @click="onCellClick(props)"
                    v-if="props.col.type !== 'hidden'"
                >
                    <template v-if="props.col.type === 'avatar'">
                        <q-avatar v-if="props.value">
                            <img :src="props.value" />
                        </q-avatar>
                        <q-avatar v-else>
                            <img
                                :src="`${$page.props.public_path}images/icon/profile.svg`"
                            />
                        </q-avatar>
                    </template>
                    <template v-if="props.col.type === 'notes'">
                        <menu-note-component
                            :object="props.value"
                            v-if="props.value"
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
                            ::label="$t(props.value ? 'values.yes' : 'values.no')"
                        />
                    </template>
                    <template v-else-if="props.col.type === 'textarea'">
                        <span v-if="props.row[props.col.field].length <= 20">
                            {{ props.row[props.col.field] }}
                        </span>
                        <span v-else
                            >{{ props.row[props.col.field].substring(0, 17) }}
                            <b>
                                ...
                                <q-tooltip-component
                                    class="bg-brown"
                                    title="click para ver detalles"
                                />
                            </b>
                        </span>
                    </template>
                    <template v-else-if="props.col.type === 'list'">
                        <ol class="no-padding" style="list-style: none">
                            <li
                                v-for="item in props.row[props.col.field]"
                                :key="`item-${item}`"
                            >
                                - {{ item }}
                            </li>
                        </ol>
                    </template>
                    <template v-else>
                        {{ props.row[props.col.field] }}
                    </template>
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
                    <btn-user-card-component
                        @click="router.get(`/admin/users/${props.row.id}`)"
                    />
                    <btn-calendar-plus-component
                        @click="
                            router.get(`/admin/users/calendar/${props.row.id}`)
                        "
                    />
                    <lock-unlock-component
                        :status="!props.row.active"
                        :objects="
                            props.row.username === 'sa' ? [] : [props.row]
                        "
                        v-if="has_edit"
                    />
                    <delete-component
                        :objects="[props.row]"
                        url="/admin/users"
                        :disable="props.row.name === 'sa'"
                        v-if="has_delete"
                    />
                </q-td>
            </template>

            <template v-slot:item="props">
                <div class="q-pa-xs col-xs-12 col-sm-6 col-md-4 col-lg-3">
                    <q-card style="margin-left: 10px; margin-right: 10px">
                        <q-list>
                            <q-item
                                v-for="col in props.cols.filter(
                                    (c) => c.type !== 'notes',
                                )"
                                :key="col.name"
                                :class="col.type === 'hidden' ? 'hidden' : ''"
                            >
                                <q-item-section v-if="col.name !== 'actions'">
                                    <q-item-label v-if="col.type !== 'avatar'">
                                        {{ col.label ?? $t(col.labelKey ?? `fields.${col.name}`) }}
                                    </q-item-label>
                                    <q-item-label
                                        v-if="col.type === 'avatar'"
                                        class="text-center"
                                    >
                                        <q-avatar v-if="col.value">
                                            <img
                                                :src="col.value"
                                                loading="lazy"
                                            />
                                        </q-avatar>
                                        <q-avatar v-else>
                                            <img
                                                :src="`${$page.props.public_path}images/icon/profile.svg`"
                                            />
                                        </q-avatar>
                                    </q-item-label>
                                    <q-item-label
                                        v-else-if="col.type === 'boolean'"
                                    >
                                        <q-chip
                                            dense
                                            size="sm"
                                            style="max-width: min-content"
                                            :color="
                                                col.value ? 'black' : 'blue-2'
                                            "
                                            :text-color="
                                                col.value ? 'white' : 'black'
                                            "
                                            :icon="
                                                col.value ? 'check' : 'error'
                                            "
                                            ::label="$t(col.value ? 'values.yes' : 'values.no')"
                                        />
                                    </q-item-label>
                                    <template v-else-if="col.type === 'list'">
                                        <q-item-label caption>
                                            <ol
                                                class="no-padding no-margin"
                                                style="list-style: none"
                                            >
                                                <li
                                                    v-for="item in col.value"
                                                    :key="`item-${item}`"
                                                >
                                                    - {{ item }}
                                                </li>
                                            </ol>
                                        </q-item-label>
                                    </template>
                                    <q-item-label caption v-else>{{
                                        col.value ? col.value : "..."
                                    }}</q-item-label>
                                </q-item-section>
                                <q-item-section
                                    v-else-if="col.name === 'actions'"
                                >
                                    <q-separator />
                                    <div class="q-pa-sm q-gutter-sm text-right">
                                        <menu-note-component
                                            :object="props.row.note"
                                            v-if="props.row.note"
                                        />
                                        <btn-user-card-component
                                            @click="
                                                router.get(
                                                    `/admin/users/${props.row.id}`,
                                                )
                                            "
                                        />
                                        <btn-calendar-plus-component />
                                        <lock-unlock-component
                                            :status="!props.row.active"
                                            :objects="
                                                props.row.username === 'sa'
                                                    ? []
                                                    : [props.row]
                                            "
                                            v-if="has_edit"
                                        />
                                        <delete-component
                                            :objects="[props.row]"
                                            url="/admin/users"
                                            :disable="props.row.name === 'sa'"
                                            v-if="has_delete"
                                        />
                                    </div>
                                </q-item-section>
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
import { Dark, useQuasar } from "quasar";
import BtnReloadComponent from "../../btn/BtnReloadComponent.vue";
import BtnFullScreenComponent from "../../btn/BtnFullScreenComponent.vue";
import BtnClearComponent from "../../btn/BtnClearComponent.vue";
import BtnUserCardComponent from "../../btn/BtnUserCardComponent.vue";
import BtnCalendarPlusComponent from "../../btn/BtnCalendarPlusComponent.vue";
import BtnListComponent from "../../btn/BtnListComponent.vue";
import LockUnlockComponent from "./LockUnlockComponent.vue";
import FormComponent from "../../form/FormComponent.vue";
import DeleteComponent from "../../table/actions/DeleteComponent.vue";
import VisibleColumnsComponent from "../../table/actions/VisibleColumnsComponent.vue";
import SearchComponent from "../../table/actions/SearchComponent.vue";
import FilterComponent from "../../table/actions/FilterComponent.vue";
import FormNoteComponent from "../notes/FormNoteComponent.vue";
import MenuNoteComponent from "../notes/MenuNoteComponent.vue";
import HighlightedComponent from "../../table/actions/HighlightedComponent.vue";
import BtnAddComponent from "../../btn/BtnAddComponent.vue";
import QTooltipComponent from "../../base/QTooltipComponent.vue";
import UsersSelectDialogComponent from "./UsersSelectDialogComponent.vue";
import UsersSelectComponent from "./UsersSelectComponent.vue";
import { router, useForm, usePage } from "@inertiajs/vue3";
import { getActiveModule } from "../../../services/current_module";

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
});

const $q = useQuasar();

const page = usePage();

const loading = ref(false);

const current_module = ref(null);
const currentColumn = ref(null);
const showHighlight = ref(false);

const pagination = ref({
    descending: false,
    page: 1,
    rowsPerPage: 20,
    rowsNumber: 1,
    search: null,
    filters: [],
});

const selected = ref([]);

const visibleColumns = ref([]);

const properties = computed(() => {
    return page.props;
});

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

const onCellClick = (props) => {
    let highlighted = getHighlighted(props);
    if (props.value || highlighted) {
        currentColumn.value = {
            modelName: current_module.value.model,
            modelId: props.row.id,
            columnValue: props.value,
            columnName: props.col.name,
            highlighted,
        };
        showHighlight.value = true;
    }
};

const getHighlighted = (props) => {
    let highlighteds = props.row?.row_config?.highlighteds_columns ?? null,
        col = props.col.name;
    if (highlighteds && highlighteds[col]) {
        return highlighteds[col];
    }
    return null;
};

const getCellColor = (props, type) => {
    let highlighted = getHighlighted(props);
    if (highlighted) {
        return highlighted[type];
    }
    return null;
};

const onUpdate = (name, val) => {
    let data = {
        users: selected.value.map((s) => s.id),
    };
    data[name] = val;
    useForm(data).post(`/admin/users/change-${name}`);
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

#items {
    padding: 0;
}

#items > li {
    padding: 10px;
    list-style: none;
    cursor: pointer;
}

#items > li:hover {
    background-color: #cdcdcd;
}
</style>
