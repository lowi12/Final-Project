/**
 * API service – backend (Laravel) client.
 * Re-exports from api module for use across the app.
 */

export { api, setAuthToken, getAuthToken, clearAuthToken } from '../api/client';
export { authApi } from '../api/auth';
