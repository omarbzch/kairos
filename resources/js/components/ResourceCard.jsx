import React from 'react';

const ResourceCard = ({ resource, onViewCalendar, onReserve, t }) => {
  return (
    <div className="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 hover:shadow-md transition-all group">
      <div className="flex justify-between items-start mb-4">
        <div className={`p-3 rounded-xl bg-slate-50 text-slate-700 group-hover:bg-blue-50 group-hover:text-blue-600 transition-colors`}>
          <div className="w-6 h-6 flex items-center justify-center font-bold">R</div>
        </div>
        <div className="flex gap-2">
          <div className="w-3 h-3 rounded-full" style={{ backgroundColor: resource.color }}></div>
        </div>
      </div>
      <h3 className="text-lg font-bold text-slate-800 mb-1">{resource.name}</h3>
      <p className="text-slate-500 text-sm mb-6">{resource.type}</p>
      
      <div className="flex gap-3">
        <button 
          onClick={() => onViewCalendar(resource.id)}
          className="flex-1 px-4 py-2 rounded-lg border border-slate-200 text-slate-600 font-semibold text-sm hover:bg-slate-50 transition-colors"
        >
          {t.viewCalendar}
        </button>
        <button 
          onClick={() => onReserve(resource.id)}
          className="flex-1 px-4 py-2 rounded-lg bg-blue-600 text-white font-semibold text-sm hover:bg-blue-700 transition-colors"
        >
          {t.reserve}
        </button>
      </div>
    </div>
  );
};

export default ResourceCard;
