<div class="space-y-1 time-picker-container" id="container-{{ $id }}" data-id="{{ $id }}">
    @if(isset($label))
        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">
            {{ $label }}
        </label>
    @endif
    <div class="relative">
        <button
            type="button"
            class="time-picker-trigger w-full px-4 py-2.5 bg-slate-100 border-2 border-transparent hover:bg-slate-200 rounded-xl transition-all outline-none text-sm text-slate-700 flex items-center justify-between font-bold"
        >
            <div class="flex items-center gap-2">
                <i class="far fa-clock text-slate-400"></i>
                <span class="time-display">{{ $value }}</span>
            </div>
            <i class="fas fa-chevron-down text-slate-400 transition-transform"></i>
        </button>

        <div class="time-picker-dropdown animate-in hidden">
            <div class="flex gap-4 h-48">
                <!-- Column Hours -->
                <div class="flex-1 flex flex-col overflow-hidden text-center">
                    <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Hora</div>
                    <div class="flex-1 overflow-y-auto scrollbar-hide space-y-1 pr-1 hours-list">
                        @for ($h = 8; $h <= 21; $h++)
                            @php $hStr = sprintf('%02d', $h); @endphp
                            <button type="button" class="hour-btn w-full py-1.5 rounded-lg text-sm font-bold transition-all {{ $hStr == substr($value, 0, 2) ? 'bg-blue-600 text-white shadow-md' : 'text-slate-600 hover:bg-slate-100' }}" data-hour="{{ $hStr }}">
                                {{ $hStr }}
                            </button>
                        @endfor
                    </div>
                </div>

                <div class="flex items-center text-slate-300 font-bold self-center mt-4">:</div>

                <!-- Column Minutes -->
                <div class="flex-1 flex flex-col overflow-hidden text-center">
                    <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Min</div>
                    <div class="flex-1 overflow-y-auto scrollbar-hide space-y-1 pr-1 minutes-list">
                        @for ($m = 0; $m < 60; $m++)
                            @php $mStr = sprintf('%02d', $m); @endphp
                            <button type="button" class="minute-btn w-full py-1.5 rounded-lg text-sm font-bold transition-all {{ $mStr == substr($value, 3, 2) ? 'bg-blue-600 text-white shadow-md' : 'text-slate-600 hover:bg-slate-100' }}" data-minute="{{ $mStr }}">
                                {{ $mStr }}
                            </button>
                        @endfor
                    </div>
                </div>
            </div>
            
            <button
                type="button"
                class="time-picker-done w-full mt-4 py-2 bg-slate-800 text-white rounded-xl text-xs font-bold hover:bg-slate-900 transition-all"
            >
                Listo
            </button>
        </div>
    </div>
    <input type="hidden" name="{{ $name }}" id="{{ $id }}" value="{{ $value }}">
</div>

<style>
    .scrollbar-hide::-webkit-scrollbar { display: none; }
    .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    .rotate-180 { transform: rotate(180deg); }
</style>

@once
<script>
document.addEventListener('DOMContentLoaded', function() {
    const initPickers = () => {
        const containers = document.querySelectorAll('.time-picker-container');
        
        containers.forEach(container => {
            if (container.dataset.initialized) return;
            container.dataset.initialized = "true";

            const trigger = container.querySelector('.time-picker-trigger');
            const dropdown = container.querySelector('.time-picker-dropdown');
            const hiddenInput = container.querySelector('input[type="hidden"]');
            const display = container.querySelector('.time-display');
            const chevron = trigger.querySelector('.fa-chevron-down');
            const doneBtn = container.querySelector('.time-picker-done');
            const hourBtns = container.querySelectorAll('.hour-btn');
            const minuteBtns = container.querySelectorAll('.minute-btn');
            
            let currentHour = hiddenInput.value.split(':')[0];
            let currentMinute = hiddenInput.value.split(':')[1];

            function updateTime() {
                const time = `${currentHour}:${currentMinute}`;
                hiddenInput.value = time;
                display.textContent = time;
                
                hourBtns.forEach(btn => {
                    if (btn.dataset.hour === currentHour) {
                        btn.classList.add('bg-blue-600', 'text-white', 'shadow-md');
                        btn.classList.remove('text-slate-600', 'hover:bg-slate-100');
                    } else {
                        btn.classList.remove('bg-blue-600', 'text-white', 'shadow-md');
                        btn.classList.add('text-slate-600', 'hover:bg-slate-100');
                    }
                });
                
                minuteBtns.forEach(btn => {
                    if (btn.dataset.minute === currentMinute) {
                        btn.classList.add('bg-blue-600', 'text-white', 'shadow-md');
                        btn.classList.remove('text-slate-600', 'hover:bg-slate-100');
                    } else {
                        btn.classList.remove('bg-blue-600', 'text-white', 'shadow-md');
                        btn.classList.add('text-slate-600', 'hover:bg-slate-100');
                    }
                });
            }

            trigger.addEventListener('click', (e) => {
                e.stopPropagation();
                const isOpen = dropdown.classList.contains('show');
                
                // Close others
                document.querySelectorAll('.time-picker-dropdown').forEach(d => {
                    if (d !== dropdown) d.classList.remove('show');
                });
                document.querySelectorAll('.fa-chevron-down').forEach(c => {
                    if (c !== chevron) c.classList.remove('rotate-180');
                });
                
                if (isOpen) {
                    dropdown.classList.remove('show');
                    chevron.classList.remove('rotate-180');
                } else {
                    dropdown.classList.add('show');
                    chevron.classList.add('rotate-180');
                    
                    // Scroll to current selection
                    setTimeout(() => {
                        const activeHour = container.querySelector('.hour-btn.bg-blue-600');
                        const activeMinute = container.querySelector('.minute-btn.bg-blue-600');
                        if (activeHour) activeHour.scrollIntoView({ block: 'center', behavior: 'auto' });
                        if (activeMinute) activeMinute.scrollIntoView({ block: 'center', behavior: 'auto' });
                    }, 10);
                }
            });

            hourBtns.forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    currentHour = btn.dataset.hour;
                    updateTime();
                });
            });

            minuteBtns.forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    currentMinute = btn.dataset.minute;
                    updateTime();
                });
            });

            doneBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                dropdown.classList.remove('show');
                chevron.classList.remove('rotate-180');
            });

            document.addEventListener('mousedown', (e) => {
                if (!container.contains(e.target)) {
                    dropdown.classList.remove('show');
                    chevron.classList.remove('rotate-180');
                }
            });
        });
    };

    initPickers();
});
</script>
@endonce
