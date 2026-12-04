<template>
    <section class="relative bg-[#1E1E1E]/30 h-svh" id="Hero">
        <TopBar />
        <video
            :src="`/videos/${MEDIUM[_mediumId]}-video.mp4`"
            class="-z-10 absolute inset-0 w-full h-full object-cover transition-all"
            style="filter: brightness(0.5) grayscale(100%)"
            autoplay
            muted
            loop
        ></video>

        <div class="flex flex-col h-full container">
            <div class="flex items-end h-full">
                <div class="flex-1 lg:flex-none lg:w-[40vw]">
                    <h1
                        class="font-display text-[5rem] text-white md:text-[17vh] leading-none"
                    >
                        High Class Safety Protection
                    </h1>
                    <div class="mt-4">
                        <a href="#Specification" class="primary_button"
                            >Look Inside</a
                        >
                    </div>
                </div>
            </div>
            <div class="flex justify-center items-center h-32">
                <p class="text-white text-xl lg:text-4xl animate-bounce">
                    <ph-arrow-down :size="32" />
                </p>
            </div>
        </div>
    </section>
</template>

<script setup>
import { PhArrowDown } from "@phosphor-icons/vue";

import TopBar from "@/Partials/TopBar.vue";
import { ref, onMounted } from "vue";

const TIME_INTERVAL = 6;
const MEDIUM = ["car", "building", "house"];

const _tick = ref(0);
const _mediumId = ref(0);

function updateTick() {
    setTimeout(() => {
        if (_tick.value == TIME_INTERVAL) {
            _mediumId.value == MEDIUM.length - 1
                ? (_mediumId.value = 0)
                : _mediumId.value++;
            _tick.value = 0;
        } else _tick.value++;
        updateTick();
    }, 1000 - new Date().getMilliseconds());
}

onMounted(() => {
    updateTick();
});
</script>
