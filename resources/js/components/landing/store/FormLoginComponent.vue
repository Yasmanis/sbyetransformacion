<template>
    <p class="text-center text-white">
        {{ $t("tienda.comp.already_client") }}
    </p>
    <q-form ref="formLogin" greedy class="q-gutter-md">
        <q-card flat>
            <q-card-section class="q-gutter-sm">
                <text-field
                    :label="$t('tienda.comp.form.email_lower')"
                    name="email"
                    :model-value="form.email"
                    type="email"
                    :error="errors.email !== undefined"
                    :error-message="errors.email"
                    :rules="[
                        (val) =>
                            !!val || $t('tienda.comp.form.email_required'),
                        (val, rules) =>
                            rules.email(val) ||
                            $t('tienda.comp.form.invalid_email'),
                    ]"
                    @keydown.enter.prevent="authenticate"
                    @update="onUpdate"
                />
                <text-field
                    :label="$t('tienda.comp.form.password')"
                    name="password"
                    type="password"
                    :model-value="form.password"
                    :error="errors.password !== undefined"
                    :error-message="errors.password"
                    :rules="[
                        (val) =>
                            (val && val.length > 0) ||
                            $t('tienda.comp.form.password_required'),
                    ]"
                    @keydown.enter.prevent="authenticate"
                    @update="onUpdate"
                    v-if="!lostPassword"
                />
                <checkbox-field
                    name="rememberme"
                    :model-value="form.rememberme"
                    :label="$t('tienda.comp.form.remember_password')"
                    class="q-pl-none q-ml-none q-mt-md"
                    @update="onUpdate"
                    v-if="!lostPassword"
                />
            </q-card-section>
            <q-card-section class="text-center">
                <q-btn
                    :label="
                        lostPassword
                            ? $t('tienda.comp.form.password_change')
                            : $t('tienda.comp.form.login')
                    "
                    color="black"
                    @click="authenticate"
                />
            </q-card-section>
            <q-card-section class="text-center">
                <q-item-label
                    class="text-primary cursor-pointer"
                    @click="lostPassword = !lostPassword"
                    >{{
                        lostPassword
                            ? $t("tienda.comp.form.back_to_login")
                            : $t("tienda.comp.form.forgot_password")
                    }}</q-item-label
                >
            </q-card-section>
        </q-card>
    </q-form>
</template>

<script setup>
import { ref, computed, watch } from "vue";
import TextField from "../../form/input/TextField.vue";
import CheckboxField from "../../form/input/CheckboxField.vue";
import { usePage } from "@inertiajs/vue3";
import { errorValidation } from "../../../helpers/notifications";
import { login, getPassword } from "../../../services/auth";

defineOptions({
    name: "FormLoginComponent",
});

const props = defineProps({
    showPaymentOnLogin: Boolean,
});

const lostPassword = ref(false);
const formLogin = ref(null);

const form = ref({
    email: null,
    password: null,
    rememberme: false,
});

watch(lostPassword, (n) => {
    form.value = {
        email: null,
        password: null,
        rememberme: false,
    };
    formLogin.value.resetValidation();
});

const errors = computed(() => {
    return usePage().props.errors;
});

const onUpdate = (name, val) => {
    form.value[name] = val;
};

const authenticate = async () => {
    formLogin.value.validate().then(async (success) => {
        if (success) {
            let { email, password, rememberme } = form.value;
            if (lostPassword.value) {
                getPassword(email);
            } else {
                login(email, password, rememberme, props.showPaymentOnLogin);
            }
        } else {
            errorValidation();
        }
    });
};
</script>
