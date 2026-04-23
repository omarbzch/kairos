import React from 'react';
import axios from 'axios';

const LanguageSelector = ({ locale, setLocale, setIsUserMenuOpen, t }) => {
  const handleLocaleChange = async (newLocale) => {
    try {
      await axios.post('/set-locale', { locale: newLocale });
      setLocale(newLocale);
      if (setIsUserMenuOpen) setIsUserMenuOpen(false);
    } catch (e) {
      console.error('Error setting locale:', e);
    }
  };

  return (
    <div className="px-4 py-3 border-b border-slate-100 dark:border-slate-700">
      <p className="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">{t.language}</p>
      <div className="flex gap-2">
        <button 
          onClick={() => handleLocaleChange('es')}
          className={`flex-1 text-[11px] font-bold py-1.5 px-2 rounded-lg transition-all ${locale === 'es' ? 'bg-[#1f3a5a] text-white' : 'bg-slate-50 text-slate-600 hover:bg-slate-100 dark:bg-slate-900 dark:text-slate-400 dark:hover:bg-slate-700'}`}
        >
          ES
        </button>
        <button 
          onClick={() => handleLocaleChange('en')}
          className={`flex-1 text-[11px] font-bold py-1.5 px-2 rounded-lg transition-all ${locale === 'en' ? 'bg-[#1f3a5a] text-white' : 'bg-slate-50 text-slate-600 hover:bg-slate-100 dark:bg-slate-900 dark:text-slate-400 dark:hover:bg-slate-700'}`}
        >
          EN
        </button>
      </div>
    </div>
  );
};

export default LanguageSelector;
