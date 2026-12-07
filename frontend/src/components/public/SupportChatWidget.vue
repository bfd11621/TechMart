<template>
  <div class="fixed bottom-20 right-5 z-50 flex flex-col items-end gap-3 sm:bottom-6">
    <div
      v-if="open"
      class="w-[min(100vw-2rem,22rem)] overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl"
    >
      <div class="flex items-center justify-between bg-[#042562] px-4 py-3 text-white">
        <div>
          <div class="text-xs font-black tracking-wide">Showroom Assistant</div>
          <div class="text-[10px] text-blue-200">Site help · company info · RFQ steps</div>
        </div>
        <button type="button" class="rounded-lg p-1 hover:bg-white/10" @click="open = false">
          <X class="h-4 w-4" />
        </button>
      </div>

      <div ref="threadEl" class="h-72 space-y-3 overflow-y-auto bg-[#F4F6FA] px-3 py-3">
        <div
          v-for="(msg, idx) in messages"
          :key="idx"
          :class="msg.role === 'user' ? 'justify-end' : 'justify-start'"
          class="flex"
        >
          <div
            :class="msg.role === 'user'
              ? 'bg-[#1865C0] text-white'
              : 'bg-white text-slate-700 border border-slate-200'"
            class="max-w-[85%] whitespace-pre-line rounded-2xl px-3 py-2 text-xs leading-relaxed shadow-sm"
          >
            {{ msg.content }}
          </div>
        </div>
        <div v-if="sending" class="text-[11px] text-slate-500 px-1">Assistant is typing…</div>
      </div>

      <form class="border-t border-slate-200 bg-white p-3" @submit.prevent="send">
        <div class="flex gap-2">
          <input
            v-model="draft"
            type="text"
            maxlength="1000"
            placeholder="Ask about quotes, compare, register…"
            class="flex-1 rounded-lg border border-slate-300 bg-[#F4F6FA] px-3 py-2 text-xs focus:border-[#1865C0] focus:outline-none"
            :disabled="sending"
          />
          <button
            type="submit"
            class="rounded-lg bg-[#E20913] px-3 py-2 text-xs font-bold text-white disabled:opacity-50"
            :disabled="sending || !draft.trim()"
          >
            Send
          </button>
        </div>
        <div class="mt-2 flex flex-wrap gap-1.5">
          <button
            v-for="chip in chips"
            :key="chip"
            type="button"
            class="rounded-full border border-slate-200 bg-slate-50 px-2 py-0.5 text-[10px] font-semibold text-[#042562] hover:border-[#1865C0]"
            @click="askChip(chip)"
          >
            {{ chip }}
          </button>
        </div>
      </form>
    </div>

    <button
      type="button"
      class="inline-flex items-center gap-2 rounded-full bg-[#042562] px-4 py-3 text-xs font-bold uppercase tracking-wider text-white shadow-xl hover:bg-[#063485]"
      @click="toggle"
    >
      <MessageCircle class="h-4 w-4 text-[#1865C0]" />
      {{ open ? 'Close help' : 'Need help?' }}
    </button>
  </div>
</template>

<script setup>
import { nextTick, ref } from 'vue';
import { MessageCircle, X } from 'lucide-vue-next';
import apiClient from '@/services/api';

const open = ref(false);
const draft = ref('');
const sending = ref(false);
const threadEl = ref(null);
const messages = ref([
  {
    role: 'assistant',
    content: 'Hi — I can guide you through browsing, comparing products, submitting an RFQ, registering your company, or finding our office.',
  },
]);

const chips = ['How do I get a quotation?', 'Compare products', 'Register company', 'Office location'];

function toggle() {
  open.value = !open.value;
}

async function scrollBottom() {
  await nextTick();
  if (threadEl.value) threadEl.value.scrollTop = threadEl.value.scrollHeight;
}

function askChip(text) {
  draft.value = text;
  send();
}

async function send() {
  const text = draft.value.trim();
  if (!text || sending.value) return;

  messages.value.push({ role: 'user', content: text });
  draft.value = '';
  sending.value = true;
  await scrollBottom();

  try {
    const history = messages.value
      .slice(0, -1)
      .slice(-6)
      .map((m) => ({ role: m.role, content: m.content }));

    const res = await apiClient.post('/public/support-chat', {
      message: text,
      history,
    });

    const reply = res.data?.data?.reply || 'Sorry, I could not answer that right now. Please use Contact or call our sales desk.';
    messages.value.push({ role: 'assistant', content: reply });
  } catch (err) {
    messages.value.push({
      role: 'assistant',
      content: 'The assistant is temporarily unavailable. Please use the Contact page or call our office.',
    });
  } finally {
    sending.value = false;
    await scrollBottom();
  }
}
</script>
