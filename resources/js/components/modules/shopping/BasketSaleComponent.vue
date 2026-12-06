<template>
    <template v-if="showBtn">
        <q-btn-component
            :label="label"
            :round="false"
            :flat="false"
            :class="class"
            padding="5px 10px"
            @click="showDialog = true"
            v-if="label"
        /><q-btn-component
            icon="mdi-basket-plus-outline"
            :tooltips="$t('tienda.comp.buy_again')"
            :class="class"
            @click="showDialog = true"
            v-else
        />
    </template>
    <q-dialog
        v-model="showDialog"
        @before-show="onBeforeShow"
        @hide="emits('hide')"
    >
        <q-card style="width: 800px; max-width: 90vw">
            <dialog-header-component
                icon="mdi-basket"
                :title="`${$t('tienda.comp.basket_title')} (${
                    products.length
                } ${
                    products.length > 1
                        ? $t('tienda.comp.products')
                        : $t('tienda.comp.product')
                })`"
                closable
                @close="showDialog = false"
            />
            <q-card-section style="max-height: 60vh" class="scroll">
                <q-stepper
                    flat
                    v-model="step"
                    header-nav
                    ref="stepper"
                    color="primary"
                    header-class="custom-stepper-header"
                    animated
                >
                    <q-step
                        :name="1"
                        :title="$t('tienda.comp.basket_title')"
                        icon="mdi-basket"
                        :done="step > 1"
                        :header-nav="step > 1"
                        style="padding: 5px"
                    >
                        <products
                            :object="products[0]"
                            v-if="products.length === 1"
                        />
                        <q-list dense separator v-else>
                            <q-expansion-item
                                v-for="(p, index) in products"
                                :key="`product-${p.id}`"
                                group="somegroup"
                                icon="shopping_cart_checkout"
                                :label="p.name"
                                :default-opened="index === 0"
                                header-class="text-primary"
                            >
                                <q-card>
                                    <q-card-section>
                                        <products :object="p" />
                                    </q-card-section>
                                </q-card>
                            </q-expansion-item>
                        </q-list>

                        <q-item>
                            <btn-delete-component
                                :tooltips="$t('tienda.comp.empty_basket_tip')"
                                @click="
                                    () => {
                                        products = [];
                                        showDialog = false;
                                    }
                                "
                                v-if="products.length > 0"
                            />
                            <btn-shoppin-car-component
                                @click="showDialog = false"
                            />
                        </q-item>
                    </q-step>

                    <q-step
                        :name="3"
                        :title="$t('tienda.comp.step_payment')"
                        icon="mdi-currency-eur"
                        :done="step > 2"
                        :header-nav="step > 3"
                    >
                        <payment
                            @change-billing="
                                (billing) => (currentBilling = billing)
                            "
                        />
                    </q-step>

                    <q-step
                        :name="4"
                        :title="$t('tienda.comp.step_confirmation')"
                        icon="mdi-file-check-outline"
                        :header-nav="step > 4"
                    >
                        <confirmation
                            @accepted="(val) => (accepted = val)"
                            :billing-information="currentBilling"
                        />
                    </q-step>
                </q-stepper>
            </q-card-section>
            <q-card-actions align="right">
                <q-btn
                    v-if="step > 1"
                    flat
                    color="black"
                    @click="stepper.previous()"
                    :label="$t('tienda.comp.previous')"
                    class="q-ml-sm"
                />
                <q-btn
                    @click="createPayment"
                    color="black"
                    :label="$t('tienda.comp.pay')"
                    v-if="step === 4"
                />
                <q-btn
                    @click="onStepChange"
                    color="black"
                    :label="$t('tienda.comp.next')"
                    v-else
                />
            </q-card-actions>
        </q-card>
    </q-dialog>
</template>

<script setup>
import { onMounted, ref, watch } from "vue";
import QBtnComponent from "../../base/QBtnComponent.vue";
import DialogHeaderComponent from "../../base/DialogHeaderComponent.vue";
import BtnDeleteComponent from "../../btn/BtnDeleteComponent.vue";
import BtnShoppinCarComponent from "../../btn/BtnShoppinCarComponent.vue";
import Payment from "./components/Payment.vue";
import Confirmation from "./components/Confirmation.vue";
import Products from "./components/Products.vue";
import {
    products,
    currentPaymentMethod,
    subtotalAmount,
} from "../../../services/shopping";
import { error } from "../../../helpers/notifications";
import { trans } from "laravel-vue-i18n";
import { Loading } from "quasar";
import axios from "axios";

defineOptions({
    name: "StepperPage",
});

const props = defineProps({
    label: String,
    class: String,
    show: Boolean,
    showBtn: {
        type: Boolean,
        default: true,
    },
});

const emits = defineEmits(["hide"]);

const showDialog = ref(false);
const step = ref(1);
const stepper = ref(null);
const accepted = ref(false);
const currentBilling = ref(null);

onMounted(() => {
    showDialog.value = props.show;
});

watch(
    () => props.show,
    (n) => {
        showDialog.value = n;
    },
);

const onStepChange = () => {
    if (step.value === 3) {
        if (!currentPaymentMethod.value) {
            error(trans("tienda.comp.err_payment_method"));
            return;
        }
        //  else if (!currentBilling.value) {
        //     error("debe especificar la direccion de facturacion");
        //     return;
        // }
        else {
            stepper.value.next();
        }
    } else {
        stepper.value.next();
    }
};

const onBeforeShow = () => {
    step.value = 1;
    currentPaymentMethod.value = null;
    currentBilling.value = null;
};

const createPayment = async () => {
    if (!accepted.value) {
        error(trans("tienda.comp.err_legal"));
    } else {
        Loading.show();
        try {
            const response = await axios.post("/payments/store", {
                method: currentPaymentMethod.value,
                information: currentBilling.value,
                products: products.value,
                amount: subtotalAmount.value,
            });
            if (response.data.id) {
                const approveLink = response.data.links.find(
                    (link) => link.rel === "approve",
                );
                if (approveLink) {
                    window.location.href = approveLink.href;
                }
            }
        } catch (err) {
            error(
                `${trans("tienda.comp.err_create_payment")} ${
                    err.response?.data?.error || err.message
                }`,
            );
        } finally {
            Loading.hide();
        }
    }
};
</script>
<style>
.q-stepper__step-inner {
    padding: 10px 20px !important;
}
</style>
