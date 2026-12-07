<template>
  <div class="relative">
    <div class="mb-3 flex items-center justify-end gap-2">
      <button
        type="button"
        class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-300 bg-white text-[#042562] shadow-sm transition hover:border-[#1865C0] hover:text-[#1865C0] disabled:cursor-not-allowed disabled:opacity-40"
        :disabled="!canPrev"
        aria-label="Previous products"
        @click="scrollBy(-1)"
      >
        <ChevronLeft class="h-4 w-4" />
      </button>
      <button
        type="button"
        class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-300 bg-white text-[#042562] shadow-sm transition hover:border-[#1865C0] hover:text-[#1865C0] disabled:cursor-not-allowed disabled:opacity-40"
        :disabled="!canNext"
        aria-label="Next products"
        @click="scrollBy(1)"
      >
        <ChevronRight class="h-4 w-4" />
      </button>
    </div>

    <div
      ref="scroller"
      class="flex gap-5 overflow-x-auto scroll-smooth pb-2 snap-x snap-mandatory [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
      @scroll="onScroll"
    >
      <div
        v-for="product in products"
        :key="product.id"
        class="w-[85%] min-w-[85%] snap-start sm:w-[48%] sm:min-w-[48%] lg:w-[31%] lg:min-w-[31%] xl:w-[23.5%] xl:min-w-[23.5%] shrink-0"
      >
        <ProductCard
          :product="product"
          view-mode="grid"
          @quick-view="$emit('quick-view', $event)"
        />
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
  const amount = card ? card.getBoundingClientRect().width + 20 : el.clientWidth * 0.8;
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
