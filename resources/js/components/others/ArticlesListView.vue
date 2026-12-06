<template>
    <q-card flat bordered class="my-card">
        <q-card-section v-if="title">
            <div class="text-h6 text-bold">{{ title }}</div>
        </q-card-section>
        <q-card-section class="q-pa-xs scroll" style="max-height: 400px">
            <template v-if="articles.length > 0">
                <q-card-section
                    v-for="a in articles"
                    :key="`article-${a.id}`"
                    :horizontal="screen.gt.md"
                    class="q-my-xs"
                >
                    <div
                        class="col-xs-12 col-sm-12 col-md-4 col-lg-4 col-xl-4 self-center"
                    >
                        <image-reproductor
                            :src="a.image"
                            :reproductor="a.file_type === 'video'"
                        />
                    </div>
                    <q-card-section class="q-py-none self-center">
                        <div class="text-subtitle1" v-if="a.title">
                            {{ a.title }}
                        </div>

                        <text-truncate
                            :text="a.description"
                            v-if="a.description"
                        />
                    </q-card-section>
                </q-card-section>
            </template>
            <p class="text-caption text-center" v-else>
                {{ $t("componentes.no_articles") }}
            </p>
        </q-card-section>
    </q-card>
</template>
<script setup>
import { computed } from "vue";
import TextTruncate from "./TextTruncate.vue";
import { useQuasar } from "quasar";
import ImageReproductor from "./ImageReproductor.vue";

defineProps({
    title: String,
    articles: {
        type: Array,
        default: [],
    },
});

const $q = useQuasar();

const screen = computed(() => {
    return $q.screen;
});
</script>
