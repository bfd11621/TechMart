import { defineStore } from 'pinia';
import { ref } from 'vue';

function normalizePayload(payload) {
  if (payload && typeof payload === 'object' && !Array.isArray(payload)) {
    return {
      title: payload.title || '',
      message: payload.message || payload.body || '',
    };
  }

  return {
    title: '',
    message: String(payload ?? ''),
  };
}

export const useNotificationStore = defineStore('notification', () => {
  const notifications = ref([]);

  const addNotification = (payload, type = 'info', duration = 4000) => {
    const { title, message } = normalizePayload(payload);
    const id = Date.now() + Math.random().toString(36).substring(2, 9);
    notifications.value.push({ id, title, message, type });

    if (duration > 0) {
      setTimeout(() => {
        removeNotification(id);
      }, duration);
    }
  };

  const removeNotification = (id) => {
    notifications.value = notifications.value.filter((n) => n.id !== id);
  };

  const success = (payload, duration) => addNotification(payload, 'success', duration);
  const error = (payload, duration) => addNotification(payload, 'error', duration);
  const warning = (payload, duration) => addNotification(payload, 'warning', duration);
  const info = (payload, duration) => addNotification(payload, 'info', duration);

  return {
    notifications,
    addNotification,
    removeNotification,
    success,
    error,
    warning,
    info,
  };
});
