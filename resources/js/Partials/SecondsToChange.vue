<template>
    <!-- <div 
    class="
    grid place-items-center text-center h-svh" 
    :class="'bg-[url(\''+CarouselImageSource[MEDIUM[_mediumId]]+'\')]' "
    > -->
    <div class="grid place-items-center text-center h-svh">
        <img src="./assets/images/LogoSWFNew-Blue.png" alt="" />
        <div class="font-display text-black">
            <p class="text-7xl">{{ tick }}/{{ TIME_INTERVAL }}</p>
            <p class="text-4xl">{{ MEDIUM[_mediumId] }}</p>
            <p class="font-sans text-sm">
                {{ CarouselImageSource[MEDIUM[_mediumId]] }}
            </p>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref } from "vue";

const CarouselImageSource = Object.freeze({
    KENDARAAN: "./assets/images/blue-subaru-evening.png",
    RUMAH: "./assets/images/living-room-table-on-left-side.png",
    GEDUNG: "./assets/images/office-white-wide.png",
});

const MEDIUM = ["KENDARAAN", "RUMAH", "GEDUNG"];
const _mediumId = ref(2);

const tick = ref(0);
const TIME_INTERVAL = 5;

function updateTick() {
    setTimeout(() => {
        if (tick.value == TIME_INTERVAL) {
            _mediumId.value == MEDIUM.length - 1
                ? (_mediumId.value = 0)
                : _mediumId.value++;
            tick.value = 0;
        }
        tick.value++;
        updateTick();
    }, 1000 - new Date().getMilliseconds());
}

onMounted(() => {
    // updateTick();
});
</script>
