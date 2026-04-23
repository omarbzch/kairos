import React, { useState, useEffect } from 'react';
import axios from 'axios';
import { PlusCircle, Info } from 'lucide-react';
import ResourceCard from './ResourceCard';
import CalendarView from './CalendarView';
import Sidebar from './Sidebar';
import Header from './Header';
import BookingDetailModal from './BookingDetailModal';
import BookingFormModal from './BookingFormModal';
import LoadingOverlay from './LoadingOverlay';
import Notification from './Notification';
import Notifications from './Notifications';
import LanguageSelector from './LanguageSelector';
import { translations } from './translations';
import 'flatpickr/dist/flatpickr.min.css';
import { Spanish } from 'flatpickr/dist/l10n/es.js';
import flatpickr from 'flatpickr';

const MainApp = () => {
  const [currentView, setCurrentView] = useState('dashboard');
  const [isLoading, setIsLoading] = useState(true);
  const [resources, setResources] = useState([]);
  const [events, setBookings] = useState([]);
  const [selectedResources, setSelectedResources] = useState([]);
  const [bookingResourceId, setBookingResourceId] = useState(null);
  const [currentUser, setCurrentUser] = useState(null);
  const [locale, setLocale] = useState(document.documentElement.lang.split('-')[0] || 'es');
  const [theme, setTheme] = useState(localStorage.getItem('kairos_theme') || 'light');
  const [isUserMenuOpen, setIsUserMenuOpen] = useState(false);
  
  const [isModalOpen, setIsModalOpen] = useState(false);
  const [newBooking, setNewBooking] = useState({
    title: '',
    resource_id: '',
    quantity: 1,
    start: '',
    end: '',
  });

  const [selectedEvent, setSelectedEvent] = useState(null);
  const [notification, setNotification] = useState({ message: '', type: 'success' });
  const [modalError, setModalError] = useState('');
  const [searchQuery, setSearchQuery] = useState('');

  const t = translations[locale];

  useEffect(() => {
    const root = document.documentElement;
    const body = document.body;
    
    if (theme === 'dark') {
      root.classList.add('dark');
      body.classList.add('dark-mode');
      body.classList.remove('light-mode');
    } else {
      root.classList.remove('dark');
      body.classList.remove('dark-mode');
      body.classList.add('light-mode');
    }
    localStorage.setItem('kairos_theme', theme);
  }, [theme]);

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
            const resourceIds = resResources.data.map(r => String(r.id));
            setSelectedResources(resourceIds);
            if (resourceIds.length > 0) {
              setBookingResourceId(resourceIds[0]);
            }
          }
        } catch (e) {
          console.error('Error cargando recursos:', e);
        }

        try {
          const resBookings = await axios.get('/api/bookings');
          if (Array.isArray(resBookings.data)) {
            setBookings(resBookings.data);
          } else {
            setBookings([]);
          }
        } catch (e) {
          console.error('Error cargando reservas:', e);
          setBookings([]);
        }

      } catch (error) {
        console.error('Error general en fetchData:', error);
      } finally {
        setIsLoading(false);
      }
    };

    fetchData();
  }, []);

  const handleViewChange = (view) => {
    if (view === currentView) return;
    setIsLoading(true);
    setSearchQuery('');
    setTimeout(() => {
      setCurrentView(view);
      setIsLoading(false);
    }, 400);
  };

  const toggleResource = (id) => {
    const stringId = String(id);
    setSelectedResources(prev => 
      prev.includes(stringId) ? prev.filter(r => r !== stringId) : [...prev, stringId]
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

    setModalError('');
    setNewBooking({
      title: '',
      resource_id: String(targetResourceId),
      quantity: 1,
      start: formatLocal(now),
      end: formatLocal(later),
    });
    setIsModalOpen(true);
  };

  const handleEventClick = (clickInfo) => {
    const eventId = String(clickInfo.event.id);
    const booking = events.find(e => String(e.id) === eventId);
    if (booking) {
      setSelectedEvent(booking);
    }
  };

  const handleSelect = (selectInfo) => {
    setModalError('');
    setNewBooking({
      ...newBooking,
      start: selectInfo.startStr.slice(0, 16),
      end: selectInfo.endStr.slice(0, 16),
      quantity: 1,
      resource_id: String(bookingResourceId || (resources.length > 0 ? resources[0].id : ''))
    });
    setIsModalOpen(true);
  };

  const handleSubmitBooking = async (e) => {
    e.preventDefault();
    setModalError('');
    
    const startDate = newBooking.start.split('T')[0];
    const endDate = newBooking.end.split('T')[0];
    const startTime = newBooking.start.split('T')[1];
    const endTime = newBooking.end.split('T')[1];
    
    // 1. Validar que sea el mismo día
    if (startDate !== endDate) {
      setModalError(t.validation.errorSameDay);
      return;
    }

    // 2. Validar que la fecha no sea anterior a hoy
    const now = new Date();
    const todayStr = now.toISOString().split('T')[0];
    if (startDate < todayStr) {
      setModalError(t.validation.errorPastDate);
      return;
    }

    // 3. Validar que si es hoy, la hora de inicio no sea anterior a la actual
    const currentHour = now.getHours();
    const currentMinute = now.getMinutes();
    const startHour = parseInt(startTime.split(':')[0]);
    const startMinute = parseInt(startTime.split(':')[1]);

    if (startDate === todayStr) {
      if (startHour < currentHour || (startHour === currentHour && startMinute < currentMinute)) {
        setModalError(t.validation.errorPastTime);
        return;
      }
    }

    // 4. Validar rango de horas permitido (08:00 - 21:00)
    const endHour = parseInt(endTime.split(':')[0]);
    const endMinute = parseInt(endTime.split(':')[1]);

    if (startHour < 8 || endHour > 21 || (endHour === 21 && endMinute > 0)) {
      setModalError(t.validation.errorTimeRange);
      return;
    }

    try {
      setIsLoading(true);
      const response = await axios.post('/api/bookings', newBooking);

      const bookingData = {
        id: String(response.data.booking.id),
        resourceId: String(response.data.booking.resource_id),
        title: response.data.booking.title,
        quantity: response.data.booking.quantity,
        start: response.data.booking.start,
        end: response.data.booking.end,
        userId: response.data.booking.user_id,
        userName: response.data.booking.user.name + ' ' + response.data.booking.user.surname,
        userDepartment: response.data.booking.user.department,
        backgroundColor: getResourceColorById(response.data.booking.resource_id),
        borderColor: getResourceColorById(response.data.booking.resource_id),
      };

      setBookings(prev => [...prev, bookingData]);
      setIsModalOpen(false);
      setNewBooking({ title: '', resource_id: '', quantity: 1, start: '', end: '' });
      setNotification({ message: t.bookingSuccess, type: 'success' });
    } catch (error) {
      console.error('Error creando reserva:', error);
      
      // Manejar errores de validación del backend (422)
      if (error.response?.status === 422 && error.response.data.message) {
        setModalError(error.response.data.message);
      } else {
        setModalError(error.response?.data?.message || 'Error al crear la reserva');
      }
    } finally {
      setIsLoading(false);
    }
  };

  const getResourceColorById = (id) => {
    const res = resources.find(r => String(r.id) === String(id));
    return res ? res.color : '#8b5cf6';
  };

  const activeBookingResource = resources.find(r => String(r.id) === String(bookingResourceId));

  const filteredResources = resources.filter(res => 
    (res.name?.toLowerCase() || '').includes(searchQuery.toLowerCase())
  );

  const filteredEvents = Array.isArray(events) ? (currentView === 'dashboard'
    ? events.filter(e => selectedResources.includes(String(e.resourceId)) && Number(e.userId) === Number(currentUser?.id))
    : events.filter(e => !bookingResourceId || String(e.resourceId) === String(bookingResourceId))) : [];

  return (
    <div className="flex h-screen bg-white dark:bg-[#0b1424] transition-colors overflow-hidden font-sans">
      <Sidebar 
        currentView={currentView}
        handleViewChange={handleViewChange}
        resources={resources}
        selectedResources={selectedResources}
        toggleResource={toggleResource}
        bookingResourceId={bookingResourceId}
        setBookingResourceId={setBookingResourceId}
        t={t}
      />

      <main className="flex-1 flex flex-col overflow-hidden relative">
        <Header 
          currentView={currentView}
          handleViewChange={handleViewChange}
          currentUser={currentUser}
          t={t}
          isUserMenuOpen={isUserMenuOpen}
          setIsUserMenuOpen={setIsUserMenuOpen}
          searchQuery={searchQuery}
          setSearchQuery={setSearchQuery}
          theme={theme}
          setTheme={setTheme}
          notifications={
            <Notifications 
              events={events} 
              resources={resources} 
              currentUser={currentUser} 
              locale={locale} 
              isUserMenuOpen={isUserMenuOpen}
              setIsUserMenuOpen={setIsUserMenuOpen}
            />
          }
          languageSelector={
            <LanguageSelector 
              locale={locale} 
              setLocale={setLocale} 
              setIsUserMenuOpen={setIsUserMenuOpen} 
              t={t} 
            />
          }
        />

        <Notification 
          message={notification.message}
          type={notification.type}
          onClose={() => setNotification({ ...notification, message: '' })}
        />

        <div className="flex-1 p-6 overflow-y-auto bg-slate-50/50 dark:bg-transparent relative">
          <LoadingOverlay isLoading={isLoading} />

          <div className={`max-w-6xl mx-auto h-full flex flex-col gap-6 transition-all duration-500 ${isLoading ? 'opacity-0 scale-[0.98]' : 'opacity-100 scale-100'}`}>
            <div className="flex justify-between items-end">
              <div>
                <h1 className="text-2xl font-bold text-slate-900 dark:text-white">
                  {currentView === 'dashboard' && t.myCurrentBookings}
                  {currentView === 'resources' && t.availableResources}
                  {currentView === 'booking' && `${t.calendar}: ${activeBookingResource?.name || t.viewAll}`}
                </h1>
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
              filteredResources.length === 0 ? (
                <div className="flex-1 flex flex-col items-center justify-center bg-white dark:bg-[#111d33] rounded-2xl border border-dashed border-slate-300 dark:border-white/10 p-12 text-center">
                  <div className="p-4 bg-slate-50 dark:bg-[#1a2b4b] rounded-full text-slate-400 mb-4">
                    <Info size={48} />
                  </div>
                  <h3 className="text-lg font-bold text-slate-800 dark:text-white mb-2">{t.noResources}</h3>
                  <p className="text-slate-500 dark:text-slate-400 max-w-sm mx-auto mb-6">{t.noResourcesDescription}</p>
                </div>
              ) : (
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                  {filteredResources.map(res => (
                    <ResourceCard 
                      key={res.id} 
                      resource={res} 
                      t={t}
                      onViewCalendar={(id) => {
                        setBookingResourceId(String(id));
                        handleViewChange('booking');
                      }}
                      onReserve={(id) => {
                        setBookingResourceId(String(id));
                        handleOpenModal(id);
                      }}
                    />
                  ))}
                </div>
              )
            ) : (
              <CalendarView 
                events={filteredEvents}
                selectable={currentView === 'booking'}
                onSelect={handleSelect}
                onEventClick={handleEventClick}
                locale={locale}
              />
            )}
          </div>
        </div>
      </main>

      <BookingDetailModal 
        selectedEvent={selectedEvent}
        onClose={() => setSelectedEvent(null)}
        t={t}
        locale={locale}
      />

      <BookingFormModal 
          isOpen={isModalOpen}
          onClose={() => setIsModalOpen(false)}
          newBooking={newBooking}
          setNewBooking={setNewBooking}
          handleSubmit={handleSubmitBooking}
          resources={resources}
          setBookingResourceId={setBookingResourceId}
          error={modalError}
          locale={locale}
          t={t}
        />

      <style dangerouslySetInnerHTML={{ __html: `
        .fc { --fc-border-color: #f1f5f9; --fc-button-bg-color: #ffffff; --fc-button-border-color: #e2e8f0; --fc-button-hover-bg-color: #f8fafc; --fc-button-active-bg-color: #f1f5f9; --fc-button-text-color: #1f3a5a; --fc-today-bg-color: #f8fafc; }
        .dark .fc { --fc-border-color: #1e293b; --fc-today-bg-color: rgba(31, 58, 90, 0.15); }
        .fc .fc-toolbar-title { font-size: 1.25rem; font-weight: 800; color: #1f3a5a; }
        .dark .fc .fc-toolbar-title { color: #f1f5f9; }
        .fc .fc-button-primary { background-color: #ffffff !important; border-color: #e2e8f0 !important; color: #1f3a5a !important; font-weight: 600; text-transform: capitalize; padding: 0.5rem 1rem; border-radius: 10px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
        .dark .fc .fc-button-primary { background-color: #1e293b !important; border-color: rgba(255,255,255,0.1) !important; color: #f1f5f9 !important; }
        .fc .fc-button-primary:hover { background-color: #f8fafc !important; border-color: #cbd5e1 !important; }
        .dark .fc .fc-button-primary:hover { background-color: #334155 !important; }
        .fc .fc-button-primary:not(:disabled).fc-button-active, .fc .fc-button-primary:not(:disabled):active { background-color: #f1f5f9 !important; color: #1f3a5a !important; border-color: #cbd5e1 !important; }
        .dark .fc .fc-button-primary:not(:disabled).fc-button-active { background-color: #1f3a5a !important; color: #ffffff !important; }
        .fc .fc-col-header-cell-cushion { padding: 0.75rem 0; color: #64748b; font-weight: 600; font-size: 0.8rem; text-decoration: none !important; }
        .dark .fc .fc-col-header-cell-cushion { color: #94a3b8; }
        .fc .fc-timegrid-slot-label-cushion { color: #94a3b8; font-size: 0.7rem; }
        .dark .fc .fc-timegrid-slot-label-cushion { color: #64748b; }
        .fc-event { border-radius: 6px; padding: 3px 6px; font-size: 0.75rem; cursor: default; border: none !important; box-shadow: 0 2px 4px rgba(0,0,0,0.05); font-weight: 500; }
        .calendar-container { min-height: 500px; }
        .fc-theme-standard td, .fc-theme-standard th { border-color: #f1f5f9 !important; }
        .dark .fc-theme-standard td, .dark .fc-theme-standard th { border-color: #1e293b !important; }
        .fc-timegrid-now-indicator-line { border-color: #ef4444 !important; border-width: 2px !important; }
        .fc-timegrid-now-indicator-arrow { 
          border-color: #ef4444 !important; 
          border-top-color: transparent !important; 
          border-bottom-color: transparent !important; 
        }
      ` }} />
    </div>
  );
};

export default MainApp;
