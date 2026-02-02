import './bootstrap';
import React from 'react';
import { createRoot } from 'react-dom/client';
import Login from './components/Login';

if (document.getElementById('app')) {
    const root = createRoot(document.getElementById('app'));
    root.render(
        <React.StrictMode>
            <Login />
        </React.StrictMode>
    );
}