<template>
    <q-btn-component
        :label="$t('tienda.comp.all_info')"
        class="full-width"
        :flat="false"
        :round="false"
        :color="Dark.isActive ? 'primary' : ''"
        square
        @click="showInformation"
        v-if="btn"
    />
    <q-item-label
        class="text-primary cursor-pointer"
        @click="showInformation"
        v-else
    >
        {{ $t("tienda.comp.see_all_info") }}
    </q-item-label>

    <q-dialog v-model="showDialog" @hide="onHide">
        <q-card style="width: 1000px; max-width: 90vw">
            <dialog-header-component
                icon="mdi-information-outline"
                :title="$t('tienda.comp.product_info')"
                closable
                @close="showDialog = false"
            />
            <q-card-section>
                <q-list>
                    <q-item>
                        <q-item-section avatar top>
                            <q-img
                                :src="`${$page.props.public_path}${
                                    product.image_path?.substring(1) ??
                                    'images/logo/2.png'
                                }`"
                                width="150px"
                            />
                        </q-item-section>
                        <q-item-section>
                            <q-item>
                                <q-item-section>
                                    <q-item-label
                                        class="text-bold text-center text-h5 q-mb-md"
                                    >
                                        {{ product.name }}
                                    </q-item-label>
                                    <span v-html="product.description"></span>
                                </q-item-section>
                            </q-item>
                            <q-item class="no-padding">
                                <q-item-section>
                                    <q-expansion-item
                                        group="somegroup"
                                        expand-separator
                                        v-for="(
                                            obj, indexObj
                                        ) in product.subtitles"
                                        :key="`subtitle-${indexObj}`"
                                        :label="obj.name"
                                    >
                                        <q-card>
                                            <q-card-section>
                                                <span
                                                    v-html="obj.description"
                                                ></span>
                                            </q-card-section>
                                        </q-card>
                                    </q-expansion-item>
                                </q-item-section>
                            </q-item>
                            <q-item style="padding: 0">
                                <q-item-section avatar class="text-bold">
                                    {{ $t("tienda.comp.price") }}
                                </q-item-section>
                                <q-item-section
                                    avatar
                                    class="text-bold"
                                    v-if="currentOffer"
                                >
                                    <q-item-label>
                                        {{ product.final_price }} €
                                    </q-item-label>
                                </q-item-section>
                                <q-item-section
                                    avatar
                                    class="text-bold"
                                    :class="
                                        currentOffer
                                            ? 'text-strike text-grey-6'
                                            : null
                                    "
                                >
                                    <q-item-label>
                                        {{ product.price }} €
                                    </q-item-label>
                                </q-item-section>
                                <q-item-section></q-item-section>
                                <q-item-section avatar v-if="!currentOffer">
                                    <q-btn
                                        :label="$t('tienda.comp.buy')"
                                        :color="
                                            Dark.isActive ? 'primary' : 'black'
                                        "
                                        :disable="
                                            products
                                                .map((p) => p.id)
                                                .includes(product.id)
                                        "
                                        @click="
                                            {
                                                emits('add-product');
                                                showDialog = false;
                                            }
                                        "
                                    />
                                </q-item-section>
                            </q-item>
                            <q-item style="padding: 0" v-if="currentOffer">
                                <q-item-section
                                    class="bg-grey-3"
                                    avatar
                                    style="width: 50px !important"
                                >
                                    <span class="rotate-270">{{
                                        $t("tienda.comp.offer")
                                    }}</span>
                                </q-item-section>
                                <q-item-section>
                                    <offers-component
                                        v-for="o in [currentOffer]"
                                        :key="`offer-${o.id}`"
                                        :object="o"
                                        :product="product"
                                    />
                                </q-item-section>
                            </q-item>
                            <q-item
                                style="padding: 0"
                                class="q-mt-xs"
                                v-if="currentDiscount"
                            >
                                <q-item-section
                                    class="bg-grey-3"
                                    avatar
                                    style="width: 50px !important"
                                >
                                    <span
                                        class="rotate-270"
                                        style="margin-left: -15px"
                                        >{{ $t("tienda.comp.discount") }}</span
                                    >
                                </q-item-section>
                                <q-item-section>
                                    <discount-component
                                        v-for="o in [currentDiscount]"
                                        :key="`discount-${o.id}`"
                                        :object="o"
                                        :product="product"
                                    />
                                </q-item-section>
                            </q-item>
                        </q-item-section>
                    </q-item>
                    <q-item>
                        <q-item-section
                            avatar
                            style="min-width: 160px"
                        ></q-item-section>
                        <q-item-section>
                            <q-item-label class="text-bold">{{
                                $t("tienda.comp.user_reviews")
                            }}</q-item-label>
                        </q-item-section>
                    </q-item>
                    <q-item style="padding-top: 0px">
                        <q-item-section avatar style="min-width: 160px" />
                        <q-item-section>
                            <q-list dense bordered>
                                <q-item style="padding: 3px 3px !important">
                                    <q-item-section
                                        avatar
                                        class="q-pr-md bg-grey-2 q-pa-sm"
                                    >
                                        <q-item-label class="q-mt-sm">{{
                                            $t("tienda.comp.review.name")
                                        }}</q-item-label>
                                        <q-item-label>{{
                                            $t("tienda.comp.review.country")
                                        }}</q-item-label>
                                        <q-item-label
                                            ><q-icon
                                                name="check"
                                                color="primary"
                                                size="sm"
                                            />{{
                                                $t(
                                                    "tienda.comp.review.verified",
                                                )
                                            }}</q-item-label
                                        >
                                    </q-item-section>
                                    <q-item-section class="q-pa-sm">
                                        <q-item-label>
                                            <q-rating
                                                v-model="rating"
                                                color="primary"
                                                icon="star_border"
                                                icon-selected="star"
                                                style="margin-top: -3px"
                                            />
                                            <b class="q-ml-sm -q-mt-xs">{{
                                                $t("tienda.comp.review.title")
                                            }}</b>
                                        </q-item-label>
                                        <q-item-label>
                                            {{
                                                $t("tienda.comp.review.line1")
                                            }}
                                        </q-item-label>
                                        <q-item-label>
                                            {{
                                                $t("tienda.comp.review.line2")
                                            }}
                                        </q-item-label>
                                        <q-item-label>
                                            {{
                                                $t("tienda.comp.review.line3")
                                            }}
                                        </q-item-label>
                                        <q-item-label style="margin-top: -5px">
                                            <q-item dense style="padding: 0">
                                                <q-item-section avatar>
                                                    {{
                                                        $t(
                                                            "tienda.comp.review.helpful",
                                                        )
                                                    }}
                                                </q-item-section>
                                                <q-item-section avatar>
                                                    <q-btn
                                                        :label="
                                                            $t(
                                                                'tienda.comp.review.yes',
                                                            )
                                                        "
                                                        color="black"
                                                        no-caps
                                                    />
                                                </q-item-section>
                                                <q-item-section avatar>
                                                    <q-btn
                                                        :label="
                                                            $t(
                                                                'tienda.comp.review.no',
                                                            )
                                                        "
                                                        color="black"
                                                        no-caps
                                                    />
                                                </q-item-section>
                                                <q-item-section />
                                                <q-item-section avatar>
                                                    <q-btn
                                                        icon="mdi-emoticon-excited-outline"
                                                        flat
                                                    />
                                                </q-item-section>
                                            </q-item>
                                        </q-item-label>
                                    </q-item-section>
                                </q-item>
                            </q-list>
                        </q-item-section>
                    </q-item>
                </q-list>
            </q-card-section>
        </q-card>
    </q-dialog>
</template>

<script setup>
import { computed, ref } from "vue";
import DialogHeaderComponent from "../../base/DialogHeaderComponent.vue";
import QBtnComponent from "../../base/QBtnComponent.vue";
import OffersComponent from "./components/offers/OffersComponent.vue";
import DiscountComponent from "./components/offers/DiscountComponent.vue";
import { usePage } from "@inertiajs/vue3";
import { Dark, openURL } from "quasar";
import { products } from "../../../services/shopping";

defineOptions({
    name: "ProductInformation",
});

const props = defineProps({
    product: Object,
    btn: {
        type: Boolean,
        default: true,
    },
});

const emits = defineEmits(["add-product"]);

const rating = ref(0);
const showDialog = ref(false);
const tab = ref(null);

const onHide = () => {
    usePage().props.errors = {};
};

const showInformation = () => {
    if (props.product.information_to_landing) {
        openURL("/liberacion_emocional", undefined);
    } else {
        showDialog.value = true;
    }
};

const currentOffer = computed(() => {
    return props.product.active_offer;
});

const currentDiscount = computed(() => {
    return props.product.active_discount;
});
</script>
