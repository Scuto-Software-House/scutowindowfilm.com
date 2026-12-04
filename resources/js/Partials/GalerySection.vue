<script setup>
import InstagramPhoto from "@/Components/InstagramPhoto.vue";
const photos = [
    "images/wf-services/3.jpg",
    "images/wf-services/2.jpg",
    "images/wf-services/4.jpg",
    "images/wf-services/9.jpg",
    "images/wf-services/11.jpg",
    "images/wf-services/14.jpg",
];
</script>
<template>
    <section id="GalerySection">
        <div class="pt-28 pb-32 container">
            <div class="text-center">
                <!-- min(17vh, 11vw): tetap besar di desktop, tapi tidak meluber di tablet portrait (layar tinggi tapi sempit) -->
                <h2
                    class="font-display text-[5rem] text-black md:text-[min(17vh,11vw)] leading-none"
                >
                    Galeri
                </h2>
                <div
                    class="bg-blue-500 mx-auto mt-4 w-24 h-1.5"
                    aria-hidden="true"
                ></div>
            </div>
            <div
                class="gap-2 md:gap-4 grid grid-cols-2 md:grid-cols-3 mt-12 md:mt-16"
            >
                <InstagramPhoto
                    v-for="(photo, index) in photos"
                    :key="index"
                    :image_url="photo"
                />
            </div>
        </div>
    </section>
</template>
