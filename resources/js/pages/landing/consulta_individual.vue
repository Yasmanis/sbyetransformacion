<template>
    <Layout :title="$t('consulta.layout_title')">
        <div class="row container bg-primary items-center text-white">
            <div
                class="col-lg-6 col-md-6 col-sm-12 col-xs-12 text-center"
                :class="{
                    'q-pa-lg': !Screen.xs,
                }"
            >
                <img
                    :src="`${$page.props.public_path}images/team/maria-consulta-individual.png`"
                    alt="group-image"
                    style="width: 40%"
                />
            </div>
            <div
                class="col-lg-6 col-md-6 col-sm-12 col-xs-12 text-center"
                style="font-size: 18px; line-height: 1.5"
            >
                <p v-html="$t('consulta.hero.p1')"></p>
                <p v-html="$t('consulta.hero.p2')"></p>
            </div>
        </div>
        <div class="column text-center q-py-xl container">
            <p class="text-lowercase text-bold" style="font-size: 18px">
                {{ $t("consulta.what.title") }}
            </p>
            <p>{{ $t("consulta.what.p1") }}</p>
            <p>{{ $t("consulta.what.p2") }}</p>
            <p v-html="$t('consulta.what.p3')"></p>
            <p v-html="$t('consulta.what.p4')"></p>
        </div>
        <div class="row container bg-primary text-white q-py-xl">
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                <h6 class="text-lowercase text-bold text-white q-mb-md">
                    {{ $t("consulta.how.title") }}
                </h6>
                <p style="font-size: 17px" v-html="$t('consulta.how.p1')"></p>
                <p>{{ $t("consulta.how.p2") }}</p>
                <p>{{ $t("consulta.how.p3") }}</p>
                <p>{{ $t("consulta.how.p4") }}</p>
                <p v-html="$t('consulta.how.p5')"></p>
                <p>{{ $t("consulta.how.p6") }}</p>
            </div>
            <div
                class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-center self-end"
            >
                <img
                    :src="`${$page.props.public_path}images/consulta/consulta_1.png`"
                    style="width: 80%"
                />
            </div>
        </div>
        <div class="row container bg-primary text-white">
            <div
                class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-center self-center"
            >
                <img
                    :src="`${$page.props.public_path}images/consulta/consulta_2.png`"
                    style="width: 60%"
                />
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                <p style="font-size: 17px" v-html="$t('consulta.clock.p1')"></p>
                <p>{{ $t("consulta.clock.p2") }}</p>
                <p>{{ $t("consulta.clock.p3") }}</p>
                <p>{{ $t("consulta.clock.p4") }}</p>
                <p v-html="$t('consulta.clock.p5')"></p>
            </div>
        </div>
        <div class="row container bg-primary text-white q-py-xl">
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                <p style="font-size: 17px" v-html="$t('consulta.report.p1')"></p>
                <p>{{ $t("consulta.report.p2") }}</p>
                <p>{{ $t("consulta.report.p3") }}</p>
                <p v-html="$t('consulta.report.p4')"></p>
                <p>{{ $t("consulta.report.p5") }}</p>
                <p>{{ $t("consulta.report.p6") }}</p>
                <p>{{ $t("consulta.report.p7") }}</p>
            </div>
            <div
                class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-center self-center"
            >
                <img
                    :src="`${$page.props.public_path}images/consulta/consulta_3.png`"
                    style="width: 60%"
                />
            </div>
        </div>
        <div class="row container bg-primary text-white">
            <div
                class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-center self-end"
            >
                <img
                    :src="`${$page.props.public_path}images/consulta/consulta_4.png`"
                    style="width: 80%"
                />
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                <p style="font-size: 17px" v-html="$t('consulta.support.p1')"></p>
                <p>{{ $t("consulta.support.p2") }}</p>
                <p>{{ $t("consulta.support.p3") }}</p>
                <p>{{ $t("consulta.support.p4") }}</p>
                <p v-html="$t('consulta.support.p5')"></p>
                <p v-html="$t('consulta.support.p6')"></p>
            </div>
        </div>
        <div class="row container bg-primary text-white q-py-xl">
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                <p style="font-size: 17px" v-html="$t('consulta.release.p1')"></p>
                <p>{{ $t("consulta.release.p2") }}</p>
                <p>{{ $t("consulta.release.p3") }}</p>
                <p v-html="$t('consulta.release.p4')"></p>
                <p>{{ $t("consulta.release.p5") }}</p>
                <p>{{ $t("consulta.release.p6") }}</p>
                <p>{{ $t("consulta.release.p7") }}</p>
                <p v-html="$t('consulta.release.p8')"></p>
                <p>{{ $t("consulta.release.p9") }}</p>
                <p>{{ $t("consulta.release.p10") }}</p>
            </div>
            <div
                class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-center self-end"
            >
                <img
                    :src="`${$page.props.public_path}images/consulta/consulta_5.png`"
                    style="width: 80%"
                />
            </div>
        </div>

        <div class="row container bg-primary text-white">
            <div
                class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-center self-end"
            >
                <img
                    :src="`${$page.props.public_path}images/consulta/consulta_6.png`"
                    style="width: 80%"
                />
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                <p style="font-size: 17px" v-html="$t('consulta.life.p1')"></p>
                <p>{{ $t("consulta.life.p2") }}</p>
                <p>{{ $t("consulta.life.p3") }}</p>
                <p>{{ $t("consulta.life.p4") }}</p>
                <p>{{ $t("consulta.life.p5") }}</p>
                <p>{{ $t("consulta.life.p6") }}</p>
                <p v-html="$t('consulta.life.p7')"></p>
                <p>{{ $t("consulta.life.p8") }}</p>
                <p>{{ $t("consulta.life.p9") }}</p>
                <p>{{ $t("consulta.life.p10") }}</p>
                <p>{{ $t("consulta.life.p11") }}</p>
                <p>{{ $t("consulta.life.p12") }}</p>
                <p>{{ $t("consulta.life.p13") }}</p>
                <p v-html="$t('consulta.life.p14')"></p>
            </div>
        </div>
        <div class="row container bg-primary text-white q-py-xl">
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                <p style="font-size: 17px" v-html="$t('consulta.guide.p1')"></p>
                <p>{{ $t("consulta.guide.p2") }}</p>
                <p v-html="$t('consulta.guide.p3')"></p>
                <p>{{ $t("consulta.guide.p4") }}</p>
                <p>{{ $t("consulta.guide.p5") }}</p>
                <p>{{ $t("consulta.guide.p6") }}</p>
                <p>{{ $t("consulta.guide.p7") }}</p>
                <p>{{ $t("consulta.guide.p8") }}</p>
                <p>{{ $t("consulta.guide.p9") }}</p>
                <p>{{ $t("consulta.guide.p10") }}</p>
                <p>{{ $t("consulta.guide.p11") }}</p>
                <p>{{ $t("consulta.guide.p12") }}</p>
                <p>{{ $t("consulta.guide.p13") }}</p>
                <p v-html="$t('consulta.guide.p14')"></p>
                <p>{{ $t("consulta.guide.p15") }}</p>
            </div>
            <div
                class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-center self-end"
            >
                <img
                    :src="`${$page.props.public_path}images/consulta/consulta_7.png`"
                    style="width: 80%"
                />
            </div>
        </div>
        <div class="row container bg-primary text-white q-py-xl">
            <div
                class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-center self-end"
            >
                <img
                    :src="`${$page.props.public_path}images/consulta/consulta_8.png`"
                    style="width: 80%"
                />
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                <p style="font-size: 17px" v-html="$t('consulta.period.p1')"></p>
                <p>{{ $t("consulta.period.p2") }}</p>
                <p>{{ $t("consulta.period.p3") }}</p>
                <p v-html="$t('consulta.period.p4')"></p>
                <p>{{ $t("consulta.period.p5") }}</p>
                <p>{{ $t("consulta.period.p6") }}</p>
                <p>{{ $t("consulta.period.p7") }}</p>
                <p>{{ $t("consulta.period.p8") }}</p>
                <p>{{ $t("consulta.period.p9") }}</p>
            </div>
        </div>
        <div class="row container bg-primary text-white q-pb-xl">
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                <p style="font-size: 17px" v-html="$t('consulta.walk.p1')"></p>
                <p>{{ $t("consulta.walk.p2") }}</p>
                <p>{{ $t("consulta.walk.p3") }}</p>
                <p>{{ $t("consulta.walk.p4") }}</p>
                <p>{{ $t("consulta.walk.p5") }}</p>
                <p>{{ $t("consulta.walk.p6") }}</p>
                <p>{{ $t("consulta.walk.p7") }}</p>
                <p v-html="$t('consulta.walk.p8')"></p>
                <p>{{ $t("consulta.walk.p9") }}</p>
                <p>{{ $t("consulta.walk.p10") }}</p>
                <p v-html="$t('consulta.walk.p11')"></p>
                <p>{{ $t("consulta.walk.p12") }}</p>
                <p>{{ $t("consulta.walk.p13") }}</p>
            </div>
            <div
                class="col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-center self-end"
            >
                <img
                    :src="`${$page.props.public_path}images/consulta/consulta_9.png`"
                    style="width: 80%"
                />
            </div>
        </div>

        <div class="row container items-center q-py-xl q-col-gutter-md">
            <div
                class="col-xl-6 col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-center"
            >
                <video-player
                    :src="`${$page.props.public_path}media/testimonio regi.mp4`"
                    controls
                    :volume="0.6"
                    aspectRatio="4:3"
                    style="width: 80%"
                />
            </div>
            <div
                class="col-xl-6 col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12"
            >
                <h6 class="text-lowercase q-mb-md">
                    {{ $t("consulta.story.title") }}
                </h6>
                <p v-html="$t('consulta.story.p1')"></p>
                <p>{{ $t("consulta.story.p2") }}</p>
            </div>
        </div>

        <div class="row container bg-primary items-center q-py-xl">
            <div
                class="col-xl-6 col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-white"
            >
                <h6 class="text-lowercase text-bold q-mb-md text-white">
                    {{ $t("consulta.process.title") }}
                </h6>
                <p>{{ $t("consulta.process.p1") }}</p>
                <p v-html="$t('consulta.process.p2')"></p>
                <p v-html="$t('consulta.process.p3')"></p>
                <p>{{ $t("consulta.process.p4") }}</p>
                <p>{{ $t("consulta.process.p5") }}</p>
                <p>{{ $t("consulta.process.p6") }}</p>
                <p>{{ $t("consulta.process.p7") }}</p>
                <p>{{ $t("consulta.process.p8") }}</p>
                <p v-html="$t('consulta.process.p9')"></p>
                <p>{{ $t("consulta.process.p10") }}</p>
                <p v-html="$t('consulta.process.p11')"></p>
            </div>
            <div
                class="col-xl-6 col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-center self-end"
            >
                <img
                    :src="`${$page.props.public_path}images/consulta/consulta_10.png`"
                    style="width: 80%"
                />
            </div>
        </div>

        <div class="row container items-center q-py-xl">
            <div
                class="col-xl-6 col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-center self-end"
            >
                <img
                    :src="`${$page.props.public_path}images/consulta/consulta_11.png`"
                    style="width: 80%"
                />
            </div>
            <div
                class="col-xl-6 col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12"
            >
                <h6 class="text-lowercase text-bold q-mb-md">
                    {{ $t("consulta.foryou.title") }}
                </h6>
                <p>{{ $t("consulta.foryou.p1") }}</p>
                <p>{{ $t("consulta.foryou.p2") }}</p>
                <p>{{ $t("consulta.foryou.p3") }}</p>
                <p>{{ $t("consulta.foryou.p4") }}</p>
                <p v-html="$t('consulta.foryou.p5')"></p>
                <p v-html="$t('consulta.foryou.p6')"></p>
                <p>{{ $t("consulta.foryou.p7") }}</p>
                <p>{{ $t("consulta.foryou.p8") }}</p>
                <p v-html="$t('consulta.foryou.p9')"></p>
            </div>
        </div>

        <div class="row container items-center q-py-xl bg-primary">
            <div
                class="col-xl-6 col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-white"
            >
                <h6 class="text-lowercase text-bold q-mb-md text-white">
                    {{ $t("consulta.process.title") }}
                </h6>
                <p>{{ $t("consulta.price.p1") }}</p>
                <p>{{ $t("consulta.price.p2") }}</p>
                <p>{{ $t("consulta.price.p3") }}</p>
                <p>{{ $t("consulta.price.p4") }}</p>
                <p>{{ $t("consulta.price.p5") }}</p>
                <p>{{ $t("consulta.price.p6") }}</p>
                <p>{{ $t("consulta.price.p7") }}</p>
                <p class="q-mt-lg">1.500 €</p>
            </div>
            <div
                class="col-xl-6 col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12 text-center self-end"
            >
                <video-player
                    :src="`${$page.props.public_path}media/consulta individual sbye transformacion.mp4`"
                    :poster="`${$page.props.public_path}images/others/consulta_individual.png`"
                    controls
                    :volume="0.6"
                    aspectRatio="4:3"
                />
            </div>
        </div>

        <div class="row container items-center q-py-xl">
            <div class="col text-center">
                <h6 class="text-bold text-lowercase q-pb-md">
                    {{ $t("consulta.contact.title") }}
                </h6>

                <p v-html="$t('consulta.contact.p1')"></p>

                <q-btn
                    rounded
                    color="black"
                    :label="$t('consulta.contact.btn')"
                    no-caps
                    class="q-my-lg"
                    href="/contactame"
                >
                    <q-icon name="fa fa-long-arrow-right" class="q-ml-md" />
                </q-btn>
            </div>
        </div>

        <div class="row container bg-primary q-col-gutter-lg q-pb-xl">
            <div class="col-12 text-white">
                <h6 class="text-white q-pb-md">
                    {{ $t("consulta.testimonials.title") }}
                </h6>
                <p v-html="$t('consulta.testimonials.p1')"></p>
                <p style="font-size: 17px">
                    {{ $t("consulta.testimonials.subtitle") }}
                </p>
            </div>
            <div
                v-for="(t, imgIndex) in staticTestimonies"
                :key="imgIndex"
                class="col-xs-12 col-sm-12 col-md-4 col-lg-4 col-xl-4"
            >
                <q-card class="my-card" style="border-radius: 55px">
                    <q-card-section class="text-center">
                        <q-img
                            :src="`${$page.props.public_path}images/icon/heart.png`"
                            fit="fill"
                            width="50px"
                        />
                    </q-card-section>
                    <q-card-section
                        class="text-center text-black"
                        style="min-height: 200px"
                    >
                        <span v-html="$t(t.descriptionKey)"></span>
                    </q-card-section>
                    <q-card-actions
                        ><p class="text-right full-width q-pr-sm">
                            {{ t.user }}
                        </p></q-card-actions
                    >
                </q-card>
            </div>
            <div class="col-12 text-center">
                <q-btn
                    rounded
                    color="black"
                    :label="$t('consulta.testimonials.btn')"
                    no-caps
                    class="q-mt-md"
                    href="/publicaciones/2"
                >
                    <q-icon name="fa fa-long-arrow-right" class="q-ml-md" />
                </q-btn>
            </div>
        </div>
        <div class="row container q-py-xl">
            <div class="col text-center">
                <p v-html="$t('consulta.final.p1')"></p>
                <q-btn
                    rounded
                    color="black"
                    :label="$t('consulta.final.btn')"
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
import Layout from "../../layouts/MainLayout.vue";
import { Screen, useQuasar } from "quasar";
import { computed, ref } from "vue";
import { VideoPlayer } from "@videojs-player/vue";
import "video.js/dist/video-js.css";

