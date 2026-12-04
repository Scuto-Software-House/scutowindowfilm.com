<template>
    <section id="Outlet" class="">
        <div class="place-items-center grid h-full">
            <div class="relative pt-28 pb-32 container">
                <h1 class="font-display text-black md:text-center leading-none">
                    Outlet
                </h1>
                <p class="text-body md:text-center leading-relaxed">
                    Scuto Window Film's Available at:
                </p>
                <div
                    class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 mt-8"
                >
                    <div :class="['col-span-4 row-span-2 aspect-[4/2]']">
                        <p class="py-2 font-bold text-xs uppercase">Sumatera</p>
                        <div
                            :class="[
                                'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-x-[25px] gap-y-[8px] mb-[18px]',
                            ]"
                        >
                            <OutletListItem
                                v-for="(outlet, index) in sumatera_outlets"
                                :key="index"
                                :name="outlet.name"
                                :address="outlet.address"
                                :province="outlet.province"
                            />
                            <OutletListItem
                                v-for="(outlet, index) in riau_outlets"
                                :key="index"
                                :name="outlet.name"
                                :address="outlet.address"
                                :province="outlet.province"
                            />
                        </div>
                        <hr class="" />
                        <p class="py-2 font-bold text-xs uppercase">Jawa</p>
                        <div
                            :class="[
                                'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-x-[25px] gap-y-[8px] mb-[18px]',
                            ]"
                        >
                            <OutletListItem
                                v-for="(outlet, index) in jawa_outlets"
                                :key="index"
                                :name="outlet.name"
                                :address="outlet.address"
                                :province="outlet.province"
                            />
                            <OutletListItem
                                v-for="(outlet, index) in jakarta_outlets"
                                :key="index"
                                :name="outlet.name"
                                :address="outlet.address"
                                :province="outlet.province"
                            />
                            <OutletListItem
                                v-for="(outlet, index) in yogyakarta_outlets"
                                :key="index"
                                :name="outlet.name"
                                :address="outlet.address"
                                :province="outlet.province"
                            />
                            <OutletListItem
                                v-for="(outlet, index) in banten_outlets"
                                :key="index"
                                :name="outlet.name"
                                :address="outlet.address"
                                :province="outlet.province"
                            />
                        </div>
                        <hr class="" />
                        <p class="py-2 font-bold text-xs uppercase">
                            Kalimantan
                        </p>
                        <div
                            :class="[
                                'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-x-[25px] gap-y-[8px] mb-[18px]',
                            ]"
                        >
                            <OutletListItem
                                v-for="(outlet, index) in kalimantan_outlets"
                                :key="index"
                                :name="outlet.name"
                                :address="outlet.address"
                                :province="outlet.province"
                            />
                        </div>
                        <hr class="" />
                        <p class="py-2 font-bold text-xs uppercase">Sulawesi</p>
                        <div
                            :class="[
                                'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-x-[25px] gap-y-[8px] mb-[18px]',
                            ]"
                        >
                            <OutletListItem
                                v-for="(outlet, index) in sulawesi_outlets"
                                :key="index"
                                :name="outlet.name"
                                :address="outlet.address"
                                :province="outlet.province"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import OutletListItem from "@/Components/OutletListItem.vue";

