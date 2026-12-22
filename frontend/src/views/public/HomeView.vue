<template>
  <PublicLayout>
    <!-- 1. Full-bleed hero -->
    <section
      v-if="merchandisingSettings.show_hero_banner !== false"
      class="relative isolate min-h-[78vh] lg:min-h-[86vh] overflow-hidden bg-[#042562] text-white"
    >
      <div class="absolute inset-0">
        <img
          v-if="activeBanner?.image_url"
          :key="activeBanner.image_url + '-' + currentBannerIndex"
          :src="activeBanner.image_url"
          :alt="activeBanner.title || 'iRACK showroom'"
          decoding="async"
          fetchpriority="high"
          class="h-full w-full object-cover object-center scale-105 animate-[heroFade_700ms_ease-out]"
        />
        <div
          v-else
          class="h-full w-full bg-gradient-to-br from-[#042562] via-[#063485] to-[#1865C0]"
        ></div>
        <div class="absolute inset-0 bg-gradient-to-r from-[#042562]/92 via-[#042562]/72 to-[#042562]/35"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-[#042562]/80 via-transparent to-[#042562]/25"></div>
      </div>

      <div class="relative z-10 mx-auto flex min-h-[78vh] max-w-7xl flex-col justify-end px-4 pb-24 pt-28 sm:px-6 lg:min-h-[86vh] lg:px-8 lg:pb-28">
        <div class="max-w-3xl space-y-5">
          <p class="text-sm font-black tracking-[0.28em] text-white/95 sm:text-base">
            iRACK
            <span class="font-semibold tracking-[0.18em] text-[#93C5FD]">TECH-MART</span>
          </p>

          <h1 class="text-3xl font-black leading-[1.08] tracking-tight sm:text-4xl lg:text-5xl xl:text-[3.25rem]">
            {{ activeBanner?.title || merchandisingSettings.homepage_headline || 'Enterprise IT hardware for datacenters and networks' }}
          </h1>

          <p class="max-w-xl text-sm leading-relaxed text-blue-100/95 sm:text-base">
            {{ activeBanner?.subtitle || merchandisingSettings.homepage_subheadline || 'Browse certified servers, switching, storage, and power — then request a formal quotation from our Addis Ababa sales desk.' }}
          </p>

          <div class="flex flex-wrap items-center gap-3 pt-1">
            <router-link
              :to="activeBanner?.cta_button_link || activeBanner?.cta_primary_link || '/catalog'"
              class="inline-flex items-center gap-2 rounded-lg bg-[#E20913] px-6 py-3 text-xs font-bold uppercase tracking-wider text-white shadow-lg transition hover:bg-[#be0710] hover:-translate-y-0.5"
            >
              <span>{{ activeBanner?.cta_button_text || activeBanner?.cta_primary_text || 'Browse showroom' }}</span>
              <ArrowRight class="h-4 w-4" />
            </router-link>
            <router-link
              :to="activeBanner?.secondary_button_link || activeBanner?.cta_secondary_link || '/cart'"
              class="inline-flex items-center gap-2 rounded-lg border border-white/30 bg-white/10 px-5 py-3 text-xs font-bold uppercase tracking-wider text-white backdrop-blur-sm transition hover:bg-white/20"
            >
              <FileSpreadsheet class="h-4 w-4 text-blue-200" />
              <span>{{ activeBanner?.secondary_button_text || activeBanner?.cta_secondary_text || 'Quotation basket' }}</span>
            </router-link>
          </div>
        </div>

        <div
          v-if="banners.length > 1"
          class="mt-10 flex items-center gap-4"
        >
          <button
            type="button"
            class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/25 bg-white/10 text-white backdrop-blur transition hover:bg-white/20"
            aria-label="Previous banner"
            @click="prevBanner"
          >
            <ChevronLeft class="h-5 w-5" />
          </button>
          <div class="flex items-center gap-2">
            <button
              v-for="(banner, idx) in banners"
              :key="banner.id || idx"
              type="button"
              :class="[
                'h-1.5 rounded-full transition-all duration-300',
                currentBannerIndex === idx ? 'w-9 bg-[#E20913]' : 'w-2.5 bg-white/40 hover:bg-white/70',
              ]"
              :title="banner.title"
              @click="goToBanner(idx)"
            ></button>
          </div>
          <button
            type="button"
            class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/25 bg-white/10 text-white backdrop-blur transition hover:bg-white/20"
            aria-label="Next banner"
            @click="nextBanner"
          >
            <ChevronRight class="h-5 w-5" />
          </button>
        </div>
      </div>
    </section>

    <!-- 2. Search strip -->
    <section class="relative z-20 -mt-8 px-4 sm:px-6 lg:px-8">
      <form
        class="mx-auto flex max-w-7xl flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-3 shadow-[0_18px_50px_rgba(4,37,98,0.12)] md:flex-row md:items-center"
        @submit.prevent="executeSearch"
      >
        <div class="relative flex-1">
          <Search class="absolute left-3.5 top-3.5 h-4 w-4 text-slate-400" />
          <input
            v-model="heroSearch"
            type="text"
            placeholder="Search products, models, or SKUs…"
            class="w-full rounded-xl border border-transparent bg-[#F4F6FA] py-2.5 pl-10 pr-4 text-sm text-[#172033] outline-none transition focus:border-[#1865C0] focus:bg-white"
          />
        </div>
        <select
          v-model="selectedCategoryFilter"
          class="w-full rounded-xl border border-transparent bg-[#F4F6FA] px-3 py-2.5 text-xs font-medium text-[#172033] outline-none focus:border-[#1865C0] md:w-52"
        >
          <option value="">All categories</option>
          <option v-for="cat in categories" :key="cat.id" :value="cat.slug">{{ cat.name }}</option>
        </select>
        <button
          type="submit"
          class="inline-flex items-center justify-center rounded-xl bg-[#042562] px-6 py-2.5 text-xs font-bold uppercase tracking-wider text-white transition hover:bg-[#063485]"
        >
          Search
        </button>
      </form>
    </section>

    <!-- 3. Categories — editorial feature + list -->
    <section
      v-if="merchandisingSettings.show_categories_grid !== false"
      class="relative overflow-hidden border-y border-slate-200/70 bg-gradient-to-b from-[#F4F6FA] via-white to-white py-16 lg:py-20"
    >
      <div class="pointer-events-none absolute -right-24 top-10 h-72 w-72 rounded-full bg-[#1865C0]/5 blur-3xl"></div>
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-10 flex flex-col justify-between gap-3 md:flex-row md:items-end">
          <div>
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-[#1865C0]">Categories</p>
            <h2 class="mt-1 text-2xl font-black tracking-tight text-[#042562] sm:text-3xl">
              Shop by hardware family
            </h2>
            <p class="mt-2 max-w-lg text-sm text-slate-500">
              Browse certified product lines by infrastructure role.
            </p>
          </div>
          <router-link
            to="/categories"
            class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[#042562] transition hover:text-[#1865C0]"
          >
            All categories <ArrowRight class="h-3.5 w-3.5" />
          </router-link>
        </div>

        <div
          v-if="featuredCategory"
          class="grid grid-cols-1 items-stretch gap-8 lg:grid-cols-12 lg:gap-10"
        >
          <!-- Featured category -->
          <button
            type="button"
            class="group relative min-h-[320px] overflow-hidden rounded-[1.75rem] text-left outline-none focus-visible:ring-2 focus-visible:ring-[#1865C0] lg:col-span-7 lg:min-h-[420px]"
            @click="navigateToCategory(featuredCategory.slug)"
          >
            <img
              :src="resolveCategoryImage(featuredCategory)"
              :alt="featuredCategory.name"
              loading="lazy"
              class="absolute inset-0 h-full w-full object-cover transition duration-[1.1s] ease-out group-hover:scale-105"
            />
            <div class="absolute inset-0 bg-gradient-to-t from-[#042562]/90 via-[#042562]/35 to-[#042562]/10"></div>
            <div class="absolute left-0 top-0 h-full w-1 bg-[#E20913]"></div>
            <div class="relative flex h-full min-h-[320px] flex-col justify-end p-7 sm:p-9 lg:min-h-[420px]">
              <span class="mb-3 inline-flex w-fit items-center gap-2 rounded-full bg-white/12 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-blue-100 backdrop-blur-sm ring-1 ring-white/20">
                <component :is="getCategoryIcon(featuredCategory.slug)" class="h-3.5 w-3.5" />
                Featured family
              </span>
              <h3 class="max-w-md text-2xl font-black leading-tight text-white sm:text-3xl">
                {{ featuredCategory.name }}
              </h3>
              <p class="mt-3 text-xs font-semibold uppercase tracking-[0.16em] text-blue-100/90">
                {{ featuredCategory.products_count || '—' }} models in catalog
              </p>
              <span class="mt-6 inline-flex w-fit items-center gap-2 text-xs font-bold uppercase tracking-wider text-white transition group-hover:gap-3">
                Browse family
                <ArrowRight class="h-4 w-4 text-[#E20913]" />
              </span>
            </div>
          </button>

          <!-- Compact list -->
          <div class="flex flex-col justify-center lg:col-span-5">
            <ul class="divide-y divide-slate-200/90 border-y border-slate-200/90">
              <li v-for="cat in categoryList" :key="cat.id">
                <button
                  type="button"
                  class="group relative flex w-full items-center gap-4 py-4 text-left outline-none transition hover:bg-white/70 focus-visible:bg-white sm:gap-5 sm:py-5"
                  @click="navigateToCategory(cat.slug)"
                >
                  <span
                    class="absolute left-0 top-1/2 h-0 w-0.5 -translate-y-1/2 bg-[#E20913] transition-all duration-300 group-hover:h-8"
                  ></span>
                  <span
                    class="relative h-12 w-12 shrink-0 overflow-hidden rounded-xl bg-[#E8EEF8] shadow-sm ring-1 ring-slate-200 transition group-hover:ring-[#1865C0]/40"
                  >
                    <img
                      :src="resolveCategoryImage(cat)"
                      :alt="cat.name"
                      loading="lazy"
                      class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                    />
                  </span>
                  <span class="min-w-0 flex-1">
                    <span class="block truncate text-[15px] font-semibold text-[#042562] transition group-hover:text-[#1865C0]">
                      {{ cat.name }}
                    </span>
                    <span class="mt-0.5 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                      {{ cat.products_count || '—' }} models
                    </span>
                  </span>
                  <ArrowRight
                    class="h-4 w-4 shrink-0 text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-[#E20913]"
                  />
                </button>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <!-- 4. Featured products carousel -->
    <section
      v-if="merchandisingSettings.show_featured_products !== false"
      class="border-y border-slate-200 bg-[#F8FAFC] py-16"
    >
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-8 flex flex-col justify-between gap-3 md:flex-row md:items-end">
          <div>
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#E20913]">Featured</p>
            <h2 class="mt-1 text-2xl font-black text-[#042562] sm:text-3xl">Datacenter & enterprise picks</h2>
          </div>
          <router-link to="/catalog?featured=true" class="inline-flex items-center gap-1 text-xs font-bold text-[#1865C0] hover:text-[#042562]">
            Explore featured <ArrowRight class="h-3.5 w-3.5" />
          </router-link>
        </div>

        <div v-if="!catalogReady" class="flex gap-4 overflow-hidden">
          <div v-for="n in 4" :key="`feat-skel-${n}`" class="h-96 min-w-[23%] flex-1 animate-pulse rounded-2xl bg-slate-200/80"></div>
        </div>
        <ProductCarousel v-else :products="featuredProducts" @quick-view="openQuickView" />
      </div>
    </section>

    <!-- 5. New arrivals carousel -->
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
      <div class="mb-8 flex flex-col justify-between gap-3 md:flex-row md:items-end">
        <div>
          <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#1865C0]">New stock</p>
          <h2 class="mt-1 text-2xl font-black text-[#042562] sm:text-3xl">Recently added models</h2>
        </div>
        <router-link to="/catalog" class="inline-flex items-center gap-1 text-xs font-bold text-[#1865C0] hover:text-[#042562]">
          Full catalog <ArrowRight class="h-3.5 w-3.5" />
        </router-link>
      </div>

      <div v-if="!catalogReady" class="flex gap-4 overflow-hidden">
        <div v-for="n in 4" :key="`recent-skel-${n}`" class="h-96 min-w-[23%] flex-1 animate-pulse rounded-2xl bg-slate-100"></div>
      </div>
      <ProductCarousel v-else :products="recentProducts" @quick-view="openQuickView" />
    </section>

    <!-- 6. Brands -->
    <section
      v-if="merchandisingSettings.show_brand_carousel !== false"
      class="border-y border-slate-200 bg-white py-14"
    >
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-8 max-w-2xl">
          <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#1865C0]">Partners</p>
          <h2 class="mt-1 text-2xl font-black text-[#042562] sm:text-3xl">Authorized manufacturers</h2>
        </div>

        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6">
          <button
            v-for="brand in brands"
            :key="brand.id"
            type="button"
            class="group flex min-h-[112px] flex-col items-center justify-center gap-2 rounded-xl border border-slate-200 bg-[#F4F6FA]/60 px-3 py-4 transition hover:border-[#1865C0]/50 hover:bg-white"
            @click="navigateToBrand(brand.slug)"
          >
            <div class="flex h-14 w-full items-center justify-center overflow-hidden px-2">
              <img
                v-if="brand.logo_url"
                :src="brand.logo_url"
                :alt="brand.name"
                loading="lazy"
                class="max-h-12 max-w-full object-contain opacity-90 transition group-hover:scale-105 group-hover:opacity-100"
                @error="$event.target.style.display = 'none'"
              />
              <span v-else class="text-sm font-black text-[#042562]">{{ brand.name.substring(0, 2).toUpperCase() }}</span>
            </div>
            <span class="max-w-full truncate px-1 text-[11px] font-semibold text-slate-600 group-hover:text-[#042562]">
              {{ brand.name }}
            </span>
          </button>
        </div>
      </div>
    </section>

    <!-- 7. About + visual -->
    <section class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:px-8 lg:py-20">
      <div class="space-y-5">
        <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#E20913]">About</p>
        <h2 class="text-3xl font-black leading-tight text-[#042562]">
          {{ settings.company?.company_name || 'iRACK IT Solution' }}
        </h2>
        <p class="text-sm leading-relaxed text-slate-600">
          We supply and integrate datacenter hardware from Addis Ababa — servers, switching, storage, power, and cabinets — with quotation support for procurement teams.
        </p>
        <ul class="space-y-3 pt-1 text-sm text-slate-600">
          <li class="flex items-start gap-3">
            <ShieldCheck class="mt-0.5 h-4 w-4 shrink-0 text-[#1865C0]" />
            Genuine hardware with manufacturer warranty paths
          </li>
          <li class="flex items-start gap-3">
            <Truck class="mt-0.5 h-4 w-4 shrink-0 text-[#1865C0]" />
            Multi-hub stock visibility for delivery planning
          </li>
          <li class="flex items-start gap-3">
            <Users class="mt-0.5 h-4 w-4 shrink-0 text-[#1865C0]" />
            Sales engineers for BOMs and formal quotations
          </li>
        </ul>
        <router-link
          to="/about"
          class="inline-flex items-center gap-2 pt-2 text-xs font-bold uppercase tracking-wider text-[#042562] hover:text-[#1865C0]"
        >
          Company profile <ArrowRight class="h-3.5 w-3.5" />
        </router-link>
      </div>

      <div class="relative min-h-[320px] overflow-hidden rounded-3xl bg-[#042562] shadow-xl lg:min-h-[420px]">
        <img
          :src="aboutVisualUrl"
          alt="iRACK enterprise infrastructure"
          loading="lazy"
          class="absolute inset-0 h-full w-full object-cover opacity-90"
        />
        <div class="absolute inset-0 bg-gradient-to-t from-[#042562]/85 via-[#042562]/20 to-transparent"></div>
        <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
          <p class="text-xs font-bold uppercase tracking-[0.18em] text-blue-200">Live catalog</p>
          <p class="mt-2 text-2xl font-black">
            <span v-if="statsReady">{{ homeCounts.products }}</span>
            <span v-else>—</span>
            published models
          </p>
          <p class="mt-1 text-xs text-blue-100/90">
            {{ homeCounts.categories }} categories · {{ homeCounts.brands }} brands
          </p>
        </div>
      </div>
    </section>

    <!-- 8. CTA -->
    <section class="bg-[#042562] py-14 text-white">
      <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-4 sm:px-6 lg:flex-row lg:items-center lg:px-8">
        <div class="max-w-2xl space-y-2">
          <h2 class="text-2xl font-black sm:text-3xl">Need a formal quotation?</h2>
          <p class="text-sm text-blue-100/90">
            Build a basket from the showroom or speak with sales — price lock and delivery terms on every PDF quote.
          </p>
        </div>
        <div class="flex flex-wrap gap-3">
          <router-link
            to="/contact"
            class="inline-flex items-center gap-2 rounded-lg bg-[#E20913] px-6 py-3 text-xs font-bold uppercase tracking-wider text-white transition hover:bg-[#be0710]"
          >
            <Phone class="h-4 w-4" /> Contact sales
          </router-link>
          <router-link
            to="/cart"
            class="inline-flex items-center gap-2 rounded-lg border border-white/30 bg-white/10 px-6 py-3 text-xs font-bold uppercase tracking-wider text-white transition hover:bg-white/20"
          >
            <FileSpreadsheet class="h-4 w-4 text-blue-200" /> Open basket
          </router-link>
        </div>
      </div>
    </section>

    <!-- 9. Register + map -->
<section class="border-t border-slate-200 bg-white py-14">
  <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
    <!-- Compact Registration Card -->
    <div class="flex flex-col justify-center space-y-5 rounded-3xl border border-slate-200/80 bg-[#F4F6FA] p-8 shadow-sm lg:col-span-5">
      <div class="space-y-2">
        <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#E20913]">Registration</p>
        <h2 class="text-2xl font-black text-[#042562]">Register your company</h2>
        <p class="text-sm leading-relaxed text-slate-600">
          Share procurement contacts so sales can prepare quotations and deliveries faster.
        </p>
      </div>

      <ul class="space-y-2.5 border-t border-slate-200/80 pt-4 text-xs font-medium text-slate-700">
        <li class="flex items-center gap-2.5">
          <ShieldCheck class="h-4 w-4 shrink-0 text-[#1865C0]" />
          <span>Faster formal quotation turnaround</span>
        </li>
        <li class="flex items-center gap-2.5">
          <Truck class="h-4 w-4 shrink-0 text-[#1865C0]" />
          <span>Delivery & billing contacts saved on file</span>
        </li>
        <li class="flex items-center gap-2.5">
          <Users class="h-4 w-4 shrink-0 text-[#1865C0]" />
          <span>Dedicated sales engineer follow-up</span>
        </li>
      </ul>

      <div class="pt-1">
        <router-link
          to="/register"
          class="inline-flex w-fit items-center gap-2 rounded-full bg-[#042562] px-7 py-3 text-xs font-bold uppercase tracking-wider text-white shadow-sm transition hover:bg-[#063485]"
        >
          <span>Start registration</span>
          <ArrowRight class="h-4 w-4" />
        </router-link>
      </div>
    </div>

    <!-- Office Map -->
    <div class="space-y-3 lg:col-span-7">
      <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#1865C0]">Visit</p>
      <h2 class="text-2xl font-black text-[#042562]">Office map</h2>
      <p class="text-sm text-slate-600">
        {{ settings.company?.company_address || '3rd Floor, Wastina Commercial Center, General Wingate St, Addis Ababa' }}
      </p>
      <OfficeMap />
    </div>
  </div>
</section>

    <QuickViewModal
      :is-open="quickViewOpen"
      :product="selectedQuickProduct"
      @close="quickViewOpen = false"
    />
  </PublicLayout>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { useRouter } from 'vue-router';
import PublicLayout from '@/layouts/PublicLayout.vue';
import OfficeMap from '@/components/public/OfficeMap.vue';
import ProductCarousel from '@/components/catalog/ProductCarousel.vue';
import QuickViewModal from '@/components/common/QuickViewModal.vue';
import catalogService from '@/services/catalogService';
import { configService } from '@/services/configService';
import { useSettingsStore } from '@/stores/settingsStore';
import { resolveCategoryImage } from '@/utils/categoryImage';
import {
  ArrowRight,
  FileSpreadsheet,
  Search,
  Server,
  Network,
  HardDrive,
  Zap,
  Shield,
  Monitor,
  Cpu,
  Layers,
  Cable,
  ShieldCheck,
  Truck,
  Users,
  Phone,
  ChevronLeft,
  ChevronRight,
} from 'lucide-vue-next';

const router = useRouter();
const settings = useSettingsStore();

const categories = ref([]);
const brands = ref([]);
const featuredProducts = ref([]);
const recentProducts = ref([]);
const homeCounts = ref({ categories: 0, products: 0, brands: 0, stores: 0 });
const statsReady = ref(false);
const catalogReady = ref(false);

const banners = ref([]);
const currentBannerIndex = ref(0);
const merchandisingSettings = ref({});
let bannerTimer = null;

const activeBanner = computed(() => {
  if (banners.value.length === 0) return null;
  return banners.value[currentBannerIndex.value] || banners.value[0];
});

const aboutVisualUrl = computed(() => {
  const dedicated = merchandisingSettings.value?.home_about_image_url;
  if (typeof dedicated === 'string' && dedicated.trim()) {
    return dedicated.trim();
  }
  return (
    activeBanner.value?.image_url
    || banners.value[0]?.image_url
    || '/storage/banners/hero-servers.jpg'
  );
});

const heroSearch = ref('');
const selectedCategoryFilter = ref('');
const quickViewOpen = ref(false);
const selectedQuickProduct = ref(null);

const getCategoryIcon = (slug) => {
  switch (slug) {
    case 'servers-and-workstations': return Server;
    case 'networking-equipment': return Network;
    case 'storage-solutions': return HardDrive;
    case 'power-solutions': return Zap;
    case 'security-solutions': return Shield;
    case 'audio-visual-solutions': return Monitor;
    case 'computers-and-accessories': return Cpu;
    case 'data-center-infrastructure': return Layers;
    case 'it-accessories': return Cable;
    default: return Server;
  }
};

const featuredCategory = computed(() => categories.value[0] || null);
const categoryList = computed(() => categories.value.slice(1, 6));

const executeSearch = () => {
  const query = {};
  if (heroSearch.value.trim()) query.search = heroSearch.value.trim();
  if (selectedCategoryFilter.value) query.category = selectedCategoryFilter.value;
  router.push({ path: '/catalog', query });
};

const navigateToCategory = (slug) => {
  router.push({ path: '/catalog', query: { category: slug } });
};

const navigateToBrand = (slug) => {
  router.push({ path: '/catalog', query: { brand: slug } });
};

const openQuickView = (product) => {
  selectedQuickProduct.value = product;
  quickViewOpen.value = true;
};

const goToBanner = (idx) => {
  currentBannerIndex.value = idx;
  startBannerRotation();
};

const prevBanner = () => {
  if (!banners.value.length) return;
  currentBannerIndex.value = (currentBannerIndex.value - 1 + banners.value.length) % banners.value.length;
  startBannerRotation();
};

const nextBanner = () => {
  if (!banners.value.length) return;
  currentBannerIndex.value = (currentBannerIndex.value + 1) % banners.value.length;
  startBannerRotation();
};

const startBannerRotation = () => {
  if (bannerTimer) clearInterval(bannerTimer);
  if (banners.value.length > 1) {
    bannerTimer = setInterval(() => {
      currentBannerIndex.value = (currentBannerIndex.value + 1) % banners.value.length;
    }, 7000);
  }
};

onMounted(async () => {
  try {
    const [catsRes, brandsRes, productsRes, bannersRes, publicSettings] = await Promise.all([
      catalogService.getCategories(),
      catalogService.getBrands(),
      catalogService.getProducts({ per_page: 24, sort: 'newest' }),
      configService.getPublicBanners().catch(() => ({ data: [] })),
      settings.loadPublic().catch(() => ({ merchandising: {}, stats: {} })),
    ]);

    categories.value = catsRes.data || [];
    brands.value = brandsRes.data || [];

    const all = productsRes.data || [];
    const featured = all.filter((p) => p.is_featured);
    featuredProducts.value = (featured.length ? featured : all).slice(0, 12);
    recentProducts.value = all.slice(0, 12);
    catalogReady.value = true;

    if (bannersRes?.data?.length) {
      banners.value = bannersRes.data;
      startBannerRotation();
    }

    merchandisingSettings.value = publicSettings?.merchandising || settings.merchandising || {};
    const stats = publicSettings?.stats || settings.stats || {};
    homeCounts.value = {
      categories: stats.categories ?? categories.value.length,
      products: stats.products ?? (productsRes.meta?.pagination?.total ?? all.length),
      brands: stats.brands ?? brands.value.length,
      stores: stats.stores ?? 0,
    };
    statsReady.value = true;
  } catch (err) {
    console.error('Failed to load showroom data', err);
    catalogReady.value = true;
    statsReady.value = true;
  }
});

onUnmounted(() => {
  if (bannerTimer) clearInterval(bannerTimer);
});
</script>

<style scoped>
@keyframes heroFade {
  from {
    opacity: 0.65;
    transform: scale(1.08);
  }
  to {
    opacity: 1;
    transform: scale(1.05);
  }
}
</style>
