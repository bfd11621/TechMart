<template>
  <PublicLayout>
    <div class="bg-[#042562] text-white py-16 border-b border-navy-800">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2 text-xs font-semibold text-blue-300 uppercase tracking-wider mb-3">
          <router-link to="/" class="hover:text-white">Home</router-link>
          <span>/</span>
          <span class="text-white">Corporate Profile</span>
        </div>
        <h1 class="text-3xl sm:text-4xl font-black">{{ contentData.title || 'About iRACK IT Solution' }}</h1>
        <p class="text-sm sm:text-base text-blue-200 mt-2 max-w-2xl leading-relaxed">
          {{ contentData.subtitle || 'Architecting, manufacturing, and deploying mission-critical IT infrastructure for hyperscale datacenters, cloud service providers, and global enterprises.' }}
        </p>
      </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-20">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div class="space-y-6">
          <span class="text-xs font-bold tracking-widest text-[#E20913] uppercase">Engineering Excellence</span>
          <h2 class="text-2xl sm:text-3xl font-black text-[#042562] leading-tight">
            {{ contentData.title || 'Pioneering High-Density Server Racks & Enterprise Hardware Distribution' }}
          </h2>
          <div v-if="contentData.content" class="text-sm text-slate-600 leading-relaxed space-y-4 whitespace-pre-line">
            {{ contentData.content }}
          </div>
          <div v-else class="space-y-4 text-sm text-slate-600 leading-relaxed">
            <p>
              Founded with a commitment to engineering precision, iRACK IT Solution bridges the gap between tier-1 hardware manufacturers and rapid enterprise deployment. We operate specialized logistics hubs providing verified multi-store stock, atomic inventory tracking, and full architectural bill-of-materials (BOM) design.
            </p>
            <p>
              Whether fitting out a greenfield Tier IV data center or upgrading enterprise core switching, our certified systems architects guarantee genuine OEM hardware, complete technical datasheets, and predictable SLAs.
            </p>
          </div>
          <div class="pt-2 flex flex-wrap items-center gap-4">
            <router-link
              to="/catalog"
              class="inline-flex items-center gap-2 bg-[#042562] hover:bg-[#063485] text-white text-xs font-bold uppercase tracking-wider px-6 py-3 rounded-lg shadow transition-colors"
            >
              <span>Explore Hardware Showroom</span>
              <ArrowRight class="w-4 h-4 text-blue-300" />
            </router-link>
            <a
              href="#registration"
              class="inline-flex items-center gap-2 bg-[#E20913] hover:bg-[#be0710] text-white text-xs font-bold uppercase tracking-wider px-6 py-3 rounded-lg transition-colors"
            >
              Register your company
            </a>
          </div>
        </div>

        <div class="space-y-6">
          <div
            v-if="contentData.hero_image_url"
            class="overflow-hidden rounded-2xl border border-slate-200 bg-[#F4F6FA] shadow-md aspect-[4/3]"
          >
            <img
              :src="contentData.hero_image_url"
              :alt="contentData.title || 'About iRACK'"
              class="h-full w-full object-cover"
              loading="lazy"
            />
          </div>
        </div>
      </div>
    
      

      <section id="registration" class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-start scroll-mt-28">
        <div class="space-y-4">
          <span class="text-xs font-bold tracking-widest text-[#E20913] uppercase">Customer registration</span>
          <h2 class="text-2xl font-black text-[#042562]">Register your company</h2>
          <p class="text-sm text-slate-600 leading-relaxed">
            Procurement teams can register once. Sales will use the details for quotations, delivery, and account follow-up. This does not create a staff login.
          </p>
          <ul class="text-xs text-slate-600 space-y-2">
            <li class="flex gap-2"><CheckCircle2 class="w-4 h-4 text-[#1865C0] shrink-0" /> Faster quotation turnaround</li>
            <li class="flex gap-2"><CheckCircle2 class="w-4 h-4 text-[#1865C0] shrink-0" /> Delivery and billing contacts on file</li>
            <li class="flex gap-2"><CheckCircle2 class="w-4 h-4 text-[#1865C0] shrink-0" /> Visible to staff under Registered Companies</li>
          </ul>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
          <CustomerRegistrationForm />
        </div>
      </section>

      
    </div>
  </PublicLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import OfficeMap from '@/components/public/OfficeMap.vue';
import CustomerRegistrationForm from '@/components/public/CustomerRegistrationForm.vue';
import { configService } from '@/services/configService';
import {
  ArrowRight,
  ShieldCheck,
  Award,
  CheckCircle2,
  Building2,
} from 'lucide-vue-next';

const contentData = ref({});

onMounted(async () => {
  try {
    const res = await configService.getPublicContent('about-us');
    if (res && res.data) {
      contentData.value = res.data;
    }
  } catch (err) {
    // Keep fallback
  }
});
</script>