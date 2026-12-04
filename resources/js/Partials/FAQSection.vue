<script setup>
import { ref } from "vue";
import CollapsableFAQ from "@/Components/CollapsableFAQ.vue";

// Selalu tepat 1 FAQ terbuka; default FAQ pertama
const activeIndex = ref(0);

const QnAList = [
    {
        question: "Apa Fungsi Scuto Window Film?",
        answer: "Scuto Window Film adalah kaca film kualitas terbaik dengan (USA Advance Technology) yang terlihat gelap di luar namun cerah di dalam. Scuto Window Film melindungi 99% dari sinar UV dan 99.5% menolak panas matahari yang akan masuk ke dalam kabin atau ruangan. Serta memberikan perlindungan privasi dan rasa nyaman untuk Anda.",
    },
    {
        question: "Apakah ada garansi?",
        answer: "Scuto Window Film memiliki garansi 5 tahun. Garansi yang dapat diklaim yaitu perubahan warna (pudar) dan lem korosi (timbulnya gelembung) pada permukaan kaca film.",
    },
    {
        question: "Berapa lama proses instalasi Scuto Window Film?",
        answer: "Dalam kondisi yang ideal, pemasangan Scuto Window Film dapat dilakukan dalam waktu 2-3 jam.",
    },
    {
        question: "Ada tipe kaca film apa saja di Scuto Window Film?",
        answer: "Scuto Window Film memiliki 2 tipe yaitu Savvy Black dan Signature Black.",
    },
];
</script>

<template>
    <section id="FAQ" class="">
        <div class="place-items-center grid h-full">
            <div class="relative pt-28 pb-32 container">
                <h2
                    class="font-display text-[5rem] text-black md:text-[17vh] text-center leading-none"
                >
                    FAQ
                </h2>
                <p class="text-body text-center leading-relaxed">
                    Frequently Asked Question
                </p>
                <div
                    class="border-black/10 mx-auto mt-12 border-y divide-y divide-black/10 max-w-3xl"
                >
                    <CollapsableFAQ
                        v-for="(QA, index) in QnAList"
                        :key="index"
                        :item-id="`faq-${index}`"
                        :question="QA.question"
                        :answer="QA.answer"
                        :is-open="activeIndex === index"
                        @select="activeIndex = index"
                    />
                </div>
            </div>
        </div>
    </section>
</template>
