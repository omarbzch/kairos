import React from 'react';
import { X, Info, Calendar as CalendarIcon, Clock } from 'lucide-react';

const BookingDetailModal = ({ selectedEvent, onClose }) => {
  if (!selectedEvent) return null;

  return (
    <div className="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-in fade-in duration-200">
      <div className="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden animate-in zoom-in-95 duration-200">
        <div className="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
          <h3 className="font-bold text-slate-800 flex items-center gap-2">
            <Info className="text-blue-600" size={20} />
            Detalles
          </h3>
          <button onClick={onClose} className="text-slate-400 hover:text-slate-600 p-1 hover:bg-slate-200 rounded-full transition-colors">
            <X size={20} />
          </button>
        </div>
        
        <div className="p-6 space-y-6">
          <div>
            <h3 className="text-sm font-bold text-slate-400 uppercase tracking-tight mb-1">Título</h3>
            <p className="text-lg font-bold text-slate-800">{selectedEvent.title}</p>
          </div>

          <div className="flex justify-between items-center bg-slate-50 p-4 rounded-xl">
            <div>
              <h3 className="text-xs font-bold text-slate-400 uppercase mb-1">Reservado por</h3>
              <p className="font-bold text-slate-800">{selectedEvent.userName}</p>
              <p className="text-[10px] font-black text-slate-400 uppercase">{selectedEvent.userDepartment}</p>
            </div>
            {selectedEvent.quantity > 1 && (
              <div className="text-right">
                <p className="text-xs font-bold text-slate-400 uppercase mb-1">Cantidad</p>
                <p className="text-xl font-black text-blue-600">{selectedEvent.quantity}</p>
              </div>
            )}
          </div>

          <div className="space-y-2">
            <div className="flex items-center gap-3 text-slate-600 text-sm">
              <CalendarIcon size={16} className="text-slate-400" />
              <span>{new Date(selectedEvent.start).toLocaleDateString('es-ES', { weekday: 'long', day: 'numeric', month: 'long' })}</span>
            </div>
            <div className="flex items-center gap-3 text-slate-600 text-sm">
              <Clock size={16} className="text-slate-400" />
              <span>
                {new Date(selectedEvent.start).toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' })} - 
                {new Date(selectedEvent.end).toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' })}
              </span>
            </div>
          </div>

          {selectedEvent.description && (
            <div>
              <h4 className="text-xs font-bold text-slate-400 uppercase mb-2">Notas</h4>
              <p className="text-sm text-slate-600 italic">"{selectedEvent.description}"</p>
            </div>
          )}

          <button 
            onClick={onClose}
            className="w-full py-3 bg-slate-800 text-white rounded-xl font-bold hover:bg-slate-900 transition-all"
          >
            Cerrar
          </button>
        </div>
      </div>
    </div>
  );
};

export default BookingDetailModal;
