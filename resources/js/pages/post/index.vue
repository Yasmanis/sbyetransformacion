<template>
    <Layout title="en los medios">
        <q-page padding>
            <div class="text-h4 text-uppercase text-white q-mb-md">posts</div>
            <course-template :view-panel-section="false">
                <template #add="{ props }">
                    <section-add-component
                        :segment="props.segment"
                        title="añadir campañas y posts"
                        topic-title="publicacion"
                        v-if="props.has_add"
                    />
                </template>
                <template #edit="{ props }">
                    <section-edit-component
                        title="modificar seccion y publicaciones"
                        topic-title="publicacion"
                        :segment="props.segment"
                        :has_add="props.has_add"
                        :has_edit="props.has_edit"
                        :has_delete="props.has_delete"
                        v-if="props.has_edit && files.length > 0"
                    />
                </template>
                <template #panel-left>
                    <articles-list-view
                        title="lo mas importante"
                        :articles="fixeds"
                        v-if="fixeds.length > 0"
                    />

                    <q-card>
                        <q-card-section class="no-padding">
                            <q-list>
                                <q-item
                                    clickable
                                    :active="
                                        !selectedFamily && !selectedSubcategory
                                    "
                                    active-class="text-primary"
                                    @click="clearFilters"
                                >
                                    <q-item-section>
                                        <q-item-label class="text-bold">
                                            subcategorias
                                        </q-item-label>
                                    </q-item-section>
                                </q-item>
                            </q-list>

                            <q-list
                                v-if="
                                    familyTree.families.length > 0 ||
                                    familyTree.orphans.length > 0
                                "
                            >
                                <q-expansion-item
                                    v-for="fam in familyTree.families"
                                    :key="`fam-${fam.id}`"
                                    :default-opened="
                                        selectedFamily?.id === fam.id
                                    "
                                    expand-separator
                                    switch-toggle-side
                                    group="somegroup"
                                >
                                    <template #header>
                                        <q-item-section>
                                            <q-item-label
                                                class="text-bold text-uppercase"
                                                :class="{
                                                    'text-primary':
                                                        selectedFamily?.id ===
                                                        fam.id,
                                                }"
                                            >
                                                {{ fam.name }}
                                            </q-item-label>
                                        </q-item-section>
                                    </template>

                                    <q-item
                                        clickable
                                        dense
                                        :active="
                                            selectedFamily?.id === fam.id &&
                                            !selectedSubcategory
                                        "
                                        active-class="text-primary"
                                        @click="selectFamily(fam)"
                                    >
                                        <q-item-section>
                                            <q-item-label class="text-italic">
                                                todas
                                            </q-item-label>
                                        </q-item-section>
                                    </q-item>

                                    <q-item
                                        v-for="sub in fam.subcategories"
                                        :key="`sub-${fam.id}-${sub.id}`"
                                        clickable
                                        dense
                                        :active="
                                            selectedSubcategory?.id === sub.id
                                        "
                                        active-class="text-primary"
                                        @click="selectSubcategory(fam, sub)"
                                    >
                                        <q-item-section>
                                            <q-item-label>
                                                {{ sub.name }}
                                            </q-item-label>
                                        </q-item-section>
                                    </q-item>
                                </q-expansion-item>

                                <q-item
                                    v-for="sub in familyTree.orphans"
                                    :key="`orphan-${sub.id}`"
                                    clickable
                                    dense
                                    :active="selectedSubcategory?.id === sub.id"
                                    active-class="text-primary"
                                    @click="selectSubcategory(null, sub)"
                                >
                                    <q-item-section>
                                        <q-item-label>
                                            {{ sub.name }}
                                        </q-item-label>
                                    </q-item-section>
                                </q-item>
                            </q-list>

                            <p class="q-pa-md text-caption text-center" v-else>
                                no existen subcategorias disponibles
                            </p>
                        </q-card-section>
                    </q-card>
                </template>
                <template #panel-bottom>
                    <template v-if="articles.length > 0">
                        <q-table
                            grid
                            :rows="articles"
                            row-key="id"
                            v-model:pagination="pagination"
                            hide-pagination
                            @update:pagination="refreshLightbox"
                        >
                            <template #item="props">
                                <div
                                    class="q-pa-xs col-xs-12 col-sm-3 col-md-3 col-lg-2 col-xl-2 grid-style-transition"
                                >
                                    <image-reproductor
                                        glightbox
                                        :src="props.row.image"
                                        :reproductor="
                                            props.row.file_type === 'video'
                                        "
                                        @click="
                                            () => {
                                                currentFile = props.row;
                                                startVideo(props.row);
                                            }
                                        "
                                    />
                                </div>
                            </template>
                        </q-table>
                        <q-item>
                            <q-item-section />
                            <q-item-section avatar>
                                <q-select
                                    v-model="pagination.rowsPerPage"
                                    dense
                                    options-dense
                                    emit-value
                                    map-options
                                    filled
                                    standout
                                    square
                                    bg-color="white"
                                    :options="options"
                                />
                            </q-item-section>
                            <q-item-section avatar>
                                <q-pagination
                                    v-model="pagination.page"
                                    text-color="white"
                                    active-color="dark"
                                    :max="pagesNumber"
                                    :max-pages="4"
                                    :boundary-numbers="false"
                                    direction-links
                                />
                            </q-item-section>
                        </q-item>
                    </template>
                    <p class="text-white text-center text-h6" v-else>
                        aun no existen publicaciones de esta
                        {{
                            selectedSubcategory
                                ? "subcategoria"
                                : selectedFamily
                                  ? "familia"
                                  : "seleccion"
                        }}
                    </p>
                </template>
                <template #current-info>
                    <section-component
                        :topic="currentFile"
                        :show-chat="showChat"
                        @play="startVideo"
                    />
                </template>
            </course-template>
        </q-page>
    </Layout>

    <video-component
        :show="showVideo"
        :video="currentVideo"
        :topic="currentFile"
        @close="showVideo = false"
    />
