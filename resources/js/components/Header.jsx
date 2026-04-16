import React from 'react';
import { Search, ArrowLeft } from 'lucide-react';

const Header = ({ currentView, handleViewChange, currentUser }) => {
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
            placeholder="Buscar recursos o eventos..." 
            className="w-full pl-10 pr-4 py-2 bg-slate-100 border-transparent focus:bg-white focus:border-blue-500 focus:ring-0 rounded-full text-sm transition-all"
          />
        </div>
      </div>

      <div className="flex items-center gap-4">
        <div className="h-8 w-8 rounded-full bg-slate-200 overflow-hidden ring-2 ring-slate-100">
          <img src={`https://ui-avatars.com/api/?name=${currentUser?.name || 'User'}&background=1f3a5a&color=fff`} alt="Avatar" />
        </div>
      </div>
    </header>
  );
};

export default Header;
