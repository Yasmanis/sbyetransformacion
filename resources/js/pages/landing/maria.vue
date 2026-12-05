<template>
    <Head>
        <title>{{ $t("maria.meta.title") }}</title>
        <meta name="description" :content="$t('maria.meta.description')" />
        <meta name="keywords" :content="$t('maria.meta.keywords')" />
    </Head>
    <Layout :title="$t('maria.layout_title')">
        <div class="row container bg-primary items-center text-white">
            <div
                class="col-lg-6 col-md-6 col-sm-12 col-xs-12 text-center"
                :class="{
                    'q-pa-lg': !Screen.xs,
                }"
            >
                <img
                    :src="`${$page.props.public_path}images/team/maria_garriga_dominguez.png`"
                    alt="group-image"
                    style="width: 40%"
                />
            </div>
            <div
                class="col-lg-6 col-md-6 col-sm-12 col-xs-12 text-center"
                style="font-size: 18px; line-height: 1.5"
            >
                <p class="text-bold" v-html="$t('maria.hero.title')"></p>
                <p v-html="$t('maria.hero.text')"></p>
            </div>
        </div>
        <div class="row container q-my-xl">
            <div class="col text-center">
                <p v-html="$t('maria.intro.p1')"></p>
            </div>
        </div>
        <div class="row container bg-primary text-white items-center">
            <div class="col-md-7 col-lg-7 col-xl-7 col-sm-12 col-xs-12 q-my-xl">
                <h6 class="q-mb-md text-lowercase text-white">
                    {{ $t("maria.who.title") }}
                </h6>
                <p v-html="$t('maria.who.p1')"></p>
                <p>{{ $t("maria.who.p2") }}</p>
                <p>{{ $t("maria.who.p3") }}</p>
                <p v-html="$t('maria.who.p4')"></p>
                <p>{{ $t("maria.who.p5") }}</p>
                <p>{{ $t("maria.who.p6") }}</p>
                <p class="text-white">
                    {{ $t("maria.who.p7") }}
                </p>
                <p v-html="$t('maria.who.p8')"></p>
                <p v-html="$t('maria.who.p9')"></p>
                <p>{{ $t("maria.who.p10") }}</p>
            </div>
            <div
                class="col-md-5 col-lg-5 col-xl-5 col-sm-12 col-xs-12 text-center"
                :class="Screen.xs || Screen.sm ? 'q-pb-xl' : null"
            >
                <q-img
                    :src="`${$page.props.public_path}images/maria/portada.png`"
                    :style="{
                        width: Screen.xl ? '40%' : '60%',
                    }"
                />
            </div>
        </div>
        <div class="row container items-center">
            <div
                class="col-md-5 col-lg-5 col-xl-5 col-sm-12 col-xs-12"
                :class="
                    Screen.xs || Screen.sm
                        ? 'text-center q-pt-xl'
                        : 'self-end q-pb-xl'
                "
            >
                <img
                    :src="`${$page.props.public_path}images/others/mariposa_azul_eter.png`"
                    :style="{
                        width: Screen.xl ? '40%' : '60%',
                    }"
                />
            </div>
            <div class="col-md-7 col-lg-7 col-xl-7 col-sm-12 col-xs-12 q-my-xl">
                <h6 class="q-mb-md text-lowercase">
                    {{ $t("maria.story.title") }}
                </h6>
                <p>{{ $t("maria.story.p1") }}</p>
                <p>{{ $t("maria.story.p2") }}</p>
                <p>{{ $t("maria.story.p3") }}</p>
                <p v-html="$t('maria.story.p4')"></p>
                <p>{{ $t("maria.story.p5") }}</p>
                <p>{{ $t("maria.story.p6") }}</p>
                <p>{{ $t("maria.story.p7") }}</p>
                <p>{{ $t("maria.story.p8") }}</p>
                <p>{{ $t("maria.story.p9") }}</p>
            </div>
        </div>
        <div class="row container items-center bg-primary text-white">
            <div class="col-md-7 col-lg-7 col-xl-7 col-sm-12 col-xs-12 q-my-xl">
                <h6
                    class="q-mb-md text-lowercase text-white"
                    v-html="$t('maria.see.title')"
                ></h6>
                <p>{{ $t("maria.see.p1") }}</p>
                <p>{{ $t("maria.see.p2") }}</p>
                <p>{{ $t("maria.see.p3") }}</p>
                <p v-html="$t('maria.see.p4')"></p>
                <p v-html="$t('maria.see.p5')"></p>
                <p>{{ $t("maria.see.p6") }}</p>
                <p>{{ $t("maria.see.p7") }}</p>
                <p>{{ $t("maria.see.p8") }}</p>
                <p>{{ $t("maria.see.p9") }}</p>
                <p v-html="$t('maria.see.p10')"></p>
            </div>
            <div
                class="col-md-5 col-lg-5 col-xl-5 col-sm-12 col-xs-12 text-center self-end"
            >
                <img
                    :src="`${$page.props.public_path}images/maria/maria_3.png`"
                    style="width: 70%"
                />
            </div>
        </div>
        <div class="row container items-center">
            <div
                class="col-md-5 col-lg-5 col-xl-5 col-sm-12 col-xs-12 text-center self-end"
            >
                <img
                    :src="`${$page.props.public_path}images/maria/maria_4.png`"
                    style="width: 90%"
                />
            </div>
            <div class="col-md-7 col-lg-7 col-xl-7 col-sm-12 col-xs-12 q-my-xl">
                <h6 class="q-mb-md text-lowercase text-bold">
                    {{ $t("maria.success.title") }}
                </h6>
                <p>{{ $t("maria.success.p1") }}</p>
                <p>{{ $t("maria.success.p2") }}</p>
                <p>{{ $t("maria.success.p3") }}</p>
                <p>{{ $t("maria.success.p4") }}</p>
                <p v-html="$t('maria.success.p5')"></p>
                <p>{{ $t("maria.success.p6") }}</p>
                <p>{{ $t("maria.success.p7") }}</p>
                <p v-html="$t('maria.success.p8')"></p>
                <p>{{ $t("maria.success.p9") }}</p>
                <p>{{ $t("maria.success.p10") }}</p>
            </div>
        </div>
        <div class="row container bg-primary text-white">
            <div class="col-md-8 col-lg-8 col-xl-8 col-sm-12 col-xs-12 q-my-xl">
                <h6 class="q-mb-md text-lowercase text-bold text-white">
                    {{ $t("maria.need.title") }}
                </h6>
                <p>{{ $t("maria.need.p1") }}</p>
                <p>{{ $t("maria.need.p2") }}</p>
                <p v-html="$t('maria.need.p3')"></p>
                <p>{{ $t("maria.need.p4") }}</p>
                <p>{{ $t("maria.need.p5") }}</p>
                <p>{{ $t("maria.need.p6") }}</p>
                <p>{{ $t("maria.need.p7") }}</p>
                <p>{{ $t("maria.need.p8") }}</p>
                <p v-html="$t('maria.need.p9')"></p>
                <p>{{ $t("maria.need.p10") }}</p>
                <p v-html="$t('maria.need.p11')"></p>
                <p class="text-white" v-html="$t('maria.need.p12')"></p>
                <p>{{ $t("maria.need.p13") }}</p>
                <p>{{ $t("maria.need.p14") }}</p>
            </div>
            <div
                class="col-md-4 col-lg-4 col-xl-4 col-sm-12 col-xs-12 text-center self-end"
            >
                <img
                    :src="`${$page.props.public_path}images/maria/maria_5.png`"
                    style="width: 90%"
                />
            </div>
        </div>

        <div class="row container">
            <div
                class="col-md-4 col-lg-4 col-xl-4 col-sm-12 col-xs-12 text-center self-end"
            >
                <img
                    :src="`${$page.props.public_path}images/maria/maria_6.png`"
                    style="width: 90%"
                />
            </div>
            <div class="col-md-8 col-lg-8 col-xl-8 col-sm-12 col-xs-12 q-my-xl">
                <h6 class="q-mb-md text-lowercase text-bold">
                    {{ $t("maria.bank.title") }}
                </h6>
                <p>{{ $t("maria.bank.p1") }}</p>
                <p>{{ $t("maria.bank.p2") }}</p>
                <p>{{ $t("maria.bank.p3") }}</p>
                <p>{{ $t("maria.bank.p4") }}</p>
                <p>{{ $t("maria.bank.p5") }}</p>
                <p>{{ $t("maria.bank.p6") }}</p>
                <p>{{ $t("maria.bank.p7") }}</p>
                <p>{{ $t("maria.bank.p8") }}</p>
                <p v-html="$t('maria.bank.p9')"></p>
                <p>{{ $t("maria.bank.p10") }}</p>
                <p>{{ $t("maria.bank.p11") }}</p>
                <p v-html="$t('maria.bank.p12')"></p>
            </div>
        </div>

        <div class="row container bg-primary text-white">
            <div class="col-md-8 col-lg-8 col-xl-8 col-sm-12 col-xs-12 q-my-xl">
                <h6 class="q-mb-md text-lowercase text-bold text-white">
                    {{ $t("maria.method.title") }}
                </h6>
                <p v-html="$t('maria.method.p1')"></p>
                <p v-html="$t('maria.method.p2')"></p>
                <p>{{ $t("maria.method.p3") }}</p>
                <p v-html="$t('maria.method.p4')"></p>
                <p>{{ $t("maria.method.p5") }}</p>
                <p>{{ $t("maria.method.p6") }}</p>
                <p v-html="$t('maria.method.p7')"></p>
                <p>{{ $t("maria.method.p8") }}</p>
                <p v-html="$t('maria.method.p9')"></p>
                <p>{{ $t("maria.method.p10") }}</p>
                <p v-html="$t('maria.method.p11')"></p>
                <p>{{ $t("maria.method.p12") }}</p>
                <p>{{ $t("maria.method.p13") }}</p>
                <p v-html="$t('maria.method.p14')"></p>
            </div>
            <div
                class="col-md-4 col-lg-4 col-xl-4 col-sm-12 col-xs-12 text-center self-end"
            >
                <img
                    :src="`${$page.props.public_path}images/maria/maria_7.png`"
                    style="width: 90%"
                />
            </div>
        </div>

        <div class="row container">
            <div
                class="col-md-4 col-lg-4 col-xl-4 col-sm-12 col-xs-12 text-center self-end"
            >
                <img
                    :src="`${$page.props.public_path}images/maria/maria_8.png`"
                    style="width: 90%"
                />
            </div>
            <div class="col-md-8 col-lg-8 col-xl-8 col-sm-12 col-xs-12 q-my-xl">
                <h6 class="q-mb-md text-lowercase text-bold">
                    {{ $t("maria.life.title") }}
                </h6>
                <p>{{ $t("maria.life.p1") }}</p>
                <p>{{ $t("maria.life.p2") }}</p>
                <p class="text-bold">{{ $t("maria.life.p3") }}</p>
                <p>{{ $t("maria.life.p4") }}</p>
                <p>{{ $t("maria.life.p5") }}</p>
                <p>{{ $t("maria.life.p6") }}</p>
                <p>{{ $t("maria.life.p7") }}</p>
                <p>{{ $t("maria.life.p8") }}</p>
                <p>{{ $t("maria.life.p9") }}</p>
                <p>{{ $t("maria.life.p10") }}</p>
                <p>{{ $t("maria.life.p11") }}</p>
                <p>{{ $t("maria.life.p12") }}</p>
                <p v-html="$t('maria.life.p13')"></p>
                <p>{{ $t("maria.life.p14") }}</p>
                <p>{{ $t("maria.life.p15") }}</p>
                <p v-html="$t('maria.life.p16')"></p>
                <p>{{ $t("maria.life.p17") }}</p>
            </div>
        </div>

        <div class="row container bg-primary text-white">
            <div class="col-md-8 col-lg-8 col-xl-8 col-sm-12 col-xs-12 q-my-xl">
                <h6 class="q-mb-md text-lowercase text-bold text-white">
                    {{ $t("maria.awake.title") }}
                </h6>
                <p>{{ $t("maria.awake.p1") }}</p>
                <p>{{ $t("maria.awake.p2") }}</p>
                <p>{{ $t("maria.awake.p3") }}</p>
                <p v-html="$t('maria.awake.p4')"></p>
                <p>{{ $t("maria.awake.p5") }}</p>
                <p>{{ $t("maria.awake.p6") }}</p>
                <p>{{ $t("maria.awake.p7") }}</p>
                <p>{{ $t("maria.awake.p8") }}</p>
                <p v-html="$t('maria.awake.p9')"></p>
                <p>{{ $t("maria.awake.p10") }}</p>
                <p>{{ $t("maria.awake.p11") }}</p>
                <p v-html="$t('maria.awake.p12')"></p>
            </div>
            <div
                class="col-md-4 col-lg-4 col-xl-4 col-sm-12 col-xs-12 text-center self-end"
            >
                <img
                    :src="`${$page.props.public_path}images/others/destello.png`"
                    style="width: 90%"
                />
            </div>
        </div>

        <div class="row container bg-primary text-white">
            <div
                class="col-md-4 col-lg-4 col-xl-4 col-sm-12 col-xs-12 text-center self-end"
            >
                <img
                    :src="`${$page.props.public_path}images/maria/maria_9.png`"
                    style="width: 90%"
                />
            </div>
            <div class="col-md-8 col-lg-8 col-xl-8 col-sm-12 col-xs-12 q-my-xl">
                <h6 class="q-mb-md text-white">
                    {{ $t("maria.after.title") }}
                </h6>
                <p>{{ $t("maria.after.p1") }}</p>
                <p>{{ $t("maria.after.p2") }}</p>
                <p>{{ $t("maria.after.p3") }}</p>
                <p class="text-bold">{{ $t("maria.after.p4") }}</p>
                <p>{{ $t("maria.after.p5") }}</p>
                <p v-html="$t('maria.after.p6')"></p>
                <p v-html="$t('maria.after.p7')"></p>
                <p v-html="$t('maria.after.p8')"></p>
                <p v-html="$t('maria.after.p9')"></p>
                <p>{{ $t("maria.after.p10") }}</p>
                <p v-html="$t('maria.after.p11')"></p>
                <p>{{ $t("maria.after.p12") }}</p>
                <p v-html="$t('maria.after.p13')"></p>
            </div>
        </div>
        <div class="row container text-center">
            <div class="col q-my-xl">
                <h6 class="q-mb-md text-lowercase">
                    {{ $t("maria.cta.title") }}
                </h6>
                <p>{{ $t("maria.cta.p1") }}</p>
                <q-btn
                    rounded
                    color="black"
                    :label="$t('maria.cta.btn')"
                    no-caps
                    class="q-mt-md"
                    href="/mi_enfoque"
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
<style scope>
.bg-mariposas {
    background-image: url("../../../../public/images/others/cambio-transformacion.png");
    background-repeat: no-repeat;
    background-size: contain;
}
</style>