</template>

<script setup>
import Layout from "../../layouts/AdminLayout.vue";
import CourseTemplate from "../../components/others/CourseTemplate.vue";
import ArticlesListView from "../../components/others/ArticlesListView.vue";
import ImageReproductor from "../../components/others/ImageReproductor.vue";
import SectionAddComponent from "../../components/modules/plattforms/SectionAddComponent.vue";
import SectionEditComponent from "../../components/modules/plattforms/SectionEditComponent.vue";
import SectionComponent from "../../components/modules/plattforms/SectionComponent.vue";
import VideoComponent from "../../components/modules/school/VideoComponent.vue";
import {
    computed,
    nextTick,
    onBeforeUnmount,
    onMounted,
    ref,
    watch,
} from "vue";
import { usePage } from "@inertiajs/vue3";

import GLightbox from "glightbox";
import "glightbox/dist/css/glightbox.min.css";

defineOptions({
    name: "NewsletterPage",
});

const page = usePage();

const currentFile = ref(null);
const showVideo = ref(false);
const currentVideo = ref(null);
const showChat = ref(null);

const selectedFamily = ref(null);
const selectedSubcategory = ref(null);

const pagination = ref({
    sortBy: "desc",
    descending: false,
    page: 1,
    rowsPerPage: 6,
});

const options = [
    { label: "5", value: 5 },
    { label: "10", value: 10 },
    { label: "20", value: 20 },
    { label: "30", value: 30 },
    { label: "50", value: 50 },
    { label: "100", value: 100 },
    { label: "todas", value: Number.MAX_VALUE },
];

const files = computed(() => page.props?.files || []);

const backendSubcategories = computed(() => page.props?.subcategories || []);

