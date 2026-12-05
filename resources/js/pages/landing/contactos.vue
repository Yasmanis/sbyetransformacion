<template>
    <Head>
        <title>{{ $t("contacto.meta.title") }}</title>
        <meta
            name="description"
            :content="$t('contacto.meta.description')"
        />
        <meta
            name="keywords"
            :content="$t('contacto.meta.keywords')"
        />
    </Head>
    <Layout :title="$t('contacto.layout_title')">
        <div class="row container bg-primary items-center q-pa-md">
            <div class="col-xs-12 col-sm-12 col-lg-5 col-md-5 text-center">
                <img
                    :src="`${$page.props.public_path}images/team/maria-contacto.png`"
                    style="width: 80%"
                />
            </div>
            <div class="col-xs-12 col-sm-12 col-lg-7 col-md-7">
                <h6 class="text-lowercase text-white q-mb-md">
                    {{ $t("contacto.heading") }}
                </h6>
                <div class="column self-center">
                    <p class="text-white">
                        {{ $t("contacto.intro") }}
                    </p>
                    <p class="text-white">
                        {{ $t("contacto.response") }}
                    </p>

                    <q-form ref="formRef" class="custom-check" greedy>
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <i
                                    class="mdi mdi-asterisk text-red"
                                    style="margin-left: 75px"
                                    v-if="!form.name"
                                />
                                <q-input
                                    v-model="form.name"
                                    name="name"
                                    :placeholder="$t('contacto.form.name')"
                                    required
                                    dense
                                    rounded
                                    outlined
                                    bg-color="white"
                                    :class="!screen.xs ? 'q-mr-xs' : ''"
                                    :rules="[
                                        (val) =>
                                            !!val || $t('contacto.form.required'),
                                    ]"
                                    :readonly="user !== null"
                                    :disable="user !== null"
                                    hide-bottom-space
                                />
                            </div>
                            <div
                                class="col-lg-6 col-md-6 col-sm-6 col-xs-12"
                                :class="screen.xs ? 'q-mt-md' : ''"
                            >
                                <i
                                    class="mdi mdi-asterisk text-red"
                                    style="margin-left: 88px"
                                    v-if="!form.surname"
                                />
                                <q-input
                                    v-model="form.surname"
                                    type="text"
                                    name="surname"
                                    :placeholder="$t('contacto.form.surname')"
                                    required
                                    dense
                                    rounded
                                    outlined
                                    bg-color="white"
                                    :class="!screen.xs ? 'q-ml-xs' : ''"
                                    :rules="[
                                        (val) =>
                                            !!val || $t('contacto.form.required'),
                                    ]"
                                    :readonly="user !== null"
                                    :disable="user !== null"
                                    hide-bottom-space
                                />
                            </div>
                            <div
                                class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 q-mt-md"
                            >
                                <i
                                    class="mdi mdi-asterisk text-red"
                                    style="margin-left: 58px"
                                    v-if="!form.email"
                                />
                                <q-input
                                    v-model="form.email"
                                    name="email"
                                    :placeholder="$t('contacto.form.email')"
                                    required
                                    dense
                                    rounded
                                    outlined
                                    bg-color="white"
                                    :rules="[
                                        (val) =>
                                            !!val || $t('contacto.form.required'),
                                        (val, rules) =>
                                            !!rules.email(val) ||
                                            $t('contacto.form.invalid_email'),
                                    ]"
                                    :readonly="user !== null"
                                    :disable="user !== null"
                                    hide-bottom-space
                                />
                            </div>
                            <div
                                class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 q-mt-md"
                            >
                                <i
                                    class="mdi mdi-asterisk text-red"
                                    style="margin-left: 158px"
                                    v-if="!form.msg_title"
                                />
                                <q-input
                                    v-model="form.msg_title"
                                    type="text"
                                    name="msg_title"
                                    :placeholder="$t('contacto.form.msg_title')"
                                    required
                                    dense
                                    rounded
                                    outlined
                                    bg-color="white"
                                    :rules="[
                                        (val) =>
                                            !!val || $t('contacto.form.required'),
                                    ]"
                                    hide-bottom-space
                                />
                            </div>
                            <div
                                class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 q-mt-md"
                            >
                                <i
                                    class="mdi mdi-asterisk text-red img-aster-msg"
                                    v-if="!form.message"
                                />
                                <q-input
                                    type="textarea"
                                    v-model="form.message"
                                    :placeholder="$t('contacto.form.message')"
                                    name="message"
                                    required
                                    dense
                                    rounded
                                    outlined
                                    bg-color="white"
                                    :rules="[
                                        (val) =>
                                            !!val || $t('contacto.form.required'),
                                    ]"
                                    hide-bottom-space
                                >
                                </q-input>
                                <div class="column items-end">
                                    <q-btn
                                        :icon="`img:${$page.props.public_path}images/icon/clipper.png`"
                                        dense
                                        flat
                                        @click="fileRef.pickFiles()"
                                        style="
                                            margin-top: -52px;
                                            margin-right: 10px;
                                        "
                                    />
                                </div>
                            </div>
                            <div
                                class="col-xs-11 col-sm-11 col-md-11 col-lg-11 col-xl-11 q-mt-md text-white"
                            >
                                <q-checkbox
                                    v-model="contactPrivateArea"
                                    class="text-white checkbox-white"
                                    checked-icon="mdi-circle"
                                    unchecked-icon="mdi-circle-outline"
                                    dense
                                    :label="$t('contacto.form.private_area_label')"
                                />
                                <div v-if="contactPrivateArea">
                                    <p
                                        class="text-bold q-mt-xs"
                                        style="
                                            padding-left: 30px;
                                            margin-bottom: -10px !important;
                                        "
                                    >
                                        {{ $t("contacto.form.validate_purchase") }}
                                    </p>
                                    <ul
                                        style="
                                            margin-left: 20px !important;
                                            margin-bottom: 0;
                                        "
                                    >
                                        <li>
                                            {{
                                                $t(
                                                    "contacto.form.purchase_date",
                                                )
                                            }}
                                        </li>
                                        <li>
                                            {{
                                                $t(
                                                    "contacto.form.amazon_ticket",
                                                )
                                            }}
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div
                                class="col-xs-1 col-sm-1 col-md-1 col-lg-1 col-xl-1 text-right q-mt-lg"
                            >
                                <div class="column items-end">
                                    <q-icon
                                        :name="`img:${$page.props.public_path}images/icon/info.png`"
                                    >
                                        <q-tooltip
                                            anchor="center right"
                                            self="center left"
                                            class="bg-white text-black"
                                            style="
                                                width: 260px;
                                                font-size: 13px;
                                            "
                                        >
                                            <p v-html="$t('contacto.tooltip')"></p>
                                        </q-tooltip>
                                    </q-icon>
                                </div>
                            </div>
                            <div
                                class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 q-mt-md"
                                v-if="contactPrivateArea"
                            >
                                <i
                                    class="mdi mdi-asterisk text-red"
                                    style="margin-left: 225px"
                                    v-if="!form.book_date"
                                />
                                <q-input
                                    v-model="form.book_date"
                                    :type="book_date"
                                    name="book_date"
                                    :placeholder="
                                        $t('contacto.form.book_date')
                                    "
                                    required
                                    dense
                                    rounded
                                    outlined
                                    bg-color="white"
                                    @focus="onFocusDate"
                                    @blur="onBlurDate"
                                    :rules="[
                                        (val) =>
                                            !!val || $t('contacto.form.required'),
                                    ]"
                                    hide-bottom-space
                                />
                            </div>
                            <div
                                class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 q-mt-md"
                                v-if="contactPrivateArea"
                            >
                                <i
                                    class="mdi mdi-asterisk text-red"
                                    style="margin-left: 58px"
                                    v-if="!form.ticket"
                                />
                                <q-file
                                    v-model="form.ticket"
                                    ref="fileTicket"
                                    name="ticket"
                                    dense
                                    rounded
                                    outlined
                                    :label="
                                        form.ticket
                                            ? null
                                            : $t('contacto.form.ticket')
                                    "
                                    bg-color="white"
                                    :input-style="{ 'margin-top': '-10px' }"
                                    required
                                    :rules="[
                                        (val) =>
                                            !!val || $t('contacto.form.required'),
                                    ]"
                                    hide-bottom-space
                                    accept="image/*, .pdf"
                                    @rejected="onRejected"
                                >
                                    <template v-slot:append>
                                        <q-btn
                                            flat
                                            dense
                                            rounded
                                            icon="mdi-file-image-outline"
                                            @click="showExplorerTicket"
                                        /> </template
                                ></q-file>
                            </div>
                            <div
                                class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 q-mt-md"
                            >
                                <q-checkbox
                                    v-model="iAmNot"
                                    class="text-white checkbox-white"
                                    checked-icon="mdi-circle"
                                    unchecked-icon="mdi-circle-outline"
                                    :label="$t('contacto.form.not_me')"
                                    dense
                                />
                            </div>
                            <div
                                class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 q-mt-md"
                                v-if="iAmNot"
                            >
                                <i
                                    class="mdi mdi-asterisk text-red"
                                    style="margin-left: 485px"
                                    v-if="!form.other_people"
                                />
                                <q-input
                                    v-model="form.other_people"
                                    type="text"
                                    name="other_people"
                                    :placeholder="
                                        $t('contacto.form.other_people')
                                    "
                                    dense
                                    rounded
                                    outlined
                                    bg-color="white"
                                    required
                                    :rules="[
                                        (val) =>
                                            !!val || $t('contacto.form.required'),
                                    ]"
                                    hide-bottom-space
                                />
                            </div>
                            <div
                                class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 q-mt-md text-white"
                            >
                                <q-checkbox
                                    v-model="form.privated"
                                    class="text-white checkbox-white"
                                    checked-icon="mdi-circle"
                                    unchecked-icon="mdi-circle-outline"
                                    dense
                                >
                                    {{ $t("contacto.form.agree_prefix") }}
                                    <span style="text-decoration: underline">
                                        <legal-contracting
                                            :title="
                                                $t(
                                                    'contacto.form.legal_conditions',
                                                )
                                            "
                                            :text="
                                                $t(
                                                    'contacto.form.legal_conditions',
                                                )
                                            "
                                            key-name="legal"
                                            :show-tip="false"
                                        />
                                    </span>

                                    {{ $t("contacto.form.and") }}
                                    <span style="text-decoration: underline">
                                        <legal-contracting
                                            :title="
                                                $t(
                                                    'contacto.form.privacy_policy',
                                                )
                                            "
                                            :text="
                                                $t(
                                                    'contacto.form.privacy_policy',
                                                )
                                            "
                                            key-name="private"
                                            :show-tip="false"
                                        />
                                    </span>
                                </q-checkbox>
                            </div>
                        </div>
                        <div
                            class="row q-pt-md"
                            v-if="form.attachments?.length > 0"
                        >
                            <q-list dense>
                                <q-item class="q-ma-none" style="padding: 0">
                                    <q-item-section
                                        avatar
                                        class="q-pa-none"
                                        style="min-width: 30px"
                                        v-if="form.attachments?.length > 1"
                                    >
                                        <q-btn
                                            flat
                                            icon="fa fa-times-circle"
                                            color="red"
                                            padding="0"
                                            @click="form.attachments = null"
                                        >
                                            <q-tooltip>{{
                                                $t(
                                                    "contacto.form.remove_all",
                                                )
                                            }}</q-tooltip>
                                        </q-btn>
                                    </q-item-section>
                                    <q-item-section class="text-white">
                                        <q-item-label>{{
                                            $t("contacto.form.attachments")
                                        }}</q-item-label>
                                    </q-item-section>
                                </q-item>
                                <q-separator color="white"></q-separator>
                                <q-item
                                    v-for="(f, index) in form.attachments"
                                    :key="`attachment_${index}`"
                                    class="q-ma-none"
                                    style="padding: 0"
                                >
                                    <q-item-section
                                        avatar
                                        class="q-pa-none"
                                        style="min-width: 30px"
                                    >
                                        <q-btn
                                            flat
                                            icon="fa fa-times-circle"
                                            color="red"
                                            padding="0"
                                            @click="
                                                fileRef.removeAtIndex(index)
                                            "
                                        >
                                            <q-tooltip>{{
                                                $t(
                                                    "contacto.form.remove_one",
                                                )
                                            }}</q-tooltip>
                                        </q-btn>
                                    </q-item-section>
                                    <q-item-section class="text-white">
                                        <q-item-label>{{
                                            f.name
                                        }}</q-item-label>
                                    </q-item-section>
                                </q-item>
                            </q-list>
                        </div>
                        <q-file
                            ref="fileRef"
                            v-model="form.attachments"
                            multiple
                            class="hidden"
                        />
                        <p class="text-white q-mt-md">
                            {{ $t("contacto.form.confirm") }}
                        </p>
                        <q-btn
                            rounded
                            color="black"
                            :label="$t('contacto.form.submit')"
                            no-caps
                            :disabled="sending"
                            :loading="sending"
                            class="q-mt-md"
                            @click="onSubmit"
                        >
                            <q-icon
                                name="fa fa-long-arrow-right"
                                class="q-ml-md"
                            />
                        </q-btn>
                    </q-form>
                </div>
            </div>
        </div>
    </Layout>
