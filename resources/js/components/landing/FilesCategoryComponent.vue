<template>
    <div class="row" v-if="files.length > 0">
        <div class="col-xl-12 col-lg-12 col-sm-12 text-center">
            <q-btn
                :label="$t('publicaciones.comp.newsletter_btn')"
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
            <!-- Solo mostrar encabezado de familia si existe una familia real -->
            <div v-if="group.family" class="col-12 q-mt-lg q-mb-sm">
                <div class="row items-center q-mb-sm">
                    <div class="col">
                        <h5 class="q-my-none text-lowercase text-primary">
                            {{ group.family.name }}
                        </h5>
                    </div>
                    <div class="col-auto">
                        <!-- Solo mostrar el desplegable si hay subcategorías REALES -->
                        <q-btn
                            v-if="hasRealSubcategories(group)"
                            :label="subcategoryButtonLabel(group)"
                            color="primary"
                            outline
                            no-caps
                            rounded
                            size="sm"
                            icon-right="expand_more"
                            :aria-label="`${$t(
                                'publicaciones.comp.filter_by_subcategory',
                            )} ${group.family.name}`"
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
                                            {{
                                                $t(
                                                    "publicaciones.comp.all_subcategories",
                                                )
                                            }}
                                        </q-item-section>
                                    </q-item>
                                    <q-separator />
                                    <q-item
                                        v-for="sub in realSubcategories(group)"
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
                <!-- No renderizar encabezado "Sin subcategoría" si no hay subcategorías reales -->
                <div
                    v-if="shouldRenderSubcategoryHeader(group, subGroup)"
                    class="col-12 q-mt-md q-mb-xs"
                >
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
                            {{ subGroup.files.length }}
                            {{ $t("publicaciones.comp.elements") }}
                        </div>
                    </div>
                    <span
                        v-if="subGroup.description"
                        v-html="subGroup.description"
                    ></span>
                </div>
                <files-carousel
                    :files="subGroup.files"
                    :category="category"
                    :per-view="3"
                />
            </template>
        </template>
    </div>

    <div class="row text-center q-mb-md" v-if="files.length === 0">
        <h3>
            {{ $t("publicaciones.comp.empty") }}
        </h3>
    </div>
</template>

<script setup>
import {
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
import { trans } from "laravel-vue-i18n";
import FilesCarousel from "./FilesCarousel.vue";

defineOptions({ name: "FilesCategoryComponent" });

const props = defineProps({
    category: Object,
});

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

const hasRealSubcategories = (group) =>
    group.subcategories.some((s) => s.id !== "none");

const realSubcategories = (group) =>
    group.subcategories.filter((s) => s.id !== "none");

const subcategoryButtonLabel = (group) => {
    const selected = selectedSubcategoryByFamily.get(groupKey(group));
    if (!selected) {
        return `${trans("publicaciones.comp.subcategories")} (${
            realSubcategories(group).length
        })`;
    }
    const sub = group.subcategories.find((s) => (s.id ?? "none") === selected);
    return sub ? sub.name : trans("publicaciones.comp.subcategories");
};

const shouldRenderSubcategoryHeader = (group, subGroup) => {
    if (subGroup.id === "none") {
        return hasRealSubcategories(group);
    }
    return true;
};

const getSubcategoryName = (sub) =>
    sub?.name ?? sub?.nombre ?? trans("publicaciones.comp.no_subcategory");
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

    // Modo category: agrupar por familia y ordenar por `order` ascendente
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

    // Ordenar familias por `order` ascendente; sin order al final por nombre
    const sortedFamilies = [...groups.values()].sort((a, b) => {
        const orderA = a.family?.order != null ? Number(a.family.order) : null;
        const orderB = b.family?.order != null ? Number(b.family.order) : null;

        if (orderA == null && orderB == null) {
            return String(a.family?.name ?? "").localeCompare(
                String(b.family?.name ?? ""),
                "es",
            );
        }
        if (orderA == null) return 1;
        if (orderB == null) return -1;
        return orderA - orderB;
    });

    const out = [];
    for (const { family, files: famFiles } of sortedFamilies) {
        out.push(makeGroup(family, famFiles));
    }

    // Los archivos sin familia se muestran al final, sin encabezado de familia
    if (withoutFamily.length > 0) {
        out.push(makeGroup(null, withoutFamily));
    }

    return out;
});

const visibleGroups = computed(() => {
    const out = [];

    for (const g of groupedFiles.value) {
        const visibleFilesForFamily = g.files;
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
    }

    return out;
});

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
});

onBeforeUnmount(() => {
    if (lightbox) {
        lightbox.destroy();
        lightbox = null;
    }
});

watch(
    () => files.value,
    () => {
        selectedSubcategoryByFamily.clear();
        reloadLightbox();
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
        selectedSubcategoryByFamily.clear();
    },
);
</script>
