<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order Calendar</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css' rel='stylesheet' />
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
    <style>
        #orderCalendar {
            max-width: 100%;
        }
        .fc {
            font-family: inherit;
        }
        .fc-event {
            background-color: rgba(59, 130, 246, 0.8);
            border-color: rgba(37, 99, 235, 1);
        }
        .fc-event:hover {
            background-color: rgba(59, 130, 246, 1);
        }
    </style>
</head>
<body class="bg-[#FDFDFC] min-h-screen text-[#1b1b18]">
    <div class="max-w-7xl mx-auto p-6">
        <h1 class="text-3xl font-semibold mb-4">Order Calendar</h1>
        <p class="mb-6 text-sm text-[#706f6c]">View all orders by date with customer name and total order value.</p>
        <div class="mb-4 flex gap-2 items-center">
            <button onclick="toggleCacheMode()" class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700 text-sm">Toggle Cache Mode</button>
            <span id="cacheStatus" class="text-sm text-gray-600">Using Redis Cache</span>
            <span id="performanceMetrics" class="text-sm text-gray-600 ml-4"></span>
        </div>
        <div class="bg-white rounded-xl shadow p-6">
            <div id="orderCalendar"></div>
            <div id="calendarMessage" class="mt-4 text-sm text-[#b91c1c] hidden"></div>
        </div>
        <div class="mt-6">
            <a href="/customer-analytics" class="inline-block px-4 py-2 rounded bg-[#1b1b18] text-white hover:bg-[#333333]">Back to customer analytics</a>
        </div>
    </div>

    <script>
        let useCache = true;

        async function loadCalendarData() {
            const url = useCache ? '/orders-calendar-data' : '/orders-calendar-data-no-cache';
            const calendarEl = document.getElementById('orderCalendar');
            const messageEl = document.getElementById('calendarMessage');
            const statusEl = document.getElementById('cacheStatus');
            const metricsEl = document.getElementById('performanceMetrics');

            try {
                const response = await fetch(url);
                if (!response.ok) {
                    throw new Error(`Request failed: ${response.status} ${response.statusText}`);
                }

                const result = await response.json();
                const orders = result.data;
                const executionTime = result.execution_time_ms;
                const isCached = result.cached;

                console.log(url, result);

                // Update status display
                const cacheLabel = useCache ? 'Redis Cache' : 'Direct MySQL';
                statusEl.textContent = `Mode: ${cacheLabel}`;
                metricsEl.textContent = `Load Time: ${executionTime}ms`;
                metricsEl.style.fontWeight = useCache ? 'bold' : 'normal';

                // Clear calendar if exists
                calendarEl.innerHTML = '';

                const events = orders.map((order) => ({
                    id: order.order_id,
                    title: `${order.customer_name} - $${Number(order.total_order_value).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`,
                    start: order.order_date,
                    backgroundColor: 'rgba(59, 130, 246, 0.8)',
                    borderColor: 'rgba(37, 99, 235, 1)',
                }));

                const calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'dayGridMonth',
                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,listMonth'
                    },
                    events: events,
                });

                calendar.render();
            } catch (error) {
                console.error('Error loading calendar data:', error);
                messageEl.textContent = `Unable to load calendar data: ${error.message}`;
                messageEl.classList.remove('hidden');
            }
        }

        function toggleCacheMode() {
            useCache = !useCache;
            loadCalendarData();
        }

        document.addEventListener('DOMContentLoaded', loadCalendarData);
    </script>
</body>
</html>
