<template>
    <btn-heart-component
        :tooltips="tooltips"
        :color="color"
        @click="showDialog = true"
        v-if="onlyBtn"
    />
    <q-btn-component
        :label="$t('tienda.comp.wishes')"
        :color="color"
        :flat="false"
        :round="false"
        padding="5px"
        @click="showDialog = true"
        v-else
    />

    <q-dialog v-model="showDialog">
        <q-card>
            <dialog-header-component
                icon="mdi-cards-heart-outline"
                :title="$t('tienda.comp.my_wishes')"
                closable
                @close="showDialog = false"
            />
            <q-card-section>
                <q-list class="q-mt-sm">
                    <q-item>
                        <q-item-section avatar side>
                            <q-img
                                :src="`${$page.props.public_path}images/logo/2.png`"
                                fit
                                width="80px"
                            />
                        </q-item-section>
                        <q-item-section>
                            <q-item-label class="text-bold">
                                {{ $t("tienda.comp.junts") }}
                            </q-item-label>
                            <q-item-label>{{
                                $t("tienda.comp.cash")
                            }}</q-item-label>
                            <q-item-label
                                ><ul class="q-ma-none q-pl-md text-body2">
                                    <li>{{ $t("tienda.comp.initial_payment") }}</li>
                                    <li>
                                        {{ $t("tienda.comp.monthly_payments") }}
                                    </li>
                                </ul></q-item-label
                            >
                        </q-item-section>
                        <q-item-section avatar top>
                            <basket-sale-component
                                :label="$t('tienda.comp.buy')"
                            />
                            <btn-heart-component class="q-mt-lg" />
                        </q-item-section>
                    </q-item>
                </q-list>
            </q-card-section>
        </q-card>
    </q-dialog>
</template>

<script setup>
import { ref } from "vue";
import QBtnComponent from "../../base/QBtnComponent.vue";
import DialogHeaderComponent from "../../base/DialogHeaderComponent.vue";
import BtnHeartComponent from "../../btn/BtnHeartComponent.vue";
import BasketSaleComponent from "../shopping/BasketSaleComponent.vue";
import { Dark } from "quasar";
defineOptions({
    name: "MyWishesComponent",
});

const props = defineProps({
    onlyBtn: Boolean,
    tooltips: String,
    color: {
        type: String,
        default: "black",
    },
});

const showDialog = ref(false);
</script>
