<template>
  <AdminLayout>
    <div class="space-y-6">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <h1 class="text-2xl font-black text-[#042562] tracking-tight">Registered Companies</h1>
          <p class="text-xs text-slate-500 mt-0.5">
            Company registration submissions from the public About / Register forms.
          </p>
        </div>
        <div class="flex items-center gap-2">
          <button
            type="button"
            class="px-3 py-2 text-xs font-bold rounded-lg border"
            :class="typeFilter === 'registration' ? 'bg-[#042562] text-white border-[#042562]' : 'bg-white text-slate-700 border-slate-300'"
            @click="setType('registration')"
          >
            Registrations
          </button>
          <button
            type="button"
            class="px-3 py-2 text-xs font-bold rounded-lg border"
            :class="typeFilter === 'contact' ? 'bg-[#042562] text-white border-[#042562]' : 'bg-white text-slate-700 border-slate-300'"
            @click="setType('contact')"
          >
            Contact messages
          </button>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
          <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total shown</span>
          <div class="text-2xl font-black text-[#042562] mt-2">{{ totalCount }}</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
          <span class="text-xs font-bold uppercase tracking-wider text-slate-500">With company name</span>
          <div class="text-2xl font-black text-[#1865C0] mt-2">{{ withCompanyCount }}</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
          <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Latest</span>
          <div class="text-sm font-bold text-[#042562] mt-2">{{ latestLabel }}</div>
        </div>
      </div>

      <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
        <div class="relative w-full md:w-96">
          <Search class="w-4 h-4 text-slate-400 absolute left-3.5 top-3" />
          <input
            v-model="searchQuery"
            type="text"
            placeholder="Search company, contact, email, phone..."
            class="w-full bg-[#F4F6FA] text-xs rounded-lg pl-9 pr-4 py-2.5 border border-slate-300 focus:outline-none focus:border-[#1865C0]"
            @input="debounceSearch"
          />
        </div>
      </div>

      <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
          <table class="min-w-full text-left text-xs">
            <thead class="bg-[#F4F6FA] text-slate-500 uppercase tracking-wider">
              <tr>
                <th class="px-4 py-3 font-bold">Company</th>
                <th class="px-4 py-3 font-bold">Contact</th>
                <th class="px-4 py-3 font-bold">Email / Phone</th>
                <th class="px-4 py-3 font-bold">Submitted</th>
                <th class="px-4 py-3 font-bold text-right">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <tr v-if="loading">
                <td colspan="5" class="px-4 py-10 text-center text-slate-500">Loading...</td>
              </tr>
              <tr v-else-if="!rows.length">
                <td colspan="5" class="px-4 py-10 text-center text-slate-500">No {{ typeFilter }} records found.</td>
              </tr>
              <tr
                v-for="row in rows"
                :key="row.id"
                class="hover:bg-slate-50 cursor-pointer"
                @click="openDetail(row)"
              >
                <td class="px-4 py-3">
                  <div class="font-bold text-[#042562]">{{ row.company || '—' }}</div>
                  <div class="text-[10px] text-slate-500">#{{ row.id }} · {{ row.type }}</div>
                </td>
                <td class="px-4 py-3 font-semibold text-slate-800">{{ row.name }}</td>
                <td class="px-4 py-3">
                  <div>{{ row.email }}</div>
                  <div class="text-slate-500">{{ row.phone || '—' }}</div>
                </td>
                <td class="px-4 py-3 text-slate-600">{{ formatDate(row.created_at) }}</td>
                <td class="px-4 py-3 text-right">
                  <button
                    type="button"
                    class="text-[#1865C0] font-bold hover:underline mr-3"
                    @click.stop="openDetail(row)"
                  >
                    View
                  </button>
                  <button
                    type="button"
                    class="text-red-600 font-bold hover:underline"
                    @click.stop="removeRow(row)"
                  >
                    Delete
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <div v-if="lastPage > 1" class="flex items-center justify-between px-4 py-3 border-t border-slate-100 text-xs">
          <span class="text-slate-500">Page {{ page }} of {{ lastPage }}</span>
          <div class="flex gap-2">
            <button
              type="button"
              class="px-3 py-1.5 rounded border border-slate-300 disabled:opacity-40"
              :disabled="page <= 1"
              @click="goPage(page - 1)"
            >
              Prev
            </button>
            <button
              type="button"
              class="px-3 py-1.5 rounded border border-slate-300 disabled:opacity-40"
              :disabled="page >= lastPage"
              @click="goPage(page + 1)"
            >
              Next
            </button>
          </div>
        </div>
      </div>
    </div>

    <div
      v-if="selected"
      class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50"
      @click.self="selected = null"
    >
      <div class="w-full max-w-lg bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">
        <div class="bg-[#042562] text-white px-5 py-4 flex items-center justify-between">
          <div>
            <div class="text-[10px] uppercase tracking-wider text-blue-200">{{ selected.type }}</div>
            <h3 class="text-sm font-black">{{ selected.company || selected.name }}</h3>
          </div>
          <button type="button" class="text-blue-100 hover:text-white" @click="selected = null">
            <X class="w-5 h-5" />
          </button>
        </div>
        <div class="p-5 space-y-4 text-xs">
          <div class="grid grid-cols-2 gap-3">
            <div>
              <div class="text-slate-500 font-bold uppercase tracking-wider mb-1">Contact person</div>
              <div class="font-semibold text-[#042562]">{{ selected.name }}</div>
            </div>
            <div>
              <div class="text-slate-500 font-bold uppercase tracking-wider mb-1">Company</div>
              <div class="font-semibold text-[#042562]">{{ selected.company || '—' }}</div>
            </div>
            <div>
              <div class="text-slate-500 font-bold uppercase tracking-wider mb-1">Email</div>
              <a :href="`mailto:${selected.email}`" class="font-semibold text-[#1865C0]">{{ selected.email }}</a>
            </div>
            <div>
              <div class="text-slate-500 font-bold uppercase tracking-wider mb-1">Phone</div>
              <a v-if="selected.phone" :href="`tel:${selected.phone}`" class="font-semibold text-[#1865C0]">{{ selected.phone }}</a>
              <span v-else>—</span>
            </div>
          </div>
          <div>
            <div class="text-slate-500 font-bold uppercase tracking-wider mb-1">Subject</div>
            <div class="font-semibold text-slate-800">{{ selected.subject || '—' }}</div>
          </div>
          <div>
            <div class="text-slate-500 font-bold uppercase tracking-wider mb-1">Message / notes</div>
            <p class="text-slate-700 whitespace-pre-line leading-relaxed bg-[#F4F6FA] border border-slate-200 rounded-lg p-3">
              {{ selected.message || '—' }}
            </p>
          </div>
          <div class="text-slate-500">Submitted {{ formatDate(selected.created_at) }}</div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import inquiryService from '@/services/inquiryService';
