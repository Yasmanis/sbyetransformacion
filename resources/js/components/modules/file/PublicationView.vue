<template>
    <q-dialog v-model="dialogModel" persistent>
        <q-card style="width: 350px">
            <dialog-header-component
                icon="mdi-eye-outline"
                :title="$t('file.publication_view')"
                closable
                @close="dialogModel = false"
            />
            <q-card-section class="col">
                <file-card
                    :file="object"
                    :category="{
                        name: object.category_str,
                    }"
                    :show-name="
                        defaultsCategories.includes(
                            object.category_str?.toLowerCase(),
                        )
                    "
                />
            </q-card-section>
            <q-separator />
            <q-card-actions align="right">
                <btn-cancel-component @click="dialogModel = false" />
            </q-card-actions>
        </q-card>
    </q-dialog>
</template>

<script setup>
defineOptions({
    name: "FormComponent",
});

import { computed } from "vue";
import DialogHeaderComponent from "../../base/DialogHeaderComponent.vue";
import BtnCancelComponent from "../../btn/BtnCancelComponent.vue";
import FileCard from "../../landing/FileCard.vue";

const props = defineProps({
    modelValue: Boolean,
    object: {
        type: Object,
        default: null,
    },
});

const emits = defineEmits(["update:modelValue"]);

const dialogModel = computed({
    get: () => props.modelValue,
    set: (val) => emits("update:modelValue", val),
});

const defaultsCategories = ["post", "posts", "newsletter", "newsletters"];
</script>
