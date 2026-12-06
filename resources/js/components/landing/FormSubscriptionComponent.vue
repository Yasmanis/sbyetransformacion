<template>
    <div class="col-lg-12" id="form-testimony">
        <q-card flat class="my-card bg-primary">
            <q-card-section class="q-pa-none">
                <q-form ref="formRef" greedy>
                    <div class="row">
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
                                :placeholder="$t('publicaciones.comp.email')"
                                required
                                dense
                                rounded
                                outlined
                                bg-color="white"
                                :rules="[
                                    (val) =>
                                        !!val ||
                                        $t('publicaciones.comp.required'),
                                    (val, rules) =>
                                        !!rules.email(val) ||
                                        $t('publicaciones.comp.invalid_email'),
                                ]"
                                hide-bottom-space
                            />
                        </div>
                        <div
                            class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 q-mt-md text-white"
                        >
                            <i
                                class="mdi mdi-asterisk text-red"
                                style="margin-left: 75px"
                                v-if="!form.name"
                            />
                            <q-input
                                v-model="form.name"
                                name="name"
                                :placeholder="$t('publicaciones.comp.name')"
                                required
                                dense
                                rounded
                                outlined
                                bg-color="white"
                                :class="!screen.xs ? 'q-mr-xs' : ''"
                                :rules="[
                                    (val) =>
                                        !!val ||
                                        $t('publicaciones.comp.required'),
                                ]"
                                hide-bottom-space
                            />
                        </div>
                        <div
                            class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 q-mt-md"
                        >
                            <i
                                class="mdi mdi-asterisk text-red"
                                style="margin-left: 88px"
                                v-if="!form.surname"
                            />
                            <q-input
                                v-model="form.surname"
                                name="surname"
                                :placeholder="$t('publicaciones.comp.surname')"
                                required
                                dense
                                rounded
                                outlined
                                bg-color="white"
                                :class="!screen.xs ? 'q-mr-xs' : ''"
                                :rules="[
                                    (val) =>
                                        !!val ||
                                        $t('publicaciones.comp.required'),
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
                                <small
                                    >{{
                                        $t(
                                            "publicaciones.comp.subscription.legal_prefix",
                                        )
                                    }}
                                    <Link
                                        href="/legal"
                                        class="text-white"
                                        style="text-decoration: underline"
                                        >{{
                                            $t(
                                                "publicaciones.comp.subscription.legal_conditions",
                                            )
                                        }}</Link
                                    >
                                    {{
                                        $t(
                                            "publicaciones.comp.subscription.legal_and",
                                        )
                                    }}
                                    <Link
                                        href="/private"
                                        class="text-white"
                                        style="text-decoration: underline"
                                        >{{
                                            $t(
                                                "publicaciones.comp.subscription.privacy_policy",
                                            )
                                        }}</Link
                                    ></small
                                >
                            </q-checkbox>
                        </div>
                        <div
                            class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 q-mt-md"
                        >
                            <small>
                                {{
                                    $t(
                                        "publicaciones.comp.subscription.cancel_note",
                                    )
                                }}
                            </small>
                        </div>
                        <div
                            class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 q-mt-md"
                        >
                            <div class="recaptcha-container">
                                <vue3-recaptcha
                                    :sitekey="google_key"
                                    @verify="
                                        (response) =>
                                            (recaptchaResponse = response)
                                    "
                                    @expire="recaptchaResponse = null"
                                ></vue3-recaptcha>
                            </div>
                        </div>
                    </div>
                </q-form>
            </q-card-section>
            <q-card-actions class="q-px-none">
                <q-btn
                    :label="$t('publicaciones.comp.subscription.submit')"
                    rounded
                    color="black"
                    no-caps
                    class="q-mb-md"
                    padding="10px"
                    @click="onSubmit"
                />
            </q-card-actions>
        </q-card>
    </div>

    <subscription-test :show="showTest" @hide="showTest = false" />
</template>

<script setup>
import { ref, computed } from "vue";
import { useForm, Link } from "@inertiajs/vue3";
import { trans } from "laravel-vue-i18n";
import { errorValidation, error, error500 } from "../../helpers/notifications";
import { useQuasar, Notify } from "quasar";
import SubscriptionTest from "./SubscriptionTest.vue";
import Vue3Recaptcha from "vue3-recaptcha2";

defineOptions({
    name: "FormSubscriptionComponent",
});

const props = defineProps({
    category: Object,
});
const $q = useQuasar();

const screen = computed(() => {
    return $q.screen;
});

const showTest = ref(false);
const formRef = ref(null);
const recaptchaResponse = ref(null);
const form = useForm({
    email: null,
    name: null,
    surname: null,
    privated: false,
});

const google_key = import.meta.env.VITE_GOOGLE_CAPTCHA;

const onSubmit = () => {
    formRef.value.validate().then((success) => {
        if (success) {
            if (!form.privated) {
                error(
                    trans("publicaciones.comp.subscription.err_legal"),
                );
            } else if (!recaptchaResponse.value) {
                error(
                    trans("publicaciones.comp.subscription.err_recaptcha"),
                );
            } else {
                submit();
            }
        } else {
            errorValidation();
        }
    });
};

const submit = () => {
    form.post("/subscribe", {
        onSuccess: (response) => {
            let d = response.props.object;
            if (
                typeof d === "string" &&
                d.indexOf("duplicate_parameter") !== -1
            ) {
                error(
                    trans("publicaciones.comp.subscription.err_duplicate"),
                );
            } else {
                Notify.create({
                    message: trans(
                        "publicaciones.comp.subscription.success",
                    ),
                    position: "top-right",
                    timeout: 0,
                    textColor: "black",
                    classes: "bg-custom-blue",
                    type: "info",
                    actions: [
                        {
                            icon: "close",
                            color: "black",
                            handler: () => {
                                // Acción al cerrar la notificación
                            },
                        },
                    ],
                });
                form.reset();
                formRef.value.reset();
                showTest.value = true;
            }
        },
        onError: (errors) => {
            error500();
        },
    });
};
</script>
<style>
.mdi-asterisk {
    opacity: 0.8;
    position: absolute;
    font-size: 12px;
    z-index: 9;
    margin-top: 5px;
}

.recaptcha-container {
    width: 100%;
}
</style>
