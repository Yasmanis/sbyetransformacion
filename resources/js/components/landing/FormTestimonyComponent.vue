<template>
    <div class="col-lg-12 p-4 mt-4" id="form-testimony">
        <q-card
            class="my-card rounded bg-primary shadow-4"
            :class="showForm ? 'bg-company' : 'text-center'"
        >
            <q-card-section>
                <p class="text-white" style="font-size: 18px">
                    <b>{{ $t("publicaciones.comp.testimony.question") }}</b>
                </p>
                <p class="text-white">
                    {{ $t("publicaciones.comp.testimony.intro1") }}
                </p>
                <p class="text-white">
                    {{ $t("publicaciones.comp.testimony.intro2") }}
                </p>
                <p class="text-white">
                    {{ $t("publicaciones.comp.testimony.intro3") }}
                </p>
                <p class="text-white">
                    {{ $t("publicaciones.comp.testimony.intro4") }}
                </p>
                <q-form
                    ref="formRef"
                    class="form-testimony"
                    greedy
                    v-if="showForm"
                >
                    <div class="row">
                        <div
                            class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 q-mt-md"
                        >
                            <q-input
                                v-model="form.name_to_show"
                                name="name_to_show"
                                :placeholder="
                                    $t(
                                        'publicaciones.comp.testimony.name_placeholder',
                                    )
                                "
                                required
                                dense
                                rounded
                                outlined
                                bg-color="white"
                                hide-bottom-space
                            />
                        </div>
                        <div
                            class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 q-mt-md text-white"
                        >
                            <q-checkbox
                                v-model="form.anonimous"
                                color="white"
                                checked-icon="mdi-circle"
                                unchecked-icon="mdi-circle-outline"
                                class="checkbox-white"
                                dense
                                :label="
                                    $t(
                                        'publicaciones.comp.testimony.anonymous_label',
                                    )
                                "
                            />
                        </div>
                        <div
                            class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 q-mt-md"
                        >
                            <i
                                class="mdi mdi-asterisk text-red"
                                style="margin-left: 173px"
                                v-if="!form.title"
                            />
                            <q-input
                                v-model="form.title"
                                name="title"
                                :placeholder="
                                    $t(
                                        'publicaciones.comp.testimony.title_placeholder',
                                    )
                                "
                                dense
                                rounded
                                outlined
                                :rules="[
                                    (val) =>
                                        !!val ||
                                        $t('publicaciones.comp.required'),
                                ]"
                                bg-color="white"
                                hide-bottom-space
                            />
                        </div>
                        <div
                            class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 q-mt-md"
                        >
                            <span class="text-white">{{
                                $t("publicaciones.comp.testimony.two_ways")
                            }}</span>
                        </div>
                        <div
                            class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 q-mt-md text-white"
                        >
                            <q-checkbox
                                v-model="form.testimonyTextCheck"
                                color="white"
                                checked-icon="mdi-circle"
                                unchecked-icon="mdi-circle-outline"
                                dense
                                class="checkbox-white"
                                :label="
                                    $t(
                                        'publicaciones.comp.testimony.write_label',
                                    )
                                "
                            />
                        </div>
                        <div
                            class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 q-mt-md"
                            v-if="form.testimonyTextCheck"
                        >
                            <i
                                class="mdi mdi-asterisk text-red img-aster-testimony"
                                v-if="!form.testimonyText"
                            />
                            <q-input
                                type="textarea"
                                v-model="form.testimonyText"
                                :placeholder="
                                    $t(
                                        'publicaciones.comp.testimony.text_placeholder',
                                    )
                                "
                                name="testimonyText"
                                required
                                dense
                                rounded
                                outlined
                                bg-color="white"
                                :rules="[
                                    (val) =>
                                        !!val ||
                                        $t('publicaciones.comp.required'),
                                ]"
                                hide-bottom-space
                            >
                            </q-input>
                        </div>
                        <div
                            class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 q-mt-md text-white"
                        >
                            <q-checkbox
                                v-model="form.testimonyVideoCheck"
                                color="white"
                                class="checkbox-white"
                                checked-icon="mdi-circle"
                                unchecked-icon="mdi-circle-outline"
                                dense
                                :label="
                                    $t(
                                        'publicaciones.comp.testimony.video_label',
                                    )
                                "
                                @update:model-value="onChangeTestimonyType"
                            />
                            <br />
                            <q-btn
                                icon="logout"
                                class="rotate-270"
                                flat
                                size="xl"
                                rounded
                                padding="5px"
                                @click="fileRef.pickFiles()"
                                v-if="
                                    form.testimonyVideoCheck &&
                                    !form.testimonyVideo
                                "
                            />
                            <q-file
                                style="display: none"
                                v-model="form.testimonyVideo"
                                accept="video/*"
                                ref="fileRef"
                                @rejected="onRejected"
                            ></q-file>
                            <q-item
                                class="q-ma-none"
                                style="padding: 0"
                                v-if="form.testimonyVideo"
                            >
                                <q-item-section
                                    avatar
                                    class="q-pa-none"
                                    style="min-width: 30px"
                                >
                                    <btn-delete-component
                                        color="white"
                                        @click="form.testimonyVideo = null"
                                    />
                                </q-item-section>
                                <q-item-section class="text-white">
                                    <q-item-label>{{
                                        form.testimonyVideo.name
                                    }}</q-item-label>
                                </q-item-section>
                            </q-item>
                        </div>
                        <div
                            class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 q-mt-md text-white"
                        >
                            <q-checkbox
                                v-model="form.amazonImgAttach"
                                color="white"
                                class="checkbox-white"
                                checked-icon="mdi-circle"
                                unchecked-icon="mdi-circle-outline"
                                dense
                                :label="
                                    $t(
                                        'publicaciones.comp.testimony.amazon_label',
                                    )
                                "
                                @update:model-value="onChangeTestimonyType"
                            />
                            <br />
                            <q-btn
                                icon="mdi-image"
                                flat
                                size="xl"
                                rounded
                                padding="5px"
                                @click="fileAmazonImg.pickFiles()"
                                v-if="form.amazonImgAttach && !form.amazonImg"
                            />
                            <q-file
                                style="display: none"
                                v-model="form.amazonImg"
                                accept="image/*"
                                ref="fileAmazonImg"
                                @rejected="onRejected"
                            ></q-file>
                            <q-item
                                class="q-ma-none"
                                style="padding: 0"
                                v-if="form.amazonImg"
                            >
                                <q-item-section
                                    avatar
                                    class="q-pa-none"
                                    style="min-width: 30px"
                                >
                                    <btn-delete-component
                                        color="white"
                                        @click="form.amazonImg = null"
                                    />
                                </q-item-section>
                                <q-item-section class="text-white">
                                    <q-item-label>{{
                                        form.amazonImg.name
                                    }}</q-item-label>
                                </q-item-section>
                            </q-item>
                        </div>
                        <div
                            class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 q-mt-md"
                        >
                            <span class="text-white">{{
                                $t(
                                    "publicaciones.comp.testimony.select_volume",
                                )
                            }}</span>
                            <div class="q-gutter-sm text-white">
                                <q-radio
                                    v-model="form.book_volume"
                                    val="tomo_1"
                                    :label="
                                        $t(
                                            'publicaciones.comp.testimony.volume_1',
                                        )
                                    "
                                    color="white"
                                    class="checkbox-white"
                                    checked-icon="mdi-circle"
                                    unchecked-icon="mdi-circle-outline"
                                    dense
                                />
                                <q-radio
                                    v-model="form.book_volume"
                                    val="tomo_2"
                                    :label="
                                        $t(
                                            'publicaciones.comp.testimony.volume_2',
                                        )
                                    "
                                    color="white"
                                    class="checkbox-white"
                                    checked-icon="mdi-circle"
                                    unchecked-icon="mdi-circle-outline"
                                    dense
                                />
                                <q-radio
                                    v-model="form.book_volume"
                                    val="tomo_3"
                                    :label="
                                        $t(
                                            'publicaciones.comp.testimony.volume_3',
                                        )
                                    "
                                    color="white"
                                    class="checkbox-white"
                                    checked-icon="mdi-circle"
                                    unchecked-icon="mdi-circle-outline"
                                    dense
                                />
                            </div>
                        </div>

                        <div
                            class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 q-mt-md"
                        >
                            <span class="text-white">{{
                                $t("publicaciones.comp.testimony.need_help")
                            }}</span>
                        </div>
                        <div
                            class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 q-mt-md text-white"
                        >
                            <q-checkbox
                                v-model="form.sendAdmMsg"
                                color="white"
                                class="checkbox-white"
                                checked-icon="mdi-circle"
                                unchecked-icon="mdi-circle-outline"
                                dense
                                :label="
                                    $t(
                                        'publicaciones.comp.testimony.contact_admin',
                                    )
                                "
                            />
                        </div>
                        <div
                            class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 q-mt-md"
                            v-if="form.sendAdmMsg"
                        >
                            <i
                                class="mdi mdi-asterisk text-red img-aster-adm-msg"
                                v-if="!form.msg_to_admin"
                            />
                            <q-input
                                type="textarea"
                                v-model="form.msg_to_admin"
                                :placeholder="
                                    $t('publicaciones.comp.message')
                                "
                                name="msg_to_admin"
                                required
                                dense
                                rounded
                                outlined
                                bg-color="white"
                                :rules="[
                                    (val) =>
                                        !!val ||
                                        $t('publicaciones.comp.required'),
                                ]"
                                hide-bottom-space
                            >
                            </q-input>
                        </div>
                    </div>
                    <p class="text-white q-mt-md">
                        {{ $t("publicaciones.comp.testimony.legal") }}
                    </p>
                    <q-btn
                        rounded
                        color="black"
                        :label="$t('publicaciones.comp.testimony.publish')"
                        no-caps
                        icon="mdi-upload"
                        class="q-mt-md q-ml-xs"
                        @click="onSubmit"
                    />
                    <q-btn
                        rounded
                        color="black"
                        :label="$t('publicaciones.comp.testimony.cancel')"
                        no-caps
                        class="q-mt-md q-ml-xs"
                        icon="mdi-window-close"
                        @click="onCancel"
                    />
                </q-form>
            </q-card-section>

            <q-btn
                ref="btnShowForm"
                :label="$t('publicaciones.comp.testimony.show_form')"
                rounded
                color="black"
                no-caps
                class="q-mb-md"
                @click="checkAuth"
                v-if="!showForm"
            />
        </q-card>
    </div>

    <confirm-component
        :show="confirm"
        width="500px"
        title=""
        iconHeader=""
        :question="$t('publicaciones.comp.testimony.confirm_question')"
        :message="confirmMessage"
        @ok="submit"
        @hide="confirm = false"
    />
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import { useForm, usePage } from "@inertiajs/vue3";
import { trans } from "laravel-vue-i18n";
import { errorValidation, error } from "../../helpers/notifications";
import BtnDeleteComponent from "../btn/BtnDeleteComponent.vue";
import ConfirmComponent from "../base/ConfirmComponent.vue";
import { useQuasar } from "quasar";

