import React, { useState, useEffect } from 'react';
import { Bell, X } from 'lucide-react';

const Notifications = ({ events, resources, currentUser, locale, isUserMenuOpen, setIsUserMenuOpen }) => {
  const [notifications, setNotifications] = useState([]);
  const [activeToasts, setActiveToasts] = useState([]);
  const [isNotificationMenuOpen, setIsNotificationMenuOpen] = useState(false);
  const [dailyReminderSent, setDailyReminderSent] = useState(false);
  const [upcomingNotified, setUpcomingNotified] = useState(new Set());

  const showToast = (notification) => {
    setActiveToasts(prev => {
      if (prev.find(t => t.id === notification.id)) return prev;
      return [...prev, notification];
    });
    setTimeout(() => {
      setActiveToasts(prev => prev.filter(t => t.id !== notification.id));
    }, 8000);
  };

  useEffect(() => {
    if (events.length === 0 || !currentUser) return;

    const checkNotifications = () => {
      const now = new Date();
      const year = now.getFullYear();
      const month = String(now.getMonth() + 1).padStart(2, '0');
      const day = String(now.getDate()).padStart(2, '0');
      const todayStr = `${year}-${month}-${day}`;

      // 1. Resumen diario (se envía una vez al día)
      if (!dailyReminderSent) {
        const bookingsToday = events.filter(event => {
          if (Number(event.userId) !== Number(currentUser.id)) return false;
          return event.start.startsWith(todayStr);
        });

        if (bookingsToday.length > 0) {
          const summaryId = `daily-summary-${todayStr}`;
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
          
          setNotifications(prev => [newNotif, ...prev]);
          showToast(newNotif);
          setDailyReminderSent(true);
        }
      }

      // 2. Notificaciones de proximidad (15 minutos antes)
      events.forEach(event => {
        if (Number(event.userId) !== Number(currentUser.id)) return;
        
        const startTime = new Date(event.start);
        const diffMs = startTime - now;
        const diffMins = Math.floor(diffMs / 60000);

        if (diffMins > 0 && diffMins <= 15 && !upcomingNotified.has(event.id)) {
          const notifId = `upcoming-${event.id}`;
          const resName = resources.find(r => r.id === String(event.resourceId))?.name || 'Recurso';
          
          const title = locale === 'es' ? 'Reserva próxima' : 'Upcoming Booking';
          const msg = locale === 'es'
            ? `Tu reserva "${event.title}" en ${resName} comienza en ${diffMins} minutos.`
            : `Your booking "${event.title}" in ${resName} starts in ${diffMins} minutes.`;

          const newNotif = {
            id: notifId,
            title: title,
            message: msg,
            time: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
            read: false,
            type: 'upcoming'
          };

          setNotifications(prev => [newNotif, ...prev]);
          showToast(newNotif);
          setUpcomingNotified(prev => new Set(prev).add(event.id));
        }
      });
    };

    checkNotifications();
    const interval = setInterval(checkNotifications, 60000); // Revisar cada minuto

    return () => clearInterval(interval);
  }, [events, currentUser, locale, resources, dailyReminderSent, upcomingNotified]);

  return (
    <>
      <div className="relative">
        <button 
          onClick={() => {
            setIsNotificationMenuOpen(!isNotificationMenuOpen);
            if (setIsUserMenuOpen) setIsUserMenuOpen(false);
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
    </>
  );
};

export default Notifications;
