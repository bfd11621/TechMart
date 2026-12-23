<template>
  <div class="min-h-screen flex flex-col bg-[#F4F6FA] text-[#172033] font-sans">
    <!-- Slim utility strip -->
    <div class="bg-[#021840] text-slate-300 text-[11px] py-1.5 px-4">
      <div class="mx-auto flex max-w-7xl items-center justify-between gap-3">
        <span class="truncate font-medium text-slate-400">{{ headerTagline }}</span>
        <div class="flex shrink-0 items-center gap-3">
          <a :href="`tel:${companyPhone}`" class="inline-flex items-center gap-1.5 font-semibold text-slate-200 transition hover:text-white">
            <Phone class="h-3 w-3 text-[#E20913]" />
            <span class="hidden sm:inline">{{ companyPhone }}</span>
          </a>
          <router-link to="/admin/login" class="hidden sm:inline text-slate-500 transition hover:text-white">
            Staff
          </router-link>
        </div>
      </div>
    </div>

    <!-- Main sticky nav -->
    <nav class="sticky top-0 z-40 border-b border-slate-200/90 bg-white/95 backdrop-blur-md shadow-[0_1px_0_rgba(4,37,98,0.04)]">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-4 lg:h-[4.25rem]">
          <router-link to="/" class="group flex shrink-0 items-center" aria-label="iRACK TECH-MART home">
            <AppLogo variant="dark" size="md" layout="horizontal" />
          </router-link>

          <!-- Primary links (desktop) -->
          <div class="hidden items-center gap-1 lg:flex">
            <router-link
              v-for="item in primaryNav"
              :key="item.to"
              :to="item.to"
              class="rounded-lg px-3 py-2 text-xs font-bold uppercase tracking-wider text-slate-600 transition hover:bg-[#F4F6FA] hover:text-[#042562]"
              active-class="!bg-[#F4F6FA] !text-[#042562]"
            >
              {{ item.label }}
            </router-link>
          </div>

          <!-- Catalog search (hidden on home — hero search covers it) -->
          <form
            v-if="!isHomePage"
            class="relative hidden min-w-0 flex-1 max-w-xs md:block lg:max-w-sm"
            @submit.prevent="handleHeaderSearch"
          >
            <Search class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-400" />
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Search catalog…"
              class="w-full rounded-lg border border-slate-200 bg-[#F4F6FA] py-2 pl-9 pr-3 text-xs text-slate-800 outline-none transition focus:border-[#1865C0] focus:bg-white"
            />
          </form>

          <div class="flex items-center gap-2 sm:gap-2.5">
            <button
              v-if="compare.count > 0"
              type="button"
              class="relative rounded-lg border border-slate-200 bg-[#F4F6FA] p-2 text-[#042562] transition hover:border-[#1865C0]"
              title="Compare models"
              @click="compare.isDrawerOpen = !compare.isDrawerOpen"
            >
              <Scale class="h-4 w-4 text-[#1865C0]" />
              <span class="absolute -right-1.5 -top-1.5 flex h-4 w-4 items-center justify-center rounded-full bg-[#1865C0] text-[10px] font-bold text-white">
                {{ compare.count }}
              </span>
            </button>

            <router-link
              to="/cart"
              class="group relative inline-flex items-center gap-2 rounded-lg bg-[#042562] px-3 py-2 text-white transition hover:bg-[#063485]"
            >
              <FileSpreadsheet class="h-4 w-4 text-blue-200 transition group-hover:scale-110" />
              <span class="hidden text-xs font-bold uppercase tracking-wider sm:inline">QUOTATION CART</span>
              <span
                v-if="cart.uniqueItemCount > 0"
                class="rounded-full bg-[#E20913] px-1.5 py-0.5 text-[10px] font-black"
              >
                {{ cart.uniqueItemCount }}
              </span>
            </router-link>

            <button
              type="button"
              class="rounded-lg border border-slate-200 bg-[#F4F6FA] p-2 text-slate-700 transition hover:border-[#042562] hover:text-[#042562] lg:hidden"
              aria-label="Open menu"
              @click="mobileMenuOpen = !mobileMenuOpen"
            >
              <Menu class="h-5 w-5" />
            </button>
          </div>
        </div>
      </div>
    </nav>

    <transition
      enter-active-class="transition-opacity duration-300 ease-out"
      enter-from-class="opacity-0"
      enter-to-class="opacity-100"
      leave-active-class="transition-opacity duration-200 ease-in"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div
        v-if="mobileMenuOpen"
        class="fixed inset-0 z-50 bg-black/55 backdrop-blur-[2px] lg:hidden"
        @click="mobileMenuOpen = false"
      ></div>
    </transition>

    <div
      :class="[
        'fixed top-0 bottom-0 left-0 z-50 flex w-80 max-w-[85vw] flex-col shadow-2xl transition-transform duration-300 ease-in-out lg:hidden',
        mobileMenuOpen ? 'translate-x-0' : '-translate-x-full',
      ]"
    >
      <div class="flex shrink-0 items-center justify-between border-b border-slate-200 bg-white px-5 py-4">
        <router-link to="/" class="flex items-center" @click="mobileMenuOpen = false">
          <AppLogo variant="dark" size="sm" layout="horizontal" />
        </router-link>
        <button
          type="button"
          class="rounded-lg p-1.5 text-slate-500 transition hover:bg-slate-100 hover:text-slate-800"
          aria-label="Close menu"
          @click="mobileMenuOpen = false"
        >
          <X class="h-5 w-5" />
        </button>
      </div>

      <div class="flex flex-1 flex-col justify-between overflow-y-auto bg-[#042562] p-5 text-white">
        <div class="space-y-4">
          <form class="relative w-full" @submit.prevent="handleHeaderSearch">
            <Search class="absolute left-3 top-3 h-4 w-4 text-slate-400" />
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Search catalog…"
              class="w-full rounded-lg border border-blue-900 bg-[#021840] py-2.5 pl-9 pr-4 text-xs text-white outline-none transition focus:border-[#1865C0]"
            />
          </form>

          <nav class="space-y-1 text-xs font-bold uppercase tracking-wider">
            <router-link
              v-for="item in mobileNav"
              :key="item.to"
              :to="item.to"
              class="flex items-center justify-between rounded-lg px-3.5 py-2.5 text-slate-200 transition hover:bg-white/10 hover:text-white"
              active-class="!bg-[#1865C0] !text-white"
              @click="mobileMenuOpen = false"
            >
              <span>{{ item.label }}</span>
              <ArrowRight class="h-3.5 w-3.5 opacity-60" />
            </router-link>

            <router-link
              to="/cart"
              class="mt-2 flex items-center justify-between rounded-lg bg-[#E20913] px-3.5 py-2.5 text-white transition hover:bg-[#be0710]"
              @click="mobileMenuOpen = false"
            >
              <span class="inline-flex items-center gap-2">
                <FileSpreadsheet class="h-4 w-4" />
                Quotation cart
              </span>
              <span
                v-if="cart.uniqueItemCount > 0"
                class="rounded-full bg-white px-1.5 py-0.5 text-[10px] font-black text-[#E20913]"
              >
                {{ cart.uniqueItemCount }}
              </span>
            </router-link>
          </nav>
        </div>

        <div class="space-y-2 border-t border-blue-900/60 pt-6 text-xs text-slate-300">
          <a :href="`tel:${companyPhone}`" class="flex items-center gap-2 hover:text-white">
            <Phone class="h-3.5 w-3.5 text-[#E20913]" />
            {{ companyPhone }}
          </a>
          <router-link
            to="/admin/login"
            class="flex items-center gap-2 hover:text-white"
            @click="mobileMenuOpen = false"
          >
            <Lock class="h-3.5 w-3.5 text-blue-300" />
            Staff login
          </router-link>
        </div>
      </div>
    </div>

    <!-- Main Page Content Body -->
    <main class="flex-1">
      <slot />
    </main>

    <!-- Persistent Floating Product Compare Drawer -->
    <CompareDrawer />
    <SupportChatWidget />

    <!-- Professional Enterprise Footer -->
    <footer class="relative overflow-hidden bg-gradient-to-br from-[#021840] via-[#042562] to-[#063485] text-slate-300 pt-14 pb-8">
      <div class="pointer-events-none absolute inset-0 opacity-20 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:22px_22px]"></div>
      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-10 pb-10 md:grid-cols-2 lg:grid-cols-12 lg:gap-8 border-b border-white/10">
          <div class="lg:col-span-5 space-y-5">
            <router-link to="/" class="inline-block">
              <AppLogo variant="light" size="lg" layout="horizontal" />
            </router-link>
            <p class="text-sm text-slate-300/90 leading-relaxed max-w-md">
              {{ companyDescription }}
            </p>
            <div v-if="socialLinks.length" class="flex flex-wrap items-center gap-2">
              <a
                v-for="link in socialLinks"
                :key="link.key"
                :href="link.url"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-1.5 rounded-md border border-white/15 bg-white/5 px-3 py-1.5 text-[11px] font-semibold text-blue-100 hover:bg-[#1865C0] hover:border-[#1865C0] hover:text-white transition-colors"
              >
                <Share2 class="w-3.5 h-3.5" />
                {{ link.label }}
              </a>
            </div>
            <div class="flex flex-wrap items-center gap-2">
              <span class="inline-flex items-center gap-1.5 text-[11px] text-emerald-300 bg-emerald-950/50 border border-emerald-700/50 px-2.5 py-1 rounded font-semibold">
                <CheckCircle2 class="w-3.5 h-3.5" /> ISO 9001
              </span>
              <span class="inline-flex items-center gap-1.5 text-[11px] text-blue-200 bg-blue-950/50 border border-blue-700/50 px-2.5 py-1 rounded font-semibold">
                <ShieldCheck class="w-3.5 h-3.5 text-[#1865C0]" /> Tier-1 Warranty
              </span>
            </div>
          </div>

          <div class="lg:col-span-2">
            <h4 class="text-xs font-black uppercase tracking-wider text-white mb-4">
              Hardware
            </h4>
            <ul class="space-y-2.5 text-xs">
              <li><router-link to="/catalog?category=servers-and-workstations" class="hover:text-white transition-colors">Servers</router-link></li>
              <li><router-link to="/catalog?category=networking-equipment" class="hover:text-white transition-colors">Networking</router-link></li>
              <li><router-link to="/catalog?category=storage-solutions" class="hover:text-white transition-colors">Storage</router-link></li>
              <li><router-link to="/catalog?category=power-solutions" class="hover:text-white transition-colors">UPS & Power</router-link></li>
              <li><router-link to="/catalog?category=data-center-infrastructure" class="hover:text-white transition-colors">Racks</router-link></li>
              <li><router-link to="/catalog?category=security-solutions" class="hover:text-white transition-colors">Security</router-link></li>
            </ul>
          </div>

          <div class="lg:col-span-2">
            <h4 class="text-xs font-black uppercase tracking-wider text-white mb-4">
              Company
            </h4>
            <ul class="space-y-2.5 text-xs">
              <li><router-link to="/about" class="hover:text-white transition-colors">About</router-link></li>
              <li><router-link to="/register" class="hover:text-white transition-colors">Register company</router-link></li>
              <li><router-link to="/brands" class="hover:text-white transition-colors">Partners</router-link></li>
              <li><router-link to="/contact" class="hover:text-white transition-colors">Contact</router-link></li>
              <li><router-link to="/cart" class="text-blue-300 hover:text-white font-semibold transition-colors">QUOTATION CART</router-link></li>
              <li><router-link to="/admin/login" class="text-slate-400 hover:text-white transition-colors">Staff login</router-link></li>
            </ul>
          </div>

          <div class="lg:col-span-3">
            <h4 class="text-xs font-black uppercase tracking-wider text-white mb-4">
              Visit us
            </h4>
            <div class="space-y-3 text-xs text-slate-300 rounded-xl border border-white/10 bg-white/5 p-4">
              <p class="font-bold text-white text-[11px]">Headquarters & Showroom</p>
              <p class="text-slate-300 text-[11px] leading-relaxed">{{ companyAddress }}</p>
              <a :href="`mailto:${companyEmail}`" class="block text-[11px] text-blue-200 hover:text-white">{{ companyEmail }}</a>
              <a :href="`tel:${companyPhone}`" class="block text-[11px] text-blue-200 hover:text-white">{{ companyPhone }}</a>
              <p class="text-slate-400 text-[11px] pt-1 border-t border-white/10">Mon–Sat · 8:30 AM – 6:00 PM EAT</p>
            </div>
          </div>
        </div>

        <div class="pt-6 flex flex-col md:flex-row items-center justify-between text-xs text-slate-400 gap-4">
          <p>© {{ new Date().getFullYear() }} {{ companyName }}. All rights reserved.</p>
          <div class="flex items-center space-x-6 text-[11px]">
            <router-link to="/privacy" class="hover:text-white transition-colors">Privacy</router-link>
            <router-link to="/terms" class="hover:text-white transition-colors">Terms</router-link>
            <router-link to="/contact" class="hover:text-white transition-colors">Locations</router-link>
          </div>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useCartStore } from '@/stores/cartStore';
