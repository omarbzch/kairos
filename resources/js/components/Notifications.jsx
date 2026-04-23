import React, { useState, useEffect, useRef } from 'react';
import { Bell, X } from 'lucide-react';

const Notifications = ({ events, resources, currentUser, locale, isUserMenuOpen, setIsUserMenuOpen }) => {
  const [notifications, setNotifications] = useState([]);
  const [activeToasts, setActiveToasts] = useState([]);
  const [isNotificationMenuOpen, setIsNotificationMenuOpen] = useState(false);
  const [dailyReminderSent, setDailyReminderSent] = useState(false);
  const [upcomingNotified, setUpcomingNotified] = useState(new Set());
  const notificationRef = useRef(null);

  useEffect(() => {
    const handleClickOutside = (event) => {
      if (notificationRef.current && !notificationRef.current.contains(event.target)) {
        setIsNotificationMenuOpen(false);
      }
    };

    if (isNotificationMenuOpen) {
      document.addEventListener('mousedown', handleClickOutside);
    }

    return () => {
      document.removeEventListener('mousedown', handleClickOutside);
    };
  }, [isNotificationMenuOpen]);

  useEffect(() => {
    if (isUserMenuOpen && isNotificationMenuOpen) {
      setIsNotificationMenuOpen(false);
    }
  }, [isUserMenuOpen, isNotificationMenuOpen]);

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
    <div className="flex items-center gap-2">
      {/* Toasts */}
      <div className="fixed bottom-6 right-6 z-[110] flex flex-col gap-3 max-w-sm pointer-events-none">
        {activeToasts.map(toast => (
          <div 
            key={toast.id}
            className="bg-white dark:bg-slate-800 border-l-4 border-blue-500 rounded-xl shadow-2xl p-4 pointer-events-auto animate-in slide-in-from-right-full duration-300"
          >
            <div className="flex justify-between items-start gap-3">
              <div className="flex-1">
                <h4 className="font-bold text-slate-800 dark:text-slate-100 text-sm mb-1">{toast.title}</h4>
                <p className="text-slate-600 dark:text-slate-400 text-xs whitespace-pre-line leading-relaxed">{toast.message}</p>
              </div>
              <button 
                onClick={() => setActiveToasts(prev => prev.filter(t => t.id !== toast.id))}
                className="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-0.5"
              >
                <X size={14} />
              </button>
            </div>
          </div>
        ))}
      </div>

      {/* Bell Icon */}
      <div className="relative" ref={notificationRef}>
        <button 
          onClick={() => {
            setIsNotificationMenuOpen(!isNotificationMenuOpen);
            if (isUserMenuOpen) setIsUserMenuOpen(false);
          }}
          className="p-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-full transition-all relative focus:outline-none"
        >
          <Bell size={20} />
          {notifications.some(n => !n.read) && (
            <span className="absolute top-1.5 right-1.5 w-2 h-2 bg-blue-600 border-2 border-white dark:border-slate-900 rounded-full"></span>
          )}
        </button>

        {isNotificationMenuOpen && (
          <div className="absolute right-0 mt-2 w-80 bg-white dark:bg-slate-800 rounded-xl shadow-2xl border border-slate-100 dark:border-slate-700 py-2 z-[105] animate-in fade-in zoom-in-95 duration-200">
            <div className="px-4 py-2 border-b border-slate-100 dark:border-slate-700 flex justify-between items-center">
              <span className="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">
                {locale === 'es' ? 'Notificaciones' : 'Notifications'}
              </span>
              <button 
                onClick={() => setNotifications(prev => prev.map(n => ({...n, read: true})))}
                className="text-[10px] text-blue-600 dark:text-blue-400 font-bold hover:underline"
              >
                {locale === 'es' ? 'Marcar todo como leído' : 'Mark all as read'}
              </button>
            </div>
            
            <div className="max-h-[400px] overflow-y-auto">
              {notifications.length === 0 ? (
                <div className="px-4 py-8 text-center">
                  <p className="text-sm text-slate-400">
                    {locale === 'es' ? 'No tienes notificaciones' : 'No notifications'}
                  </p>
                </div>
              ) : (
                notifications.map(notif => (
                  <div 
                    key={notif.id}
                    className={`px-4 py-3 border-b border-slate-50 dark:border-slate-800 last:border-0 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors ${!notif.read ? 'bg-blue-50/30 dark:bg-blue-900/10' : ''}`}
                    onClick={() => setNotifications(prev => prev.map(n => n.id === notif.id ? {...n, read: true} : n))}
                  >
                    <div className="flex justify-between items-start gap-2 mb-1">
                      <h4 className={`text-sm ${!notif.read ? 'font-bold text-slate-800 dark:text-slate-100' : 'text-slate-600 dark:text-slate-400'}`}>
                        {notif.title}
                      </h4>
                      <span className="text-[10px] text-slate-400">{notif.time}</span>
                    </div>
                    <p className="text-xs text-slate-500 dark:text-slate-400 leading-relaxed whitespace-pre-line">
                      {notif.message}
                    </p>
                  </div>
                ))
              )}
            </div>
          </div>
        )}
      </div>
    </div>
  );
};

export default Notifications;
