<template>
    <div
        class="row q-col-gutter-sm files-carousel q-mb-lg"
        style="width: 100%; min-width: 0"
    >
        <div class="col col-auto self-center">
            <q-btn-component
                :class="prevEl"
                :icon="`img:${$page.props.public_path}images/icon/left.png`"
                flat
                round
            />
        </div>
        <div class="col">
            <swiper
                :modules="modules"
                :slides-per-view="slidesPerView"
                :slides-per-group="slidesPerView"
                :space-between="16"
                :navigation="{
                    nextEl: `.${nextEl}`,
                    prevEl: `.${prevEl}`,
                }"
                :breakpoints="breakpoints"
                class="files-carousel__swiper"
            >
                <swiper-slide
                    v-for="file in files"
                    :key="`carousel-file-${file.id}`"
                >
                    <file-card :file="file" :category="category" />
                </swiper-slide>
            </swiper>
        </div>
        <div class="col col-auto self-center">
            <q-btn-component
                :class="nextEl"
                :icon="`img:${$page.props.public_path}images/icon/right.png`"
                flat
                round
            />
        </div>
    </div>
</template>

<script setup>
import { computed, ref } from "vue";
import { Swiper, SwiperSlide } from "swiper/vue";
import { Navigation, Pagination } from "swiper/modules";

import "swiper/css";
import "swiper/css/navigation";
import "swiper/css/pagination";

import FileCard from "./FileCard.vue";
import QBtnComponent from "../base/QBtnComponent.vue";

defineOptions({ name: "FilesCarousel" });

const props = defineProps({
    files: {
        type: Array,
        default: () => [],
    },
    category: Object,
    perView: {
        type: Number,
        default: 3,
    },
});

const modules = [Navigation, Pagination];

const slidesPerView = computed(() => Math.min(4, Math.max(2, props.perView)));

const carouselId = ref(`carousel-${Math.random().toString(36).substr(2, 9)}`);

const nextEl = ref(`next-btn-${carouselId.value}`);
const prevEl = ref(`prev-btn-${carouselId.value}`);

const breakpoints = {
    0: { slidesPerView: 1, slidesPerGroup: 1, spaceBetween: 12 },
    600: { slidesPerView: 2, slidesPerGroup: 2, spaceBetween: 16 },
    960: {
        slidesPerView: slidesPerView.value,
        slidesPerGroup: slidesPerView.value,
        spaceBetween: 16,
    },
    1280: {
        slidesPerView: slidesPerView.value,
        slidesPerGroup: slidesPerView.value,
        spaceBetween: 20,
    },
};
</script>

<style scoped>
.files-carousel__swiper {
    width: 100%;
    min-height: 200px;
    overflow: hidden;
}

.files-carousel :deep(.swiper-slide) {
    width: auto;
    height: auto;
}

.files-carousel :deep(.swiper-button-next),
.files-carousel :deep(.swiper-button-prev) {
    color: var(--q-primary, #1976d2);
}

.files-carousel :deep(.swiper-pagination-bullet-active) {
    background: var(--q-primary, #1976d2);
}
</style>