import { useCompareStore } from '@/stores/compareStore';
import { useSettingsStore } from '@/stores/settingsStore';
import AppLogo from '@/components/common/AppLogo.vue';
import CompareDrawer from '@/components/common/CompareDrawer.vue';
import SupportChatWidget from '@/components/public/SupportChatWidget.vue';
import {
  Share2,
  ShieldCheck,
  Phone,
  Lock,
  Search,
  FileSpreadsheet,
  Scale,
  Menu,
  X,
  CheckCircle2,
  ArrowRight,
} from 'lucide-vue-next';

const route = useRoute();
const router = useRouter();
const cart = useCartStore();
const compare = useCompareStore();
const settings = useSettingsStore();

const searchQuery = ref('');
const mobileMenuOpen = ref(false);
const companyInfo = ref({});
const navigationSettings = ref({});

const primaryNav = [
  { label: 'Shop', to: '/catalog' },
  { label: 'Brands', to: '/brands' },
  { label: 'Solutions', to: '/services' },
  { label: 'About', to: '/about' },
  { label: 'Contact', to: '/contact' },
];

const mobileNav = [
  { label: 'Home', to: '/' },
  ...primaryNav,
  { label: 'Categories', to: '/categories' },
  { label: 'Register', to: '/register' },
];

const isHomePage = computed(() => route.path === '/' || route.name === 'home');

