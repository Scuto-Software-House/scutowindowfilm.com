<template>
    <!-- Pola accordion ARIA (button + region). Status buka dikendalikan parent: selalu tepat 1 item terbuka -->
    <div>
        <h3>
            <button
                type="button"
                :id="buttonId"
                :aria-expanded="isOpen"
                :aria-controls="panelId"
                :aria-disabled="isOpen"
                @click="emit('select')"
                class="flex justify-between items-center gap-6 py-6 focus-visible:rounded-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-black w-full text-left"
                :class="isOpen ? 'cursor-default' : 'cursor-pointer'"
            >
                <span class="font-bold text-black uppercase tracking-wide">{{
                    question
                }}</span>
                <span
                    class="flex-none place-items-center grid border rounded-full w-9 h-9 transition-colors duration-300"
                    :class="
                        isOpen
                            ? 'bg-black border-black text-white'
                            : 'border-black/20'
                    "
                    aria-hidden="true"
                >
                    <PhMinus v-if="isOpen" :size="16" />
                    <PhPlus v-else :size="16" />
                </span>
            </button>
        </h3>
        <!-- grid-rows 0fr -> 1fr membuat tinggi bisa dianimasikan; invisible saat tertutup agar tidak dibaca screen reader -->
        <div
            :id="panelId"
            role="region"
            :aria-labelledby="buttonId"
            class="grid transition-[grid-template-rows,visibility] duration-300 ease-out motion-reduce:transition-none"
            :class="
                isOpen ? 'grid-rows-[1fr] visible' : 'grid-rows-[0fr] invisible'
            "
        >
            <div class="overflow-hidden">
                <p class="pr-4 md:pr-14 pb-6 text-body leading-relaxed">
                    {{ answer }}
                </p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from "vue";
import { PhPlus, PhMinus } from "@phosphor-icons/vue";

const props = defineProps({
    itemId: { type: String, required: true },
    question: String,
    answer: String,
    isOpen: Boolean,
});

const emit = defineEmits(["select"]);

const buttonId = computed(() => `${props.itemId}-button`);
const panelId = computed(() => `${props.itemId}-panel`);
</script>
