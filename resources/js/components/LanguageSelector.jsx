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
    <div className="px-4 py-2 border-b border-slate-100">
      <p className="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">{t.language}</p>
      <div className="flex gap-2">
        <button 
          onClick={() => handleLocaleChange('es')}
          className={`flex-1 text-[11px] font-bold py-1 px-2 rounded-md transition-colors ${locale === 'es' ? 'bg-[#1f3a5a] text-white' : 'bg-slate-50 text-slate-600 hover:bg-slate-100'}`}
        >
          ES
        </button>
        <button 
          onClick={() => handleLocaleChange('en')}
          className={`flex-1 text-[11px] font-bold py-1 px-2 rounded-md transition-colors ${locale === 'en' ? 'bg-[#1f3a5a] text-white' : 'bg-slate-50 text-slate-600 hover:bg-slate-100'}`}
        >
          EN
        </button>
      </div>
    </div>
  );
};

export default LanguageSelector;
