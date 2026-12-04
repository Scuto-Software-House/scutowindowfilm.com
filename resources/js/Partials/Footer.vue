<script setup>
import {
    PhWhatsappLogo,
    PhEnvelope,
    PhInstagramLogo,
    PhFacebookLogo,
} from "@phosphor-icons/vue";

const WHATSAPP_URL =
    "https://wa.me/6282298986916?text=Hi%20Scuto%20Window%20Film,%20Saya%20Ingin%20Bertanya%20Seputar%20Produk";
const WHATSAPP_DISPLAY = "0822-9898-6916";
const EMAIL = "scutowindowsfilm@gmail.com";
const SOCIAL_LINKS = [
    {
        label: "Instagram",
        url: "https://www.instagram.com/scutowindowfilm.official/",
        icon: PhInstagramLogo,
    },
    {
        label: "Facebook",
        url: "https://www.facebook.com/scuto.id",
        icon: PhFacebookLogo,
    },
];
const CURRENT_YEAR = new Date().getFullYear();
</script>
<template>
    <footer class="bg-black text-white">
        <div class="pt-20 md:pt-28 pb-10 container">
            <div
                class="gap-10 lg:gap-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12"
            >
                <div class="lg:col-span-3">
                    <img
                        src="../../images/LogoSWFNew-Blue.png"
                        alt="Scuto Window Film"
                        class="w-44 h-auto"
                    />
                    <div class="flex items-center gap-2 mt-4">
                        <img
                            src="../../images/logo-usa-advanced-technologies.png"
                            alt="USA Advanced Technologies"
                            class="w-auto h-16"
                        />
                        <img
                            src="../../images/logo-warranty.png"
                            alt="Garansi 5 tahun"
                            class="w-auto h-16"
                        />
                    </div>
                </div>

                <div class="lg:col-span-3">
                    <p class="mb-3 font-bold text-xs uppercase tracking-widest">
                        Head Office
                    </p>
                    <p class="text-[0.875rem] text-white/70 leading-relaxed">
                        Jl. Taman Surya 3 Blok F1 No.63, Pegadungan, Kec.
                        Kalideres, Kota Jakarta Barat, DKI Jakarta 11830
                    </p>
                </div>

                <div class="lg:col-span-3">
                    <p class="mb-3 font-bold text-xs uppercase tracking-widest">
                        Opening Hour
                    </p>
                    <p class="text-[0.875rem] text-white/70 leading-relaxed">
                        Mon – Sun : 9 am – 7 pm
                    </p>
                </div>

                <div class="lg:col-span-3">
                    <p class="mb-3 font-bold text-xs uppercase tracking-widest">
                        Hubungi Kami
                    </p>
                    <ul class="space-y-2 text-[0.875rem] text-white/70">
                        <li>
                            <a
                                :href="WHATSAPP_URL"
                                target="_blank"
                                rel="noopener"
                                class="inline-flex items-center gap-2 hover:text-white transition-colors"
                            >
                                <PhWhatsappLogo :size="18" aria-hidden="true" />
                                {{ WHATSAPP_DISPLAY }}
                            </a>
                        </li>
                        <li>
                            <a
                                :href="`mailto:${EMAIL}`"
                                class="inline-flex items-center gap-2 hover:text-white break-all transition-colors"
                            >
                                <PhEnvelope
                                    :size="18"
                                    aria-hidden="true"
                                    class="flex-none"
                                />
                                {{ EMAIL }}
                            </a>
                        </li>
                    </ul>
                    <div class="flex gap-3 mt-5">
                        <a
                            v-for="social in SOCIAL_LINKS"
                            :key="social.label"
                            :href="social.url"
                            target="_blank"
                            rel="noopener"
                            :aria-label="`${social.label} Scuto Window Film`"
                            class="place-items-center grid hover:bg-white border border-white/20 hover:border-white rounded-full w-10 h-10 hover:text-black transition-colors"
                        >
                            <component
                                :is="social.icon"
                                :size="18"
                                aria-hidden="true"
                            />
                        </a>
                    </div>
                </div>
            </div>

            <div
                class="mt-16 md:mt-24 pt-8 border-white/10 border-t text-white/50 text-xs"
            >
                © {{ CURRENT_YEAR }} Scuto Window Film. All rights reserved.
            </div>
        </div>
    </footer>
</template>
