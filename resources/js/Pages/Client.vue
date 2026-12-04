<script setup>
import HeroSection from "@/Partials/HeroSection.vue";
import AboutSection from "@/Partials/AboutSection.vue";
import SpecificationSection from "@/Partials/SpecificationSection.vue";
import WarrantySection from "@/Partials/WarrantySection.vue";
import GalerySection from "@/Partials/GalerySection.vue";
import OutletSection from "@/Partials/OutletSection.vue";
import FAQSection from "@/Partials/FAQSection.vue";
import TentangKamiSection from "@/Partials/AboutUsSection.vue";
import KenapaKamiSection from "@/Partials/WhyUsSection.vue";
import ProdukUnggulanSection from "@/Partials/ProdukUnggulanSection.vue";
import LayananLainSection from "@/Partials/LayananLainSection.vue";
import JenisLayananSection from "@/Partials/JenisLayananSection.vue";
import Footer from "@/Partials/Footer.vue";

const WHATSAPP_URL =
    "https://wa.me/6282298986916?text=Hi%20Scuto%20Window%20Film,%20Saya%20Ingin%20Bertanya%20Seputar%20Produk";
</script>

<template>
    <HeroSection />
    <TentangKamiSection />
    <KenapaKamiSection />
    <ProdukUnggulanSection />
    <SpecificationSection />
    <LayananLainSection />
    <JenisLayananSection />
    <WarrantySection />
    <GalerySection />
    <OutletSection />
    <FAQSection />
    <Footer />

    <!-- z-20: di atas konten (z-10), di bawah menu mobile (z-30) dan lightbox galeri (z-40) -->
    <a
        :href="WHATSAPP_URL"
        target="_blank"
        rel="noopener"
        aria-label="Chat WhatsApp Scuto Window Film (tab baru)"
        class="right-6 md:right-8 bottom-6 md:bottom-8 z-20 fixed place-items-center grid bg-[#25D366] hover:bg-[#1EBE5B] shadow-[0_4px_12px_rgba(0,0,0,0.15)] rounded-full focus:outline-none focus-visible:ring-2 focus-visible:ring-black focus-visible:ring-offset-2 w-14 h-14 text-white transition-colors"
    >
        <img src="../../images/whatsapp-white.svg" alt="" class="w-7 h-7" />
    </a>
</template>
