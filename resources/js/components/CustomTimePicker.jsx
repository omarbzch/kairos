import React, { useState, useRef, useEffect } from 'react';
import { Clock, ChevronDown } from 'lucide-react';

const CustomTimePicker = ({ value, onChange, label, placeholder }) => {
  const [isOpen, setIsOpen] = useState(false);
  const containerRef = useRef(null);
  let [hour, minute] = (value || '08:00').split(':');
  
  // Si la hora está fuera de rango, forzar a 08
  if (parseInt(hour) < 8 || parseInt(hour) > 21) {
    hour = '08';
  }

  const hours = Array.from({ length: 14 }, (_, i) => (i + 8).toString().padStart(2, '0'));
  const minutes = Array.from({ length: 60 }, (_, i) => i.toString().padStart(2, '0'));

  useEffect(() => {
    const handleClickOutside = (event) => {
      if (containerRef.current && !containerRef.current.contains(event.target)) {
        setIsOpen(false);
      }
    };
    document.addEventListener('mousedown', handleClickOutside);
    return () => document.removeEventListener('mousedown', handleClickOutside);
  }, []);

  const handleSelect = (newHour, newMinute) => {
    onChange(`${newHour}:${newMinute}`);
  };

  return (
    <div className="space-y-1" ref={containerRef}>
      {label && (
        <label className="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
          {label}
        </label>
      )}
      <div className="relative">
        <button
          type="button"
          onClick={() => setIsOpen(!isOpen)}
          className="w-full px-4 py-2.5 bg-slate-100 dark:bg-slate-800 border-2 border-transparent focus:bg-white dark:focus:bg-slate-950 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-xl transition-all outline-none text-sm text-slate-700 dark:text-slate-200 flex items-center justify-between font-bold"
        >
          <div className="flex items-center gap-2">
            <Clock size={16} className="text-slate-400 dark:text-slate-500" />
            <span>{value || placeholder || '00:00'}</span>
          </div>
          <ChevronDown size={16} className={`text-slate-400 dark:text-slate-500 transition-transform ${isOpen ? 'rotate-180' : ''}`} />
        </button>

        {isOpen && (
          <div className="absolute top-full left-0 mt-2 w-full bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-2xl z-[200] p-4 animate-in fade-in zoom-in-95 duration-200">
            <div className="flex gap-4 h-48">
              {/* Column Hours */}
              <div className="flex-1 flex flex-col overflow-hidden">
                <div className="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2 text-center">Hora</div>
                <div className="flex-1 overflow-y-auto scrollbar-hide space-y-1 pr-1">
                  {hours.map((h) => (
                    <button
                      key={h}
                      type="button"
                      onClick={() => handleSelect(h, minute)}
                      className={`w-full py-1.5 rounded-lg text-sm font-bold transition-all ${h === hour ? 'bg-blue-600 text-white shadow-md' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700'}`}
                    >
                      {h}
                    </button>
                  ))}
                </div>
              </div>

              <div className="flex items-center text-slate-300 dark:text-slate-600 font-bold self-center mt-4">:</div>

              {/* Column Minutes */}
              <div className="flex-1 flex flex-col overflow-hidden">
                <div className="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2 text-center">Min</div>
                <div className="flex-1 overflow-y-auto scrollbar-hide space-y-1 pr-1">
                  {minutes.map((m) => (
                    <button
                      key={m}
                      type="button"
                      onClick={() => handleSelect(hour, m)}
                      className={`w-full py-1.5 rounded-lg text-sm font-bold transition-all ${m === minute ? 'bg-blue-600 text-white shadow-md' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700'}`}
                    >
                      {m}
                    </button>
                  ))}
                </div>
              </div>
            </div>
            
            <button
              type="button"
              onClick={() => setIsOpen(false)}
              className="w-full mt-4 py-2 bg-slate-800 dark:bg-slate-700 text-white rounded-xl text-xs font-bold hover:bg-slate-900 dark:hover:bg-slate-600 transition-all"
            >
              Listo
            </button>
          </div>
        )}
      </div>

      <style dangerouslySetInnerHTML={{ __html: `
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
      `}} />
    </div>
  );
};

export default CustomTimePicker;
