<template>
    <div
        style="background-image: url(&quot;images/road.jpg&quot;)"
        class="bg-cover w-full md:aspect-[8/6] aspect-[4/3]"
        :style="`filter: brightness(${default_brightness - _selectedLevel / 3}%);`"
    ></div>
    <div class="grid grid-cols-1 md:grid-cols-4 mt-4">
        <div class="col-span-1">
            <h2 class="font-display leading-none text-center">
                {{ vlt[_selectedLevel] }}%
            </h2>
            <p class="text-[1.4vh] md:text-[1vw] leading-tight text-center">
                Visible Light Transmission
            </p>
            <div class="flex justify-center gap-3 my-2">
                <button
                    v-for="(level, index) in Object.entries(vlt)"
                    :key="index"
                    class="w-[10vw] aspect-square rounded-full grid place-items-center hover:bg-black hover:text-white hover:border-transparent transition-all"
                    @click="_selectedLevel = level[0]"
                    :class="{
                        'bg-white text-black': _selectedLevel != level[0],
                        'bg-black text-white': _selectedLevel == level[0],
                    }"
                >
                    <p>{{ level[0] }}</p>
                </button>
            </div>
        </div>
        <div class="col-span-1">
            <h2 class="font-display leading-none text-center">{{ uvr }}%</h2>
            <p class="text-[1.4vh] md:text-[1vw] leading-tight text-center">
                UV Rejection
            </p>
        </div>
        <div class="col-span-1">
            <h2 class="font-display leading-none text-center">{{ irr }}%</h2>
            <p class="text-[1.4vh] md:text-[1vw] leading-tight text-center">
                IR Rejection
            </p>
        </div>
        <div class="col-span-1">
            <h2 class="font-display leading-none text-center">{{ tser }}%</h2>
            <p class="text-[1.4vh] md:text-[1vw] leading-tight text-center">
                Total Solar Energy Rejection
            </p>
        </div>
    </div>
</template>

<script setup>
import { ref } from "vue";

const props = defineProps({
    default_brightness: Number,
    vlt: Object,
    uvr: Number,
    irr: Number,
    tser: Number,
});

const _selectedLevel = ref(40);
</script>
