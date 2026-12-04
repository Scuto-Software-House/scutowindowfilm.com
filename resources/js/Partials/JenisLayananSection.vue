<template>
    <section id="JenisLayananSection">
        <div id="KacaFilmGedung" class="bg-white py-12 md:py-20 lg:py-24">
            <div class="mx-auto px-4 sm:px-6 lg:px-8 container">
                <div
                    class="flex md:flex-row flex-col items-center gap-8 md:gap-10 lg:gap-16 mb-16 md:mb-24"
                >
                    <div class="w-full md:w-1/2 lg:w-5/12">
                        <img
                            src="../../images/Image Gedung.jpg"
                            alt="Kaca Film Gedung Modern"
                            class="shadow-lg rounded-lg w-full h-auto object-cover aspect-[4/3] sm:aspect-video md:aspect-[4/3]"
                        />
                    </div>

                    <div class="w-full md:w-1/2 lg:w-7/12 text-left">
                        <h2
                            class="font-display text-[5rem] text-black leading-none"
                        >
                            Kaca Film Gedung
                        </h2>
                        <p class="mb-4 font-semibold text-blue-600 text-base">
                            Solusi Kaca Film Profesional untuk Bangunan Modern
                        </p>
                        <p
                            class="mb-6 text-gray-600 text-sm sm:text-base leading-relaxed"
                        >
                            Kaca Film Scuto untuk gedung membantu meningkatkan
                            kenyamanan, keamanan, dan efisiensi energi dengan
                            melindungi permukaan kaca dari panas berlebih dan
                            benturan. Selain menjaga privasi, kaca film ini juga
                            memperkuat struktur kaca serta mengoptimalkan
                            performa pendinginan ruangan. Tersedia dalam
                            berbagai tingkat kegelapan sesuai kebutuhan bangunan
                            modern.
                        </p>
                        <!-- TODO(QA F2): tombol "Selengkapnya" Gedung disembunyikan sementara karena belum ada info/halaman lanjutan.
                             Saat infonya ada: aktifkan lagi dan isi href tujuan yang benar (jangan href="#", itu melempar pengunjung ke atas halaman).
                        <a href="#" class="inline-block hover:bg-blue-600 px-5 py-2.5 border border-blue-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 font-medium text-blue-600 hover:text-white text-sm transition-colors duration-300">
                            Selengkapnya
                        </a>
                        -->
                    </div>
                </div>
            </div>
        </div>
        <div id="KacaFilmRumah" class="py-12 md:py-20 lg:py-24">
            <div class="mx-auto px-4 sm:px-6 lg:px-8 container">
                <div
                    class="flex md:flex-row flex-col items-center gap-8 md:gap-10 lg:gap-16"
                >
                    <div
                        class="order-1 md:order-none w-full md:w-1/2 lg:w-7/12 text-left"
                    >
                        <h2
                            class="font-display text-[5rem] text-black leading-none"
                        >
                            Kaca Film Rumah
                        </h2>
                        <p class="mb-4 font-semibold text-blue-600 text-base">
                            Solusi terbaik untuk menciptakan hunian yang lebih
                            nyaman, aman dan hemat energi.
                        </p>
                        <p
                            class="mb-6 text-gray-600 text-sm sm:text-base leading-relaxed"
                        >
                            Dengan teknologi canggih, Kaca Film Scuto mampu
                            mengurangi panas hingga 80% dan memblokir sinar UV
                            hingga 99%. Selain menjaga privasi tanpa mengurangi
                            cahaya alami, kaca film ini juga memiliki lapisan
                            keamanan untuk mencegah pecah saat benturan. Pilihan
                            tepat untuk rumah yang lebih nyaman, aman, dan hemat
                            energi.
                        </p>
                        <!-- TODO(QA F2): tombol "Selengkapnya" Rumah disembunyikan sementara karena belum ada info/halaman lanjutan.
                             Saat infonya ada: aktifkan lagi dan isi href tujuan yang benar (jangan href="#", itu melempar pengunjung ke atas halaman).
                        <a href="#" class="inline-block hover:bg-blue-600 px-5 py-2.5 border border-blue-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 font-medium text-blue-600 hover:text-white text-sm transition-colors duration-300">
                            Selengkapnya
                        </a>
                        -->
                    </div>

                    <div
                        class="order-none md:order-1 w-full md:w-1/2 lg:w-5/12"
                    >
                        <img
                            src="../../images/Image Rumah.jpg"
                            alt="Interior Rumah Nyaman dengan Kaca Film"
                            class="shadow-lg rounded-lg w-full h-auto object-cover aspect-[4/3] sm:aspect-video md:aspect-[4/3]"
                        />
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
// Path gambar Anda:
// - /images/kaca-film-gedung.jpg
// - /images/kaca-film-rumah.jpg
// Pastikan gambar ada di public/images/ atau sesuaikan path jika menggunakan Vite untuk memproses gambar dari resources/images/
</script>

<style scoped>
/* Jika Anda menggunakan font display kustom (seperti Bebas Neue, Anton, Oswald) */
/* pastikan sudah terkonfigurasi di tailwind.config.js atau diimpor di CSS global. */
/* .font-display { font-family: 'NamaFontAnda', sans-serif; } */

/* Untuk memastikan gambar tidak terdistorsi dan mengisi area dengan baik */
img {
    object-position: center;
    /* Default, tapi bisa disesuaikan jika fokus gambar tidak di tengah */
}
</style>
