<template>
    <Head>
        <title>{{ $t("vivir.meta.title") }}</title>
        <meta name="description" :content="$t('vivir.meta.description')" />
        <meta name="keywords" :content="$t('vivir.meta.keywords')" />
    </Head>
    <Layout :title="$t('vivir.layout_title')">
        <div class="banner bg-primary">
            <div class="row items-center container">
                <div
                    class="col-md-6 col-sm-12 col-xs-12 text-center"
                    style="z-index: 1"
                >
                    <img
                        :src="`${$page.props.public_path}images/team/maria-vivir-en-plenitud.png`"
                        style="width: 50%; z-index: 9999 !important"
                    />
                </div>
                <div
                    class="col-md-6 col-sm-12 col-xs-12 text-center text-white"
                    style="font-size: 18px; line-height: 1.5"
                >
                    <p class="text-bold">{{ $t("vivir.hero.title") }}</p>
                    <p v-html="$t('vivir.hero.text')"></p>
                </div>
            </div>
            <div
                class="wave overflow-hidden"
                :style="{
                    'margin-top': !screen.xs && !screen.sm ? '-100px' : '',
                }"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 1000 100"
                    preserveAspectRatio="none"
                    class="d-block position-relative"
                >
                    <path
                        class="elementor-shape-fill"
                        d="M790.5,93.1c-59.3-5.3-116.8-18-192.6-50c-29.6-12.7-76.9-31-100.5-35.9c-23.6-4.9-52.6-7.8-75.5-5.3
            c-10.2,1.1-22.6,1.4-50.1,7.4c-27.2,6.3-58.2,16.6-79.4,24.7c-41.3,15.9-94.9,21.9-134,22.6C72,58.2,0,25.8,0,25.8V100h1000V65.3
            c0,0-51.5,19.4-106.2,25.7C839.5,97,814.1,95.2,790.5,93.1z"
                    ></path>
                </svg>
                <div style="background: #fff; margin-top: -1px"></div>
            </div>
        </div>
        <div class="q-py-md">
            <p class="text-center" v-html="$t('vivir.intro.p1')"></p>
            <p class="text-center">{{ $t("vivir.intro.p2") }}</p>
        </div>
        <div
            class="row items-center container q-py-xl bg-primary text-white"
            style="margin-top: -5px"
        >
            <div class="col-xs-12 col-sm-12 col-md-7 col-lg-7 col-xl-7">
                <h6
                    class="q-my-md text-lowercase text-white"
                    v-html="$t('vivir.about.title')"
                ></h6>
                <p v-html="$t('vivir.about.p1')"></p>
                <p>{{ $t("vivir.about.p2") }}</p>
                <p v-html="$t('vivir.about.p3')"></p>
                <p v-html="$t('vivir.about.p4')"></p>
                <p v-html="$t('vivir.about.p5')"></p>
            </div>
            <div
                class="col-xs-12 col-sm-12 col-md-5 col-lg-5 col-xl-5 self-end text-right"
            >
                <img
                    :src="`${$page.props.public_path}images/others/sbyetransformacion_1.png`"
                    style="width: 95%"
                />
            </div>
        </div>
        <div class="row container items-center q-py-xl">
            <div
                class="col-xs-12 col-sm-12 col-md-5 col-lg-5 col-xl-5 text-center"
            >
                <img
                    :src="`${$page.props.public_path}images/others/sbyetransformacion_2.png`"
                    style="width: 60%"
                />
            </div>
            <div class="col-xs-12 col-sm-12 col-md-7 col-lg-7 col-xl-7">
                <h6 class="text-lowercase q-pb-md text-bold">
                    {{ $t("vivir.what.title") }}
                </h6>
                <p v-html="$t('vivir.what.p1')"></p>
                <p v-html="$t('vivir.what.p2')"></p>
                <p class="text-bold">{{ $t("vivir.what.p3") }}</p>
                <p v-html="$t('vivir.what.p4')"></p>
                <p class="text-bold">{{ $t("vivir.what.p5") }}</p>
                <p v-html="$t('vivir.what.p6')"></p>
                <p v-html="$t('vivir.what.p7')"></p>
            </div>
        </div>

        <div
            class="row items-center container q-py-xl bg-primary text-white"
            style="margin-top: -5px"
        >
            <div class="col-xs-12 col-sm-12 col-md-7 col-lg-7 col-xl-7">
                <h6 class="q-my-md text-lowercase text-white">
                    {{ $t("vivir.process.title") }}
                </h6>
                <p>{{ $t("vivir.process.p1") }}</p>
                <p>{{ $t("vivir.process.p2") }}</p>
                <p>{{ $t("vivir.process.p3") }}</p>
                <p>{{ $t("vivir.process.p4") }}</p>
                <p>{{ $t("vivir.process.p5") }}</p>
                <p>{{ $t("vivir.process.p6") }}</p>
                <p>{{ $t("vivir.process.p7") }}</p>
                <p>{{ $t("vivir.process.p8") }}</p>
                <p>{{ $t("vivir.process.p9") }}</p>
            </div>
            <div
                class="col-xs-12 col-sm-12 col-md-5 col-lg-5 col-xl-5 self-end text-right"
            >
                <img
                    :src="`${$page.props.public_path}images/others/sbyetransformacion_3.png`"
                    style="width: 95%"
                />
            </div>
        </div>

        <div class="row container items-center q-py-xl">
            <div
                class="col-xs-12 col-sm-12 col-md-5 col-lg-5 col-xl-5 text-center"
            >
                <img
                    :src="`${$page.props.public_path}images/others/sbyetransformacion_4.png`"
                    style="width: 80%"
                />
            </div>
            <div class="col-xs-12 col-sm-12 col-md-7 col-lg-7 col-xl-7">
                <h6 class="text-lowercase q-pb-md text-bold">
                    {{ $t("vivir.start.title") }}
                </h6>
                <p>{{ $t("vivir.start.p1") }}</p>
                <p>{{ $t("vivir.start.p2") }}</p>
                <p class="text-bold">{{ $t("vivir.start.sub1") }}</p>
                <p v-html="$t('vivir.start.p3')"></p>
                <p class="text-bold">{{ $t("vivir.start.sub2") }}</p>
                <p v-html="$t('vivir.start.p4')"></p>
                <p class="text-bold">{{ $t("vivir.start.sub3") }}</p>
                <p v-html="$t('vivir.start.p5')"></p>
                <p class="text-bold">{{ $t("vivir.start.sub4") }}</p>
                <p>{{ $t("vivir.start.p6") }}</p>
                <p class="text-bold">{{ $t("vivir.start.p7") }}</p>
            </div>
        </div>
        <div
            class="row container bg-primary text-white q-pt-xl"
            :class="{
                'q-pb-xl': $q.screen.lt.md,
            }"
        >
            <div class="col-xs-12 col-sm-12 col-md-5 col-lg-5 col-xl-5">
                <img
                    :src="`${$page.props.public_path}images/books/sbyetransformacion_5_trilogia 2026.png`"
                    class="q-pt-xl"
                    style="margin-bottom: -8px; width: 95%"
                />
            </div>
            <div
                class="col-xs-12 col-sm-12 col-md-7 col-lg-7 col-xl-7 self-center bg-primary"
            >
                <h6 class="text-lowercase q-py-md q-pb-md text-white">
                    {{ $t("vivir.book.title") }}
                </h6>
                <p v-html="$t('vivir.book.p1')"></p>
                <h6 class="text-white">
                    {{ $t("vivir.book.tagline") }}
                </h6>
            </div>
        </div>
        <div
            class="row items-stretch container q-py-xl"
            style="background: #ededed"
        >
            <div class="col-12 col-md-4">
                <q-card flat class="column full-height bg-transparent">
                    <q-card-section
                        class="col-grow column justify-start items-center"
                    >
                        <div class="text-center">
                            <img
                                class="blog-img q-pb-md"
                                :src="`${$page.props.public_path}images/books/sbyetransformacion_libro_1.png`"
                                width="41.5%"
                            />
                        </div>
                        <div
                            class="text-subtitle1 text-weight-bold text-center"
                        >
                            {{ $t("vivir.volume1.label") }}
                        </div>
                        <div
                            class="text-h6 text-weight-bolder q-mt-xs q-mb-md text-center"
                            v-html="$t('vivir.volume1.title')"
                        ></div>
                        <div class="text-center text-grey-9">
                            <div v-html="$t('vivir.volume1.quote')"></div>
                        </div>
                    </q-card-section>

                    <q-card-actions align="center">
                        <q-btn
                            unelevated
                            rounded
                            :color="
                                visibleVolumeDescription === 'volume_1'
                                    ? 'primary'
                                    : 'black'
                            "
                            text-color="white"
                            :label="$t('vivir.volume.read_more')"
                            class="q-px-lg text-lowercase"
                            @click="showDescription('volume_1')"
                        >
                        </q-btn>
                    </q-card-actions>

                    <q-card-section
                        v-if="
                            visibleVolumeDescription === 'volume_1' &&
                            $q.screen.lt.md
                        "
                    >
                        <div v-html="$t(volumeKeys.volume_1)"></div>
                    </q-card-section>
                </q-card>
            </div>

            <div class="col-12 col-md-4">
                <q-card flat class="column full-height bg-transparent">
                    <q-card-section
                        class="col-grow column justify-start items-center"
                    >
                        <div class="text-center">
                            <img
                                class="blog-img q-pb-md"
                                :src="`${$page.props.public_path}images/books/sbyetransformacion_libro_2.png`"
                                width="33%"
                            />
                        </div>
                        <div
                            class="text-subtitle1 text-weight-bold text-center"
                        >
                            {{ $t("vivir.volume2.label") }}
                        </div>
                        <div
                            class="text-h6 text-weight-bolder q-mt-xs q-mb-md text-center"
                            v-html="$t('vivir.volume2.title')"
                        ></div>
                        <div class="text-grey-9 text-center">
                            <div v-html="$t('vivir.volume2.quote')"></div>
                        </div>
                    </q-card-section>

                    <q-card-actions align="center">
                        <q-btn
                            unelevated
                            rounded
                            :color="
                                visibleVolumeDescription === 'volume_2'
                                    ? 'primary'
                                    : 'black'
                            "
                            text-color="white"
                            :label="$t('vivir.volume.read_more')"
                            class="q-px-lg text-lowercase"
                            @click="showDescription('volume_2')"
                        >
                        </q-btn>
                    </q-card-actions>

                    <q-card-section
                        v-if="
                            visibleVolumeDescription === 'volume_2' &&
                            $q.screen.lt.md
                        "
                    >
                        <div v-html="$t(volumeKeys.volume_2)"></div>
                    </q-card-section>
                </q-card>
            </div>

            <div class="col-12 col-md-4">
                <q-card flat class="column full-height bg-transparent">
                    <q-card-section
                        class="col-grow column justify-start items-center"
                    >
                        <div class="text-center">
                            <img
                                class="blog-img q-pb-md"
                                :src="`${$page.props.public_path}images/books/sbyetransformacion_libro_3.png`"
                                width="33%"
                            />
                        </div>
                        <div
                            class="text-subtitle1 text-weight-bold text-center"
                        >
                            {{ $t("vivir.volume3.label") }}
                        </div>
                        <div
                            class="text-h6 text-weight-bolder q-mt-xs q-mb-md text-center"
                            v-html="$t('vivir.volume3.title')"
                        ></div>
                        <div class="text-italic text-grey-9 text-center">
                            <div v-html="$t('vivir.volume3.quote')"></div>
                        </div>
                    </q-card-section>

                    <q-card-actions align="center">
                        <q-btn
                            unelevated
                            rounded
                            :color="
                                visibleVolumeDescription === 'volume_3'
                                    ? 'primary'
                                    : 'black'
                            "
                            text-color="white"
                            :label="$t('vivir.volume.read_more')"
                            class="q-px-lg text-lowercase"
                            @click="showDescription('volume_3')"
                        >
                        </q-btn>
                    </q-card-actions>

                    <q-card-section
                        v-if="
                            visibleVolumeDescription === 'volume_3' &&
                            $q.screen.lt.md
                        "
                    >
                        <div v-html="$t(volumeKeys.volume_3)"></div>
                    </q-card-section>
                </q-card>
            </div>
            <div
                class="col-12 q-py-md"
                style="padding-left: 10%; padding-right: 10%"
                v-html="$t(volumeKeys[visibleVolumeDescription])"
                v-if="visibleVolumeDescription !== null && $q.screen.gt.sm"
            ></div>
        </div>

        <div
            class="row items-stretch container q-pb-xl"
            style="background: #ededed"
        >
            <div class="col-12 text-center">
                <h6 class="text-bold text-lowercase q-pb-md">
                    {{ $t("vivir.videobook.title") }}
                </h6>
                <p v-html="$t('vivir.videobook.p1')"></p>
                <p>{{ $t("vivir.videobook.p2") }}</p>
            </div>
            <div class="col-12">
                <q-carousel
                    v-model="slide1"
                    animated
                    padding
                    :arrows="!Screen.xs"
                    :navigation="Screen.xs"
                    :prev-icon="`img:${$page.props.public_path}images/icon/left.png`"
                    :next-icon="`img:${$page.props.public_path}images/icon/right.png`"
                    control-color="primary"
                    style="height: auto"
                >
                    <q-carousel-slide
                        v-for="(slideGroup, indexGroup) in groupedSlides1"
                        :key="`slide-group-${indexGroup}`"
                        :name="`style1-${indexGroup}`"
                        class="column no-wrap flex-center"
                        style="background: #ededed"
                    >
                        <div class="row full-width q-col-gutter-md">
                            <div
                                v-for="(slide, slideIndex) in slideGroup"
                                :key="`slide-${slideIndex}`"
                                :class="{
                                    'col-12': $q.screen.lt.sm,
                                    'col-6': $q.screen.gt.sm,
                                }"
                            >
                                <q-card
                                    class="my-card rounded-borders q-pa-md"
                                    style="border-radius: 60px !important"
                                >
                                    <q-card-section>
                                        <h6 class="q-mb-sm">
                                            {{ $t(slide.titleKey) }}
                                        </h6>
                                        <div v-html="$t(slide.descKey)"></div>
                                    </q-card-section>
                                    <q-card-section>
                                        <video-player
                                            :src="`${$page.props.public_path}media/${slide.video}`"
                                            :poster="
                                                slide.poster
                                                    ? `${$page.props.public_path}images/posters/${slide.poster}`
                                                    : null
                                            "
                                            aspectRatio="16:9"
                                            :volume="0.6"
                                            controls
                                            class="full-width"
                                            :options="{
                                                controlBar: {
                                                    pictureInPictureToggle:
                                                        !Screen.xs,
                                                },
                                            }"
                                        />
                                    </q-card-section>
                                </q-card>
                            </div>
                        </div>
                    </q-carousel-slide>
                </q-carousel>
            </div>
        </div>

        <div
            class="row container q-col-gutter-md q-py-xl bg-primary text-white text-center"
        >
            <div class="col-12 q-pb-lg">
                <h6 class="text-white text-bold text-lowercase q-pb-md">
                    {{ $t("vivir.cta.title") }}
                </h6>
                <p>{{ $t("vivir.cta.p1") }}</p>
                <p>{{ $t("vivir.cta.p2") }}</p>
                <p>{{ $t("vivir.cta.p3") }}</p>
                <p v-html="$t('vivir.cta.p4')"></p>
            </div>
            <div class="col-xs-12 col-sm-4 col-md-4 col-lg-4 col-xl-4">
                <q-btn
                    unelevated
                    rounded
                    color="black"
                    text-color="white"
                    :label="$t('vivir.cta.btn_book')"
                    class="q-px-lg text-lowercase"
                    href="https://www.amazon.es/dp/B0DJG45MMK?binding=paperback&qid=1789761777&sr=8-1&ref=dbs_dp_rwt_sb_pc_tpbk"
                >
                </q-btn>
            </div>
            <div class="col-xs-12 col-sm-4 col-md-4 col-lg-4 col-xl-4">
                <q-btn
                    unelevated
                    rounded
                    color="black"
                    text-color="white"
                    :label="$t('vivir.cta.btn_courses')"
                    class="q-px-lg text-lowercase"
                    href="/tienda?category=CURSOS"
                >
                </q-btn>
            </div>
            <div class="col-xs-12 col-sm-4 col-md-4 col-lg-4 col-xl-4">
                <q-btn
                    unelevated
                    rounded
                    color="black"
                    text-color="white"
                    :label="$t('vivir.cta.btn_approach')"
                    class="q-px-lg text-lowercase"
                    href="/mi_enfoque"
                >
                </q-btn>
            </div>
        </div>

        <div class="row container q-mt-xl">
            <div class="row">
                <div class="col">
                    <h6 class="q-mb-md text-lowercase text-bold">
                        {{ $t("vivir.observe.title") }}
                    </h6>
                    <p>{{ $t("vivir.observe.p1") }}</p>
                    <h6 class="q-mb-sm text-lowercase">
                        {{ $t("vivir.observe.subtitle") }}
                    </h6>
                </div>
            </div>
            <q-carousel
                v-model="slide"
                animated
                padding
                :arrows="!Screen.xs"
                :navigation="Screen.xs"
                :prev-icon="`img:${$page.props.public_path}images/icon/left.png`"
                :next-icon="`img:${$page.props.public_path}images/icon/right.png`"
                control-color="primary"
                style="height: auto"
            >
                <q-carousel-slide
                    v-for="(slideGroup, indexGroup) in groupedSlides"
                    :key="`slide-group-${indexGroup}`"
                    :name="`style-${indexGroup}`"
                    class="column no-wrap flex-center"
                >
                    <div class="row q-col-gutter-md">
                        <div
                            v-for="(slide, slideIndex) in slideGroup"
                            :key="`slide-${slideIndex}`"
                            :class="{
                                'col-12': $q.screen.lt.sm,
                                'col-6': $q.screen.gt.sm,
                            }"
                        >
                            <q-card
                                class="my-card rounded-borders bg-primary text-white"
                                style="border-radius: 30px !important"
                            >
                                <q-card-section
                                    :class="Screen.xs ? '' : 'q-pa-xl'"
                                >
                                    <div class="row q-col-gutter-lg">
                                        <div
                                            class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6"
                                        >
                                            <h6 class="q-mb-sm text-white">
                                                {{ $t(slide.titleKey) }}
                                            </h6>
                                            <div
                                                v-html="$t(slide.descKey)"
                                            ></div>
                                        </div>
                                        <div
                                            class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6"
                                        >
                                            <video-player
                                                :src="`${$page.props.public_path}media/${slide.video}`"
                                                :poster="
                                                    slide.poster
                                                        ? `${$page.props.public_path}images/posters/${slide.poster}`
                                                        : null
                                                "
                                                aspectRatio="1:1"
                                                :volume="0.6"
                                                controls
                                                class="full-width"
                                                :options="{
                                                    controlBar: {
                                                        pictureInPictureToggle:
                                                            !Screen.xs,
                                                    },
                                                }"
                                            />
                                        </div>
                                    </div>
                                </q-card-section>
                            </q-card>
                        </div>
                    </div>
                </q-carousel-slide>
            </q-carousel>
            <div class="column full-width">
                <p class="text-center" v-html="$t('vivir.observe.bottom')"></p>
            </div>
        </div>
    </Layout>
