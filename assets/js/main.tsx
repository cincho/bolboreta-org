import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';
import './i18n';
import App from './App.tsx';

createRoot(document.querySelector('[data-app]')!).render(
    <StrictMode>
        <App />
    </StrictMode>,
);
