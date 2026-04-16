import React, { useState } from 'react';
import axios from 'axios';
import { AlertCircle, Eye, EyeOff } from 'lucide-react';
import PrivacyModal from './PrivacyModal';

const Login = ({ initialErrors = [], csrfToken = '' }) => {
  const [isPrivacyOpen, setIsPrivacyOpen] = useState(false);
  const [showPassword, setShowPassword] = useState(false);
  const [mode, setMode] = useState('login');
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(false);

  const handleSubmit = async (e) => {
    e.preventDefault();
    setLoading(true);
    setError('');

    try {
      // CSRF protection for Laravel
      await axios.get('/sanctum/csrf-cookie');
      
      const response = await axios.post('/login', {
        email: email,
        password: password,
        _token: csrfToken
      });

      // Si el servidor devuelve una ruta de redirección en el JSON
      if (response.data.redirect) {
        window.location.href = response.data.redirect;
      } else {
        // Redirección por defecto si no viene en el JSON
        window.location.href = '/dashboard';
      }
    } catch (err) {
      setError('Las credenciales son incorrectas o ha ocurrido un error.');
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="fixed inset-0 z-[9999] flex min-h-screen bg-white">
      <div className="hidden lg:block w-1/2 h-screen overflow-hidden">
        <img
          src="/assets/login-bg.png"
          alt="KAIROS illustration"
          className="w-full h-full object-cover"
        />
      </div>

      <div className="flex w-full lg:w-1/2 items-center justify-center px-6 lg:px-12">
        <div className="w-full max-w-lg p-10">
          <div className="mb-6 flex justify-center">
            <img src="/assets/logo-kairos.png" alt="KAIROS Logo" className="h-12" />
          </div>

          {mode === 'login' && (
            <>
              <h1 className="mb-1 text-3xl lg:text-4xl font-bold text-gray-900">
                Acceso de Usuarios
              </h1>
              <p className="mb-6 text-gray-600">Herramienta de gestión de recursos.</p>
              
              {(initialErrors.length > 0 || error) && (
                <div className="mb-6 space-y-3">
                  {initialErrors.map((err, index) => (
                    <div key={index} className="flex items-center gap-3 p-4 bg-red-50 border border-red-100 rounded-xl text-red-600 text-sm animate-in slide-in-from-top-2">
                      <AlertCircle size={18} className="shrink-0" />
                      <p>{err}</p>
                    </div>
                  ))}
                  {error && (
                    <div className="flex items-center gap-3 p-4 bg-red-50 border border-red-100 rounded-xl text-red-600 text-sm animate-in slide-in-from-top-2">
                      <AlertCircle size={18} className="shrink-0" />
                      <p>{error}</p>
                    </div>
                  )}
                </div>
              )}
            </>
          )}

          {mode === 'login' && (
            <form className="space-y-5" onSubmit={handleSubmit}>
              <div>
                <label className="block mb-2 text-sm font-medium text-gray-700">Email</label>
                <input
                  type="email"
                  value={email}
                  onChange={(e) => setEmail(e.target.value)}
                  placeholder="EMAIL"
                  aria-label="email"
                  className="w-full px-4 py-4 text-sm bg-gray-100 rounded-lg"
                  required
                />
              </div>

              <div>
                <div className="flex justify-between items-center mb-2">
                  <label className="text-sm font-medium text-gray-700">Contraseña</label>
                  <button
                    type="button"
                    onClick={() => setMode('recover')}
                    className="text-sm text-blue-500 hover:underline"
                  >
                    ¿Has olvidado la contraseña?
                  </button>
                </div>

                <div className="relative">
                  <input
                    type={showPassword ? 'text' : 'password'}
                    value={password}
                    onChange={(e) => setPassword(e.target.value)}
                    placeholder="CONTRASEÑA"
                    aria-label="password"
                    className="w-full px-4 py-4 text-sm bg-gray-100 rounded-lg"
                    required
                  />
                  <button
                    type="button"
                    onClick={() => setShowPassword(!showPassword)}
                    className="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 p-1 transition-colors"
                    aria-label={showPassword ? 'Ocultar contraseña' : 'Mostrar contraseña'}
                  >
                    {showPassword ? <EyeOff size={20} /> : <Eye size={20} />}
                  </button>
                </div>
              </div>

              <button
                type="submit"
                disabled={loading}
                className="w-full mt-2 py-3 font-semibold text-white bg-[#1f3a5a] rounded-md hover:bg-[#162c46] disabled:opacity-50"
              >
                {loading ? 'CARGANDO...' : 'INICIAR SESIÓN'}
              </button>
            </form>
          )}

          {mode === 'recover' && (
            <form
              className="space-y-5"
              onSubmit={(e) => {
                e.preventDefault();
                setMode('sent');
              }}
            >
              <h2 className="text-3xl font-bold text-gray-900">Recuperar Contraseña</h2>
              <p className="text-gray-600">Ingresa correo de recuperación</p>
              <div>
                <label className="block mb-2 text-sm font-medium text-gray-700">Email</label>
                <input
                  type="email"
                  placeholder="EMAIL"
                  className="w-full px-4 py-4 text-sm bg-gray-100 rounded-lg"
                />
              </div>
              <button
                type="submit"
                className="w-full py-3 font-semibold text-white bg-[#1f3a5a] rounded-md hover:bg-[#162c46]"
              >
                ENVIAR ENLACE
              </button>
              <button
                type="button"
                onClick={() => setMode('login')}
                className="w-full text-sm text-gray-500 hover:underline"
              >
                Volver al inicio
              </button>
            </form>
          )}

          {mode === 'sent' && (
            <div className="text-center space-y-5">
              <h2 className="text-3xl font-bold text-gray-900">Correo Enviado</h2>
              <p className="text-gray-600">
                Hemos enviado las instrucciones para recuperar tu contraseña.
              </p>
              <button
                onClick={() => setMode('login')}
                className="w-full py-3 font-semibold text-white bg-[#1f3a5a] rounded-md hover:bg-[#162c46]"
              >
                ENTENDIDO
              </button>
            </div>
          )}

          <div className="mt-8 text-center text-xs text-gray-400">
            <button
              onClick={() => setIsPrivacyOpen(true)}
              className="hover:text-gray-600 underline"
            >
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
