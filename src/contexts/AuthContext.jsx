import { createContext, useContext, useState, useEffect, useCallback, useRef } from 'react';
import { authApi } from '../api/auth';

const AuthContext = createContext(null);

export function AuthProvider({ children }) {
  const [user, setUser] = useState(null);
  const [loading, setLoading] = useState(true);
  const isDemoRef = useRef(false);

  const checkAuth = useCallback(async () => {
    try {
      const data = await authApi.me();
      setUser(data.user ?? data);
    } catch {
      setUser(null);
    } finally {
      setLoading(false);
    }
  }, []);

  useEffect(() => {
    checkAuth();
  }, [checkAuth]);

  const login = useCallback((userData) => {
    setUser(userData);
  }, []);

  const loginDemo = useCallback(() => {
    isDemoRef.current = true;
    setUser({ id: 'demo', name: 'Demo User', email: 'demo@example.com' });
  }, []);

  const logout = useCallback(async () => {
    isDemoRef.current = false;
    try {
      await authApi.logout();
    } catch {
      // ignore network errors on logout
    } finally {
      setUser(null);
    }
  }, []);

  useEffect(() => {
    const handleUnauthorized = () => {
      if (!isDemoRef.current) setUser(null);
    };
    window.addEventListener('auth:unauthorized', handleUnauthorized);
    return () => window.removeEventListener('auth:unauthorized', handleUnauthorized);
  }, []);

  const value = {
    user,
    loading,
    isAuthenticated: !!user,
    login,
    loginDemo,
    logout,
    checkAuth,
  };

  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
}

export function useAuth() {
  const ctx = useContext(AuthContext);
  if (!ctx) throw new Error('useAuth must be used within AuthProvider');
  return ctx;
}
