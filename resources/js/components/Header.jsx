import React from 'react';
import { Search, ArrowLeft, Bell, LogOut } from 'lucide-react';
import Notifications from './Notifications';
import LanguageSelector from './LanguageSelector';

const Header = ({ 
  currentView, 
  handleViewChange, 
  currentUser, 
  t, 
  locale, 
  setLocale, 
  isUserMenuOpen, 
  setIsUserMenuOpen,
  events,
  resources
}) => {
  return (
    <header className="h-16 border-b border-slate-200 flex items-center justify-between px-8 bg-white z-10">
      <div className="flex items-center gap-4 flex-1 max-w-xl">
        {currentView !== 'dashboard' && (
          <button 
            onClick={() => handleViewChange('dashboard')}
            className="p-2 -ml-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-full transition-all"
            title="Volver"
          >
            <ArrowLeft size={20} />
          </button>
        )}
        <div className="relative w-full">
          <Search className="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" size={18} />
          <input 
            type="text" 
            placeholder={t.searchPlaceholder}
            className="w-full pl-10 pr-4 py-2 bg-slate-100 border-transparent focus:bg-white focus:border-blue-500 focus:ring-0 rounded-full text-sm transition-all"
          />
        </div>
      </div>

      <div className="flex items-center gap-4">
        <Notifications 
          events={events} 
          resources={resources} 
          currentUser={currentUser} 
          locale={locale} 
          isUserMenuOpen={isUserMenuOpen}
          setIsUserMenuOpen={setIsUserMenuOpen}
        />

        <div className="relative">
          <button 
            onClick={() => setIsUserMenuOpen(!isUserMenuOpen)}
            className="h-8 w-8 rounded-full bg-slate-200 overflow-hidden ring-2 ring-slate-100 focus:outline-none"
          >
            <img src={`https://ui-avatars.com/api/?name=${currentUser?.name || 'User'}&background=1f3a5a&color=fff`} alt="Avatar" />
          </button>

          {isUserMenuOpen && (
            <div className="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-slate-100 py-1 z-20">
              <div className="px-4 py-2 border-b border-slate-100">
                <p className="text-sm font-bold text-slate-800 truncate">{currentUser?.name} {currentUser?.surname}</p>
                <p className="text-xs text-slate-500 truncate">{currentUser?.email}</p>
              </div>
              
              <LanguageSelector 
                locale={locale} 
                setLocale={setLocale} 
                setIsUserMenuOpen={setIsUserMenuOpen} 
                t={t} 
              />

              <form method="POST" action="/logout">
                <input type="hidden" name="_token" value={document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''} />
                <button 
                  type="submit" 
                  className="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors"
                >
                  <LogOut size={16} /> {t.logout}
                </button>
              </form>
            </div>
          )}
        </div>
      </div>
    </header>
  );
};

export default Header;
