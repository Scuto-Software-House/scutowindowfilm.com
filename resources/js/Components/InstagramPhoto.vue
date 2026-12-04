<script setup>
import {
    TransitionRoot,
    TransitionChild,
    Dialog,
    DialogPanel,
} from "@headlessui/vue";
import { ref } from "vue";

import { PhArrowsOut, PhX } from "@phosphor-icons/vue";

const props = defineProps({
    image_url: String,
});

const isOpen = ref(false);
const triggerButton = ref(null);
function toggleModal() {
    isOpen.value = !isOpen.value;
}

// Kembalikan fokus keyboard ke foto setelah lightbox ditutup. Ditunda 1 frame karena
// Headless UI memindahkan fokus sendiri saat dialog dilepas, sehingga focus() langsung tertimpa
function restoreFocus() {
    requestAnimationFrame(() => triggerButton.value?.focus());
}
</script>

<template>
    <button
        ref="triggerButton"
        type="button"
        @click="toggleModal()"
        aria-label="Perbesar foto galeri"
        class="group block relative rounded-lg w-full aspect-square md:aspect-video overflow-hidden cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-black focus-visible:ring-offset-2"
    >
        <img
            :src="image_url"
            alt=""
            loading="lazy"
            decoding="async"
            class="group-hover:scale-105 w-full h-full object-cover transition-transform duration-500 motion-reduce:transition-none"
        />
        <span
            class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-colors"
            aria-hidden="true"
        ></span>
        <!-- Ikon expand selalu tampil (bukan hanya saat hover) agar di layar sentuh tetap terlihat bisa diperbesar -->
        <span
            class="right-2 bottom-2 absolute place-items-center grid bg-white/90 rounded-full w-8 h-8 text-black"
            aria-hidden="true"
            ><ph-arrows-out :size="16"
        /></span>
    </button>
    <TransitionRoot
        appear
        :show="isOpen"
        as="template"
        @after-leave="restoreFocus"
    >
        <Dialog as="div" @close="toggleModal()" class="relative z-40">
            <TransitionChild
                as="template"
                enter="duration-300 ease-out"
                enter-from="opacity-0"
                leave="duration-200 ease-in"
                enter-to="opacity-100"
                leave-from="opacity-100"
                leave-to="opacity-0"
            >
                <div class="fixed inset-0 bg-black/50" />
            </TransitionChild>
            <div class="fixed inset-0 overflow-y-auto">
                <div
                    class="flex min-h-full items-center justify-center p-4 text-center"
                >
                    <TransitionChild
                        as="template"
                        enter="duration-300 ease-out"
                        enter-from="opacity-0 scale-95"
                        enter-to="opacity-100 scale-100"
                        leave="duration-200 ease-in"
                        leave-from="opacity-100 scale-100"
                        leave-to="opacity-0 scale-95"
                    >
                        <DialogPanel
                            class="relative w-full max-w-md md:max-w-5xl transform overflow-hidden bg-white text-left align-middle shadow-xl transition-all"
                        >
                            <button
                                type="button"
                                @click="toggleModal()"
                                aria-label="Tutup foto"
                                class="absolute top-2 right-2 w-10 aspect-square rounded-full bg-white/90 hover:bg-white grid place-items-center focus:outline-none focus-visible:ring-2 focus-visible:ring-black"
                            >
                                <ph-x :size="20" />
                            </button>
                            <img
                                :src="image_url"
                                alt="Foto pemasangan Scuto Window Film"
                            />
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>
