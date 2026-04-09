import React from 'react';
import { createRoot } from 'react-dom/client';
import Login from './components/Login';
import MainApp from './components/MainApp';
import './bootstrap';

// Contenedor para el Login (en welcome.blade.php)
const loginContainer = document.getElementById('app');
if (loginContainer && loginContainer.getAttribute('data-page') === 'login') {
  const errors = JSON.parse(loginContainer.getAttribute('data-errors') || '[]');
  const csrfToken = loginContainer.getAttribute('data-csrf') || '';
  const root = createRoot(loginContainer);
  root.render(
    <React.StrictMode>
      <Login initialErrors={errors} csrfToken={csrfToken} />
    </React.StrictMode>
  );
}

// Contenedor para la App Principal (en dashboard.blade.php)
const mainContainer = document.getElementById('app-react');
if (mainContainer && mainContainer.getAttribute('data-page') === 'dashboard') {
  const root = createRoot(mainContainer);
  root.render(
    <React.StrictMode>
      <MainApp />
    </React.StrictMode>
  );
}
