<script setup>
import { ref } from "vue";

const cardNumber = ref("");
const validcode = "2019000600047449";
const response = ref("");
const isLoading = ref(false);
// showRequirement tidak lagi digunakan untuk pesan default itu

function checkWarranty() {
    response.value = "";
    if (cardNumber.value.length === 16) {
        isLoading.value = true;
        setTimeout(() => {
            if (cardNumber.value === validcode) {
                response.value = "Registered. Valid until January 2029";
            } else {
                response.value = "Not Registered.";
            }
            isLoading.value = false;
        }, 1500);
    } else if (cardNumber.value.length > 0) {
        response.value = "Card number must be 16 digits.";
    } else {
        // Jika input kosong dan tombol check ditekan, mungkin tidak perlu menampilkan pesan apa pun
        // atau bisa juga menampilkan "Please enter a card number."
        response.value = "Please enter a card number.";
    }
}

function handleInput() {
    // Hapus response error jika pengguna mulai mengetik ulang atau menghapus input
    if (cardNumber.value.length > 0 && cardNumber.value.length < 16) {
        // Biarkan response error "Card number must be 16 digits." jika ada
        // Jika response sebelumnya bukan error digit, hapus.
        if (response.value && !response.value.includes("16 digits")) {
            response.value = "";
        }
    } else if (!cardNumber.value.length) {
        response.value = "";
    }
}
</script>
<template>
    <section
        id="WarrantySection"
        class="bg-white py-16 md:py-24 lg:py-32 text-black"
    >
        <div class="mx-auto px-4 sm:px-6 lg:px-8 container">
            <div class="mx-auto max-w-lg text-center">
                <h2
                    class="font-display text-[5rem] text-black md:text-center leading-none"
                    style="letter-spacing: -0.02em"
                >
                    5 Years Warranty
                </h2>

                <p
                    class="mb-8 md:mb-10 text-gray-500 text-xs sm:text-sm leading-relaxed"
                >
                    E-WARRANTY officially issued by PT. SCUTO INDONESIA is valid
                    for 5 years.
                </p>
                <div class="mx-auto w-full max-w-md">
                    <div
                        class="items-stretch gap-2 grid grid-cols-1 sm:grid-cols-3"
                    >
                        <div class="sm:col-span-2">
                            <input
                                type="text"
                                v-model="cardNumber"
                                @input="handleInput"
                                maxlength="16"
                                class="px-4 py-2 border border-black focus:border-black rounded-md outline-none focus:ring-1 focus:ring-black w-full h-11 text-sm placeholder-gray-400"
                                placeholder="EX: 0000-0000-0000-0000"
                            />
                        </div>
                        <div class="flex-shrink-0">
                            <button
                                @click="checkWarranty()"
                                :disabled="isLoading"
                                class="bg-white hover:bg-gray-100 disabled:bg-gray-200 disabled:opacity-60 px-5 py-2 border border-black rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:ring-offset-1 w-full h-11 font-semibold text-black text-xs uppercase transition-colors"
                            >
                                {{ isLoading ? "Checking..." : "Check" }}
                            </button>
                        </div>
                    </div>
                    <div class="mt-2 h-5 text-left">
                        <p
                            v-if="response && response.startsWith('Registered')"
                            class="text-green-600 text-xs"
                        >
                            {{ response }}
                        </p>
                        <p
                            v-if="
                                response &&
                                (response.startsWith('Not') ||
                                    response.startsWith('Card') ||
                                    response.startsWith('Please'))
                            "
                            class="text-red-600 text-xs"
                        >
                            {{ response }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
