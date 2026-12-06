<template>
    <q-dialog v-model="showDialog" persistent @show="emits('showing')">
        <q-card
            :style="{
                'min-width': !screen.xs ? '640px' : null,
            }"
            class="bg-custom-blue"
        >
            <dialog-header-component
                closable
                :separator="false"
                @close="showDialog = false"
            />
            <q-card-section class="q-pt-none" style="margin-top: -20px">
                <p class="text-center">
                    <b v-html="$t('publicaciones.comp.msg.title')"></b>
                </p>
                <p
                    class="text-center"
                    v-html="$t('publicaciones.comp.msg.body')"
                ></p>
                <p
                    class="text-center"
                    v-html="$t('publicaciones.comp.msg.requirements')"
                ></p>
                <p class="text-center">
                    {{ $t("publicaciones.comp.msg.review") }}
                </p>
                <p class="text-center">
                    <b>{{
                        $t("publicaciones.comp.msg.one_per_purchase")
                    }}</b>
                </p>
            </q-card-section>
            <q-card-actions align="center" class="q-mb-sm">
                <q-btn
                    no-caps
                    color="black"
                    :label="$t('publicaciones.comp.msg.register')"
                    padding="14px 25px"
                    @click="router.get('/contactame')"
                >
                </q-btn>
                <q-btn
                    no-caps
                    color="black"
                    padding="2px 25px"
                    @click="hideMsg"
                >
                    <span v-html="$t('publicaciones.comp.msg.hide')"></span>
                </q-btn>
            </q-card-actions>
        </q-card>
    </q-dialog>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import DialogHeaderComponent from "../../base/DialogHeaderComponent.vue";
import { LocalStorage, useQuasar } from "quasar";
import { router } from "@inertiajs/vue3";

defineOptions({
    name: "PublicationsMsgComponent",
});

const emits = defineEmits(["showing"]);

const screen = computed(() => {
    return useQuasar().screen;
});

const showDialog = ref(false);

onMounted(() => {
    if (!LocalStorage.hasItem("hide_publications_push")) {
        LocalStorage.setItem("hide_publications_push", false);
    }
    if (!LocalStorage.getItem("hide_publications_push")) {
        showDialog.value = true;
    }
});

const hideMsg = () => {
    LocalStorage.setItem("hide_publications_push", true);
    showDialog.value = false;
};
</script>
