<script setup>
import iconExtraordinary from "../../images/Icon Extraordinary.png";
import iconUltraDurable from "../../images/Icon Ultra Durable.png";
import iconClearSignal from "../../images/Icon Clear Signal Transmision.png";
import iconLowReflectivity from "../../images/Icon Low Reflectivity.png";
import iconCorrosionResistant from "../../images/Icon Corrosion Resistant.png";

const FEATURES = [
    {
        icon: iconExtraordinary,
        title: "Extraordinary Solar Rejection",
        description:
            "Penolakan matahari yang tinggi hingga 65% total energi matahari (TSER)",
    },
    {
        icon: iconUltraDurable,
        title: "Ultra Durable Performance",
        description: "Tidak pudar dan tahan gores dengan lapisan Hard Coat",
    },
    {
        icon: iconClearSignal,
        title: "Clear Signal Transmission",
        description: "Bekerja dengan sistem GPS RFID dan ponsel",
    },
    {
        icon: iconLowReflectivity,
        title: "Low Reflectivity",
        description:
            "Konstruksi film inovatif yang memberikan rendah reflektansi cahaya",
    },
    {
        icon: iconCorrosionResistant,
        title: "Corrosion Resistant",
        description:
            "Daya tahan super kuat dengan lapisan Titanium Nitrida Inert (TiN)",
    },
];
</script>

<template>
    <section
        id="KenapaKamiSection"
        class="bg-white pt-12 md:pt-16 pb-20 md:pb-28"
    >
        <div class="container">
            <div class="text-center">
                <!-- min(17vh, 11vw): tetap besar di desktop, tapi tidak meluber di tablet portrait (layar tinggi tapi sempit) -->
                <h2
                    class="font-display text-[5rem] text-black md:text-[min(17vh,11vw)] leading-none"
                >
                    Kenapa Harus Kami?
                </h2>
                <div
                    class="bg-blue-500 mx-auto mt-4 w-24 h-1.5"
                    aria-hidden="true"
                ></div>

                <p class="mx-auto mt-8 max-w-3xl text-body leading-relaxed">
                    Scuto Window Film dikembangkan pada tahun 2019 dan dirancang
                    khusus untuk negara tropis seperti Indonesia. Produk kami
                    melindungi dari sinar UV dan panas matahari secara lebih
                    efektif dibandingkan merek lain. Scuto Window Film mengusung
                    perlindungan keamanan kelas atas (USA Advance Technology)
                    yang terlihat gelap dari luar namun tetap cerah dari dalam.
                </p>
            </div>

            <!-- Di bawah xl: daftar ikon di kiri teks (lebih ringkas). xl: 5 kolom; di bawah itu judul seperti EXTRAORDINARY tidak muat 5 kolom.
                 xl: tiap item subgrid 3 baris (ikon, judul, deskripsi) agar deskripsi sejajar walau judulnya 1 atau 2 baris -->
            <ul
                class="gap-x-10 gap-y-8 xl:gap-x-8 xl:gap-y-0 grid sm:grid-cols-2 xl:grid-cols-5 mt-14 md:mt-20"
            >
                <li
                    v-for="feature in FEATURES"
                    :key="feature.title"
                    class="gap-x-4 grid grid-cols-[3rem_1fr] xl:grid-cols-1 xl:grid-rows-[subgrid] xl:row-span-3 xl:text-center"
                >
                    <img
                        :src="feature.icon"
                        alt=""
                        class="row-span-2 xl:row-span-1 xl:mx-auto xl:mb-4 w-12 xl:w-20 h-12 xl:h-20 object-contain"
                    />
                    <h3 class="font-bold text-black uppercase tracking-wide">
                        {{ feature.title }}
                    </h3>
                    <p class="mt-1 text-[0.875rem] text-body leading-relaxed">
                        {{ feature.description }}
                    </p>
                </li>
            </ul>
        </div>
    </section>
</template>
