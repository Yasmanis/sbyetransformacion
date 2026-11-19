<template>
    <div class="row" v-if="files.length > 0">
        <div class="col-xl-12 col-lg-12 col-sm-12 text-center">
            <q-btn
                label="quiero recibir mi newsletter!"
                rounded
                color="black"
                no-caps
                class="q-mb-xl"
                href="/#suscribe"
                v-if="
                    category?.name?.toLowerCase() == 'newsletter' ||
                    category?.name?.toLowerCase() == 'newsletters'
                "
            />
        </div>

        <template v-for="group in visibleGroups" :key="groupKey(group)">
            <div v-if="group.family" class="col-12 q-mt-lg q-mb-sm">
                <div class="row items-center q-mb-sm">
                    <div class="col">
                        <h5 class="q-my-none text-lowercase text-primary">
                            {{ group.family.name }}
                        </h5>
                    </div>
                    <div class="col-auto">
                        <q-btn
                            v-if="group.subcategories.length > 0"
                            :label="subcategoryButtonLabel(group)"
                            color="primary"
                            outline
                            no-caps
                            rounded
                            size="sm"
                            icon-right="expand_more"
                            :aria-label="`filtrar por subcategoria en ${group.family.name}`"
                        >
                            <q-menu
                                anchor="bottom right"
                                self="top right"
                                class="q-py-xs"
                            >
                                <q-list style="min-width: 220px" dense>
                                    <q-item
                                        clickable
                                        v-close-popup
                                        :active="
                                            !selectedSubcategoryByFamily.get(
                                                groupKey(group),
                                            )
                                        "
                                        active-class="text-primary"
                                        @click="
                                            setSubcategoryFilter(group, null)
                                        "
                                    >
                                        <q-item-section>
                                            todas las subcategorias
                                        </q-item-section>
                                    </q-item>
                                    <q-separator />
                                    <q-item
                                        v-for="sub in group.subcategories"
                                        :key="`sub-${sub.id ?? 'none'}`"
                                        clickable
                                        v-close-popup
                                        :active="
                                            selectedSubcategoryByFamily.get(
                                                groupKey(group),
                                            ) === (sub.id ?? 'none')
                                        "
                                        active-class="text-primary"
                                        @click="
                                            setSubcategoryFilter(
                                                group,
                                                sub.id ?? 'none',
                                            )
                                        "
                                    >
                                        <q-item-section>
                                            {{ sub.name }}
                                        </q-item-section>
                                    </q-item>
                                </q-list>
                            </q-menu>
                        </q-btn>
                    </div>
                </div>
                <div
                    class="bg-primary"
                    :class="{
                        'q-mb-md': group.family.description,
                    }"
                    style="height: 1px"
                ></div>

                <span
                    v-html="group.family.description"
                    v-if="group.family.description"
                ></span>
            </div>

            <template
                v-for="subGroup in group.filteredSubcategories"
                :key="`subgrp-${groupKey(group)}-${subGroup.id ?? 'none'}`"
            >
                <div class="col-12 q-mt-md q-mb-xs">
                    <div
                        class="row items-center"
                        :class="{
                            'q-mb-md': subGroup.description,
                        }"
                    >
                        <div class="col">
                            <h6 class="q-my-none text-lowercase">
                                {{ subGroup.name }}
                            </h6>
                        </div>
                        <div class="col-auto text-caption text-grey">
                            {{ subGroup.files.length }} elemento(s)
                        </div>
                    </div>
                    <span
                        v-if="subGroup.description"
                        v-html="subGroup.description"
                    ></span>
                </div>

                <q-intersection
                    v-for="file in subGroup.files"
                    :key="`file-${groupKey(group)}-${subGroup.id ?? 'none'}-${file.id}`"
                    :class="cls"
                    once
                    transition="scale"
                >
                    <file-card :file="file" :category="category" />
                </q-intersection>
            </template>
        </template>

        <div
            v-if="hasMore"
            ref="sentinel"
            class="col-12 flex flex-center q-pa-lg"
        >
            <q-spinner color="primary" size="2em" />
        </div>
    </div>

    <div class="row text-center q-mb-md" v-if="files.length === 0">
        <h3>
            lo sentimos, aun no se han hecho publicaciones en esta seleccion
        </h3>
    </div>
</template>

