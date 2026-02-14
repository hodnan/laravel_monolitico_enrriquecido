// resources/js/Stores/useUserStore.js
import { defineStore } from 'pinia';

export const useUserStore = defineStore('user', {
  state: () => ({
    name: '',
    darkMode: false,
    cartCount: 0,
  }),
  actions: {
    setName(name) {
      this.name = name;
    },
    toggleDarkMode() {
      this.darkMode = !this.darkMode;
    },
    incrementCart() {
      this.cartCount++;
    },
  },
  getters: {
    fullGreeting: (state) => `Olá, ${state.name || 'visitante'}!`,
  },
});