import { useNotificationStore } from '@/stores/notificationStore';
import { Search, X } from 'lucide-vue-next';

const notify = useNotificationStore();
const loading = ref(false);
const rows = ref([]);
const selected = ref(null);
const searchQuery = ref('');
const typeFilter = ref('registration');
const page = ref(1);
const lastPage = ref(1);
const totalCount = ref(0);
let searchTimer = null;

const withCompanyCount = computed(() => rows.value.filter((r) => !!r.company).length);
const latestLabel = computed(() => {
  if (!rows.value.length) return '—';
  return formatDate(rows.value[0].created_at);
});

function formatDate(value) {
  if (!value) return '—';
  try {
    return new Date(value).toLocaleString();
  } catch {
    return value;
  }
}

function setType(type) {
  typeFilter.value = type;
  page.value = 1;
  fetchRows();
}

function debounceSearch() {
  clearTimeout(searchTimer);
  searchTimer = setTimeout(() => {
    page.value = 1;
    fetchRows();
  }, 300);
}

function goPage(next) {
  page.value = next;
  fetchRows();
}

async function fetchRows() {
  loading.value = true;
  try {
    const res = await inquiryService.list({
      type: typeFilter.value,
      search: searchQuery.value.trim() || undefined,
      page: page.value,
      per_page: 15,
    });
    rows.value = res.data || [];
    totalCount.value = res.meta?.pagination?.total ?? rows.value.length;
    page.value = res.meta?.pagination?.current_page ?? page.value;
    lastPage.value = res.meta?.pagination?.last_page ?? 1;
  } catch (err) {
    notify.error('Failed to load registered companies');
  } finally {
    loading.value = false;
  }
}

async function openDetail(row) {
  try {
    const res = await inquiryService.show(row.id);
    selected.value = res.data || row;
  } catch {
    selected.value = row;
  }
}

async function removeRow(row) {
  if (!confirm(`Delete ${row.company || row.name}?`)) return;
  try {
    await inquiryService.destroy(row.id);
    notify.success('Record deleted');
    if (selected.value?.id === row.id) selected.value = null;
    fetchRows();
  } catch {
    notify.error('Failed to delete record');
  }
}

onMounted(fetchRows);
</script>