<script setup>
import {
    ref,
    reactive,
    onMounted,
    onBeforeUnmount,
    computed,
    nextTick,
    watch,
} from "vue";
import GLightbox from "glightbox";
import "glightbox/dist/css/glightbox.min.css";
import { usePage } from "@inertiajs/vue3";
import FileCard from "./FileCard.vue";

defineOptions({ name: "FilesCategoryComponent" });

const props = defineProps({
    category: Object,
});

const PAGE_SIZE = 12;
const visibleCount = ref(PAGE_SIZE);
const sentinel = ref(null);
let observer = null;
let lightbox = null;

const page = usePage();

const files = computed(() => page.props.files ?? []);

const mode = computed(() => {
    const f = page.props.active_filter;
    if (f === "family" || f === "subcategory") return f;
    return "category";
});

const groupKey = (group) => `grp-${group.family?.id ?? "none"}`;

const selectedSubcategoryByFamily = reactive(new Map());

const setSubcategoryFilter = (group, subcategoryId) => {
    selectedSubcategoryByFamily.set(groupKey(group), subcategoryId);
    reloadLightbox();
};

const subcategoryButtonLabel = (group) => {
    const selected = selectedSubcategoryByFamily.get(groupKey(group));
    if (!selected) return `subcategorias (${group.subcategories.length})`;
    const sub = group.subcategories.find((s) => (s.id ?? "none") === selected);
    return sub ? sub.name : "subcategorias";
};

const getSubcategoryName = (sub) =>
    sub?.name ?? sub?.nombre ?? "Sin subcategoría";
const getSubcategoryDescription = (sub) =>
    sub?.description ?? sub?.descripcion ?? null;

const makeGroup = (family, groupFiles) => {
    const group = {
        family: family ?? null,
        files: groupFiles,
        subcategories: [],
        filesBySubcategory: new Map(),
        seenSubcategoryIds: new Set(),
    };

    for (const file of groupFiles) {
        const sub = file.subcategory ?? null;
        const subId = sub?.id ?? "none";

        if (!group.filesBySubcategory.has(subId)) {
            group.filesBySubcategory.set(subId, []);
        }
        group.filesBySubcategory.get(subId).push(file);

        if (!group.seenSubcategoryIds.has(subId)) {
            group.seenSubcategoryIds.add(subId);
            group.subcategories.push({
                id: subId,
                name: getSubcategoryName(sub),
                description: getSubcategoryDescription(sub),
                order: sub?.order ?? null,
            });
        }
    }

    group.subcategories.sort((a, b) => {
        if (a.id === "none") return 1;
        if (b.id === "none") return -1;
        if (a.order != null && b.order != null) return a.order - b.order;
        return String(a.name).localeCompare(String(b.name), "es");
    });

    return group;
};

const groupedFiles = computed(() => {
    const allFiles = files.value;
    if (allFiles.length === 0) return [];

    if (mode.value === "subcategory") {
        const currentSub = page.props.current_subcategory ?? null;
        const group = makeGroup(null, allFiles);

        if (currentSub && group.subcategories.length === 0) {
            const subId = currentSub.id ?? "none";
            group.filesBySubcategory.set(subId, allFiles);
            group.subcategories.push({
                id: subId,
                name: getSubcategoryName(currentSub),
                description: getSubcategoryDescription(currentSub),
                order: currentSub.order ?? null,
            });
        }

        if (currentSub) {
            for (const sub of group.subcategories) {
                if (sub.id === (currentSub.id ?? "none")) {
                    sub.name = getSubcategoryName(currentSub);
                    sub.description = getSubcategoryDescription(currentSub);
                }
            }
        }

        return [group];
    }

    if (mode.value === "family") {
        const currentFamily = page.props.current_family ?? null;
        const family = currentFamily
            ? {
                  id: currentFamily.id ?? null,
                  name: currentFamily.name ?? "",
                  description:
                      currentFamily.description ??
                      currentFamily.descripcion ??
                      null,
              }
            : null;
        const group = makeGroup(family, allFiles);

        const backendSubs = currentFamily?.subcategories ?? [];
        for (const bs of backendSubs) {
            const subId = bs.id ?? "none";
            const existing = group.subcategories.find((s) => s.id === subId);
            if (existing) {
                existing.name = getSubcategoryName(bs);
                existing.description = getSubcategoryDescription(bs);
                existing.order = bs.order ?? existing.order;
            }
        }

        return [group];
    }

    const groups = new Map();
    const withoutFamily = [];

    for (const file of allFiles) {
        const families = file.subcategory?.families ?? [];
        if (families.length === 0) {
            withoutFamily.push(file);
            continue;
        }
        for (const fam of families) {
            if (!groups.has(fam.id)) {
                groups.set(fam.id, { family: fam, files: [] });
            }
            groups.get(fam.id).files.push(file);
        }
    }

    const out = [];
    for (const { family, files: famFiles } of groups.values()) {
        out.push(makeGroup(family, famFiles));
    }
    if (withoutFamily.length > 0) {
        out.push(makeGroup({ id: null, name: "Sin familia" }, withoutFamily));
    }
    return out;
});

