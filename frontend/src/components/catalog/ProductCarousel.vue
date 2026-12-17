<template>
  <div class="relative group/carousel">
    <button
      type="button"
      class="absolute left-0 top-[38%] z-20 -translate-y-1/2 -translate-x-1 sm:-translate-x-3 inline-flex h-11 w-11 items-center justify-center rounded-full border border-slate-200 bg-white/95 text-[#042562] shadow-lg backdrop-blur transition hover:border-[#1865C0] hover:text-[#1865C0] disabled:opacity-0 disabled:pointer-events-none"
      :disabled="!canPrev"
      aria-label="Previous products"
      @click="scrollBy(-1)"
    >
      <ChevronLeft class="h-5 w-5" />
    </button>
    <button
      type="button"
      class="absolute right-0 top-[38%] z-20 -translate-y-1/2 translate-x-1 sm:translate-x-3 inline-flex h-11 w-11 items-center justify-center rounded-full border border-slate-200 bg-white/95 text-[#042562] shadow-lg backdrop-blur transition hover:border-[#1865C0] hover:text-[#1865C0] disabled:opacity-0 disabled:pointer-events-none"
      :disabled="!canNext"
      aria-label="Next products"
      @click="scrollBy(1)"
    >
      <ChevronRight class="h-5 w-5" />
    </button>

    <div
      ref="scroller"
      class="flex gap-4 overflow-x-auto scroll-smooth px-1 pb-2 snap-x snap-mandatory [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
      @scroll="onScroll"
    >
      <div
        v-for="product in products"
        :key="product.id"
        class="w-[82%] min-w-[82%] snap-start sm:w-[48%] sm:min-w-[48%] md:w-[32%] md:min-w-[32%] xl:w-[24%] xl:min-w-[24%] shrink-0"
      >
        <div class="h-full [&_.corporate-card]:h-full [&_.corporate-card]:min-h-[400px]">
          <ProductCard
            :product="product"
            view-mode="grid"
            @quick-view="$emit('quick-view', $event)"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { nextTick, onMounted, onUnmounted, ref, watch } from 'vue';
import { ChevronLeft, ChevronRight } from 'lucide-vue-next';
import ProductCard from '@/components/catalog/ProductCard.vue';

const props = defineProps({
  products: {
    type: Array,
    default: () => [],
  },
});

defineEmits(['quick-view']);

const scroller = ref(null);
const canPrev = ref(false);
const canNext = ref(false);

const updateButtons = () => {
  const el = scroller.value;
  if (!el) {
    canPrev.value = false;
    canNext.value = false;
    return;
  }
  const max = el.scrollWidth - el.clientWidth;
  canPrev.value = el.scrollLeft > 8;
  canNext.value = el.scrollLeft < max - 8;
};

const scrollBy = async (direction) => {
  const el = scroller.value;
  if (!el) return;
  const card = el.querySelector(':scope > div');
  const amount = card ? card.getBoundingClientRect().width + 16 : el.clientWidth * 0.8;
  el.scrollBy({ left: direction * amount, behavior: 'smooth' });
  await nextTick();
  updateButtons();
};

const onScroll = () => updateButtons();

watch(
  () => props.products?.length,
  async () => {
    await nextTick();
    updateButtons();
  }
);

watch(
  () => scroller.value?.scrollWidth,
  () => updateButtons()
);

onMounted(() => {
  updateButtons();
  window.addEventListener('resize', updateButtons);
});

onUnmounted(() => {
  window.removeEventListener('resize', updateButtons);
});
</script>
