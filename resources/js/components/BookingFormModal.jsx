import React from 'react';
import { X, AlertCircle } from 'lucide-react';
import CustomTimePicker from './CustomTimePicker';

const BookingFormModal = ({ 
  isOpen, 
  onClose, 
  newBooking, 
  setNewBooking, 
  handleSubmit, 
  resources, 
  setBookingResourceId,
  error,
  locale,
  t
}) => {
  if (!isOpen) return null;

  return (
    <div className="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-in fade-in duration-200">
      <div className="bg-white dark:bg-[#111d33] w-full max-w-lg rounded-2xl shadow-2xl animate-in zoom-in-95 duration-200 border dark:border-white/10">
        <div className="px-6 py-4 border-b border-slate-100 dark:border-white/5 flex items-center justify-between bg-slate-50/50 dark:bg-white/5 rounded-t-2xl">
          <h2 className="text-xl font-bold text-slate-800 dark:text-[#93c5fd]">{t.newBooking}</h2>
          <button onClick={onClose} className="p-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-200 dark:hover:bg-white/10 rounded-full transition-all">
            <X size={20} />
          </button>
        </div>
        
        <form onSubmit={handleSubmit} className="p-6 space-y-5">
          {error && (
            <div className="flex items-center gap-3 p-4 bg-red-50 dark:bg-red-900/20 border border-red-100 dark:border-red-900/30 rounded-xl text-red-600 dark:text-red-400 text-sm animate-in slide-in-from-top-2">
              <AlertCircle size={18} className="shrink-0" />
              <p>{error}</p>
            </div>
          )}

          <div>
            <label className="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">{t.title}</label>
            <input 
              type="text" 
              value={newBooking.title}
              onChange={(e) => setNewBooking({...newBooking, title: e.target.value})}
              className="w-full px-4 py-2.5 bg-slate-100 dark:bg-[#1e293b] border-transparent focus:bg-white dark:focus:bg-[#334155] focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-xl transition-all outline-none text-sm text-slate-700 dark:text-slate-200"
              required
            />
          </div>

          <div>
            <label className="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">{t.resourceAndQuantity}</label>
            <div className="grid grid-cols-3 gap-3">
              <div className="col-span-2">
                <select 
                  value={newBooking.resource_id}
                  onChange={(e) => {
                    const resId = e.target.value;
                    setNewBooking({...newBooking, resource_id: String(resId), quantity: 1});
                    setBookingResourceId(String(resId));
                  }}
                  className="w-full px-4 py-2.5 bg-slate-100 dark:bg-[#1e293b] border-transparent focus:bg-white dark:focus:bg-[#334155] focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-xl transition-all outline-none text-slate-700 dark:text-slate-200"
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
                    className="w-full px-4 py-2.5 bg-slate-100 dark:bg-[#1e293b] border-transparent focus:bg-white dark:focus:bg-[#334155] focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-xl transition-all outline-none text-slate-700 dark:text-slate-200 font-bold"
                  />
                ) : (
                  <div className="w-full px-4 py-2.5 bg-slate-50 dark:bg-[#1e293b] border border-slate-200 dark:border-white/10 rounded-xl text-slate-400 dark:text-slate-500 text-center text-sm font-bold flex items-center justify-center h-full">
                    1 {t.unit}
                  </div>
                )}
              </div>
            </div>
          </div>

          <div className="grid grid-cols-1 gap-4">
            <div>
              <label className="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">{t.date}</label>
              <input 
                type="date" 
                value={newBooking.start.split('T')[0]}
                onChange={(e) => {
                  const newDate = e.target.value;
                  const startTime = newBooking.start.split('T')[1];
                  const endTime = newBooking.end.split('T')[1];
                  setNewBooking({...newBooking, start: `${newDate}T${startTime}`, end: `${newDate}T${endTime}`});
                }}
                className="w-full px-4 py-2.5 bg-slate-100 dark:bg-[#1e293b] border-transparent focus:bg-white dark:focus:bg-[#334155] focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-xl transition-all outline-none text-sm text-slate-700 dark:text-slate-200 font-bold"
                required
              />
            </div>
          </div>

          <div className="grid grid-cols-2 gap-4">
            <CustomTimePicker
              label={t.startTime}
              value={newBooking.start.split('T')[1]}
              onChange={(timeStr) => {
                setNewBooking({
                  ...newBooking, 
                  start: `${newBooking.start.split('T')[0]}T${timeStr}`
                });
              }}
              placeholder="00:00"
            />
            <CustomTimePicker
              label={t.endTime}
              value={newBooking.end.split('T')[1]}
              onChange={(timeStr) => {
                setNewBooking({
                  ...newBooking, 
                  end: `${newBooking.end.split('T')[0]}T${timeStr}`
                });
              }}
              placeholder="00:00"
            />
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
