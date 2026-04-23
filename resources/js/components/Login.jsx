import React, { useEffect, useState } from 'react';
import { AlertCircle, Eye, EyeOff, Moon, Sun } from 'lucide-react';
import PrivacyModal from './PrivacyModal';

const THEME_KEY = 'kairos_theme';

const getInitialDarkMode = () => {
  if (typeof window === 'undefined') {
    return false;
  }

  const savedTheme = window.localStorage.getItem(THEME_KEY);

  if (savedTheme) {
    return savedTheme === 'dark';
  }

  return window.matchMedia('(prefers-color-scheme: dark)').matches;
};

const Login = ({ initialErrors = [], csrfToken = '' }) => {
  const [isPrivacyOpen, setIsPrivacyOpen] = useState(false);
  const [showPassword, setShowPassword] = useState(false);
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(false);
  const [darkMode, setDarkMode] = useState(getInitialDarkMode);

  useEffect(() => {
    document.documentElement.classList.toggle('dark', darkMode);
    document.body.classList.toggle('dark-mode', darkMode);
    document.body.classList.toggle('light-mode', !darkMode);
    window.localStorage.setItem(THEME_KEY, darkMode ? 'dark' : 'light');
  }, [darkMode]);

  const handleSubmit = (event) => {
    if (loading || !email || !password) {
      event.preventDefault();

      if (!email || !password) {
        setError('Introduce tu email y contrasena para continuar.');
      }

      return;
    }

    setError('');
    setLoading(true);
  };

  const messages = [...initialErrors, error].filter(Boolean);
  const pageClasses = darkMode ? 'bg-[#0f172a] text-white' : 'bg-slate-50 text-slate-900';
  const panelClasses = darkMode ? 'bg-[#0f172a] text-white' : 'bg-white text-slate-900';
  const subtitleClasses = darkMode ? 'text-slate-400' : 'text-slate-500';
  const labelClasses = darkMode ? 'text-slate-200' : 'text-slate-700';
  const inputClasses = darkMode
    ? 'w-full rounded-lg border border-slate-600 bg-slate-800 px-4 py-4 text-white placeholder:text-slate-400'
    : 'w-full rounded-lg border border-slate-200 bg-slate-100 px-4 py-4 text-slate-900 placeholder:text-slate-400';
  const iconClasses = darkMode ? 'text-slate-400' : 'text-slate-500';
  const toggleClasses = darkMode
    ? 'bg-slate-800 text-slate-200 hover:bg-slate-700'
    : 'bg-white text-slate-700 hover:bg-slate-100';
  const footerClasses = darkMode ? 'text-slate-500' : 'text-slate-400';

  return (
    <div className={`fixed inset-0 z-[9999] flex min-h-screen transition-colors duration-300 ${pageClasses}`}>
      <button
        type="button"
        onClick={() => setDarkMode((current) => !current)}
        className={`absolute right-5 top-5 rounded-full p-2 shadow-md transition hover:scale-110 ${toggleClasses}`}
        aria-label={darkMode ? 'Activar modo claro' : 'Activar modo oscuro'}
      >
        {darkMode ? <Sun size={18} /> : <Moon size={18} />}
      </button>

      <div className="hidden h-screen w-1/2 overflow-hidden lg:block">
        <img src="/assets/login-bg.png" alt="KAIROS" className="h-full w-full object-cover" />
      </div>

      <div className={`flex w-full items-center justify-center px-6 lg:w-1/2 lg:px-12 ${panelClasses}`}>
        <div className="w-full max-w-lg p-10">
          <div className="mb-6 flex justify-center">
            <img src="/assets/logo-kairos.png" alt="KAIROS Logo" className="h-12" />
          </div>

          <h1 className="text-3xl font-bold">Acceso de Usuarios</h1>
          <p className={`mb-6 ${subtitleClasses}`}>Herramienta de gestión de recursos.</p>

          {messages.length > 0 && (
            <div className="mb-6 space-y-3">
              {messages.map((message, index) => (
                <div
                  key={index}
                  className={`flex items-center gap-3 rounded-xl p-4 ${darkMode ? 'bg-red-900/30 text-red-200' : 'bg-red-50 text-red-600'}`}
                >
                  <AlertCircle size={18} />
                  <p>{message}</p>
                </div>
              ))}
            </div>
          )}

          <form method="POST" action="/login" onSubmit={handleSubmit} className="space-y-5">
            <input type="hidden" name="_token" value={csrfToken} />

            <div>
              <label htmlFor="email" className={`mb-2 block text-sm ${labelClasses}`}>Email</label>
              <input
                id="email"
                name="email"
                type="email"
                value={email}
                onChange={(event) => setEmail(event.target.value)}
                className={inputClasses}
                autoComplete="username"
                required
              />
            </div>

            <div>
              <label htmlFor="password" className={`mb-2 block text-sm ${labelClasses}`}>Contraseña</label>
              <div className="relative">
                <input
                  id="password"
                  name="password"
                  type={showPassword ? 'text' : 'password'}
                  value={password}
                  onChange={(event) => setPassword(event.target.value)}
                  className={inputClasses}
                  autoComplete="current-password"
                  required
                />
                <button
                  type="button"
                  onClick={() => setShowPassword((current) => !current)}
                  className={`absolute right-4 top-1/2 -translate-y-1/2 ${iconClasses}`}
                  aria-label={showPassword ? 'Ocultar contrasena' : 'Mostrar contrasena'}
                >
                  {showPassword ? <EyeOff size={18} /> : <Eye size={18} />}
                </button>
              </div>
            </div>

            <button
              type="submit"
              disabled={loading}
              className="w-full rounded-md bg-[#1f3a5a] py-3 text-white transition hover:bg-[#162c46] disabled:cursor-not-allowed disabled:opacity-50"
            >
              {loading ? 'ENTRANDO...' : 'INICIAR SESION'}
            </button>
          </form>

          <div className={`mt-8 text-center text-xs ${footerClasses}`}>
            <button type="button" onClick={() => setIsPrivacyOpen(true)} className="underline">
              Política de Privacidad
            </button>
            <span className="mx-2">|</span>
            <span>© 2026 KAIROS</span>
          </div>
        </div>
      </div>

      <PrivacyModal isOpen={isPrivacyOpen} onClose={() => setIsPrivacyOpen(false)} />
    </div>
  );
};

export default Login;