</template>

<script setup>
import Layout from "../../layouts/MainLayout.vue";
import { ref, watch, computed, onMounted } from "vue";
import { useForm, usePage, Link, Head } from "@inertiajs/vue3";
import { useQuasar } from "quasar";
import { trans } from "laravel-vue-i18n";
import { error, errorValidation } from "../../helpers/notifications.js";
import LegalContracting from "../../components/others/LegalContracting.vue";
import ConfirmComponent from "../../components/base/ConfirmComponent.vue";
defineOptions({
    name: "Contactos",
});

const $q = useQuasar();

const screen = computed(() => {
    return $q.screen;
});

const fileRef = ref(null);
const fileTicket = ref(null);

const formRef = ref(null);
const page = usePage();
const contactPrivateArea = ref(false);
const iAmNot = ref(false);
const sending = ref(false);
const form = useForm({
    name: null,
    surname: null,
    email: null,
    book_date: null,
    msg_title: null,
    message: null,
    other_people: null,
    attachments: null,
    ticket: null,
    privated: false,
});
const user = ref(null);

const openTiket = ref(false);

const book_date = ref("text");

onMounted(() => {
    user.value = usePage().props.auth?.user ?? null;
    if (user.value) {
        form.name = user.value.name;
        form.surname = user.value.surname;
        form.email = user.value.email;
    }

    let di = page.props.dialog_info;
    if (di) {
        $q.dialog({
            component: ConfirmComponent,
            componentProps: di,
        });
    }
});

