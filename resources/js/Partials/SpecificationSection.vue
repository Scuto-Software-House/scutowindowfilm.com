<script setup>
import CarReflectUVLightPreview from "@/Components/CarReflectUVLightPreview.vue";
import SpecificationDisplay from "@/Components/SpecificationDisplay.vue";
import ComparationSpecificationDisplay from "@/Components/ComparationSpecificationDisplay.vue";

import {
    PhArrowRight,
    PhArrowLeft,
    PhSquareSplitHorizontal,
} from "@phosphor-icons/vue";

import { onMounted, ref } from "vue";

const SAVVY_BLACK_SPEC_TABLE = { uvr: 100, irr: 90, tser: 58 };
const SAVVY_BLACK_SPEC_VLT_LEVEL = { 40: 30, 60: 14, 80: 6 };
const SIGNATURE_BLACK_SPEC_TABLE = { uvr: 100, irr: 99, tser: 65 };
const SIGNATURE_BLACK_SPEC_VLT_LEVEL = { 40: 35, 60: 20, 80: 10 };

const _activeTypePreview = ref("Signature Black");
const _isShowComparation = ref(false);

const _isOnThreshold = ref(true);

const _scrollValue = ref(0);
const _windowHeight = ref(0);

onMounted(() => {
    scrollFunction();
});
window.onscroll = () => {
    scrollFunction();
};

function scrollFunction() {
    _scrollValue.value = document.documentElement.scrollTop;
    _windowHeight.value =
        document.documentElement.scrollHeight -
        document.documentElement.clientHeight;

    if (document.documentElement.scrollTop >= 1305) {
        _isOnThreshold.value = true;
    }
}
</script>

<template>
    <section id="Specification">
        <div class="mt-6 mb-10 px-6 text-center">
            <h2 class="font-display text-[5rem] md:text-[17vh] leading-none">
                Comparation
            </h2>
            <p class="text-[1.4em]">
                Perbandingan Produk Savvy Black dan Signature Black
            </p>
        </div>
        <div class="relative h-svh">
            <div
                id="PreviewMode"
                class="absolute inset-0 transition-all"
                :class="{ 'opacity-0': _isShowComparation }"
            >
                <div id="selectType" class="relative py-4 container">
                    <div class="place-items-center grid container">
                        <div
                            class="p-2 rounded-full md:w-[50vw] font-bold text-xl text-center uppercase"
                            :class="{
                                'w-[20rem] flex-none uppercase font-bold text-center transition-all': true,
                                'bg-[#C9C9C9] hover:shadow-inner':
                                    _activeTypePreview == 'Savvy Black',
                                'bg-[#AF865E] shadow-inner text-white':
                                    _activeTypePreview == 'Signature Black',
                            }"
                        >
                            <div class="flex justify-between items-center">
                                <div
                                    class="hover:opacity-50 cursor-pointer"
                                    @click="
                                        _activeTypePreview =
                                            _activeTypePreview ==
                                            'Signature Black'
                                                ? 'Savvy Black'
                                                : 'Signature Black'
                                    "
                                >
                                    <ph-arrow-left :size="18" />
                                </div>
                                <p>{{ _activeTypePreview }}</p>
                                <div
                                    class="hover:opacity-50 cursor-pointer"
                                    @click="
                                        _activeTypePreview =
                                            _activeTypePreview ==
                                            'Signature Black'
                                                ? 'Savvy Black'
                                                : 'Signature Black'
                                    "
                                >
                                    <ph-arrow-right :size="18" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    id="specificationDisplay"
                    class="relative overflow-hidden container"
                >
                    <div
                        v-if="_isOnThreshold"
                        v-show="_activeTypePreview == 'Savvy Black'"
                    >
                        <SpecificationDisplay
                            :vlt="SAVVY_BLACK_SPEC_VLT_LEVEL"
                            :uvr="SAVVY_BLACK_SPEC_TABLE.uvr"
                            :irr="SAVVY_BLACK_SPEC_TABLE.irr"
                            :tser="SAVVY_BLACK_SPEC_TABLE.tser"
                        />
                    </div>
                    <div
                        v-if="_isOnThreshold"
                        v-show="_activeTypePreview == 'Signature Black'"
                    >
                        <SpecificationDisplay
                            :vlt="SIGNATURE_BLACK_SPEC_VLT_LEVEL"
                            :uvr="SIGNATURE_BLACK_SPEC_TABLE.uvr"
                            :irr="SIGNATURE_BLACK_SPEC_TABLE.irr"
                            :tser="SIGNATURE_BLACK_SPEC_TABLE.tser"
                        />
                    </div>
                </div>

                <div
                    id="carReflectUVLightPreview"
                    class="hidden md:block relative mt-8 mb-10 h-[55vh] overflow-hidden"
                >
                    <CarReflectUVLightPreview
                        v-if="_isOnThreshold"
                        class="transition-all"
                    />
                </div>
            </div>

            <div
                id="ComparationMode"
                v-if="_isShowComparation"
                class="absolute inset-0 opacity-0 transition-all"
                :class="{ 'opacity-100': _isShowComparation }"
            >
                <div class="grid grid-cols-2 container">
                    <div class="col-span-1 pr-1">
                        <div class="flex mb-4 py-4">
                            <div
                                class="bg-[#C9C9C9] shadow-inner px-[1vw] py-3 w-full font-bold text-center uppercase transition-all"
                            >
                                Savvy Black
                            </div>
                        </div>
                        <ComparationSpecificationDisplay
                            :default_brightness="100"
                            :vlt="SAVVY_BLACK_SPEC_VLT_LEVEL"
                            :uvr="SAVVY_BLACK_SPEC_TABLE.uvr"
                            :irr="SAVVY_BLACK_SPEC_TABLE.irr"
                            :tser="SAVVY_BLACK_SPEC_TABLE.tser"
                        />
                    </div>
                    <div class="col-span-1 pl-1">
                        <div class="flex mb-4 py-4">
                            <div
                                class="bg-[#AF865E] shadow-inner px-[1vw] py-3 w-full font-bold text-white text-center uppercase transition-all"
                            >
                                Signature Black
                            </div>
                        </div>
                        <ComparationSpecificationDisplay
                            :default_brightness="88"
                            :vlt="SIGNATURE_BLACK_SPEC_VLT_LEVEL"
                            :uvr="SIGNATURE_BLACK_SPEC_TABLE.uvr"
                            :irr="SIGNATURE_BLACK_SPEC_TABLE.irr"
                            :tser="SIGNATURE_BLACK_SPEC_TABLE.tser"
                        />
                    </div>
                </div>
            </div>

            <div class="h-full">
                <div
                    class="bottom-10 absolute inset-x-0 place-items-center md:place-items-start grid container"
                >
                    <button
                        @click="_isShowComparation = !_isShowComparation"
                        class="flex items-center gap-4 hover:bg-gray-200 border-black text-black primary_button"
                        :class="{
                            'bg-gray-50 text-black shadow-inner':
                                _isShowComparation,
                        }"
                    >
                        <PhSquareSplitHorizontal
                            class="text-base"
                            weight="fill"
                        />
                        Comparation
                    </button>
                </div>
            </div>
        </div>
    </section>
</template>
