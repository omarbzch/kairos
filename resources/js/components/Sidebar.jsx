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
  setBookingResourceId 
}) => {
  return (
    <aside className="w-64 bg-slate-50 border-r border-slate-200 flex flex-col">
      <div className="p-6 flex items-center gap-3">
        <img 
          src="/vendor/adminlte/dist/img/logoKAIROS.jpg" 
          alt="KAIROS Logo" 
          className="w-10 h-10 rounded-lg shadow-sm object-cover"
        />
        <span className="text-xl font-bold text-slate-800 tracking-tight">KAIROS</span>
      </div>

      <nav className="flex-1 px-4 space-y-1 overflow-y-auto">
        <div className="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 px-2">Menú</div>
        <button 
          onClick={() => handleViewChange('dashboard')}
          className={`w-full flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition-colors ${currentView === 'dashboard' ? 'text-slate-700 bg-slate-200' : 'text-slate-500 hover:bg-slate-100'}`}
        >
          <CalendarIcon size={20} /> Mis Reservas
        </button>
        <button 
          onClick={() => handleViewChange('resources')}
          className={`w-full flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition-colors ${currentView === 'resources' ? 'text-slate-700 bg-slate-200' : 'text-slate-500 hover:bg-slate-100'}`}
        >
          <PlusCircle size={20} /> Recursos
        </button>
        <button 
          onClick={() => handleViewChange('booking')}
          className={`w-full flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition-colors ${currentView === 'booking' ? 'text-slate-700 bg-slate-200' : 'text-slate-500 hover:bg-slate-100'}`}
        >
          <PlusCircle size={20} /> Calendario Global
        </button>

        {currentView === 'dashboard' && (
          <div className="mt-8">
            <div className="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3 px-2">Filtrar por Recurso</div>
            <div className="space-y-2">
              {resources.map(res => (
                <label key={res.id} className="flex items-center gap-3 px-3 py-1 cursor-pointer hover:bg-slate-100 rounded-md transition-colors">
                  <input 
                    type="checkbox" 
                    checked={selectedResources.includes(String(res.id))}
                    onChange={() => toggleResource(res.id)}
                    className="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                  />
                  <div className="w-3 h-3 rounded-full" style={{ backgroundColor: res.color }}></div>
                  <span className="text-sm text-slate-600">{res.name}</span>
                </label>
              ))}
            </div>
          </div>
        )}

        {currentView === 'booking' && (
          <div className="mt-8">
            <div className="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3 px-2">Seleccionar Recurso</div>
            <div className="space-y-1">
              <button 
                onClick={() => setBookingResourceId(null)}
                className={`w-full flex items-center gap-3 px-3 py-2 rounded-md transition-colors ${bookingResourceId === null ? 'bg-white shadow-sm ring-1 ring-slate-200' : 'hover:bg-slate-100'}`}
              >
                <LayoutDashboard size={16} className="text-slate-400" />
                <span className={`text-sm ${bookingResourceId === null ? 'text-slate-900 font-semibold' : 'text-slate-600'}`}>Ver Todos</span>
              </button>
              {resources.map(res => (
                <button 
                  key={res.id} 
                  onClick={() => setBookingResourceId(String(res.id))}
                  className={`w-full flex items-center gap-3 px-3 py-2 rounded-md transition-colors ${String(bookingResourceId) === String(res.id) ? 'bg-white shadow-sm ring-1 ring-slate-200' : 'hover:bg-slate-100'}`}
                >
                  <div className="w-3 h-3 rounded-full" style={{ backgroundColor: res.color }}></div>
                  <span className={`text-sm ${String(bookingResourceId) === String(res.id) ? 'text-slate-900 font-semibold' : 'text-slate-600'}`}>{res.name}</span>
                </button>
              ))}
            </div>
          </div>
        )}
      </nav>

      <div className="p-4 border-t border-slate-200">
        <form method="POST" action="/logout">
          <input type="hidden" name="_token" value={document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''} />
          <button 
            type="submit" 
            className="w-full flex items-center gap-3 px-3 py-2 text-slate-500 hover:text-red-600 transition-colors"
          >
            <LogOut size={20} /> Cerrar Sesión
          </button>
        </form>
      </div>
    </aside>
  );
};

export default Sidebar;