const visibleGroups = computed(() => {
    let remaining = visibleCount.value;
    const out = [];

    for (const g of groupedFiles.value) {
        if (remaining <= 0) break;

        const visibleFilesForFamily = g.files.slice(0, remaining);
        const key = groupKey(g);
        const selectedSub =
            mode.value === "subcategory"
                ? null
                : (selectedSubcategoryByFamily.get(key) ?? null);

        const filteredSubcategories = g.subcategories
            .map((sub) => {
                const subFiles = (
                    g.filesBySubcategory.get(sub.id ?? "none") ?? []
                ).filter((f) => visibleFilesForFamily.includes(f));
                return { ...sub, files: subFiles };
            })
            .filter((sub) => {
                if (selectedSub && (sub.id ?? "none") !== selectedSub) {
                    return false;
                }
                return sub.files.length > 0;
            });

        out.push({
            family: g.family,
            files: visibleFilesForFamily,
            subcategories: g.subcategories,
            filteredSubcategories,
            total: g.files.length,
        });

        remaining -= visibleFilesForFamily.length;
    }

    return out;
});

const hasMore = computed(() => visibleCount.value < files.value.length);

const loadMore = () => {
    if (!hasMore.value) return;
    const remaining = files.value.length - visibleCount.value;
    visibleCount.value += Math.min(PAGE_SIZE, remaining);
};

const setupObserver = () => {
    if (observer) observer.disconnect();
    if (!sentinel.value) return;
    observer = new IntersectionObserver(
        (entries) => {
            if (entries[0].isIntersecting) loadMore();
        },
        { rootMargin: "300px 0px", threshold: 0 },
    );
    observer.observe(sentinel.value);
};

const reloadLightbox = () => {
    nextTick(() => {
        if (lightbox) {
            lightbox.destroy();
            lightbox = null;
        }
        lightbox = GLightbox({
            selector: ".glightbox",
            touchNavigation: true,
            loop: false,
        });
    });
};

onMounted(() => {
    lightbox = GLightbox({
        selector: ".glightbox",
        touchNavigation: true,
        loop: false,
    });
    nextTick(() => setupObserver());
});

onBeforeUnmount(() => {
    if (observer) {
        observer.disconnect();
        observer = null;
    }
    if (lightbox) {
        lightbox.destroy();
        lightbox = null;
    }
});

watch(visibleCount, () => {
    reloadLightbox();
    nextTick(() => setupObserver());
});

watch(sentinel, (el) => {
    if (el) nextTick(() => setupObserver());
});

watch(
    () => files.value,
    () => {
        visibleCount.value = PAGE_SIZE;
        selectedSubcategoryByFamily.clear();
        reloadLightbox();
        nextTick(() => setupObserver());
    },
);

watch(
    () => [
        props.category,
        page.props.active_filter,
        page.props.current_family,
        page.props.current_subcategory,
    ],
    () => {
        visibleCount.value = PAGE_SIZE;
        selectedSubcategoryByFamily.clear();
    },
);

const cls = computed(() => {
    const name = props.category?.name?.toLowerCase();
    if (!name) return null;
    if (name === "post" || name === "posts")
        return "col-lg-4 col-md-4 col-sm-6 col-xs-12 q-pa-sm";
    if (name === "newsletter" || name === "newsletters")
        return "col-lg-3 col-md-3 col-sm-4 col-xs-12 q-pa-sm text-center";
    return "col-lg-6 col-md-6 col-sm-6 col-xs-12";
});
</script>
