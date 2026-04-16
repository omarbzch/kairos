import React, { useState, useEffect } from 'react';
import FullCalendar from '@fullcalendar/react';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import interactionPlugin from '@fullcalendar/interaction';
import axios from 'axios';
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
  Loader2,
  X,
  Clock,
  Info
} from 'lucide-react';

const MainApp = () => {
  const [currentView, setCurrentView] = useState('dashboard');
  const [isLoading, setIsLoading] = useState(true);
  const [resources, setResources] = useState([]);
  const [events, setBookings] = useState([]);
  const [selectedResources, setSelectedResources] = useState([]);
  const [bookingResourceId, setBookingResourceId] = useState(null);
  const [currentUser, setCurrentUser] = useState(null);
  const [notifications, setNotifications] = useState([]);
  const [activeToasts, setActiveToasts] = useState([]);
  const [isNotificationMenuOpen, setIsNotificationMenuOpen] = useState(false);
  const [dailyReminderSent, setDailyReminderSent] = useState(false);
  
  const [isModalOpen, setIsModalOpen] = useState(false);
  const [newBooking, setNewBooking] = useState({
    title: '',
    resource_id: '',
    start: '',
    end: '',
    description: ''
  });

  const [selectedEvent, setSelectedEvent] = useState(null);
  const [isUserMenuOpen, setIsUserMenuOpen] = useState(false);
  const [locale, setLocale] = useState(document.documentElement.lang.split('-')[0] || 'es');

  const translations = {
    es: {
      myBookings: 'Mis Reservas',
      resources: 'Recursos',
      globalCalendar: 'Calendario Global',
      menu: 'Menú',
      filterByResource: 'Filtrar por Recurso',
      selectResource: 'Seleccionar Recurso',
      viewAll: 'Ver Todos',
      logout: 'Cerrar Sesión',
      searchPlaceholder: 'Buscar recursos o eventos...',
      myCurrentBookings: 'Mis Reservas Actuales',
      availableResources: 'Recursos Disponibles',
      calendar: 'Calendario',
      visualizeBookings: 'Visualiza tus reservas confirmadas y gestiona tu horario.',
      selectResourceDescription: 'Selecciona un recurso para ver su disponibilidad o realizar una reserva.',
      consultAvailability: 'Consulta la disponibilidad y selecciona un rango horario para reservar.',
      newBooking: 'Nueva Reserva',
      noResources: 'No hay recursos disponibles',
      noResourcesDescription: 'Parece que no hay recursos registrados en el sistema. Contacta con un administrador o ejecuta el seeder.',
      reloadPage: 'Recargar Página',
      viewCalendar: 'Ver Calendario',
      reserve: 'Reservar',
      loading: 'Cargando...',
      bookingDetails: 'Detalles de la Reserva',
      eventInfo: 'Información del Evento',
      today: 'Hoy',
      month: 'Mes',
      week: 'Semana',
      day: 'Día',
      language: 'Idioma',
      spanish: 'Español',
      english: 'Inglés'
    },
    en: {
      myBookings: 'My Bookings',
      resources: 'Resources',
      globalCalendar: 'Global Calendar',
      menu: 'Menu',
      filterByResource: 'Filter by Resource',
      selectResource: 'Select Resource',
      viewAll: 'View All',
      logout: 'Logout',
      searchPlaceholder: 'Search resources or events...',
      myCurrentBookings: 'My Current Bookings',
      availableResources: 'Available Resources',
      calendar: 'Calendar',
      visualizeBookings: 'Visualize your confirmed bookings and manage your schedule.',
      selectResourceDescription: 'Select a resource to see its availability or make a booking.',
      consultAvailability: 'Check availability and select a time range to book.',
      newBooking: 'New Booking',
      noResources: 'No resources available',
      noResourcesDescription: 'It seems there are no resources registered in the system. Contact an administrator or run the seeder.',
      reloadPage: 'Reload Page',
      viewCalendar: 'View Calendar',
      reserve: 'Book Now',
      loading: 'Loading...',
      bookingDetails: 'Booking Details',
      eventInfo: 'Event Information',
      today: 'Today',
      month: 'Month',
      week: 'Week',
      day: 'Day',
      language: 'Language',
      spanish: 'Spanish',
      english: 'English',
      notifications: 'Notifications',
      noNotifications: 'No new notifications',
      notificationTitle: 'Upcoming Booking',
      notificationBody: (title, resource) => `Your booking "${title}" for ${resource} starts in 1 hour.`
    }
  };

  const t = translations[locale];

  const showToast = (notification) => {
    setActiveToasts(prev => [...prev, notification]);
    setTimeout(() => {
      setActiveToasts(prev => prev.filter(t => t.id !== notification.id));
    }, 6000);
  };

  useEffect(() => {
    if (events.length === 0 || !currentUser) return;

    const now = new Date();
    const todayStr = now.toISOString().split('T')[0];

    if (!dailyReminderSent) {
      const bookingsToday = events.filter(event => {
        if (Number(event.userId) !== Number(currentUser.id)) return false;
        return event.start.startsWith(todayStr);
      });

      if (bookingsToday.length > 0) {
        const summaryId = `daily-summary-${todayStr}`;
        setNotifications(prev => {
          if (prev.find(n => n.id === summaryId)) return prev;

          const bookingsList = bookingsToday.map(b => {
            const time = new Date(b.start).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            const resName = resources.find(r => r.id === String(b.resourceId))?.name || 'Recurso';
            return `• ${time}: ${b.title} (${resName})`;
          }).join('\n');

          const title = locale === 'es' ? 'Resumen de hoy' : 'Today\'s Summary';
          const msg = locale === 'es' 
            ? `Tienes ${bookingsToday.length} ${bookingsToday.length === 1 ? 'reserva' : 'reservas'} para hoy:\n${bookingsList}`
            : `You have ${bookingsToday.length} ${bookingsToday.length === 1 ? 'booking' : 'bookings'} for today:\n${bookingsList}`;

          const newNotif = {
            id: summaryId,
            title: title,
            message: msg,
            time: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
            read: false,
            type: 'summary'
          };
          
          showToast(newNotif);
          return [newNotif, ...prev];
        });
        setDailyReminderSent(true);
      }
    }
  }, [events, currentUser, locale, resources, dailyReminderSent]);

  const handleLocaleChange = async (newLocale) => {
    try {
      await axios.post('/set-locale', { locale: newLocale });
      setLocale(newLocale);
      setIsUserMenuOpen(false);
    } catch (e) {
      console.error('Error setting locale:', e);
    }
  };

  useEffect(() => {
    const fetchData = async () => {
      try {
        setIsLoading(true);
        
        try {
          const resUser = await axios.get('/api/user');
          setCurrentUser(resUser.data);
        } catch (e) {
          console.error('Error cargando usuario:', e);
        }

        try {
          const resResources = await axios.get('/api/resources');
          if (Array.isArray(resResources.data)) {
            setResources(resResources.data);
            const resourceIds = resResources.data.map(r => r.id);
            setSelectedResources(resourceIds);
            if (resourceIds.length > 0) {
              setBookingResourceId(resourceIds[0]);
            }
          }
        } catch (e) {
          console.error('Error in /api/resources call:', e);
        }

        try {
          const resBookings = await axios.get('/api/bookings');
          setBookings(resBookings.data);
        } catch (e) {
          console.error('Error cargando reservas:', e);
        }

      } catch (error) {
        console.error('Error general en fetchData:', error);
      } finally {
        setIsLoading(false);
      }
    };

    fetchData();
  }, []);

  const handleEventClick = (clickInfo) => {
    const eventId = clickInfo.event.id;
    const booking = events.find(e => String(e.id) === String(eventId));
    if (booking) {
      setSelectedEvent(booking);
    }
  };

  const handleViewChange = (view) => {
    if (view === currentView) return;
    setIsLoading(true);
    setTimeout(() => {
      setCurrentView(view);
      setIsLoading(false);
    }, 400);
  };

  const toggleResource = (id) => {
    setSelectedResources(prev => 
      prev.includes(id) ? prev.filter(r => r !== id) : [...prev, id]
    );
  };

  const handleOpenModal = (resourceId = null) => {
    const now = new Date();
    const later = new Date(now.getTime() + 60 * 60 * 1000);
    
    const formatLocal = (date) => {
      const off = date.getTimezoneOffset();
      const localDate = new Date(date.getTime() - (off * 60 * 1000));
      return localDate.toISOString().slice(0, 16);
    };

    const targetResourceId = resourceId || bookingResourceId || (resources.length > 0 ? resources[0].id : '');

    setNewBooking({
      title: '',
      resource_id: targetResourceId,
      start: formatLocal(now),
      end: formatLocal(later),
      description: ''
    });
    setIsModalOpen(true);
  };

  const handleSelect = (selectInfo) => {
    setNewBooking({
      ...newBooking,
      start: selectInfo.startStr.slice(0, 16),
      end: selectInfo.endStr.slice(0, 16),
      resource_id: bookingResourceId || (resources.length > 0 ? resources[0].id : '')
    });
    setIsModalOpen(true);
  };

  const handleSubmitBooking = async (e) => {
    e.preventDefault();
    
    const startDate = newBooking.start.split('T')[0];
    const endDate = newBooking.end.split('T')[0];
    
    if (startDate !== endDate) {
      alert('Las reservas deben realizarse para el mismo día. No se permiten reservas que abarquen múltiples días.');
      return;
    }

    try {
      setIsLoading(true);
      const response = await axios.post('/api/bookings', newBooking);

      const bookingData = {
        id: String(response.data.booking.id),
        resourceId: String(response.data.booking.resource_id),
        title: response.data.booking.title,
        start: response.data.booking.start,
        end: response.data.booking.end,
        userId: response.data.booking.user_id,
        userName: response.data.booking.user.name + ' ' + response.data.booking.user.surname,
        userDepartment: response.data.booking.user.department,
        description: response.data.booking.description,
        backgroundColor: getResourceColorById(response.data.booking.resource_id),
        borderColor: getResourceColorById(response.data.booking.resource_id),
      };

      setBookings(prev => [...prev, bookingData]);
      setIsModalOpen(false);
      setNewBooking({ title: '', resource_id: '', start: '', end: '', description: '' });
      alert('Reserva realizada con éxito');
    } catch (error) {
      console.error('Error creando reserva:', error);
      alert(error.response?.data?.message || 'Error al crear la reserva');
    } finally {
      setIsLoading(false);
    }
  };

  const getResourceColorById = (id) => {
    const res = resources.find(r => r.id === String(id));
    return res ? res.color : '#8b5cf6';
  };

  const activeBookingResource = resources.find(r => r.id === bookingResourceId);

  const filteredEvents = currentView === 'dashboard'
    ? events.filter(e => {
        const matchesResource = selectedResources.includes(e.resourceId);
        const matchesUser = Number(e.userId) === Number(currentUser?.id);
        return matchesResource && matchesUser;
      })
    : events.filter(e => e.resourceId === bookingResourceId || !bookingResourceId);

  return (
    <div className="flex h-screen bg-white overflow-hidden font-sans">
      <aside className="w-64 bg-slate-50 border-r border-slate-200 flex flex-col">
        <div className="p-6 flex items-center gap-3">
          <img src="/assets/logo-kairos.png" alt="Logo" className="h-8 w-8" />
          <span className="text-xl font-bold text-slate-800 tracking-tight">KAIROS</span>
        </div>

        <nav className="flex-1 px-4 space-y-1 overflow-y-auto">
          <div className="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 px-2">{t.menu}</div>
          <button 
            onClick={() => handleViewChange('dashboard')}
            className={`w-full flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition-colors ${currentView === 'dashboard' ? 'text-slate-700 bg-slate-200' : 'text-slate-500 hover:bg-slate-100'}`}
          >
            <CalendarIcon size={20} /> {t.myBookings}
          </button>
          <button 
            onClick={() => handleViewChange('resources')}
            className={`w-full flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition-colors ${currentView === 'resources' ? 'text-slate-700 bg-slate-200' : 'text-slate-500 hover:bg-slate-100'}`}
          >
            <PlusCircle size={20} /> {t.resources}
          </button>
          <button 
            onClick={() => handleViewChange('booking')}
            className={`w-full flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition-colors ${currentView === 'booking' ? 'text-slate-700 bg-slate-200' : 'text-slate-500 hover:bg-slate-100'}`}
          >
            <PlusCircle size={20} /> {t.globalCalendar}
          </button>

          {currentView === 'dashboard' && (
            <div className="mt-8">
              <div className="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3 px-2">{t.filterByResource}</div>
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
              <div className="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3 px-2">{t.selectResource}</div>
              <div className="space-y-1">
                <button 
                  onClick={() => setBookingResourceId(null)}
                  className={`w-full flex items-center gap-3 px-3 py-2 rounded-md transition-colors ${bookingResourceId === null ? 'bg-white shadow-sm ring-1 ring-slate-200' : 'hover:bg-slate-100'}`}
                >
                  <LayoutDashboard size={16} className="text-slate-400" />
                  <span className={`text-sm ${bookingResourceId === null ? 'text-slate-900 font-semibold' : 'text-slate-600'}`}>{t.viewAll}</span>
                </button>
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

      </aside>

      <main className="flex-1 flex flex-col overflow-hidden">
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
                placeholder={t.searchPlaceholder}
                className="w-full pl-10 pr-4 py-2 bg-slate-100 border-transparent focus:bg-white focus:border-blue-500 focus:ring-0 rounded-full text-sm transition-all"
              />
            </div>
          </div>

          <div className="flex items-center gap-4">
            <div className="relative">
              <button 
                onClick={() => {
                  setIsNotificationMenuOpen(!isNotificationMenuOpen);
                  setIsUserMenuOpen(false);
                  setNotifications(prev => prev.map(n => ({ ...n, read: true })));
                }}
                className="p-2 text-slate-400 hover:text-slate-600 relative focus:outline-none"
              >
                <Bell size={20} />
                {notifications.some(n => !n.read) && (
                  <span className="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                )}
              </button>

              {isNotificationMenuOpen && (
                <div className="absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-[100] animate-in slide-in-from-top-2 duration-200">
                  <div className="px-4 py-2 border-b border-slate-100 flex justify-between items-center">
                    <p className="text-sm font-bold text-slate-800">{locale === 'es' ? 'Notificaciones' : 'Notifications'}</p>
                    {notifications.length > 0 && (
                      <button 
                        onClick={() => setNotifications([])}
                        className="text-[10px] font-bold text-slate-400 hover:text-red-500 uppercase tracking-wider"
                      >
                        {locale === 'es' ? 'Limpiar' : 'Clear All'}
                      </button>
                    )}
                  </div>
                  <div className="max-h-64 overflow-y-auto">
                    {notifications.length === 0 ? (
                      <div className="px-4 py-8 text-center">
                        <Bell className="h-8 w-8 text-slate-200 mx-auto mb-2" />
                        <p className="text-sm text-slate-500">{locale === 'es' ? 'No hay notificaciones' : 'No notifications'}</p>
                      </div>
                    ) : (
                      notifications.map(notif => (
                        <div key={notif.id} className="px-4 py-3 hover:bg-slate-50 transition-colors border-b border-slate-50 last:border-0">
                          <div className="flex justify-between items-start mb-1">
                            <p className="text-xs font-bold text-slate-800">{notif.title}</p>
                            <p className="text-[10px] text-slate-400">{notif.time}</p>
                          </div>
                          <p className="text-xs text-slate-600 leading-relaxed whitespace-pre-line">{notif.message}</p>
                        </div>
                      ))
                    )}
                  </div>
                </div>
              )}
            </div>

            <div className="relative">
              <button 
                onClick={() => {
                  setIsUserMenuOpen(!isUserMenuOpen);
                  setIsNotificationMenuOpen(false);
                }}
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

        <div className="flex-1 p-6 overflow-y-auto bg-slate-50/50 relative">
          {isLoading && (
            <div className="absolute inset-0 z-20 bg-slate-50/60 backdrop-blur-[2px] flex items-center justify-center transition-all duration-300">
              <div className="flex flex-col items-center gap-3">
                <Loader2 className="h-10 w-10 text-[#1f3a5a] animate-spin" />
                <span className="text-sm font-medium text-[#1f3a5a] animate-pulse">{t.loading}</span>
              </div>
            </div>
          )}

          <div className={`max-w-6xl mx-auto h-full flex flex-col gap-6 transition-all duration-500 ${isLoading ? 'opacity-0 scale-[0.98]' : 'opacity-100 scale-100'}`}>
            <div className="flex justify-between items-end">
              <div>
                <h1 className="text-2xl font-bold text-slate-900">
                  {currentView === 'dashboard' && t.myCurrentBookings}
                  {currentView === 'resources' && t.availableResources}
                  {currentView === 'booking' && `${t.calendar}: ${activeBookingResource?.name || t.viewAll}`}
                </h1>
                <p className="text-slate-500 text-sm mt-1">
                  {currentView === 'dashboard' && t.visualizeBookings}
                  {currentView === 'resources' && t.selectResourceDescription}
                  {currentView === 'booking' && t.consultAvailability}
                </p>
              </div>
              
              {currentView === 'dashboard' && (
                <button 
                  onClick={() => handleViewChange('resources')}
                  className="bg-[#1f3a5a] text-white px-6 py-2.5 rounded-xl font-semibold shadow-sm hover:bg-[#162c46] transition-all flex items-center gap-2"
                >
                  <PlusCircle size={18} /> {t.newBooking}
                </button>
              )}
            </div>

            {currentView === 'resources' ? (
              resources.length === 0 ? (
                <div className="flex-1 flex flex-col items-center justify-center bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center">
                  <div className="p-4 bg-slate-50 rounded-full text-slate-400 mb-4">
                    <Info size={48} />
                  </div>
                  <h3 className="text-lg font-bold text-slate-800 mb-2">{t.noResources}</h3>
                  <p className="text-slate-500 max-w-sm mx-auto mb-6">{t.noResourcesDescription}</p>
                  <button 
                    onClick={() => window.location.reload()}
                    className="px-6 py-2 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition-all"
                  >
                    {t.reloadPage}
                  </button>
                </div>
              ) : (
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                  {resources.map(res => (
                    <div key={res.id} className="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 hover:shadow-md transition-all group">
                      <div className="flex justify-between items-start mb-4">
                        <div className={`p-3 rounded-xl bg-slate-50 text-slate-700 group-hover:bg-blue-50 group-hover:text-blue-600 transition-colors`}>
                        <div className="w-6 h-6 flex items-center justify-center font-bold">R</div>
                      </div>
                        <div className="flex gap-2">
                          <div className="w-3 h-3 rounded-full" style={{ backgroundColor: res.color }}></div>
                        </div>
                      </div>
                      <h3 className="text-lg font-bold text-slate-800 mb-1">{res.name}</h3>
                      <p className="text-slate-500 text-sm mb-6">{res.type}</p>
                      
                      <div className="flex gap-3">
                        <button 
                          onClick={() => {
                            setBookingResourceId(res.id);
                            handleViewChange('booking');
                          }}
                          className="flex-1 px-4 py-2 rounded-lg border border-slate-200 text-slate-600 font-semibold text-sm hover:bg-slate-50 transition-colors"
                        >
                          {t.viewCalendar}
                        </button>
                        <button 
                          onClick={() => {
                            setBookingResourceId(res.id);
                            handleOpenModal(res.id);
                          }}
                          className="flex-1 px-4 py-2 rounded-lg bg-blue-600 text-white font-semibold text-sm hover:bg-blue-700 transition-colors"
                        >
                          {t.reserve}
                        </button>
                      </div>
                    </div>
                  ))}
                </div>
              )
            ) : (
              <div className="bg-white rounded-2xl shadow-sm border border-slate-200 flex-1 flex flex-col p-6 calendar-container">
                <FullCalendar
                  plugins={[dayGridPlugin, timeGridPlugin, interactionPlugin]}
                  initialView="timeGridWeek"
                  headerToolbar={{
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                  }}
                  locale={locale}
                  buttonText={{
                    today: t.today,
                    month: t.month,
                    week: t.week,
                    day: t.day
                  }}
                  allDaySlot={false}
                  slotMinTime="08:00:00"
                  slotMaxTime="21:00:00"
                  events={filteredEvents}
                  editable={false}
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
                  select={handleSelect}
                  eventClick={handleEventClick}
                />
              </div>
            )}
          </div>
        </div>
      </main>

      <div className="fixed bottom-6 right-6 z-[200] flex flex-col gap-3 pointer-events-none">
        {activeToasts.map(toast => (
          <div 
            key={toast.id}
            className="w-80 bg-white rounded-2xl shadow-2xl border-l-4 border-l-blue-500 p-4 flex gap-4 animate-in slide-in-from-right-full duration-500 pointer-events-auto cursor-pointer hover:scale-[1.02] transition-transform"
            onClick={() => {
              setIsNotificationMenuOpen(true);
              setActiveToasts(prev => prev.filter(t => t.id !== toast.id));
            }}
          >
            <div className="p-2 bg-blue-50 rounded-xl text-blue-600 h-fit">
              <Bell size={20} />
            </div>
            <div className="flex-1">
              <div className="flex justify-between items-start mb-1">
                <p className="text-sm font-bold text-slate-800">{toast.title}</p>
                <button 
                  onClick={(e) => {
                    e.stopPropagation();
                    setActiveToasts(prev => prev.filter(t => t.id !== toast.id));
                  }}
                  className="text-slate-400 hover:text-slate-600"
                >
                  <X size={14} />
                </button>
              </div>
              <p className="text-xs text-slate-600 leading-relaxed line-clamp-2 whitespace-pre-line">{toast.message}</p>
            </div>
          </div>
        ))}
      </div>

      {selectedEvent && (
        <div className="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-in fade-in duration-200">
          <div className="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden animate-in zoom-in-95 duration-200">
            <div className="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50">
              <div>
                <h2 className="text-xl font-bold text-slate-800">{t.bookingDetails}</h2>
                <p className="text-xs text-slate-500 font-medium uppercase tracking-wider mt-0.5">{t.eventInfo}</p>
              </div>
              <button 
                onClick={() => setSelectedEvent(null)}
                className="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-200 rounded-full transition-all"
              >
                <X size={20} />
              </button>
            </div>
            
            <div className="p-6 space-y-5">
              <div className="flex gap-4">
                <div className="p-3 rounded-2xl bg-blue-50 text-blue-600 h-fit">
                  <CalendarIcon size={24} />
                </div>
                <div>
                  <h3 className="text-sm font-bold text-slate-400 uppercase tracking-tight mb-1">Título</h3>
                  <p className="text-lg font-bold text-slate-800">{selectedEvent.title}</p>
                </div>
              </div>

              <div className="flex gap-4">
                <div className="p-3 rounded-2xl bg-indigo-50 text-indigo-600 h-fit">
                  <LayoutDashboard size={24} />
                </div>
                <div>
                  <h3 className="text-sm font-bold text-slate-400 uppercase tracking-tight mb-1">Reservado por</h3>
                  <p className="text-lg font-bold text-slate-800">{selectedEvent.userName}</p>
                  <div className="flex items-center gap-2 mt-1">
                    <span className="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-xs font-bold uppercase">
                      {selectedEvent.userDepartment}
                    </span>
                  </div>
                </div>
              </div>

              <div className="flex gap-4">
                <div className="p-3 rounded-2xl bg-amber-50 text-amber-600 h-fit">
                  <Clock size={24} />
                </div>
                <div className="flex-1">
                  <h3 className="text-sm font-bold text-slate-400 uppercase tracking-tight mb-1">Horario</h3>
                  <div className="flex items-center justify-between">
                    <div>
                      <p className="text-sm text-slate-500 font-medium">Inicio</p>
                      <p className="text-base font-bold text-slate-700">
                        {new Date(selectedEvent.start).toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' })}
                      </p>
                    </div>
                    <div className="h-8 w-px bg-slate-200"></div>
                    <div className="text-right">
                      <p className="text-sm text-slate-500 font-medium">Fin</p>
                      <p className="text-base font-bold text-slate-700">
                        {new Date(selectedEvent.end).toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' })}
                      </p>
                    </div>
                  </div>
                  <p className="text-xs text-slate-400 mt-2 italic">
                    Fecha: {new Date(selectedEvent.start).toLocaleDateString('es-ES', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })}
                  </p>
                </div>
              </div>

              {selectedEvent.description && (
                <div className="flex gap-4">
                  <div className="p-3 rounded-2xl bg-slate-50 text-slate-400 h-fit">
                    <Info size={24} />
                  </div>
                  <div>
                    <h3 className="text-sm font-bold text-slate-400 uppercase tracking-tight mb-1">Notas</h3>
                    <p className="text-slate-600 text-sm italic">"{selectedEvent.description}"</p>
                  </div>
                </div>
              )}
            </div>

            <div className="p-6 bg-slate-50 border-t border-slate-100">
              <button 
                onClick={() => setSelectedEvent(null)}
                className="w-full py-3 bg-white border border-slate-200 text-slate-600 rounded-2xl font-bold hover:bg-slate-100 transition-all shadow-sm"
              >
                Cerrar Detalle
              </button>
            </div>
          </div>
        </div>
      )}

      {isModalOpen && (
        <div className="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-in fade-in duration-200">
          <div className="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden animate-in zoom-in-95 duration-200">
            <div className="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
              <h3 className="font-bold text-slate-800 flex items-center gap-2">
                <PlusCircle className="text-blue-600" size={20} />
                Nueva Reserva
              </h3>
              <button onClick={() => setIsModalOpen(false)} className="text-slate-400 hover:text-slate-600 p-1 hover:bg-slate-200 rounded-full transition-colors">
                <X size={20} />
              </button>
            </div>
            
            <form onSubmit={handleSubmitBooking} className="p-6 space-y-4">
              <div>
                <label className="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Título de la Reserva</label>
                <input 
                  autoFocus
                  required
                  type="text" 
                  value={newBooking.title}
                  onChange={(e) => setNewBooking({...newBooking, title: e.target.value})}
                  placeholder="Ej: Clase de Repaso"
                  className="w-full px-4 py-2.5 bg-slate-100 border-transparent focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-xl transition-all outline-none text-slate-700"
                />
              </div>

              <div>
                <label className="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Recurso</label>
                <select 
                  value={newBooking.resource_id}
                  onChange={(e) => {
                    setNewBooking({...newBooking, resource_id: e.target.value});
                    setBookingResourceId(e.target.value);
                  }}
                  className="w-full px-4 py-2.5 bg-slate-100 border-transparent focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-xl transition-all outline-none text-slate-700 appearance-none"
                >
                  {resources.map(res => (
                    <option key={res.id} value={res.id}>{res.name}</option>
                  ))}
                </select>
              </div>

              <div className="grid grid-cols-1 gap-4">
                <div>
                  <label className="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Día de la Reserva</label>
                  <div className="relative">
                    <CalendarIcon className="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" size={16} />
                    <input 
                      type="date" 
                      value={newBooking.start.split('T')[0]}
                      onChange={(e) => {
                        const newDate = e.target.value;
                        const startTime = newBooking.start.split('T')[1];
                        const endTime = newBooking.end.split('T')[1];
                        setNewBooking({
                          ...newBooking,
                          start: `${newDate}T${startTime}`,
                          end: `${newDate}T${endTime}`
                        });
                      }}
                      className="w-full pl-10 pr-4 py-2.5 bg-slate-100 border-transparent focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-xl transition-all outline-none text-sm text-slate-700"
                    />
                  </div>
                </div>
              </div>

              <div className="grid grid-cols-2 gap-4">
                <div>
                  <label className="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Hora Inicio</label>
                  <div className="relative">
                    <Clock className="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" size={16} />
                    <input 
                      type="time" 
                      value={newBooking.start.split('T')[1]}
                      onChange={(e) => {
                        const date = newBooking.start.split('T')[0];
                        setNewBooking({...newBooking, start: `${date}T${e.target.value}`});
                      }}
                      className="w-full pl-10 pr-4 py-2.5 bg-slate-100 border-transparent focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-xl transition-all outline-none text-sm text-slate-700"
                    />
                  </div>
                </div>
                <div>
                  <label className="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Hora Fin</label>
                  <div className="relative">
                    <Clock className="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" size={16} />
                    <input 
                      type="time" 
                      value={newBooking.end.split('T')[1]}
                      onChange={(e) => {
                        const date = newBooking.start.split('T')[0];
                        setNewBooking({...newBooking, end: `${date}T${e.target.value}`});
                      }}
                      className="w-full pl-10 pr-4 py-2.5 bg-slate-100 border-transparent focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-xl transition-all outline-none text-sm text-slate-700"
                    />
                  </div>
                </div>
              </div>

              <div>
                <label className="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Notas (Opcional)</label>
                <textarea 
                  value={newBooking.description}
                  onChange={(e) => setNewBooking({...newBooking, description: e.target.value})}
                  rows="2"
                  className="w-full px-4 py-2.5 bg-slate-100 border-transparent focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-xl transition-all outline-none text-slate-700 resize-none"
                ></textarea>
              </div>

              <div className="pt-4 flex gap-3">
                <button 
                  type="button"
                  onClick={() => setIsModalOpen(false)}
                  className="flex-1 px-4 py-3 rounded-xl font-semibold text-slate-600 hover:bg-slate-100 transition-colors"
                >
                  Cancelar
                </button>
                <button 
                  type="submit"
                  className="flex-[2] bg-blue-600 text-white px-4 py-3 rounded-xl font-bold shadow-lg shadow-blue-500/20 hover:bg-blue-700 transition-all active:scale-95"
                >
                  Crear Reserva
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
};

export default MainApp;
