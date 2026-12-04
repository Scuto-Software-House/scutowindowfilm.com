<template>
  <header :class="{
    'absolute top-0 inset-x-0 z-30': !_showCollapsableMenuOverlay,
    'fixed top-0 inset-x-0 z-30': _showCollapsableMenuOverlay
  }" class="h-28">
    <div class="relative flex justify-between items-center h-full container">
      <div id="leading" class="flex-initial">
        <div class="flex items-center">
          <a href="#" class="z-20 pr-10">
            <img id="companyLogo" src="../../images/LogoSWFNew-Blue.png" class="hover:opacity-80 h-14 transition-all"></img>
          </a>
          <div class="hidden lg:contents">
            <a href="#ProdukSection" class="pl-8 text-white hover:text-opacity-80 uppercase tracking-widest transition-all">
              Automotive
            </a>
            <a href="#KacaFilmGedung" class="pl-8 text-white hover:text-opacity-80 uppercase tracking-widest transition-all">
              Building
            </a>
            <a href="#KacaFilmRumah" class="pl-8 text-white hover:text-opacity-80 uppercase tracking-widest transition-all">
              House
            </a>
          </div>
        </div>
      </div>
      <div id="trailing" class="flex-initial">
        <div class="hidden lg:flex divide-x">
          <a href="#Warranty" class="flex-none pr-8 text-white hover:text-opacity-80 uppercase tracking-widest transition-all">
            E-Warranty
          </a>
          <a href="https://storescuto.com/" target="_blank" class="flex-none pl-8 text-white hover:text-opacity-80 uppercase tracking-widest transition-all">
            Store
          </a>
        </div>
        <button id="collapsableMenuToggle" ref="menuToggleButton" type="button" @click="toggleCollapsableMenuOverlay()" aria-label="Menu" aria-controls="collapsableMenuOverlay" :aria-expanded="_showCollapsableMenuOverlay" class="lg:hidden justify-center items-center grid hover:bg-gray-500/30 rounded-full w-10 aspect-square transition-all">
          <img id="menuIcon" src="../../images/burger-menu.svg" alt="" class="z-30 w-5"></img>
        </button>
      </div>
    </div>

    <!-- Collapsable Panel (Responsive). `invisible` saat tertutup agar link-nya tidak ikut terpilih saat menekan Tab -->
    <div id="collapsableMenuOverlay" :class="{
      'translate-x-[100%] invisible': !_showCollapsableMenuOverlay,
      'bg-black fixed top-0 h-svh w-full transition-all ': true,
    }">
      <div class="h-28"></div>
      <nav class="flex flex-col gap-5 p-8 text-white text-center">
        <a href="#ProdukSection" @click="toggleCollapsableMenuOverlay()" class="text-white hover:text-opacity-80 uppercase tracking-widest transition-all">Vehicles</a>
        <a href="#KacaFilmGedung" @click="toggleCollapsableMenuOverlay()" class="text-white hover:text-opacity-80 uppercase tracking-widest transition-all">Building</a>
        <a href="#KacaFilmRumah" @click="toggleCollapsableMenuOverlay()" class="text-white hover:text-opacity-80 uppercase tracking-widest transition-all">House</a>
        <hr class="border-white/10">
        <a @click="toggleCollapsableMenuOverlay()" href="#Warranty" class="text-white hover:text-opacity-80 uppercase tracking-widest transition-all">E-Warranty</a>
        <a @click="toggleCollapsableMenuOverlay()" href="https://storescuto.com/" target="_blank" class="text-white hover:text-opacity-80 uppercase tracking-widest transition-all">Store</a>
      </nav>
    </div>
  </header>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue';

const _showCollapsableMenuOverlay = ref(false);
const menuToggleButton = ref(null);

function toggleCollapsableMenuOverlay() {
  _showCollapsableMenuOverlay.value = !_showCollapsableMenuOverlay.value;
}

function closeMenuOnEscape(event) {
  if (event.key !== 'Escape' || !_showCollapsableMenuOverlay.value) return;

  _showCollapsableMenuOverlay.value = false;
  menuToggleButton.value?.focus();
}

onMounted(() => document.addEventListener('keydown', closeMenuOnEscape));
onBeforeUnmount(() => document.removeEventListener('keydown', closeMenuOnEscape));

</script>