defineOptions({
    name: "FormTestimonyComponent",
});

const props = defineProps({
    category: Object,
});
const $q = useQuasar();

const screen = computed(() => {
    return $q.screen;
});

const showForm = ref(false);
const confirm = ref(false);
const fileAmazonImg = ref(null);
const fileRef = ref(null);
const btnShowForm = ref(null);
const formRef = ref(null);

const form = useForm({
    name_to_show: null,
    anonimous: false,
    title: null,
    testimonyTextCheck: false,
    testimonyVideoCheck: false,
    amazonImgAttach: false,
    amazonImg: null,
    testimonyText: null,
    testimonyVideo: null,
    sendAdmMsg: false,
    msg_to_admin: null,
    book_volume: null,
});

const options = ref([
    {
        label: trans("publicaciones.comp.testimony.volume_1"),
        value: "tomo_1",
    },
    {
        label: trans("publicaciones.comp.testimony.volume_2"),
        value: "tomo_2",
    },
    {
        label: trans("publicaciones.comp.testimony.volume_3"),
        value: "tomo_3",
    },
]);

const confirmMessage = computed(() => {
    return `${trans(
        "publicaciones.comp.testimony.confirm_message",
    )} <img src='${
        usePage().props.public_path
    }images/icon/smile-2.png' width='20px' style='position: absolute; margin-top: 2px' />`;
});

