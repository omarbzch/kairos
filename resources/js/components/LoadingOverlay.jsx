import React from 'react';
import { Loader2 } from 'lucide-react';

const LoadingOverlay = ({ isLoading }) => {
  if (!isLoading) return null;

  return (
    <div className="absolute inset-0 z-20 bg-slate-50/60 dark:bg-slate-950/60 backdrop-blur-[2px] flex items-center justify-center transition-all duration-300">
      <div className="flex flex-col items-center gap-3">
        <Loader2 className="h-10 w-10 text-[#1f3a5a] dark:text-blue-400 animate-spin" />
        <span className="text-sm font-medium text-[#1f3a5a] dark:text-blue-400 animate-pulse">Cargando...</span>
      </div>
    </div>
  );
};

export default LoadingOverlay;