const outlets = [
    {
        name: "CASABLANCA",
        address:
            "Jl. KH Abdullah Syafei No.27, RT.1/RW.1, Manggarai Sel., Kec. Tebet, Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta 12810",
        province: "DKI JAKARTA",
    },
    {
        name: "KEMANG",
        address:
            "Jalan Bangka Raya No.5D, Jl. Kemang Raya No.Raya, RT.13/RW.1, Bangka, Kec. Mampang Prpt., Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta 12730",
        province: "DKI JAKARTA",
    },
    {
        name: "LENTENG AGUNG",
        address:
            "Jl. Raya Tj. Barat No.37C, RT.1/RW.2, Lenteng Agung, Kec. Jagakarsa, Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta 12530",
        province: "DKI JAKARTA",
    },
    {
        name: "PASAR BARU",
        address:
            "Jl. Samanhudi No.36 B, RT.1/RW.2, Ps. Baru, Kecamatan Sawah Besar, Jakarta, Daerah Khusus Ibukota Jakarta 10710",
        province: "DKI JAKARTA",
    },
    {
        name: "GREENLAKE",
        address:
            "Ruko Cordoba, Jl. Green Lake City Boulevard No.2, RT.006/RW.009, Petir, Kec. Cipondoh, Kota Tangerang, Banten 15147",
        province: "BANTEN",
    },
    {
        name: "CILEDUG",
        address:
            "Jl. HOS Cokroaminoto No.5, RT.001/RW.002, Cipadu, Kec. Larangan, Kota Tangerang, Banten 15155",
        province: "BANTEN",
    },
    {
        name: "DEPOK SAWANGAN",
        address:
            "Jl. Raya Sawangan No.3, Mampang, Kec. Pancoran Mas, Depok City, West Java 16436",
        province: "JAWA BARAT",
    },
    {
        name: "SUKABUMI",
        address:
            "Jl. R.A. Kosasih No.15, Kebonjati, Kec. Cikole, Kota Sukabumi, Jawa Barat 43192",
        province: "JAWA BARAT",
    },
    {
        name: "CIREBON",
        address:
            "Jl. Tuparev No.32, Sutawinangun, Kedawung, Cirebon, Jawa Barat 45153",
        province: "JAWA BARAT",
    },
    {
        name: "BANDUNG A YANI",
        address:
            "Jl. Jendral Ahmad Yani No.265, Cihapit, Kec. Bandung Wetan, Kota Bandung, Jawa Barat 40114",
        province: "JAWA BARAT",
    },
    {
        name: "PEKANBARU NANGKA",
        address:
            "Jl. Nangka no 320F (Sebelah Bank Bni) Jl. Tuanku Tambusai No.320 Kel. Labuh Baru Tim, Kec. Payung Sekaki Kota Pekanbaru - Riau 28124",
        province: "RIAU",
    },
    {
        name: "PALEMBANG VETERAN",
        address:
            "Jl. Veteran No.1053, 20 Ilir D. I, Kec. Ilir Tim. I, Kota Palembang, Sumatera Selatan 30114",
        province: "SUMATERA SELATAN",
    },
    {
        name: "PRABUMULIH",
        address:
            " Jl. Jenderal Sudirman, Muara Dua, Kec. Prabumulih Tim., Kota Prabumulih, Sumatera Selatan 31113",
        province: "SUMATERA SELATAN",
    },
    {
        name: "YOGYA DEMANGAN",
        address:
            "Jl. Laksda Adisucipto No.16, Demangan, Kec. Gondokusuman, Kota Yogyakarta, Daerah Istimewa Yogyakarta 40152",
        province: "YOGYAKARTA",
    },
    {
        name: "MAGELANG",
        address:
            "Jl. Jend. Sarwo Edhie Wibowo, Sarangan, Banyurojo, Kec. Mertoyudan, Magelang, Jawa Tengah 56172",
        province: "JAWA TENGAH",
    },
    {
        name: "SEMARANG",
        address:
            "Jl. Setia Budi No.31D, Tinjomoyo, Kec. Banyumanik, Kota Semarang, Jawa Tengah 50262",
        province: "JAWA TENGAH",
    },
    {
        name: "SURABAYA HRM",
        address:
            "Jl. Mayjen HR. Muhammad No.116, Pradahkalikendal, Kec. Dukuhpakis, Kota SBY, Jawa Timur 60226",
        province: "JAWA TIMUR",
    },
    {
        name: "SIDOARJO",
        address:
            "Ruko Plaza sebelah Bank Cimb Niaga Jl. Ahmad Yani No.40, Sidokumpul Kec. Sidoarjo, Rw4, Jawa Timur, Kabupaten Sidoarjo, Jawa Timur 61212",
        province: "JAWA TIMUR",
    },
    {
        name: "GRESIK",
        address:
            "Jl. Kalimantan no 10 GKB, Sekarsore, Roomo, Kecamatan Manyar, Kab Gresik, Jawa Timur 61151",
        province: "JAWA TIMUR",
    },
    {
        name: "KEDIRI",
        address:
            "Jl. Panglima Sudirman No 32D, RT 02 / RW 02, Ringin Anom, Kota Kediri, Jawa Timur 64129",
        province: "JAWA TIMUR",
    },
    {
        name: "TULUNGAGUNG",
        address:
            "Jl. Ki Mangun Sarkoro no 9,Dusun Talun Beji, Kec Boyolangu, Kab Tulungagung, Jawa Timur",
        province: "JAWA TIMUR",
    },
    {
        name: "MADIUN",
        address:
            "Jl. Panglima Sudirman No 46, Kejuron, Kec Taman, Kota Madiun, Jawa Timur 63132",
        province: "JAWA TIMUR",
    },
    {
        name: "PEKALONGAN",
        address:
            "Jl. Nasional 1 No.75, Bendan, Kec. Pekalongan Bar., Kota Pekalongan, Jawa Tengah 51119",
        province: "JAWA TENGAH",
    },
    {
        name: "BANDA ACEH",
        address: "jl dr mohammad hasan, aceh besar, Gp Lam Cot",
        province: "ACEH",
    },
    {
        name: "BANDUNG CIBIRU",
        address:
            "Jl. A.H. Nasution No.228, Cipadung Kulon, Kec. Panyileukan, Kota Bandung, Jawa Barat 40614",
        province: "JAWA BARAT",
    },
    {
        name: "PALEMBANG KENTEN",
        address:
            "JL. MP. Mangkunegara No. 173 Kelurahan 8 Ilir, Kecamatan Ilir Timur I, Palembang",
        province: "SUMATERA SELATAN",
    },
    {
        name: "SURABAYA WIYUNG",
        address:
            "Jln Raya Menganti, Ruko Taman Pondok Indah no28, Wiyung Surabaya",
        province: "JAWA TIMUR",
    },
    {
        name: "CIDENG",
        address:
            "Jl. Cideng Timur No.67 C, Petojo Sel., Kecamatan Gambir, Kota Jakarta Pusat, Daerah Khusus Ibukota Jakarta 10160",
        province: "DKI JAKARTA",
    },
    {
        name: "PONTIANAK",
        address:
            "Ruko berlantai 3. Jalan Pahlawan No.242 Pontianak (Samping Legita Cake) Pontianak - Kalimantan Barat",
        province: "KALIMANTAN BARAT",
    },
    {
        name: "YOGYA KALASAN",
        address:
            "Jl. Raya Solo - Yogyakarta No. 58 Glondong, Tirtomartani - Kec. Kalasan, Kab. Sleman DIY 55571 (Depan  Colombo Hotel, Sebelah ABC Motor Kalasan)",
        province: "YOGYAKARTA",
    },
    {
        name: "PEKANBARU SUDIRMAN",
        address:
            "Jl. Jend Sudirman, Tengkerang Tengah, Kec. Marpoyan Damai, Kota Pekanbaru - Riau 28125 (Sebelah Klinik Pratama Hope Face)",
        province: "RIAU",
    },
    {
        name: "PONDOK GEDE ",
        address:
            "Ruko Pondok Gede Indah, Jl. Raya Pd. Gede, RT.1/RW.8, Halim Perdana Kusumah, Kec. Makasar, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13810",
        province: "DKI JAKARTA",
    },
    {
        name: "CIJANTUNG",
        address:
            " ( sebrang halte STKIP Kusuma Negara, samping Shop&Drive ) Jl. Raya Bogor KM.24 no.59 Rt.2/RW.7 Susukan Kec. Ciracas Kota Jakarta Timur",
        province: "DKI JAKARTA",
    },
    {
        name: "SEMARANG3",
        address:
            "Jl. Majapahit no.283B rt.02/09 gemah, pedurungan, semarang (Depan burgerking, sebelah bakso pak cung)",
        province: "JAWA TENGAH",
    },
    {
        name: "PALU",
        address:
            "Jl. Wolter monginsidi No.56B, lolu  selatan kota palu sulawesi tengah 94111",
        province: "SULAWESI TENGAH",
    },
    {
        name: "OTISTA",
        address:
            "Jl. Otisa raya No 4 RT 1 RW 8 Bidara Cina, Kecamatan Jatinegara  Jakarta Timur",
        province: "DKI JAKARTA",
    },
    {
        name: "MANADO",
        address:
            "Jl. R.W Monginsidi No. 2 Malalayang Satu, Kota Manado Sulawesi Utara",
        province: "SULAWESI UTARA",
    },
    {
        name: "BINJAI",
        address:
            "Jalan Ksatria Nomor 1 lingkungan 3, Kelurahan ksatria, Kec Binjai Kota, Kota Binjai - Sumatera Utara 20714",
        province: "SUMATERA UTARA",
    },
    {
        name: "CIPAYUNG",
        address:
            "Jl. Cipayung Raya No.6 Blok T, RW.1, Cipayung, Kec. Cipayung, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13840",
        province: "DKI JAKARTA",
    },
    {
        name: "RADIO DALAM",
        address:
            "Jl. Radio Dalam Raya No.2A, RT.3/RW.8, Gandaria Utara, Kec. Kby. Baru, Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta 12140",
        province: "DKI JAKARTA",
    },
    {
        name: "PANTAI INDAH KAPUK",
        address:
            "Ruko Crown Golf, Jl. Pantai Indah Kapuk No.28 Blok B, Kamal Muara, Kec. Penjaringan, Daerah Khusus Ibukota Jakarta 14470",
        province: "DKI JAKARTA",
    },
    {
        name: "MAKASSAR",
        address:
            "Jalan poros Jl. Letjen Hertasning No.21, RT.001/RW.11, Kassi-Kassi, Kec. Rappocini, Kota Makassar, Sulawesi Selatan 9+C45+C47",
        province: "SULAWESI SELATAN",
    },
    {
        name: "KARAWACI",
        address:
            "Jl. Raya Merdeka No.207, RT.003/RW.001, Sukajadi, Kec. Karawaci, Kota Tangerang, Banten 15113",
        province: "BANTEN",
    },
];
// console.log(outlets);
const sumatera_outlets = outlets.filter((outlet) =>
    String(outlet.province).includes("SUMATERA"),
);
const riau_outlets = outlets.filter((outlet) =>
    String(outlet.province).includes("RIAU"),
);
const jawa_outlets = outlets.filter((outlet) =>
    String(outlet.province).includes("JAWA"),
);
const jakarta_outlets = outlets.filter((outlet) =>
    String(outlet.province).includes("JAKARTA"),
);
const yogyakarta_outlets = outlets.filter((outlet) =>
    String(outlet.province).includes("YOGYAKARTA"),
);
const banten_outlets = outlets.filter((outlet) =>
    String(outlet.province).includes("BANTEN"),
);
const kalimantan_outlets = outlets.filter((outlet) =>
    String(outlet.province).includes("KALIMANTAN"),
);
const sulawesi_outlets = outlets.filter((outlet) =>
    String(outlet.province).includes("SULAWESI"),
);
</script>
