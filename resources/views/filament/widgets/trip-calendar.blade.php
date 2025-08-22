<x-filament-widgets::widget>
    <x-filament::section>
        <div x-data>
            <div class="bg-white p-4 rounded-2xl shadow-lg border border-gray-200">
                {{-- Heading --}}
                <div class="mb-4 text-center">
                    {!! $this->getHeading() !!}
                </div>

                {{-- Calendar --}}
                <div id="calendar"></div>

                {{-- Special Effects --}}
                <style>
                    .fc-event {
                        transition: transform 0.3s, box-shadow 0.3s;
                        cursor: pointer;
                    }
                    .fc-event:hover {
                        transform: scale(1.05);
                        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
                    }
                </style>
            </div>
        </div>
    </x-filament::section>

    @push('scripts')
        {{-- FullCalendar --}}
        <link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.css' rel='stylesheet' />
        <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.js'></script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                let calendarEl = document.getElementById('calendar');
                let calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'timeGridWeek',
                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'timeGridWeek,timeGridDay'
                    },
                    events: [
                        @foreach($this->getTemporaryEvents() as $event)
                        {
                            title: '{{ $event['title'] }}',
                            start: '{{ $event['starts_at'] }}',
                            end: '{{ $event['ends_at'] }}',
                            color: '{{ $event['color'] ?? "#2563EB" }}'
                        },
                        @endforeach
                    ]
                });
                calendar.render();
            });
        </script>
    @endpush
</x-filament-widgets::widget>
