import React, { useState } from 'react';
import FullCalendar from '@fullcalendar/react';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import interactionPlugin from '@fullcalendar/interaction';
import { 
  LayoutDashboard, 
  Calendar as CalendarIcon, 
  Box, 
  Settings, 
  LogOut, 
  Bell, 
  Search,
  ChevronLeft,
  ChevronRight,
  Filter,
  PlusCircle,
  ArrowLeft,
  Loader2
} from 'lucide-react';

const MainApp = () => {
  const [currentView, setCurrentView] = useState('dashboard'); // 'dashboard' o 'booking'
  const [isLoading, setIsLoading] = useState(false);
  const [selectedResources, setSelectedResources] = useState(['1', '2', '3']);
  const [bookingResourceId, setBookingResourceId] = useState('1');

  const handleViewChange = (view) => {
    if (view === currentView) return;
    setIsLoading(true);
    // Simulamos un tiempo de carga para que la animación sea visible
    setTimeout(() => {
      setCurrentView(view);
      setIsLoading(false);
    }, 400);
  };

  const resources = [
    { id: '1', name: 'Aula Informática 1', color: '#3b82f6' },
    { id: '2', name: 'Sala de Reuniones', color: '#10b981' },
    { id: '3', name: 'Laboratorio Física', color: '#f59e0b' },
    { id: '4', name: 'Proyector 4K', color: '#8b5cf6' },
    { id: '5', name: 'Lote de Tablets', color: '#ef4444' },
  ];

  // Eventos del usuario actual (Dashboard)
  const myEvents = [
    {
      id: 'e1',
      resourceId: '1',
      title: 'Mi Clase Programación',
      start: new Date().toISOString().split('T')[0] + 'T09:00:00',
      end: new Date().toISOString().split('T')[0] + 'T11:00:00',
      backgroundColor: '#3b82f6',
      borderColor: '#3b82f6',
    },
    {
      id: 'e2',
      resourceId: '2',
      title: 'Mi Reunión Claustro',
      start: new Date().toISOString().split('T')[0] + 'T12:00:00',
      end: new Date().toISOString().split('T')[0] + 'T14:00:00',
      backgroundColor: '#10b981',
      borderColor: '#10b981',
    }
  ];

  // Todos los eventos de todos los usuarios (para la vista de Reserva)
  const allEvents = [
    ...myEvents,
    {
      id: 'e3',
      resourceId: '1',
      title: 'Reserva: Juan Pérez',
      start: new Date().toISOString().split('T')[0] + 'T11:30:00',
      end: new Date().toISOString().split('T')[0] + 'T13:00:00',
      backgroundColor: '#94a3b8',
      borderColor: '#94a3b8',
    },
    {
      id: 'e4',
      resourceId: '3',
      title: 'Reserva: María García',
      start: new Date(Date.now() + 86400000).toISOString().split('T')[0] + 'T10:00:00',
      end: new Date(Date.now() + 86400000).toISOString().split('T')[0] + 'T12:00:00',
      backgroundColor: '#f59e0b',
      borderColor: '#f59e0b',
    }
  ];

  const toggleResource = (id) => {
    setSelectedResources(prev => 
      prev.includes(id) ? prev.filter(r => r !== id) : [...prev, id]
    );
  };

  const activeBookingResource = resources.find(r => r.id === bookingResourceId);

  return (
    <div className="flex h-screen bg-white overflow-hidden font-sans">
      {/* Sidebar Lateral */}
      <aside className="w-64 bg-slate-50 border-r border-slate-200 flex flex-col">
        <div className="p-6 flex items-center gap-3">
          <img src="/assets/logo-kairos.png" alt="Logo" className="h-8 w-8" />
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
            onClick={() => handleViewChange('booking')}
            className={`w-full flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition-colors ${currentView === 'booking' ? 'text-slate-700 bg-slate-200' : 'text-slate-500 hover:bg-slate-100'}`}
          >
            <PlusCircle size={20} /> Reservar Recurso
          </button>

          {currentView === 'dashboard' && (
            <div className="mt-8">
              <div className="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3 px-2">Filtrar por Recurso</div>
              <div className="space-y-2">
                {resources.map(res => (
                  <label key={res.id} className="flex items-center gap-3 px-3 py-1 cursor-pointer hover:bg-slate-100 rounded-md transition-colors">
                    <input 
                      type="checkbox" 
                      checked={selectedResources.includes(res.id)}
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
                {resources.map(res => (
                  <button 
                    key={res.id} 
                    onClick={() => setBookingResourceId(res.id)}
                    className={`w-full flex items-center gap-3 px-3 py-2 rounded-md transition-colors ${bookingResourceId === res.id ? 'bg-white shadow-sm ring-1 ring-slate-200' : 'hover:bg-slate-100'}`}
                  >
                    <div className="w-3 h-3 rounded-full" style={{ backgroundColor: res.color }}></div>
                    <span className={`text-sm ${bookingResourceId === res.id ? 'text-slate-900 font-semibold' : 'text-slate-600'}`}>{res.name}</span>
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

      {/* Área Principal */}
      <main className="flex-1 flex flex-col overflow-hidden">
        {/* Header */}
        <header className="h-16 border-b border-slate-200 flex items-center justify-between px-8 bg-white z-10">
          <div className="flex items-center gap-4 flex-1 max-w-xl">
            {currentView === 'booking' && (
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
            <button className="p-2 text-slate-400 hover:text-slate-600 relative">
              <Bell size={20} />
              <span className="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
            </button>
            <div className="h-8 w-8 rounded-full bg-slate-200 overflow-hidden ring-2 ring-slate-100">
              <img src="https://ui-avatars.com/api/?name=User&background=1f3a5a&color=fff" alt="Avatar" />
            </div>
          </div>
        </header>

        {/* Contenido Principal */}
        <div className="flex-1 p-6 overflow-y-auto bg-slate-50/50 relative">
          {isLoading && (
            <div className="absolute inset-0 z-20 bg-slate-50/60 backdrop-blur-[2px] flex items-center justify-center transition-all duration-300">
              <div className="flex flex-col items-center gap-3">
                <Loader2 className="h-10 w-10 text-[#1f3a5a] animate-spin" />
                <span className="text-sm font-medium text-[#1f3a5a] animate-pulse">Cargando vista...</span>
              </div>
            </div>
          )}

          <div className={`max-w-6xl mx-auto h-full flex flex-col gap-6 transition-all duration-500 ${isLoading ? 'opacity-0 scale-[0.98]' : 'opacity-100 scale-100'}`}>
            <div className="flex justify-between items-end">
              <div>
                <h1 className="text-2xl font-bold text-slate-900">
                  {currentView === 'dashboard' ? 'Mis Reservas Actuales' : `Reservar: ${activeBookingResource?.name}`}
                </h1>
                <p className="text-slate-500 text-sm mt-1">
                  {currentView === 'dashboard' 
                    ? 'Visualiza tus reservas confirmadas y gestiona tu horario.' 
                    : 'Consulta la disponibilidad de este recurso y realiza una nueva reserva.'}
                </p>
              </div>
              
              {currentView === 'dashboard' && (
                <button 
                  onClick={() => handleViewChange('booking')}
                  className="bg-[#1f3a5a] text-white px-6 py-2.5 rounded-xl font-semibold shadow-sm hover:bg-[#162c46] transition-all flex items-center gap-2"
                >
                  <PlusCircle size={18} /> Reservar Recurso
                </button>
              )}
            </div>

            <div className="bg-white rounded-2xl shadow-sm border border-slate-200 flex-1 flex flex-col p-6 calendar-container">
              <FullCalendar
                plugins={[dayGridPlugin, timeGridPlugin, interactionPlugin]}
                initialView="timeGridWeek"
                headerToolbar={{
                  left: 'prev,next today',
                  center: 'title',
                  right: 'dayGridMonth,timeGridWeek,timeGridDay'
                }}
                locale="es"
                buttonText={{
                  today: 'Hoy',
                  month: 'Mes',
                  week: 'Semana',
                  day: 'Día'
                }}
                allDaySlot={false}
                slotMinTime="08:00:00"
                slotMaxTime="21:00:00"
                events={currentView === 'dashboard' 
                  ? myEvents.filter(e => selectedResources.includes(e.resourceId))
                  : allEvents.filter(e => e.resourceId === bookingResourceId)
                }
                editable={false} // BLOQUEADO: No se pueden mover recursos
                selectable={currentView === 'booking'}
                selectMirror={true}
                dayMaxEvents={true}
                height="100%"
                nowIndicator={true}
                slotLabelFormat={{
                  hour: '2-digit',
                  minute: '2-digit',
                  meridiem: false,
                  hour12: false
                }}
                eventTimeFormat={{
                  hour: '2-digit',
                  minute: '2-digit',
                  hour12: false
                }}
                slotEventOverlap={false}
              />
            </div>

            {currentView === 'dashboard' && (
              <div className="flex justify-center pb-4">
                <button 
                  onClick={() => handleViewChange('booking')}
                  className="bg-[#1f3a5a] text-white px-10 py-4 rounded-2xl font-bold shadow-lg hover:bg-[#162c46] transition-all transform hover:scale-[1.02] active:scale-[0.98] flex items-center gap-3"
                >
                  <PlusCircle size={24} /> 
                  <span className="text-lg">Reservar Recurso</span>
                </button>
              </div>
            )}

            {currentView === 'booking' && (
              <div className="flex justify-center pb-4">
                <button 
                  className="bg-green-600 text-white px-8 py-3 rounded-xl font-bold shadow-lg hover:bg-green-700 transition-all transform hover:scale-[1.02] active:scale-[0.98]"
                  onClick={() => alert(`Iniciando reserva para: ${activeBookingResource?.name}`)}
                >
                  Confirmar Nueva Reserva
                </button>
              </div>
            )}
          </div>
        </div>
      </main>

      <style dangerouslySetInnerHTML={{ __html: `
        .fc { --fc-border-color: #f1f5f9; --fc-button-bg-color: #ffffff; --fc-button-border-color: #e2e8f0; --fc-button-text-color: #475569; --fc-button-hover-bg-color: #f8fafc; --fc-button-active-bg-color: #f1f5f9; --fc-today-bg-color: #f8fafc; font-family: inherit; }
        .fc .fc-toolbar-title { font-size: 1.1rem; font-weight: 700; color: #1e293b; text-transform: capitalize; }
        .fc .fc-button { padding: 0.4rem 0.8rem; font-weight: 600; border-radius: 0.6rem; transition: all 0.2s; text-transform: capitalize; font-size: 0.85rem; border: 1px solid #e2e8f0 !important; box-shadow: 0 1px 2px rgba(0,0,0,0.05) !important; }
        .fc .fc-button-primary:not(:disabled).fc-button-active, .fc .fc-button-primary:not(:disabled):active { background-color: #f1f5f9 !important; color: #1f3a5a !important; border-color: #cbd5e1 !important; }
        .fc .fc-col-header-cell-cushion { padding: 0.75rem 0; color: #64748b; font-weight: 600; font-size: 0.8rem; text-decoration: none !important; }
        .fc .fc-timegrid-slot-label-cushion { color: #94a3b8; font-size: 0.7rem; }
        .fc-event { border-radius: 6px; padding: 3px 6px; font-size: 0.75rem; cursor: default; border: none !important; box-shadow: 0 2px 4px rgba(0,0,0,0.05); font-weight: 500; }
        .calendar-container { min-height: 500px; }
        .fc-theme-standard td, .fc-theme-standard th { border-color: #f1f5f9 !important; }
        .fc-timegrid-now-indicator-line { border-color: #ef4444 !important; }
      ` }} />
    </div>
  );
};

export default MainApp;
