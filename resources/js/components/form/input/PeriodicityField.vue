<template>
    <checkbox-field
        :label="resolvedLabel"
        name="hasPeriodicity"
        v-model="hasPeriodicity"
        @update="onUpdatePeriodicity"
    />
    <div class="row" v-if="hasPeriodicity">
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
            <radio-group-field
                name="repeatTo"
                v-model="periodicity.repeat"
                :options="[
                    {
                        label: $t('periodicity.daily'),
                        value: 'day',
                    },
                    {
                        label: $t('periodicity.weekly'),
                        value: 'week',
                    },
                    {
                        label: $t('periodicity.monthly'),
                        value: 'month',
                    },
                ]"
                @update="onUpdateRepeatTo"
            />
        </div>
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
            <q-input
                dense
                type="number"
                v-model="periodicity.every"
                v-if="periodicity?.repeat === 'day'"
                ><template #before>
                    <span class="text-subtitle1">{{
                        $t("periodicity.repeat_every")
                    }}</span> </template
                ><template #after>
                    <span class="text-subtitle1">{{
                        $t("periodicity.days")
                    }}</span>
                </template></q-input
            >
            <div class="column" v-if="periodicity?.repeat === 'week'">
                <q-input type="number" v-model="periodicity.every" dense
                    ><template #before>
                        <span class="text-subtitle1">{{
                            $t("periodicity.repeat_every")
                        }}</span> </template
                    ><template #after>
                        <span class="text-subtitle1">{{
                            $t("periodicity.weeks_on")
                        }}</span>
                    </template></q-input
                >
                <checkbox-group-field
                    v-model="periodicity.week_days"
                    :modelValue="periodicity?.week_days"
                    dense
                    name="week_day"
                    :options="weekDays"
                    @update="
                        (n, v) => {
                            periodicity.week_days =
                                v && v.length > 0 ? v : null;
                        }
                    "
                />
            </div>
            <div class="column" v-if="periodicity?.repeat === 'month'">
                <select-field
                    label="meses"
                    name="months"
                    v-model="periodicity.months"
                    :options="months"
                    multiple
                    :filterable="false"
                    @update="
                        (n, v) =>
                            (periodicity.months = v && v.length > 0 ? v : null)
                    "
                    class="q-mb-md"
                />
                <radio-group-field
                    name="monthday"
                    inline
                    dense
                    v-model="periodicity.month_type"
                    :options="[
                        {
                            label: $t('periodicity.days'),
                            value: 'day',
                        },
                        {
                            label: $t('periodicity.the'),
                            value: 'el',
                        },
                    ]"
                    @update="
                        (n, v) => {
                            monthday = v;
                            periodicity.week_days = null;
                            periodicity.days = null;
                            periodicity['month_type'] = v;
                        }
                    "
                />
                <select-field
                    v-model="periodicity.days"
                    name="days"
                    :options="days"
                    multiple
                    :filterable="false"
                    @update="
                        (n, v) =>
                            (periodicity.days = v && v.length > 0 ? v : null)
                    "
                    v-if="periodicity?.month_type === 'day'"
                />
                <div
                    class="row q-mt-md"
                    v-else-if="periodicity?.month_type === 'el'"
                >
                    <div class="col">
                        <checkbox-group-field
                            v-model="periodicity.days"
                            name="days"
                            dense
                            :options="[
                                {
                                    label: $t('periodicity.first'),
                                    value: 1,
                                },
                                {
                                    label: $t('periodicity.second'),
                                    value: 2,
                                },
                                {
                                    label: $t('periodicity.third'),
                                    value: 3,
                                },
                                {
                                    label: $t('periodicity.fourth'),
                                    value: 4,
                                },
                                {
                                    label: $t('periodicity.last'),
                                    value: -1,
                                },
                            ]"
                            @update="
                                (n, v) =>
                                    (periodicity.days =
                                        v && v.length > 0 ? v : null)
                            "
                        />
                    </div>
                    <div class="col">
                        <checkbox-group-field
                            v-model="periodicity.week_days"
                            dense
                            name="week_days"
                            :options="weekDays"
                            @update="
                                (n, v) =>
                                    (periodicity.week_days =
                                        v && v.length > 0 ? v : null)
                            "
                        />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { fieldLabel } from "../../../helpers/fieldLabel";