</template>

<script setup>
import Layout from "../../layouts/MainLayout.vue";
import { ref, computed } from "vue";
import { Head } from "@inertiajs/vue3";
import { Screen, useQuasar } from "quasar";
import FormSubscriptionComponent from "../../components/landing/FormSubscriptionComponent.vue";
import { VideoPlayer } from "@videojs-player/vue";
import "video.js/dist/video-js.css";

defineOptions({
    name: "VivirEnPlenitud",
});

const $q = useQuasar();

const screen = computed(() => {
    return $q.screen;
});

const visibleVolumeDescription = ref(null);

const volumeKeys = {
    volume_1: "vivir.volume1.html",
    volume_2: "vivir.volume2.html",
    volume_3: "vivir.volume3.html",
};

const slide = ref("style-0");

const slides = [
    {
        titleKey: "vivir.video1.title",
        descKey: "vivir.video1.desc",
        video: "la frase que todos necesitamos oír.mp4",
    },
    {
        titleKey: "vivir.video2.title",
        descKey: "vivir.video2.desc",
        video: "nadie tiene tiempo para verte… y tu tampoco.mp4",
    },
    {
        titleKey: "vivir.video3.title",
        descKey: "vivir.video3.desc",
        video: "3. VIDEO 1 - asi se programa un ser humano.mp4",
        poster: "3. VIDEO 1 - asi se programa un ser humano.jpg",
    },
    {
        titleKey: "vivir.video4.title",
        descKey: "vivir.video4.desc",
        video: "4. minivídeo 4-    people pleasing y perdida de identidad.mp4",
        poster: "4. minivídeo 4-    people pleasing y perdida de identidad.jpg",
    },
    {
        titleKey: "vivir.video5.title",
        descKey: "vivir.video5.desc",
        video: "5. VIDEO 2 - el inconsciente el libro en blanco donde se graba todo.mp4",
        poster: "5. VIDEO 2 - el inconsciente el libro en blanco donde se graba todo.jpg",
    },
    {
        titleKey: "vivir.video6.title",
        descKey: "vivir.video6.desc",
        video: "6. reel 9 - herida y presente.mp4",
        poster: "6. reel 9 - herida y presente.jpg",
    },
    {
        titleKey: "vivir.video7.title",
        descKey: "vivir.video7.desc",
        video: "7. reel 5 - tu cuerpo recuerda lo que tu mente olvida.mp4",
        poster: "7. reel 5 - tu cuerpo recuerda lo que tu mente olvida.jpg",
    },
    {
        titleKey: "vivir.video8.title",
        descKey: "vivir.video8.desc",
        video: "8. video 4 - lo que viviste explica, no determina.mp4",
        poster: "8. video 4 - lo que viviste explica, no determina.jpg",
    },
    {
        titleKey: "vivir.video9.title",
        descKey: "vivir.video9.desc",
        video: "9. video POR QUE COMPRENDER LO QUE TE PASA NO SIEMPRE BASTA.mp4",
        poster: "9. porque comprender lo que nos pasa no es suficiente.png",
    },
    {
        titleKey: "vivir.video10.title",
        descKey: "vivir.video10.desc",
        video: "10. el espejo del mundo lo que el alma quiere recordar.mp4",
        poster: "10. el espejo del mundo.jpg",
    },
    {
        titleKey: "vivir.video11.title",
        descKey: "vivir.video11.desc",
        video: "sentirse maravilloso el destino del alma.mp4",
        poster: "11. sentirse maravilloso el destino del alma.jpg",
    },
];

