<template>
    <Head>
        <title>{{ $t("enfoque.meta.title") }}</title>
    </Head>
    <Layout :title="$t('enfoque.layout_title')">
        <div class="row container bg-primary items-center text-white">
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 text-center">
                <img
                    :src="`${$page.props.public_path}images/enfoque/mi enfoque - maria.png`"
                    alt="group-image"
                    :style="{
                        width: Screen.xs ? '60%' : '50%',
                    }"
                />
            </div>
            <div
                class="col-lg-6 col-md-6 col-sm-12 col-xs-12 text-center"
                style="font-size: 18px; line-height: 1.5"
            >
                <p v-html="$t('enfoque.hero.p1')"></p>
                <p v-html="$t('enfoque.hero.p2')"></p>
            </div>
        </div>
        <div class="row container q-my-xl">
            <div class="col text-center">
                <h6 class="text-bold text-lowercase q-pb-md">
                    {{ $t("enfoque.door.title") }}
                </h6>
                <p v-html="$t('enfoque.door.p1')"></p>
                <p v-html="$t('enfoque.door.p2')"></p>
                <p v-html="$t('enfoque.door.p3')"></p>
                <p>{{ $t("enfoque.door.p4") }}</p>
                <p v-html="$t('enfoque.door.p5')"></p>
                <p v-html="$t('enfoque.door.p6')"></p>
                <p v-html="$t('enfoque.door.p7')"></p>
                <p v-html="$t('enfoque.door.p8')"></p>
                <p v-html="$t('enfoque.door.p9')"></p>
                <p v-html="$t('enfoque.door.p10')"></p>
            </div>
        </div>

        <div class="row container bg-primary items-center q-py-xl">
            <div
                class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-white"
            >
                <h6 class="text-lowercase text-white q-mb-md text-bold">
                    {{ $t("enfoque.history.title") }}
                </h6>
                <p>{{ $t("enfoque.history.p1") }}</p>
                <p>{{ $t("enfoque.history.p2") }}</p>
                <p>{{ $t("enfoque.history.p3") }}</p>
                <p v-html="$t('enfoque.history.p4')"></p>
                <p v-html="$t('enfoque.history.p5')"></p>
                <p>{{ $t("enfoque.history.p6") }}</p>
                <p>{{ $t("enfoque.history.p7") }}</p>
                <p>{{ $t("enfoque.history.p8") }}</p>
            </div>
            <div
                class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-center self-end"
            >
                <img
                    :src="`${$page.props.public_path}images/enfoque/enfoque_1.png`"
                    style="width: 80%"
                />
            </div>
        </div>

        <div class="row container bg-primary items-center q-py-xl">
            <div
                class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-center self-end"
            >
                <img
                    :src="`${$page.props.public_path}images/enfoque/enfoque_2.png`"
                    style="width: 80%"
                />
            </div>
            <div
                class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-white"
            >
                <p>{{ $t("enfoque.roots.p1") }}</p>
                <p>{{ $t("enfoque.roots.p2") }}</p>
                <p>{{ $t("enfoque.roots.p3") }}</p>
                <p v-html="$t('enfoque.roots.p4')"></p>
                <p>{{ $t("enfoque.roots.p5") }}</p>
                <p v-html="$t('enfoque.roots.p6')"></p>
                <p v-html="$t('enfoque.roots.p7')"></p>
            </div>
        </div>

        <div class="row container items-center q-py-xl">
            <div
                class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-center self-end"
            >
                <img
                    :src="`${$page.props.public_path}images/enfoque/enfoque_3.png`"
                    style="width: 80%"
                />
            </div>
            <div class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12">
                <h6 class="text-lowercase q-mb-md text-bold">
                    {{ $t("enfoque.feeling.title") }}
                </h6>
                <p>{{ $t("enfoque.feeling.p1") }}</p>
                <p>{{ $t("enfoque.feeling.p2") }}</p>
                <p>{{ $t("enfoque.feeling.p3") }}</p>
                <p v-html="$t('enfoque.feeling.p4')"></p>
                <p>{{ $t("enfoque.feeling.p5") }}</p>
                <p>{{ $t("enfoque.feeling.p6") }}</p>
                <p>{{ $t("enfoque.feeling.p7") }}</p>
                <p v-html="$t('enfoque.feeling.p8')"></p>
                <p v-html="$t('enfoque.feeling.p9')"></p>
            </div>
        </div>

        <div class="row container items-center q-py-xl">
            <div class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12">
                <p>{{ $t("enfoque.map.p1") }}</p>
                <p>{{ $t("enfoque.map.p2") }}</p>
                <p>{{ $t("enfoque.map.p3") }}</p>
                <p>{{ $t("enfoque.map.p4") }}</p>
                <p v-html="$t('enfoque.map.p5')"></p>
                <p>{{ $t("enfoque.map.p6") }}</p>
                <p v-html="$t('enfoque.map.p7')"></p>
                <p>{{ $t("enfoque.map.p8") }}</p>
            </div>
            <div
                class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-center self-end"
            >
                <img
                    :src="`${$page.props.public_path}images/enfoque/enfoque_4.png`"
                    style="width: 80%"
                />
            </div>
        </div>

        <div class="row container bg-primary items-center q-py-xl">
            <div
                class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-white"
            >
                <h6 class="text-lowercase text-bold q-mb-md text-white">
                    {{ $t("enfoque.fight.title") }}
                </h6>
                <p>{{ $t("enfoque.fight.p1") }}</p>
                <p v-html="$t('enfoque.fight.p2')"></p>
                <p>{{ $t("enfoque.fight.p3") }}</p>
                <p>{{ $t("enfoque.fight.p4") }}</p>
                <p v-html="$t('enfoque.fight.p5')"></p>
            </div>
            <div
                class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-center self-end"
            >
                <img
                    :src="`${$page.props.public_path}images/enfoque/enfoque_5.png`"
                    style="width: 80%"
                />
            </div>
        </div>

        <div class="row container bg-primary items-center q-pb-xl">
            <div
                class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-center self-end"
            >
                <img
                    :src="`${$page.props.public_path}images/enfoque/enfoque_6.png`"
                    style="width: 80%"
                />
            </div>
            <div
                class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-white"
            >
                <p v-html="$t('enfoque.mirror.p1')"></p>
                <p>{{ $t("enfoque.mirror.p2") }}</p>
                <p>{{ $t("enfoque.mirror.p3") }}</p>
                <p>{{ $t("enfoque.mirror.p4") }}</p>
                <p v-html="$t('enfoque.mirror.p5')"></p>
                <p>{{ $t("enfoque.mirror.p6") }}</p>
                <p>{{ $t("enfoque.mirror.p7") }}</p>
                <p>{{ $t("enfoque.mirror.p8") }}</p>
                <p v-html="$t('enfoque.mirror.p9')"></p>
            </div>
        </div>

        <div class="row container items-center q-py-xl">
            <div class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12">
                <h6 class="text-bold q-mb-md">
                    {{ $t("enfoque.responsibility.title") }}
                </h6>
                <p>{{ $t("enfoque.responsibility.p1") }}</p>
                <p v-html="$t('enfoque.responsibility.p2')"></p>
                <p>{{ $t("enfoque.responsibility.p3") }}</p>
                <p>{{ $t("enfoque.responsibility.p4") }}</p>
                <p v-html="$t('enfoque.responsibility.p5')"></p>
                <p v-html="$t('enfoque.responsibility.p6')"></p>
            </div>
            <div
                class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-center self-end"
            >
                <img
                    :src="`${$page.props.public_path}images/enfoque/enfoque_7.png`"
                    style="width: 80%"
                />
            </div>
        </div>

        <div class="row container items-center">
            <div
                class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-center self-end"
            >
                <img
                    :src="`${$page.props.public_path}images/enfoque/enfoque_8.png`"
                    style="width: 80%"
                />
            </div>
            <div class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12">
                <p>{{ $t("enfoque.contradiction.p1") }}</p>
                <p>{{ $t("enfoque.contradiction.p2") }}</p>
                <p>{{ $t("enfoque.contradiction.p3") }}</p>
                <p>{{ $t("enfoque.contradiction.p4") }}</p>
                <p>{{ $t("enfoque.contradiction.p5") }}</p>
                <p v-html="$t('enfoque.contradiction.p6')"></p>
                <p v-html="$t('enfoque.contradiction.p7')"></p>
                <p>{{ $t("enfoque.contradiction.p8") }}</p>
                <p>{{ $t("enfoque.contradiction.p9") }}</p>
                <p>{{ $t("enfoque.contradiction.p10") }}</p>
                <p v-html="$t('enfoque.contradiction.p11')"></p>
            </div>
        </div>

        <div class="row container items-center q-py-xl">
            <div class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12">
                <p>{{ $t("enfoque.participation.p1") }}</p>
                <p>{{ $t("enfoque.participation.p2") }}</p>
                <p>{{ $t("enfoque.participation.p3") }}</p>
                <p>{{ $t("enfoque.participation.p4") }}</p>
                <p>{{ $t("enfoque.participation.p5") }}</p>
                <p v-html="$t('enfoque.participation.p6')"></p>
                <p>{{ $t("enfoque.participation.p7") }}</p>
                <p v-html="$t('enfoque.participation.p8')"></p>
                <p>{{ $t("enfoque.participation.p9") }}</p>
                <p>{{ $t("enfoque.participation.p10") }}</p>
                <p>{{ $t("enfoque.participation.p11") }}</p>
                <p>{{ $t("enfoque.participation.p12") }}</p>
                <p v-html="$t('enfoque.participation.p13')"></p>
            </div>
            <div
                class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-center self-end"
            >
                <img
                    :src="`${$page.props.public_path}images/enfoque/enfoque_9.png`"
                    style="width: 80%"
                />
            </div>
        </div>

        <div class="row container bg-primary items-center q-py-xl">
            <div
                class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-white"
            >
                <h6 class="text-bold text-lowercase text-white q-mb-md">
                    {{ $t("enfoque.deprogram.title") }}
                </h6>
                <p>{{ $t("enfoque.deprogram.p1") }}</p>
                <p>{{ $t("enfoque.deprogram.p2") }}</p>
                <p>{{ $t("enfoque.deprogram.p3") }}</p>
                <p v-html="$t('enfoque.deprogram.p4')"></p>
                <p>{{ $t("enfoque.deprogram.p5") }}</p>
            </div>
            <div
                class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-center self-end"
            >
                <img
                    :src="`${$page.props.public_path}images/enfoque/enfoque_10.png`"
                    style="width: 80%"
                />
            </div>
        </div>
        <div class="row container bg-primary items-center q-col-gutter-xl">
            <div
                class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-center self-end"
            >
                <img
                    :src="`${$page.props.public_path}images/enfoque/mi_enfoque_esquema.png`"
                    style="width: 60%; margin-bottom: -8px"
                />
            </div>
            <div
                class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-white"
            >
                <p>{{ $t("enfoque.pillars.p1") }}</p>
                <p>{{ $t("enfoque.pillars.p2") }}</p>
                <p>{{ $t("enfoque.pillars.p3") }}</p>
                <p>{{ $t("enfoque.pillars.p4") }}</p>
                <p>{{ $t("enfoque.pillars.p5") }}</p>
                <p>{{ $t("enfoque.pillars.p6") }}</p>
            </div>
        </div>

        <div
            class="row container items-center q-py-xl"
            style="background-color: #ededed"
        >
            <div class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12">
                <p v-html="$t('enfoque.live.p1')"></p>

                <p v-html="$t('enfoque.live.p2')"></p>
            </div>
            <div
                class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-center self-center"
            >
                <img
                    :src="`${$page.props.public_path}images/enfoque/enfoque_11.png`"
                    style="width: 80%"
                />
            </div>
        </div>

        <div
            class="row container items-center"
            style="background-color: #ededed"
        >
            <div
                class="col-md-5 col-lg-5 col-xl-5 col-sm-12 col-xs-12 text-center self-end"
            >
                <img
                    :src="`${$page.props.public_path}images/enfoque/enfoque_12.png`"
                    style="width: 80%"
                />
            </div>
            <div class="col-md-7 col-lg-7 col-xl-7 col-sm-12 col-xs-12">
                <p>{{ $t("enfoque.experience.p1") }}</p>

                <p v-html="$t('enfoque.experience.p2')"></p>
                <p v-html="$t('enfoque.experience.p3')"></p>
                <p>{{ $t("enfoque.experience.p4") }}</p>
                <p v-html="$t('enfoque.experience.p5')"></p>
                <p>{{ $t("enfoque.experience.p6") }}</p>
                <p v-html="$t('enfoque.experience.p7')"></p>
                <p>{{ $t("enfoque.experience.p8") }}</p>
                <p v-html="$t('enfoque.experience.p9')"></p>
                <p>{{ $t("enfoque.experience.p10") }}</p>
                <p v-html="$t('enfoque.experience.p11')"></p>
                <p>{{ $t("enfoque.experience.p12") }}</p>
            </div>
        </div>

        <div
            class="row container items-center q-pt-xl q-pb-md"
            style="background-color: #ededed"
        >
            <div class="col-md-5 col-lg-5 col-xl-5 col-sm-12 col-xs-12">
                <p>{{ $t("enfoque.cycle.p1") }}</p>

                <p v-html="$t('enfoque.cycle.p2')"></p>
            </div>
            <div
                class="col-md-7 col-lg-7 col-xl-7 col-sm-12 col-xs-12 text-center self-center"
            >
                <img
                    :src="`${$page.props.public_path}images/enfoque/enfoque_14.png`"
                    style="width: 50%"
                />
            </div>
        </div>

        <div
            class="row container items-center"
            style="background-color: #ededed"
        >
            <div
                class="col-md-5 col-lg-5 col-xl-5 col-sm-12 col-xs-12 text-center self-center"
            >
                <img
                    :src="`${$page.props.public_path}images/enfoque/enfoque_13.png`"
                    style="width: 80%"
                />
            </div>
            <div class="col-md-7 col-lg-7 col-xl-7 col-sm-12 col-xs-12">
                <p v-html="$t('enfoque.nonlinear.p1')"></p>

                <p>{{ $t("enfoque.nonlinear.p2") }}</p>
                <p>{{ $t("enfoque.nonlinear.p3") }}</p>
                <p>{{ $t("enfoque.nonlinear.p4") }}</p>
                <p>{{ $t("enfoque.nonlinear.p5") }}</p>
                <p>{{ $t("enfoque.nonlinear.p6") }}</p>
                <p>{{ $t("enfoque.nonlinear.p7") }}</p>
            </div>
        </div>

        <div
            class="row container items-center q-py-xl"
            style="background-color: #ededed"
        >
            <div class="col-md-7 col-lg-7 col-xl-7 col-sm-12 col-xs-12">
                <p v-html="$t('enfoque.autonomy.p1')"></p>

                <p>{{ $t("enfoque.autonomy.p2") }}</p>
                <p>{{ $t("enfoque.autonomy.p3") }}</p>
                <p v-html="$t('enfoque.autonomy.p4')"></p>
                <p v-html="$t('enfoque.autonomy.p5')"></p>
                <p>{{ $t("enfoque.autonomy.p6") }}</p>
                <p>{{ $t("enfoque.autonomy.p7") }}</p>
                <p>{{ $t("enfoque.autonomy.p8") }}</p>
                <p>{{ $t("enfoque.autonomy.p9") }}</p>
                <p>{{ $t("enfoque.autonomy.p10") }}</p>
                <p v-html="$t('enfoque.autonomy.p11')"></p>
            </div>
            <div
                class="col-md-5 col-lg-5 col-xl-5 col-sm-12 col-xs-12 self-end text-center self-end"
            >
                <img
                    :src="`${$page.props.public_path}images/enfoque/enfoque_15.png`"
                    style="width: 80%"
                />
            </div>
        </div>

        <div class="row container items-center q-py-xl bg-primary text-white">
            <div class="col-12 text-center">
                <h6 class="text-lowercase q-mb-md text-white">
                    {{ $t("enfoque.cta.title") }}
                </h6>
                <q-btn
                    rounded
                    color="black"
                    :label="$t('enfoque.cta.btn_consultation')"
                    no-caps
                    class="q-mt-md"
                    href="/consulta_individual"
                >
                    <q-icon name="fa fa-long-arrow-right" class="q-ml-md" />
                </q-btn>
                <br />
                <q-btn
                    rounded
                    color="black"
                    :label="$t('enfoque.cta.btn_workshop')"
                    no-caps
                    class="q-mt-md"
                    href="/taller_online"
                >
                    <q-icon name="fa fa-long-arrow-right" class="q-ml-md" />
                </q-btn>
            </div>
        </div>
    </Layout>
</template>

<script setup>
import { Head } from "@inertiajs/vue3";
import Layout from "../../layouts/MainLayout.vue";
import { Screen } from "quasar";

defineOptions({
    name: "Maria",
});
</script>
<style scoped>
.pilares li {
    margin-top: 10px;
}
</style>