import { trans } from "laravel-vue-i18n";
import { computed, onMounted, ref, watch } from "vue";
import CheckboxField from "./CheckboxField.vue";
import SelectField from "./SelectField.vue";
import RadioGroupField from "./RadioGroupField.vue";
import CheckboxGroupField from "./CheckboxGroupField.vue";
import { useQuasar, date } from "quasar";

defineOptions({
    name: "PeriodicityField",
});

const $q = useQuasar();

const props = defineProps({
    labelKey: String,
    name: {
        type: String,
        required: true,
    },
    label: {
        type: String,
        default: "periodicidad",
    },
    modelValue: Object,
});

const emits = defineEmits(["update"]);

const hasPeriodicity = ref(false);
const repeatTo = ref(null);
const monthday = ref(null);
const repeatAlways = ref(null);
const periodicity = ref(null);
const weekDays = computed(() => [
    {
        label: trans("periodicity.weekday.sunday"),
        value: 0,
    },
    {
        label: trans("periodicity.weekday.monday"),
        value: 1,
    },
    {
        label: trans("periodicity.weekday.tuesday"),
        value: 2,
    },
    {
        label: trans("periodicity.weekday.wednesday"),
        value: 3,
    },
    {
        label: trans("periodicity.weekday.thursday"),
        value: 4,
    },
    {
        label: trans("periodicity.weekday.friday"),
        value: 5,
    },
    {
        label: trans("periodicity.weekday.saturday"),
        value: 6,
    },
]);
const months = computed(() => [
    {
        label: trans("periodicity.month.january"),
        value: 1,
    },
    {
        label: trans("periodicity.month.february"),
        value: 2,
    },
    {
        label: trans("periodicity.month.march"),
        value: 3,
    },
    {
        label: trans("periodicity.month.april"),
        value: 4,
    },
    {
        label: trans("periodicity.month.may"),
        value: 5,
    },
    {
        label: trans("periodicity.month.june"),
        value: 6,
    },
    {
        label: trans("periodicity.month.july"),
        value: 7,
    },
    {
        label: trans("periodicity.month.august"),
        value: 8,
    },
    {
        label: trans("periodicity.month.september"),
        value: 9,
    },
    {
        label: trans("periodicity.month.october"),
        value: 10,
    },
    {
        label: trans("periodicity.month.november"),
        value: 11,
    },
    {
        label: trans("periodicity.month.december"),
        value: 12,
    },
]);

const days = computed(() => {
    const items = [];
    for (let i = 1; i <= 31; i++) {
        items.push({
            label: i < 10 ? `0${i}` : i,
            value: i,
        });
    }
    items.push({
        label: trans("periodicity.last"),
        value: "last",
    });
    return items;
});

onMounted(() => {
    setDefaultData();
});

const onUpdateField = (name, val) => {
    emits("update", name, val);
};

const initPeriodicity = (data) => {
    periodicity.value = data;
};

watch(repeatTo, (n) => {
    initPeriodicity({
        repeat: n,
        every: null,
        days: null,
        months: null,
        week_days: null,
        month_type: null,
    });
});

watch(repeatAlways, (n) => {
    if (periodicity.value) {
        periodicity.value.every = n;
    }
});

watch(
    periodicity,
    (n) => {
        onUpdateField("periodicity", n);
    },
    {
        deep: true,
    }
);

const setDefaultData = () => {
    if (props.modelValue) {
        hasPeriodicity.value = true;
        let data = props.modelValue;
        periodicity.value = data;
    }
};

const onUpdatePeriodicity = (name, value) => {
    repeatTo.value = null;
    hasPeriodicity.value = value;
    periodicity.value = hasPeriodicity.value
        ? {
              repeat: "day",
              every: null,
              days: null,
              months: null,
              week_days: null,
              month_type: null,
          }
        : null;
};

const onUpdateRepeatTo = (name, value) => {
    repeatTo.value = value;
    monthday.value = null;
    repeatAlways.value = null;
};
const resolvedLabel = computed(() =>
    fieldLabel({
        name: "periodicity",
        label: props.label,
        labelKey: props.labelKey,
    }),
);
</script>
