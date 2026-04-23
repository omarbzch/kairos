import React from 'react';
import FullCalendar from '@fullcalendar/react';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import interactionPlugin from '@fullcalendar/interaction';

const CalendarView = ({ events, selectable, onSelect, onEventClick, locale }) => {
  return (
    <div className="bg-white dark:bg-[#111d33] rounded-2xl shadow-sm border border-slate-200 dark:border-white/5 flex-1 flex flex-col p-6 calendar-container transition-colors">
      <FullCalendar
        plugins={[dayGridPlugin, timeGridPlugin, interactionPlugin]}
        initialView="timeGridWeek"
        headerToolbar={{
          left: 'prev,next today',
          center: 'title',
          right: 'dayGridMonth,timeGridWeek,timeGridDay'
        }}
        locale={locale}
        buttonText={locale === 'es' ? {
          today: 'Hoy',
          month: 'Mes',
          week: 'Semana',
          day: 'Día'
        } : {
          today: 'Today',
          month: 'Month',
          week: 'Week',
          day: 'Day'
        }}
        allDaySlot={false}
        slotMinTime="08:00:00"
        slotMaxTime="21:00:00"
        events={events}
        editable={false}
        selectable={selectable}
        selectMirror={true}
        dayMaxEvents={true}
        height="100%"
        nowIndicator={true}
        slotLabelFormat={{
          hour: '2-digit',
          minute: '2-digit',
          meridiem: false,
          hour12: false
        }}
        eventTimeFormat={{
          hour: '2-digit',
          minute: '2-digit',
          hour12: false
        }}
        slotEventOverlap={false}
        select={onSelect}
        eventClick={onEventClick}
      />
    </div>
  );
};

export default CalendarView;
