<template>
  <div class="pointer-events-none fixed bottom-5 right-5 z-50 flex w-full max-w-md flex-col space-y-3">
    <transition-group
      enter-active-class="transform transition duration-300 ease-out"
      enter-from-class="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
      enter-to-class="translate-y-0 opacity-100 sm:translate-x-0"
      leave-active-class="transition duration-200 ease-in"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div
        v-for="notification in store.notifications"
        :key="notification.id"
        class="pointer-events-auto flex items-start gap-3 rounded-xl border bg-white p-4 shadow-lg"
        :class="borderClasses[notification.type]"
      >
        <div class="mt-0.5 flex-shrink-0">
          <component
            :is="iconComponents[notification.type]"
            :class="['h-5 w-5', iconClasses[notification.type]]"
          />
        </div>
        <div class="mr-1 min-w-0 flex-1">
          <p
            v-if="notification.title"
            class="text-sm font-bold leading-snug text-[#042562]"
          >
            {{ notification.title }}
          </p>
          <p
            class="text-sm leading-relaxed text-[#172033]"
            :class="notification.title ? 'mt-0.5 text-xs text-slate-600' : 'font-medium'"
          >
            {{ notification.message }}
          </p>
        </div>
        <button
          type="button"
          class="flex-shrink-0 rounded p-1 text-slate-400 transition-colors hover:text-slate-600"
          @click="store.removeNotification(notification.id)"
        >
          <X class="h-4 w-4" />
        </button>
      </div>
    </transition-group>
  </div>
</template>

<script setup>
import { useNotificationStore } from '@/stores/notificationStore';
import { CheckCircle2, AlertCircle, AlertTriangle, Info, X } from 'lucide-vue-next';

const store = useNotificationStore();

const iconComponents = {
  success: CheckCircle2,
  error: AlertCircle,
  warning: AlertTriangle,
  info: Info,
};

const iconClasses = {
  success: 'text-[#16A34A]',
  error: 'text-[#DC2626]',
  warning: 'text-[#F59E0B]',
  info: 'text-[#1865C0]',
};

const borderClasses = {
  success: 'border-emerald-200',
  error: 'border-red-200',
  warning: 'border-amber-200',
  info: 'border-blue-200',
};
</script>
