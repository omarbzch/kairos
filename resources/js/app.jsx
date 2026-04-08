import React from 'react';
import { createRoot } from 'react-dom/client';
import Login from './components/Login';
import './bootstrap';

const container = document.getElementById('app');
if (container) {
  const root = createRoot(container);
  root.render(
    <React.StrictMode>
      <Login />
    </React.StrictMode>
  );
} else {
  console.error('No se encontró el elemento #app');
}
