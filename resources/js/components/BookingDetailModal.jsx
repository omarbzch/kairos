import React from 'react';
import { X, Info, Calendar as CalendarIcon, Clock } from 'lucide-react';

const BookingDetailModal = ({ selectedEvent, onClose, t, locale }) => {
  if (!selectedEvent) return null;

  return (
    <div className="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-in fade-in duration-200">
      <div className="bg-white dark:bg-[#111d33] w-full max-w-md rounded-2xl shadow-2xl overflow-hidden animate-in zoom-in-95 duration-200 border dark:border-white/10">
        <div className="px-6 py-4 border-b border-slate-100 dark:border-white/5 flex items-center justify-between bg-slate-50/50 dark:bg-white/5">
          <h3 className="font-bold text-slate-800 dark:text-[#93c5fd] flex items-center gap-2">
            <Info className="text-blue-600 dark:text-blue-400" size={20} />
            {t.details}
          </h3>
          <button onClick={onClose} className="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1 hover:bg-slate-200 dark:hover:bg-white/10 rounded-full transition-colors">
            <X size={20} />
          </button>
        </div>
        
        <div className="p-6 space-y-6">
          <div>
            <h3 className="text-sm font-bold text-slate-400 dark:text-slate-500 uppercase tracking-tight mb-1">{t.title}</h3>
            <p className="text-lg font-bold text-slate-800 dark:text-slate-100">{selectedEvent.title}</p>
          </div>

          <div className="flex justify-between items-center bg-slate-50 dark:bg-white/5 p-4 rounded-xl">
            <div>
              <h3 className="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase mb-1">{t.reservedBy}</h3>
              <p className="font-bold text-slate-800 dark:text-slate-100">{selectedEvent.userName}</p>
              <p className="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase">{selectedEvent.userDepartment}</p>
            </div>
            {selectedEvent.quantity > 1 && (
              <div className="text-right">
                <p className="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase mb-1">{t.quantity}</p>
                <p className="text-xl font-black text-blue-600 dark:text-blue-400">{selectedEvent.quantity}</p>
              </div>
            )}
          </div>

          <div className="space-y-2">
            <div className="flex items-center gap-3 text-slate-600 dark:text-slate-400 text-sm">
              <CalendarIcon size={16} className="text-slate-400 dark:text-slate-500" />
              <span>{new Date(selectedEvent.start).toLocaleDateString(locale === 'es' ? 'es-ES' : 'en-US', { weekday: 'long', day: 'numeric', month: 'long' })}</span>
            </div>
            <div className="flex items-center gap-3 text-slate-600 dark:text-slate-400 text-sm">
              <Clock size={16} className="text-slate-400 dark:text-slate-500" />
              <span>
                {new Date(selectedEvent.start).toLocaleTimeString(locale === 'es' ? 'es-ES' : 'en-US', { hour: '2-digit', minute: '2-digit' })} - 
                {new Date(selectedEvent.end).toLocaleTimeString(locale === 'es' ? 'es-ES' : 'en-US', { hour: '2-digit', minute: '2-digit' })}
              </span>
            </div>
          </div>

          <button 
            onClick={onClose}
            className="w-full py-3 bg-slate-800 dark:bg-[#1e293b] text-white rounded-xl font-bold hover:bg-slate-900 dark:hover:bg-[#334155] transition-all"
          >
            {t.close}
          </button>
        </div>
      </div>
    </div>
  );
};

export default BookingDetailModal;
