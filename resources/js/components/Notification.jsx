import React, { useEffect } from 'react';
import { CheckCircle, AlertCircle, X } from 'lucide-react';

const Notification = ({ message, type = 'success', onClose, duration = 5000 }) => {
  useEffect(() => {
    if (message) {
      const timer = setTimeout(() => {
        onClose();
      }, duration);
      return () => clearTimeout(timer);
    }
  }, [message, duration, onClose]);

  if (!message) return null;

  const bgColor = type === 'success' ? 'bg-emerald-50' : 'bg-red-50';
  const borderColor = type === 'success' ? 'border-emerald-100' : 'border-red-100';
  const textColor = type === 'success' ? 'text-emerald-800' : 'text-red-800';
  const iconColor = type === 'success' ? 'text-emerald-500' : 'text-red-500';

  return (
    <div className="fixed bottom-6 right-6 z-[200] animate-in slide-in-from-right-full duration-300">
      <div className={`${bgColor} ${borderColor} border ${textColor} px-4 py-3 rounded-2xl shadow-lg flex items-center gap-3 min-w-[300px]`}>
        {type === 'success' ? (
          <CheckCircle className={iconColor} size={20} />
        ) : (
          <AlertCircle className={iconColor} size={20} />
        )}
        <p className="flex-1 text-sm font-medium">{message}</p>
        <button onClick={onClose} className="p-1 hover:bg-black/5 rounded-lg transition-colors">
          <X size={16} />
        </button>
      </div>
    </div>
  );
};

export default Notification;
