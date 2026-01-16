import { defineStore } from 'pinia';
import axios from 'axios';

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    token: localStorage.getItem('auth_token') || null,
  }),

  getters: {
    isAuthenticated: (state) => !!state.token,
    userName: (state) => state.user?.name || '',
    userEmail: (state) => state.user?.email || '',
    userInitials: (state) => {
      if (!state.user?.name) return '';
      return state.user.name.split(' ').map(n => n[0]).join('').toUpperCase();
    }
  },

  actions: {
    async login(email, password) {
      try {
        const { data } = await axios.post('/api/auth/login', { email, password });
        
        this.token = data.data.token;
        this.user = data.data.user;
        
        localStorage.setItem('auth_token', this.token);
        axios.defaults.headers.common['Authorization'] = `Bearer ${this.token}`;
        
        return { success: true };
      } catch (error) {
        return { 
          success: false, 
          message: error.response?.data?.message || 'Login failed'
        };
      }
    },

    async fetchUser() {
      try {
        const { data } = await axios.get('/api/auth/me');
        this.user = data.data;
      } catch (error) {
        this.logout();
      }
    },

    async logout() {
      try {
        await axios.post('/api/auth/logout');
      } catch (error) {
        // Ignore errors
      } finally {
        this.user = null;
        this.token = null;
        localStorage.removeItem('auth_token');
        delete axios.defaults.headers.common['Authorization'];
      }
    },

    initAuth() {
      if (this.token) {
        axios.defaults.headers.common['Authorization'] = `Bearer ${this.token}`;
        this.fetchUser();
      }
    }
  }
});