watch(contactPrivateArea, (n, o) => {
    form.reset("book_date");
});

watch(iAmNot, (n, o) => {
    form.reset("other_people");
});

const onFocusDate = () => {
    book_date.value = "date";
};

const onBlurDate = () => {
    book_date.value = form.book_date ? "date" : "text";
};

const onRejected = () => {
    error(trans("contacto.errors.file_type"));
};

const showExplorerTicket = () => {
    openTiket.value = true;
    fileTicket.value.pickFiles();
};

const onSubmit = () => {
    formRef.value.validate().then((success) => {
        if (success) {
            if (!form.privated) {
                error(trans("contacto.errors.legal"));
            } else {
                sending.value = true;
                form.post("/contacts/store", {
                    preserveScroll: true,
                    onSuccess: () => {
                        sending.value = false;
                        iAmNot.value = false;
                        contactPrivateArea.value = false;
                        book_date.value = "text";
                        form.reset();
                        formRef.value.reset();
                        if (user.value) {
                            form.name = user.value.name;
                            form.surname = user.value.surname;
                            form.email = user.value.email;
                        }
                    },
                    onError: () => {
                        sending.value = false;
                    },
                });
            }
        } else {
            errorValidation();
        }
    });
};
</script>
<style scope>
.mdi-asterisk {
    opacity: 0.8;
    position: absolute;
    font-size: 12px;
    z-index: 9;
    margin-top: 5px;
}

.img-aster-msg {
    margin-top: 5px !important;
    margin-left: 83px;
    z-index: 9;
}

.q-field__messages {
    font-size: 14px;
}
</style>
