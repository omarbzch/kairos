import React, { useEffect, useRef } from 'react';
import { Search, ArrowLeft, LogOut, Sun, Moon } from 'lucide-react';

const Header = ({ 
  currentView, 
  handleViewChange, 
  currentUser, 
  t, 
  isUserMenuOpen, 
  setIsUserMenuOpen,
  notifications,
  languageSelector,
  searchQuery,
  setSearchQuery,
  theme,
  setTheme
}) => {
  const menuRef = useRef(null);

  useEffect(() => {
    const handleClickOutside = (event) => {
      if (menuRef.current && !menuRef.current.contains(event.target)) {
        setIsUserMenuOpen(false);
      }
    };

    if (isUserMenuOpen) {
      document.addEventListener('mousedown', handleClickOutside);
    }

    return () => {
      document.removeEventListener('mousedown', handleClickOutside);
    };
  }, [isUserMenuOpen, setIsUserMenuOpen]);

  return (
    <header className="h-16 border-b border-slate-200 flex items-center justify-between px-8 bg-white dark:bg-[#111d33] dark:border-white/5 z-10 transition-colors">
      <div className="flex items-center gap-4 flex-1 max-w-xl">
        {currentView !== 'dashboard' && (
          <button 
            onClick={() => handleViewChange('dashboard')}
            className="p-2 -ml-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-full transition-all"
            title={t.back}
          >
            <ArrowLeft size={20} />
          </button>
        )}
        {currentView === 'resources' && (
          <div className="relative w-full">
            <Search className="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" size={18} />
            <input 
              type="text" 
              placeholder={t.searchPlaceholder}
              value={searchQuery}
              onChange={(e) => setSearchQuery(e.target.value)}
              className="w-full pl-10 pr-4 py-2 bg-slate-100 dark:bg-slate-800 border-transparent focus:bg-white dark:focus:bg-slate-950 focus:border-blue-500 focus:ring-0 rounded-full text-sm transition-all dark:text-slate-200"
            />
          </div>
        )}
      </div>

      <div className="flex items-center gap-4">
        {notifications}

        <div className="relative" ref={menuRef}>
          <button 
            onClick={() => setIsUserMenuOpen(!isUserMenuOpen)}
            className="h-8 w-8 rounded-full bg-slate-200 dark:bg-slate-700 overflow-hidden ring-2 ring-slate-100 dark:ring-slate-800 focus:outline-none"
          >
            <img src={`https://ui-avatars.com/api/?name=${currentUser?.name || 'User'}&background=1f3a5a&color=fff`} alt="Avatar" />
          </button>

          {isUserMenuOpen && (
            <div className="absolute right-0 mt-2 w-56 bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-100 dark:border-slate-700 py-1 z-20">
              <div className="px-4 py-3 border-b border-slate-100 dark:border-slate-700">
                <p className="text-sm font-bold text-slate-800 dark:text-slate-100 truncate">{currentUser?.name} {currentUser?.surname}</p>
                <p className="text-xs text-slate-500 dark:text-slate-400 truncate">{currentUser?.email}</p>
              </div>

              {languageSelector}

              {/* Theme Selector */}
              <div className="px-4 py-3 border-b border-slate-100 dark:border-slate-700">
                <p className="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">{t.theme}</p>
                <div className="flex gap-2">
                  <button 
                    onClick={() => {
                      setTheme('light');
                      setIsUserMenuOpen(false);
                    }}
                    className={`flex-1 flex items-center justify-center gap-2 py-1.5 px-2 rounded-lg text-[11px] font-bold transition-all ${
                      theme === 'light' 
                        ? 'bg-[#1f3a5a] text-white' 
                        : 'bg-slate-50 text-slate-600 hover:bg-slate-100 dark:bg-slate-900 dark:text-slate-400 dark:hover:bg-slate-700'
                    }`}
                  >
                    <Sun size={14} /> {t.light}
                  </button>
                  <button 
                    onClick={() => {
                      setTheme('dark');
                      setIsUserMenuOpen(false);
                    }}
                    className={`flex-1 flex items-center justify-center gap-2 py-1.5 px-2 rounded-lg text-[11px] font-bold transition-all ${
                      theme === 'dark' 
                        ? 'bg-[#1f3a5a] text-white' 
                        : 'bg-slate-50 text-slate-600 hover:bg-slate-100 dark:bg-slate-900 dark:text-slate-400 dark:hover:bg-slate-700'
                    }`}
                  >
                    <Moon size={14} /> {t.dark}
                  </button>
                </div>
              </div>

              <form method="POST" action="/logout">
                <input type="hidden" name="_token" value={document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''} />
                <button 
                  type="submit" 
                  className="w-full flex items-center gap-2 px-4 py-3 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors"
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
