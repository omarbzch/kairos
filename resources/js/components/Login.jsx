import React, { useState } from 'react';
import axios from 'axios';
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
              {initialErrors.length > 0 && (
                <div className="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded text-sm">
                  {initialErrors.map((err, index) => (
                    <p key={index}>{err}</p>
                  ))}
                </div>
              )}
              {error && (
                <div className="p-3 mb-4 text-sm text-red-600 bg-red-50 rounded-lg border border-red-200">
                  {error}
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
                    className="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 p-1"
                    aria-label={showPassword ? 'Ocultar contraseña' : 'Mostrar contraseña'}
                  >
                    {showPassword ? (
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        className="h-5 w-5"
                      >
                        <path
                          d="M12 4C7 4 2.73 7.11 1 12c1.73 4.89 6 8 11 8s9.27-3.11 11-8c-1.73-4.89-6-8-11-8z"
                          fill="#4aa0a8"
                        />
                        <path
                          d="M3 3l18 18"
                          stroke="#4aa0a8"
                          strokeWidth="1.8"
                          strokeLinecap="round"
                          strokeLinejoin="round"
                          fill="none"
                        />
                      </svg>
                    ) : (
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        className="h-5 w-5"
                      >
                        <path
                          d="M12 4C7 4 2.73 7.11 1 12c1.73 4.89 6 8 11 8s9.27-3.11 11-8c-1.73-4.89-6-8-11-8z"
                          fill="#4aa0a8"
                        />
                        <circle cx="12" cy="12" r="3.5" fill="#fff" />
                        <circle cx="12" cy="12" r="1.5" fill="#4aa0a8" />
                      </svg>
                    )}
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
