import React from 'react';
import { 
  LayoutDashboard, 
  Calendar as CalendarIcon, 
  PlusCircle, 
  LogOut 
} from 'lucide-react';

const Sidebar = ({ 
  currentView, 
  handleViewChange, 
  resources, 
  selectedResources, 
  toggleResource, 
  bookingResourceId, 
  setBookingResourceId,
  t
}) => {
  return (
    <aside className="w-64 bg-slate-50 dark:bg-[#111d33] border-r border-slate-200 dark:border-white/5 flex flex-col transition-colors">
      <div className="p-6 flex items-center gap-3">
        <img 
          src="/vendor/adminlte/dist/img/logoKAIROS.jpg" 
          alt="KAIROS Logo" 
          className="w-10 h-10 rounded-lg shadow-sm object-cover"
        />
        <span className="text-xl font-bold text-slate-800 dark:text-slate-100 tracking-tight">KAIROS</span>
      </div>

      <nav className="flex-1 px-4 space-y-1 overflow-y-auto">
        <div className="text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2 px-2">{t.menu}</div>
        <button 
          onClick={() => handleViewChange('dashboard')}
          className={`w-full flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition-colors ${currentView === 'dashboard' ? 'text-slate-700 dark:text-slate-100 bg-slate-200 dark:bg-slate-800' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800'}`}
        >
          <CalendarIcon size={20} /> {t.myBookings}
        </button>
        <button 
          onClick={() => handleViewChange('resources')}
          className={`w-full flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition-colors ${currentView === 'resources' ? 'text-slate-700 dark:text-slate-100 bg-slate-200 dark:bg-slate-800' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800'}`}
        >
          <PlusCircle size={20} /> {t.resources}
        </button>
        <button 
          onClick={() => handleViewChange('booking')}
          className={`w-full flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition-colors ${currentView === 'booking' ? 'text-slate-700 dark:text-slate-100 bg-slate-200 dark:bg-slate-800' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800'}`}
        >
          <PlusCircle size={20} /> {t.globalCalendar}
        </button>

        {currentView === 'dashboard' && (
          <div className="mt-8">
            <div className="text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-3 px-2">{t.filterByResource}</div>
            <div className="space-y-2">
              {resources.map(res => (
                <label key={res.id} className="flex items-center gap-3 px-3 py-1 cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-800 rounded-md transition-colors">
                  <input 
                    type="checkbox" 
                    checked={selectedResources.includes(String(res.id))}
                    onChange={() => toggleResource(res.id)}
                    className="w-4 h-4 rounded border-slate-300 dark:border-slate-700 dark:bg-slate-800 text-blue-600 focus:ring-blue-500"
                  />
                  <div className="w-3 h-3 rounded-full" style={{ backgroundColor: res.color }}></div>
                  <span className="text-sm text-slate-600 dark:text-slate-400">{res.name}</span>
                </label>
              ))}
            </div>
          </div>
        )}

        {currentView === 'booking' && (
          <div className="mt-8">
            <div className="text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-3 px-2">{t.selectResource}</div>
            <div className="space-y-1">
              <button 
                onClick={() => setBookingResourceId(null)}
                className={`w-full flex items-center gap-3 px-3 py-2 rounded-md transition-colors ${bookingResourceId === null ? 'bg-white dark:bg-slate-800 shadow-sm ring-1 ring-slate-200 dark:ring-slate-700' : 'hover:bg-slate-100 dark:hover:bg-slate-800'}`}
              >
                <LayoutDashboard size={16} className="text-slate-400 dark:text-slate-500" />
                <span className={`text-sm ${bookingResourceId === null ? 'text-slate-900 dark:text-slate-100 font-semibold' : 'text-slate-600 dark:text-slate-400'}`}>{t.viewAll}</span>
              </button>
              {resources.map(res => (
                <button 
                  key={res.id} 
                  onClick={() => setBookingResourceId(String(res.id))}
                  className={`w-full flex items-center gap-3 px-3 py-2 rounded-md transition-colors ${String(bookingResourceId) === String(res.id) ? 'bg-white dark:bg-slate-800 shadow-sm ring-1 ring-slate-200 dark:ring-slate-700' : 'hover:bg-slate-100 dark:hover:bg-slate-800'}`}
                >
                  <div className="w-3 h-3 rounded-full" style={{ backgroundColor: res.color }}></div>
                  <span className={`text-sm ${String(bookingResourceId) === String(res.id) ? 'text-slate-900 dark:text-slate-100 font-semibold' : 'text-slate-600 dark:text-slate-400'}`}>{res.name}</span>
                </button>
              ))}
            </div>
          </div>
        )}
      </nav>
    </aside>
  );
};

export default Sidebar;
