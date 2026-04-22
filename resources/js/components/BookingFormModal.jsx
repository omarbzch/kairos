import React from 'react';
import { X, AlertCircle } from 'lucide-react';

const BookingFormModal = ({ 
  isOpen, 
  onClose, 
  newBooking, 
  setNewBooking, 
  handleSubmit, 
  resources, 
  setBookingResourceId,
  error,
  t
}) => {
  if (!isOpen) return null;

  return (
    <div className="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-in fade-in duration-200">
      <div className="bg-white w-full max-w-lg rounded-2xl shadow-2xl overflow-hidden animate-in zoom-in-95 duration-200">
        <div className="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
          <h2 className="text-xl font-bold text-slate-800">{t.newBooking}</h2>
          <button onClick={onClose} className="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-200 rounded-full transition-all">
            <X size={20} />
          </button>
        </div>
        
        <form onSubmit={handleSubmit} className="p-6 space-y-5">
          {error && (
            <div className="flex items-center gap-3 p-4 bg-red-50 border border-red-100 rounded-xl text-red-600 text-sm animate-in slide-in-from-top-2">
              <AlertCircle size={18} className="shrink-0" />
              <p>{error}</p>
            </div>
          )}

          <div>
            <label className="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">{t.title}</label>
            <input 
              type="text" 
              value={newBooking.title}
              onChange={(e) => setNewBooking({...newBooking, title: e.target.value})}
              className="w-full px-4 py-2.5 bg-slate-100 border-transparent focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-xl transition-all outline-none text-sm text-slate-700"
              required
            />
          </div>

          <div>
            <label className="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">{t.resourceAndQuantity}</label>
            <div className="grid grid-cols-3 gap-3">
              <div className="col-span-2">
                <select 
                  value={newBooking.resource_id}
                  onChange={(e) => {
                    const resId = e.target.value;
                    setNewBooking({...newBooking, resource_id: String(resId), quantity: 1});
                    setBookingResourceId(String(resId));
                  }}
                  className="w-full px-4 py-2.5 bg-slate-100 border-transparent focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-xl transition-all outline-none text-slate-700"
                >
                  {resources.map(res => (
                    <option key={res.id} value={res.id}>{res.name}</option>
                  ))}
                </select>
              </div>
              <div>
                {resources.find(r => String(r.id) === String(newBooking.resource_id))?.type !== 'Aula' ? (
                  <input 
                    type="number" 
                    min="1"
                    max={resources.find(r => String(r.id) === String(newBooking.resource_id))?.cantidad || 1}
                    value={newBooking.quantity}
                    onChange={(e) => setNewBooking({...newBooking, quantity: parseInt(e.target.value) || 1})}
                    className="w-full px-4 py-2.5 bg-slate-100 border-transparent focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-xl transition-all outline-none text-slate-700 font-bold"
                  />
                ) : (
                  <div className="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-400 text-center text-sm font-bold flex items-center justify-center h-full">
                    1 {t.unit}
                  </div>
                )}
              </div>
            </div>
          </div>

          <div className="grid grid-cols-1 gap-4">
            <div>
              <label className="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">{t.date}</label>
              <input 
                type="date" 
                value={newBooking.start.split('T')[0]}
                onChange={(e) => {
                  const newDate = e.target.value;
                  const startTime = newBooking.start.split('T')[1];
                  const endTime = newBooking.end.split('T')[1];
                  setNewBooking({...newBooking, start: `${newDate}T${startTime}`, end: `${newDate}T${endTime}`});
                }}
                className="w-full px-4 py-2.5 bg-slate-100 border-transparent focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-xl transition-all outline-none text-sm text-slate-700"
                required
              />
            </div>
          </div>

          <div className="grid grid-cols-2 gap-4">
            <div>
              <label className="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">{t.startTime}</label>
              <input 
                type="time" 
                value={newBooking.start.split('T')[1]}
                onChange={(e) => setNewBooking({...newBooking, start: `${newBooking.start.split('T')[0]}T${e.target.value}`})}
                className="w-full px-4 py-2.5 bg-slate-100 border-transparent focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-xl transition-all outline-none text-sm text-slate-700"
                required
              />
            </div>
            <div>
              <label className="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">{t.endTime}</label>
              <input 
                type="time" 
                value={newBooking.end.split('T')[1]}
                onChange={(e) => setNewBooking({...newBooking, end: `${newBooking.end.split('T')[0]}T${e.target.value}`})}
                className="w-full px-4 py-2.5 bg-slate-100 border-transparent focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-xl transition-all outline-none text-sm text-slate-700"
                required
              />
            </div>
          </div>

          <div className="flex gap-3 pt-2">
            <button type="button" onClick={onClose} className="flex-1 py-3 bg-white border border-slate-200 text-slate-600 rounded-2xl font-bold hover:bg-slate-100 transition-all">
              {t.cancel}
            </button>
            <button type="submit" className="flex-1 py-3 bg-[#1f3a5a] text-white rounded-2xl font-bold hover:bg-[#162c46] transition-all">
              {t.confirm}
            </button>
          </div>
        </form>
      </div>
    </div>
  );
};

export default BookingFormModal;