const groupedSlides = computed(() => {
    const groups = [];
    let increment = Screen.xs || Screen.sm ? 1 : 2;
    for (let i = 0; i < slides.length; i += increment) {
        groups.push(slides.slice(i, i + increment));
    }
    return groups;
});

const slide1 = ref("style1-0");

const slides1 = [
    {
        titleKey: "vivir.videobook.slide1.title",
        descKey: "vivir.videobook.slide1.desc",
        video: "0. sobre el prologo.mp4",
        poster: "portada sobre el prologo.webp",
    },
    {
        titleKey: "vivir.videobook.slide2.title",
        descKey: "vivir.videobook.slide2.desc",
        video: "0. PROLOGO_COMPLETO_1080p.mp4",
        poster: "portada prologo.webp",
    },
    {
        titleKey: "vivir.videobook.slide3.title",
        descKey: "vivir.videobook.slide3.desc",
        video: "nota de la autora.mp4",
        poster: "nota de la autora.webp",
    },
    {
        titleKey: "vivir.videobook.slide4.title",
        descKey: "vivir.videobook.slide4.desc",
        video: "introduccion tomo I.mp4",
        poster: "introduccion tomo I.webp",
    },
    {
        titleKey: "vivir.videobook.slide5.title",
        descKey: "vivir.videobook.slide5.desc",
        video: "parte 1. introduccion.mp4",
        poster: "portada introduccion parte 1.webp",
    },
];

