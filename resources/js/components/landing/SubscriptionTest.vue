<template>
    <q-dialog v-model="showDialog" persistent @hide="initDefault">
        <q-card class="bg-custom-blue">
            <dialog-header-component
                closable
                :separator="false"
                @close="showDialog = false"
            />
            <q-card-section class="q-pt-none" style="margin-top: -15px">
                <div v-if="showResults">
                    <p class="text-bold">
                        {{ $t("publicaciones.comp.test.results_title") }}
                    </p>
                    <template
                        v-for="(r, result) in results"
                        :key="`result-${result}`"
                    >
                        <span v-html="answers[r]"></span>
                    </template>
                    <p class="text-bold text-justify">
                        {{ $t("publicaciones.comp.test.analyzed") }}
                    </p>
                </div>
                <q-form ref="formRef" v-else>
                    <p class="text-bold">
                        {{ $t("publicaciones.comp.test.title") }}
                    </p>
                    <p class="text-justify">
                        {{ $t("publicaciones.comp.test.intro") }}
                    </p>
                    <ol class="q-pb-none q-mb-none">
                        <li
                            v-for="(q, question) in questions"
                            :key="`question-${question}`"
                        >
                            <b>{{ q.title }}</b>
                            <q-option-group
                                v-model="model[`question_${question + 1}`]"
                                :options="q.answers"
                                dense
                                class="q-pb-md"
                                :rules="[
                                    (val) =>
                                        !!val ||
                                        $t(
                                            'publicaciones.comp.test.select_option',
                                        ),
                                ]"
                            />
                        </li>
                    </ol>
                </q-form>
            </q-card-section>
            <q-card-actions align="center" class="q-mb-sm">
                <q-btn
                    no-caps
                    color="black"
                    :label="$t('publicaciones.comp.test.see_results')"
                    padding="8px 25px"
                    @click="showResultsIfCorrect"
                    v-if="!showResults"
                >
                </q-btn>
                <q-btn
                    no-caps
                    color="black"
                    :label="$t('publicaciones.comp.test.close')"
                    padding="8px 25px"
                    @click="showDialog = false"
                    v-if="showResults"
                >
                </q-btn>
            </q-card-actions>
        </q-card>
    </q-dialog>
</template>

<script setup>
import { onMounted, ref, watch } from "vue";
import { trans } from "laravel-vue-i18n";
import DialogHeaderComponent from "../base/DialogHeaderComponent.vue";
import { error } from "../../helpers/notifications";
defineOptions({
    name: "SubscriptionTest",
});

const props = defineProps({
    show: {
        type: Boolean,
        default: false,
    },
});

const emits = defineEmits(["hide"]);

const showDialog = ref(false);
const formRef = ref(null);
const model = ref({
    question_1: null,
    question_2: null,
    question_3: null,
    question_4: null,
    question_5: null,
});
const showResults = ref(false);
const results = ref([]);
const answers = ref({
    a: trans("publicaciones.comp.test.result_a"),
    b: trans("publicaciones.comp.test.result_b"),
    c: trans("publicaciones.comp.test.result_c"),
    d: trans("publicaciones.comp.test.result_d"),
});

const questions = [
    {
        title: trans("publicaciones.comp.test.q1"),
        key: "question_1",
        answers: [
            {
                label: trans("publicaciones.comp.test.q1a"),
                value: "a",
            },
            {
                label: trans("publicaciones.comp.test.q1b"),
                value: "b",
            },
            {
                label: trans("publicaciones.comp.test.q1c"),
                value: "c",
            },
            {
                label: trans("publicaciones.comp.test.q1d"),
                value: "d",
            },
        ],
    },
    {
        title: trans("publicaciones.comp.test.q2"),
        key: "question_2",
        answers: [
            {
                label: trans("publicaciones.comp.test.q2a"),
                value: "a",
            },
            {
                label: trans("publicaciones.comp.test.q2b"),
                value: "b",
            },
            {
                label: trans("publicaciones.comp.test.q2c"),
                value: "c",
            },
            {
                label: trans("publicaciones.comp.test.q2d"),
                value: "d",
            },
        ],
    },
    {
        title: trans("publicaciones.comp.test.q3"),
        key: "question_3",
        answers: [
            {
                label: trans("publicaciones.comp.test.q3a"),
                value: "a",
            },
            {
                label: trans("publicaciones.comp.test.q3b"),
                value: "b",
            },
            {
                label: trans("publicaciones.comp.test.q3c"),
                value: "c",
            },
            {
                label: trans("publicaciones.comp.test.q3d"),
                value: "d",
            },
        ],
    },
    {
        title: trans("publicaciones.comp.test.q4"),
        key: "question_4",
        answers: [
            {
                label: trans("publicaciones.comp.test.q4a"),
                value: "a",
            },
            {
                label: trans("publicaciones.comp.test.q4b"),
                value: "b",
            },
            {
                label: trans("publicaciones.comp.test.q4c"),
                value: "c",
            },
            {
                label: trans("publicaciones.comp.test.q4d"),
                value: "d",
            },
        ],
    },
    {
        title: trans("publicaciones.comp.test.q5"),
        key: "question_5",
        answers: [
            {
                label: trans("publicaciones.comp.test.q5a"),
                value: "a",
            },
            {
                label: trans("publicaciones.comp.test.q5b"),
                value: "b",
            },
            {
                label: trans("publicaciones.comp.test.q5c"),
                value: "c",
            },
            {
                label: trans("publicaciones.comp.test.q5d"),
                value: "d",
            },
        ],
    },
];

onMounted(() => {
    showDialog.value = props.show;
});

const initDefault = () => {
    showResults.value = false;
    results.value = [];
    model.value = {
        question_1: null,
        question_2: null,
        question_3: null,
        question_4: null,
        question_5: null,
    };
    emits("hide");
};

watch(
    model,
    (n) => {
        updateResults();
    },
    { deep: true }
);

watch(
    () => props.show,
    (n) => {
        if (n) {
            showDialog.value = true;
        }
    }
);

const updateResults = () => {
    let letters = ["a", "b", "c", "d"];
    let temp = [];
    for (let i = 0; i < letters.length; i++) {
        temp.push({
            name: letters[i],
            value: 0,
        });
    }
    for (let i = 1; i <= 5; i++) {
        let q = model.value[`question_${i}`];
        if (q !== null) temp.find((a) => a.name === q).value++;
    }

    let max = Math.max(...temp.map((t) => t.value));
    results.value = temp.filter((t) => t.value === max).map((r) => r.name);
};

const showResultsIfCorrect = () => {
    let correct = true;
    for (let i = 1; i <= 5; i++) {
        let q = model.value[`question_${i}`];
        if (q === null) {
            correct = false;
            break;
        }
    }
    if (correct) {
        showResults.value = true;
    } else {
        error(trans("publicaciones.comp.test.err_incomplete"));
    }
};
</script>
