<template>
  <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="flex items-center justify-between gap-3 border-b border-slate-200 bg-[#F8FAFC] px-4 py-3">
      <span class="text-xs font-bold uppercase tracking-wider text-[#042562]">Office on Google Maps</span>
      <span class="text-[10px] font-medium text-slate-500">Addis Ababa · Arada</span>
    </div>
    <iframe
      title="iRACK IT Solution office, Wastina Commercial Center, Addis Ababa"
      class="h-80 w-full border-0"
      loading="lazy"
      allowfullscreen
      referrerpolicy="no-referrer-when-downgrade"
      :src="embedUrl"
    ></iframe>
    <div class="flex flex-col gap-2 border-t border-slate-100 px-4 py-3 text-xs text-slate-600 sm:flex-row sm:items-center sm:justify-between">
      <span class="font-medium">3rd Floor, Wastina Commercial Center, General Wingate St</span>
      <a
        :href="mapsUrl"
        target="_blank"
        rel="noopener noreferrer"
        class="shrink-0 font-bold text-[#1865C0] hover:underline"
      >
        Open in Google Maps
      </a>
    </div>
  </div>
</template>

<script setup>
// Wastina / Wastna Commercial Center on General Wingate St, Arada
const lat = 9.029333;
const lng = 38.753909;
const zoom = 17;

const embedUrl = `https://maps.google.com/maps?q=${lat},${lng}&z=${zoom}&output=embed`;
const mapsUrl = `https://www.google.com/maps/search/?api=1&query=${lat},${lng}`;
</script>