const familyTree = computed(() => {
    const familiesMap = new Map();
    const orphanSubcategories = [];
    const seenSubIds = new Set();

    for (const sub of backendSubcategories.value) {
        const families = sub.families ?? [];
        if (families.length === 0) {
            orphanSubcategories.push(sub);
            seenSubIds.add(sub.id);
            continue;
        }
        for (const fam of families) {
            if (!familiesMap.has(fam.id)) {
                familiesMap.set(fam.id, {
                    family: {
                        id: fam.id ?? null,
                        name: fam.name ?? "",
                        description: fam.description ?? fam.descripcion ?? null,
                    },
                    subcategories: new Map(),
                });
            }
            familiesMap.get(fam.id).subcategories.set(sub.id, sub);
            seenSubIds.add(sub.id);
        }
    }

    for (const file of files.value) {
        const sub = file.subcategory;
        if (!sub) continue;
        const families = sub.families ?? [];
        if (families.length === 0) {
            if (!seenSubIds.has(sub.id)) {
                orphanSubcategories.push(sub);
                seenSubIds.add(sub.id);
            }
            continue;
        }
        for (const fam of families) {
            if (!familiesMap.has(fam.id)) {
                familiesMap.set(fam.id, {
                    family: {
                        id: fam.id ?? null,
                        name: fam.name ?? "",
                        description: fam.description ?? fam.descripcion ?? null,
                    },
                    subcategories: new Map(),
                });
            }
            if (!familiesMap.get(fam.id).subcategories.has(sub.id)) {
                familiesMap.get(fam.id).subcategories.set(sub.id, sub);
            }
            seenSubIds.add(sub.id);
        }
    }

    const families = [];
    for (const { family, subcategories } of familiesMap.values()) {
        families.push({
            ...family,
            subcategories: [...subcategories.values()].sort((a, b) => {
                if (a.order != null && b.order != null)
                    return a.order - b.order;
                return String(a.name ?? "").localeCompare(
                    String(b.name ?? ""),
                    "es",
                );
            }),
        });
    }

    families.sort((a, b) =>
        String(a.name ?? "").localeCompare(String(b.name ?? ""), "es"),
    );

    orphanSubcategories.sort((a, b) =>
        String(a.name ?? "").localeCompare(String(b.name ?? ""), "es"),
    );

    return { families, orphans: orphanSubcategories };
});

const allArticles = computed(() =>
    files.value.filter((f) => !f.is_after).map((f) => getFormatArticle(f)),
);

const articles = computed(() => {
    let list = allArticles.value;

    if (selectedSubcategory.value) {
        list = list.filter(
            (l) => l.subcategory_id === selectedSubcategory.value.id,
        );
    } else if (selectedFamily.value) {
        const famId = selectedFamily.value.id;
        const famSubIds = new Set(
            (selectedFamily.value.subcategories ?? []).map((s) => s.id),
        );
        list = list.filter((l) => {
            if (famSubIds.has(l.subcategory_id)) return true;
            const sub = l.subcategory;
            const fams = sub?.families ?? [];
            return fams.some((f) => f.id === famId);
        });
    }

    return list;
});

const fixeds = computed(() => allArticles.value.filter((f) => f.fixed));

const pagesNumber = computed(() =>
    Math.ceil(articles.value.length / pagination.value.rowsPerPage),
);

let lightbox = null;

onMounted(() => {
    const hash = location.hash;
    if (hash) {
        showChat.value = hash.substring(1);
        const segments = hash.split("-"),
            found = files.value.find(
                (f) => Number(f.id) === Number(segments[2]),
            );
        currentFile.value = found;
    } else {
        currentFile.value = files.value.length > 0 ? files.value[0] : null;
    }

    nextTick(() => {
        refreshLightbox();
    });
});

onBeforeUnmount(() => {
    if (lightbox) {
        lightbox.destroy();
        lightbox = null;
    }
});

watch(
    () => [pagination.value.page, pagination.value.rowsPerPage],
    () => {
        refreshLightbox();
    },
);

watch(
    () => [selectedFamily.value, selectedSubcategory.value],
    () => {
        pagination.value.page = 1;
        refreshLightbox();
    },
);

const refreshLightbox = () => {
    nextTick(() => {
        if (lightbox) {
            lightbox.reload();
        } else {
            lightbox = GLightbox({
                selector: ".glightbox",
                touchNavigation: true,
                loop: false,
            });
        }
    });
};

const getFormatArticle = (f) => {
    let image = f.path;
    if (f.file_type === "video") {
        image = f.poster;
    }
    return {
        title: f.name,
        description: f.description ?? null,
        image: `${page.props.public_path}storage/${image}`,
        ...f,
    };
};

const startVideo = (file) => {
    if (file.file_type === "video") {
        currentVideo.value = file;
        showVideo.value = true;
    }
};

const selectFamily = (fam) => {
    if (selectedFamily.value?.id === fam.id && !selectedSubcategory.value) {
        selectedFamily.value = null;
        selectedSubcategory.value = null;
        return;
    }
    selectedFamily.value = fam;
    selectedSubcategory.value = null;
};

const selectSubcategory = (fam, sub) => {
    if (selectedSubcategory.value?.id === sub.id) {
        selectedSubcategory.value = null;
        return;
    }
    selectedFamily.value = fam ?? null;
    selectedSubcategory.value = sub;
};

const clearFilters = () => {
    selectedFamily.value = null;
    selectedSubcategory.value = null;
};
</script>
