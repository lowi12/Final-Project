import { api } from './client';
import { setAuthToken, clearAuthToken } from './client';

/**
 * Auth API (Laravel Sanctum).
 * Endpoints: POST /auth/register, POST /auth/login, POST /auth/logout, GET /auth/me.
 */
export const authApi = {
  register: (username, email, password, passwordConfirmation) =>
    api.post('/auth/register', {
      username,
      email,
      password,
      password_confirmation: passwordConfirmation ?? password,
    }),

  async login(email, password) {
    const data = await api.post('/auth/login', { email, password });
    if (data.token) setAuthToken(data.token);
    return data;
  },

  async logout() {
    try {
      await api.post('/auth/logout');
    } finally {
      clearAuthToken();
    }
  },

  me: () =>
    api.get('/auth/me'),
};