defineOptions({
    name: "ConsultaIndividual",
});

const $q = useQuasar();

const screen = computed(() => {
    return $q.screen;
});

const workList = ref([
    {
        icon: "icono_reloj.png",
        title: "consulta sin reloj",
        description:
            "no hay prisa. podemos estar una hora o cinco. llegamos juntos donde haya que llegar",
    },
    {
        icon: "icono_manos.png",
        title: "acompañamiento entre sesiones",
        description:
            "no te dejo solo. tienes contacto directo conmigo para sostener tu proceso emocional y tus pasos",
    },
    {
        icon: "icono_informe.png",
        title: "informe personal detallado",
        description:
            "recibes un informe con tu mapa emocional, tus creencias, tus avances y los pasos claros a seguir",
    },
    {
        icon: "icono_ojo.png",
        title: "trabajo emocional + inconsciente",
        description:
            "integro emocion, inconsciente y verdad interior para que te entiendas, te liberes y cambies tu vida desde dentro",
    },
    {
        icon: "icono_calendario.png",
        title: "proceso personalizado (normalmente 3 meses)",
        description:
            "tiempo suficiente para trasformar tu programacion y hacerte autonomo, aunque el ritmo se adapta a tu momento y circunstancias",
    },
]);

const staticTestimonies = [
    {
        user: "Carmen",
        descriptionKey: "consulta.testimonials.carmen",
    },
    {
        user: "Cristina",
        descriptionKey: "consulta.testimonials.cristina",
    },
    {
        user: "Marcos",
        descriptionKey: "consulta.testimonials.marcos",
    },
];
</script>
<style scope>
.bg-mariposas {
    background-image: url("../../../../public/images/others/cambio-transformacion.png");
    background-repeat: no-repeat;
    background-size: contain;
}
</style>
