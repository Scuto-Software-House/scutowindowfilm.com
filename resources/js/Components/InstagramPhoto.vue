<script setup>
import { TransitionRoot, TransitionChild, Dialog, DialogPanel } from '@headlessui/vue';
import { ref } from 'vue'

import { PhArrowUpRight, PhX } from "@phosphor-icons/vue";

const props = defineProps({
    image_url : String
})

const isOpen = ref(false)
function toggleModal() { isOpen.value = !isOpen.value; }

</script>

<template>
    <button type="button" @click="toggleModal()" aria-label="Perbesar foto galeri" class="block w-full cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-black focus-visible:ring-offset-2">
        <span class="block aspect-square bg-cover bg-center relative hover:shadow-lg hover:-translate-y-1 transition-all" :style="`background-image: url(${image_url});`">
            <span class="absolute bottom-0 right-0 w-6 aspect-square bg-white grid place-items-center" aria-hidden="true"><ph-arrow-up-right :size="22" /></span>
        </span>
    </button>
    <TransitionRoot appear :show="isOpen" as="template">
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
                <div class="flex min-h-full items-center justify-center p-4 text-center">
                    <TransitionChild
                        as="template"
                        enter="duration-300 ease-out"
                        enter-from="opacity-0 scale-95"
                        enter-to="opacity-100 scale-100"
                        leave="duration-200 ease-in"
                        leave-from="opacity-100 scale-100"
                        leave-to="opacity-0 scale-95"
                    >
                        <DialogPanel class="relative w-full max-w-md md:max-w-5xl transform overflow-hidden bg-white text-left align-middle shadow-xl transition-all" >
                            <button type="button" @click="toggleModal()" aria-label="Tutup foto" class="absolute top-2 right-2 w-10 aspect-square rounded-full bg-white/90 hover:bg-white grid place-items-center focus:outline-none focus-visible:ring-2 focus-visible:ring-black">
                                <ph-x :size="20" />
                            </button>
                            <img :src="image_url" alt="Foto pemasangan Scuto Window Film">
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>