onMounted(() => {
    const hash = window.location.hash;
    if (hash && hash === "#form-testimony") {
        btnShowForm.value.click();
    }
});

const onChangeTestimonyType = (val) => {
    if (!val) {
        form.testimonyVideo = null;
    }
};

const onCancel = () => {
    form.reset();
    showForm.value = false;
};

const onRejected = () => {
    error(trans("publicaciones.comp.testimony.err_file"));
};

const checkAuth = () => {
    if (usePage().props.auth) {
        showForm.value = true;
    } else {
        $q.notify({
            position: "top-right",
            timeout: 0,
            multiLine: true,
            textColor: "black",
            color: "white",
            badgeTextColor: "dark",
            classes: "bg-custom-blue",
            type: "info",
            message: trans("publicaciones.comp.testimony.notify_login"),
            html: true,
            actions: [
                {
                    icon: "mdi-close-circle-outline",
                    color: "black",
                    handler: () => {
                        /* ... */
                    },
                },
            ],
        });
    }
};

const onSubmit = () => {
    formRef.value.validate().then((success) => {
        if (success) {
            if (
                !form.testimonyVideo &&
                (form.testimonyText === null ||
                    form.testimonyText.trim() === "")
            ) {
                error(
                    trans("publicaciones.comp.testimony.err_type"),
                );
            } else if (!form.book_volume) {
                error(
                    trans("publicaciones.comp.testimony.err_volume"),
                );
            } else if (form.anonimous) {
                confirm.value = true;
            } else {
                const volumes = usePage().props?.auth?.user?.book_volumes;
                if (volumes && volumes.includes(form.book_volume)) {
                    submit();
                } else {
                    error(
                        trans(
                            "publicaciones.comp.testimony.err_not_registered",
                        ),
                    );
                }
            }
        } else {
            errorValidation();
        }
    });
};

const submit = () => {
    form.post("/admin/testimony/store-from-publications", {
        onSuccess: () => {
            form.reset();
            confirm.value = false;
            $q.dialog({
                title: trans("publicaciones.comp.testimony.info_title"),
                message: trans(
                    "publicaciones.comp.testimony.info_message",
                ),
                ok: {
                    flat: true,
                },
            });
        },
    });
};
</script>
<style>
.img-aster-testimony {
    margin-top: 5px !important;
    margin-left: 98px;
    z-index: 9;
}

.img-aster-adm-msg {
    margin-top: 5px !important;
    margin-left: 82px;
    z-index: 9;
}
</style>