const companyName = computed(() => companyInfo.value.company_name || companyInfo.value.name || 'iRACK IT Solution');
const companyPhone = computed(() => companyInfo.value.company_phone || companyInfo.value.phone || '+251 94 642 8560');
const companyEmail = computed(() => companyInfo.value.company_email || companyInfo.value.email || 'sales@iracktech.com');
const companyAddress = computed(() => companyInfo.value.company_address || companyInfo.value.address || '3rd Floor, Wastna Commercial Building, General Wingate St, Addis Ababa');
const companyDescription = computed(() => companyInfo.value.company_description || companyInfo.value.description || 'iRACK IT Solution is a premier distributor and turnkey integrator of high-density server racks, enterprise compute nodes, managed campus switching, SAN/NAS storage, and continuous online power protection.');
const headerTagline = computed(() => companyInfo.value.header_tagline || 'Official Enterprise IT Hardware & Datacenter Solutions');
const socialLinks = computed(() => {
  const links = companyInfo.value.social_links || {};
  return [
    { key: 'linkedin', label: 'LinkedIn', url: links.linkedin },
    { key: 'twitter', label: 'X / Twitter', url: links.twitter },
    { key: 'youtube', label: 'YouTube', url: links.youtube },
    { key: 'facebook', label: 'Facebook', url: links.facebook },
    { key: 'tiktok', label: 'TikTok', url: links.tiktok },
  ].filter((item) => typeof item.url === 'string' && item.url.trim().startsWith('http'));
});

const handleHeaderSearch = () => {
  if (searchQuery.value.trim()) {
    router.push({
      path: '/catalog',
      query: { search: searchQuery.value.trim() },
    });
    mobileMenuOpen.value = false;
  }
};

onMounted(async () => {
  try {
    const data = await settings.loadPublic();
    if (data?.company) companyInfo.value = data.company;
    if (data?.raw?.navigation) navigationSettings.value = data.raw.navigation;
  } catch (err) {
    // Graceful fallback to default brand constants
  }
});
</script>