const groupedSlides1 = computed(() => {
    const groups = [];
    let increment = Screen.xs || Screen.sm ? 1 : 2;
    for (let i = 0; i < slides1.length; i += increment) {
        groups.push(slides1.slice(i, i + increment));
    }
    return groups;
});

const showDescription = (show) => {
    visibleVolumeDescription.value =
        visibleVolumeDescription.value === show ? null : show;
};
</script>
<style scope>
.wave {
    left: 0;
    line-height: 0;
    bottom: -1px;
}

.wave svg {
    width: calc(100% + 1.3px);
    left: 50%;
    transform: translateX(-50%);
}

.position-relative {
    position: relative !important;
}

.d-block {
    display: block !important;
}

svg {
    vertical-align: middle;
}

.z-0 {
    z-index: 0 !important;
}

.w-100 {
    width: 100% !important;
}

.overflow-hidden {
    overflow: hidden !important;
}

.wave .elementor-shape-fill {
    fill: #fff;
    transform-origin: center;
    transform: rotateY(0deg);
}

.q-carousel__control.q-carousel__arrow button i img {
    height: 50px !important;
    width: 50px !important;
    padding: 20px !important;
}

.q-carousel__arrow button .q-focus-helper {
    display: none;
}

.q-carousel__arrow.q-carousel__next-arrow {
    right: 5px !important;
}

.q-carousel__arrow.q-carousel__prev-arrow {
    left: 5px !important;
}
</style>
