<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics & Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#cac4c4] font-sans antialiased text-slate-800 p-2 lg:p-4">
    <div class="w-full h-full min-h-full flex flex-col lg:flex-row bg-slate-100 rounded-xl overflow-hidden shadow-2xl border border-slate-300">
        
        @include('pos.partials.sidebar')

        <!-- Main Workspace -->
        <main class="flex-1 flex flex-col p-4 overflow-y-auto bg-slate-100">
            
            <!-- Brand Header Banner -->
            <div class="bg-[#dcd8d8] rounded-xl py-2 px-4 mb-4 text-center shadow-md border border-slate-700/60 flex items-center justify-between">
                <img src="{{ asset('images/header-banner.png') }}" alt="original Digman Banner" class="max-h-12 w-auto object-contain">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-extrabold text-slate-700 bg-slate-200/80 px-3 py-1.5 rounded-full border border-slate-300 shadow-sm">
                        <i class="fa-solid fa-calendar-day mr-1"></i> Today: {{ \Carbon\Carbon::now()->format('M d, Y') }}
                    </span>
                </div>
            </div>

            <!-- Dashboard Analytics Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                
                <!-- Pending Orders -->
                <div class="bg-[#e0dede] p-5 rounded-xl shadow-lg border border-slate-400 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-black text-slate-600 uppercase tracking-wide">Pending Orders</p>
                        <h3 class="text-3xl font-black text-amber-600 mt-1">{{ $pendingCount ?? 0 }}</h3>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-amber-100 text-amber-700 border border-amber-300 flex items-center justify-center text-xl shadow-sm">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                </div>

                <!-- Completed Today -->
                <div class="bg-[#e0dede] p-5 rounded-xl shadow-lg border border-slate-400 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-black text-slate-600 uppercase tracking-wide">Completed Today</p>
                        <h3 class="text-3xl font-black text-emerald-600 mt-1">{{ $finishedCount ?? 0 }}</h3>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-emerald-100 text-emerald-700 border border-emerald-300 flex items-center justify-center text-xl shadow-sm">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                </div>

                <!-- Total Orders Today -->
                <div class="bg-[#e0dede] p-5 rounded-xl shadow-lg border border-slate-400 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-black text-slate-600 uppercase tracking-wide">Total Today</p>
                        <h3 class="text-3xl font-black text-purple-700 mt-1">{{ $totalToday ?? 0 }}</h3>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-purple-100 text-purple-800 border border-purple-300 flex items-center justify-center text-xl shadow-sm">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                </div>

                <!-- Total Orders This Month -->
                <div class="bg-[#e0dede] p-5 rounded-xl shadow-lg border border-slate-400 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-black text-slate-600 uppercase tracking-wide">This Month</p>
                        <h3 class="text-3xl font-black text-blue-600 mt-1">{{ $totalMonth ?? 0 }}</h3>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-blue-100 text-blue-700 border border-blue-300 flex items-center justify-center text-xl shadow-sm">
                        <i class="fa-solid fa-calendar-days"></i>
                    </div>
                </div>

            </div>

            <!-- SIDE-BY-SIDE SECTION: Top 5 Items for Selected Date & Interactive Calendar -->
            <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mb-6">
                
                <!-- Left: Top 5 Most-Ordered Menu Items for Selected Date -->
                <div class="bg-[#e0dede] rounded-xl p-5 shadow-lg border border-slate-400 flex flex-col justify-between">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-3 mb-4 border-b border-slate-300 pb-2">
                            <h2 class="font-extrabold text-slate-800 text-sm flex items-center gap-2">
                                <i class="fa-solid fa-boxes-stacked text-purple-700"></i>
                                Top 5 Items (<span id="top-date-label">Today</span>)
                            </h2>

                            <div class="flex gap-1">
                                <button type="button" data-top-period="daily"
                                    class="top-period-btn px-3 py-1.5 text-xs rounded-md bg-purple-200 text-purple-900 font-bold border border-purple-300">
                                    Daily
                                </button>

                                <button type="button" data-top-period="weekly"
                                    class="top-period-btn px-3 py-1.5 text-xs rounded-md bg-purple-100 text-purple-800 font-bold border border-purple-300">
                                    Weekly
                                </button>

                                <button type="button" data-top-period="monthly"
                                    class="top-period-btn px-3 py-1.5 text-xs rounded-md bg-purple-100 text-purple-800 font-bold border border-purple-300">
                                    Monthly
                                </button>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b border-slate-300 text-xs font-black text-slate-600 uppercase tracking-wider">
                                        <th class="py-2.5 px-3">Item Name</th>
                                        <th class="py-2.5 px-3 text-right">Quantity Sold</th>
                                    </tr>
                                </thead>
                                <tbody id="top-items-tbody" class="text-xs font-bold text-slate-700 divide-y divide-slate-300/60">
                                    <!-- Populated dynamically via JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="mt-4 pt-2 border-t border-slate-300 text-right text-xs font-bold text-slate-600">
                        Showing top performers for the selected calendar date.
                    </div>
                </div>

                <!-- Right: Interactive Date Lookup Calendar Panel with Month Navigation -->
                <div class="bg-[#e0dede] rounded-xl p-5 shadow-lg border border-slate-400 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4 border-b border-slate-300 pb-2">
                            <h2 class="font-extrabold text-slate-800 text-sm flex items-center gap-2">
                                <i class="fa-solid fa-calendar-alt text-purple-700"></i> Calendar & Breakdown
                            </h2>
                            <div class="flex items-center gap-1">
                                <button type="button" onclick="changeMonth(-1)" class="w-7 h-7 bg-purple-100 border border-purple-300 rounded text-purple-900 font-black hover:bg-purple-200 transition flex items-center justify-center text-xs" title="Previous Month">
                                    <i class="fa-solid fa-chevron-left"></i>
                                </button>
                                <span id="calendar-month-year" class="text-xs font-black text-purple-900 bg-purple-100 border border-purple-300 px-2.5 py-1 rounded-md min-w-[110px] text-center">
                                    Month Year
                                </span>
                                <button type="button" onclick="changeMonth(1)" class="w-7 h-7 bg-purple-100 border border-purple-300 rounded text-purple-900 font-black hover:bg-purple-200 transition flex items-center justify-center text-xs" title="Next Month">
                                    <i class="fa-solid fa-chevron-right"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Mini Grid Calendar -->
                        <div class="mb-2">
                            <div class="grid grid-cols-7 gap-1 text-center font-black text-xs text-slate-600 mb-2">
                                <span>Su</span><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span>
                            </div>
                            <div id="calendar-grid" class="grid grid-cols-7 gap-1.5">
                                <!-- Populated dynamically via JS -->
                            </div>
                        </div>
                    </div>

                    <!-- Selected Date Quick Info Footer -->
                    <div class="mt-4 pt-3 border-t border-slate-300 flex items-center justify-between text-xs">
                        <span class="font-black text-slate-600">Selected Date: <span id="selected-date-title" class="text-purple-900 font-extrabold">--</span></span>
                        <span class="font-black text-slate-600">Total Qty Sold: <span id="selected-date-total" class="text-purple-700">0</span></span>
                    </div>
                </div>

            </div>

            <!-- Completion Trend Chart -->
            <div class="bg-[#e0dede] rounded-xl p-5 shadow-lg border border-slate-400 mt-2">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h2 class="font-extrabold text-slate-800 text-2xl">Completed Orders</h2>
                        <p class="text-xs text-slate-500 mt-1" id="chart-subtitle">30-day completion trend</p>
                    </div>

                    <div class="flex items-center gap-2 text-xs font-bold text-slate-500">
                        <button type="button" class="period-btn px-3 py-1.5 rounded-md border border-slate-300 bg-purple-200 text-purple-900 shadow-sm transition hover:bg-purple-300" data-period="monthly">Monthly</button>
                        <button type="button" class="period-btn px-3 py-1.5 rounded-md border border-transparent text-slate-500 hover:text-purple-900 transition" data-period="weekly">Weekly</button>
                    </div>
                </div>

                <div class="h-64 flex items-end gap-3 px-2 pt-4 pb-2" id="chart-container">
                    @foreach ($dailyChart as $entry)
                        <div class="flex-1 flex flex-col items-center justify-end h-full chart-bar" data-period="monthly">
                            <div class="w-full flex justify-center items-end h-44">
                                <div class="w-3 rounded-t-md bg-gradient-to-t from-purple-700 to-purple-400 shadow-sm" style="height: {{ max(12, ($entry['count'] / max(1, max(array_column($dailyChart, 'count')))) * 100) }}%"></div>
                            </div>
                            <span class="mt-2 text-[10px] font-bold text-slate-500">{{ $entry['label'] }}</span>
                        </div>
                    @endforeach
                    @foreach ($weeklyChart as $entry)
                        <div class="flex-1 flex flex-col items-center justify-end h-full chart-bar hidden" data-period="weekly">
                            <div class="w-full flex justify-center items-end h-44">
                                <div class="w-6 rounded-t-md bg-gradient-to-t from-purple-700 to-purple-400 shadow-sm" style="height: {{ max(12, ($entry['count'] / max(1, max(array_column($weeklyChart, 'count')))) * 100) }}%"></div>
                            </div>
                            <span class="mt-2 text-[10px] font-bold text-slate-500">{{ $entry['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Status Indicator Panel -->
            <div class="bg-[#e0dede] rounded-xl p-5 shadow-lg border border-slate-400 mt-6">
                <h2 class="font-extrabold text-slate-800 text-sm mb-2 border-b border-slate-300 pb-2 flex items-center gap-2">
                    <i class="fa-solid fa-chart-line text-purple-700"></i> System Operations Status
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs font-bold text-slate-700">
                    <div class="bg-[#dcd8d8] p-3 rounded border border-slate-300 flex justify-between items-center">
                        <span>Database Connection:</span>
                        <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 border border-emerald-300 font-black">Connected (pos_db)</span>
                    </div>
                    <div class="bg-[#dcd8d8] p-3 rounded border border-slate-300 flex justify-between items-center">
                        <span>Queue Algorithm:</span>
                        <span class="px-2 py-0.5 rounded bg-purple-100 text-purple-800 border border-purple-300 font-black">AA-SPT Active</span>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <!-- Script Section -->
    <script>
        // Chart Period Switcher Script
        document.querySelectorAll('.period-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const period = this.getAttribute('data-period');
                
                document.querySelectorAll('.period-btn').forEach(b => {
                    b.classList.remove('bg-purple-200', 'text-purple-900', 'shadow-sm');
                    b.classList.add('text-slate-500');
                });
                this.classList.add('bg-purple-200', 'text-purple-900', 'shadow-sm');
                this.classList.remove('text-slate-500');
                
                document.querySelectorAll('.chart-bar').forEach(bar => {
                    if (bar.getAttribute('data-period') === period) {
                        bar.classList.remove('hidden');
                    } else {
                        bar.classList.add('hidden');
                    }
                });
                
                const subtitle = period === 'monthly' ? '30-day completion trend' : '7-day completion trend';
                document.getElementById('chart-subtitle').textContent = subtitle;
            });
        });

        // Interactive Calendar & Top 5 Lookup Script with Month Navigation
        const itemsByDateData = @json($itemsByDate ?? []);
        let selectedDateKey = null;
        let selectedTopPeriod = 'daily';
        let currentDate = new Date(); // Tracks the currently viewed month/year in the calendar

        function renderCalendar() {
            const grid = document.getElementById('calendar-grid');
            grid.innerHTML = '';

            const year = currentDate.getFullYear();
            const month = currentDate.getMonth();

            // Set Header Title for Month & Year
            const monthNames = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
            document.getElementById('calendar-month-year').textContent = `${monthNames[month]} ${year}`;

            const firstDayIndex = new Date(year, month, 1).getDay();
            const totalDays = new Date(year, month + 1, 0).getDate();

            // Blank spaces for offset
            for (let i = 0; i < firstDayIndex; i++) {
                const emptyCell = document.createElement('div');
                grid.appendChild(emptyCell);
            }

            // Days of the month
            const today = new Date();

            const todayStr =
                today.getFullYear() + '-' +
                String(today.getMonth() + 1).padStart(2, '0') + '-' +
                String(today.getDate()).padStart(2, '0');
                
            let firstValidDateKey = null;

            for (let day = 1; day <= totalDays; day++) {
                const dayStr = String(day).padStart(2, '0');
                const monthStr = String(month + 1).padStart(2, '0');
                const dateKey = `${year}-${monthStr}-${dayStr}`;

                if (!firstValidDateKey) firstValidDateKey = dateKey;

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = "h-9 rounded-lg text-xs font-extrabold flex flex-col items-center justify-center border transition relative ";
                
                const hasOrders = itemsByDateData[dateKey] && itemsByDateData[dateKey].length > 0;

                if (hasOrders) {
                    btn.className += "bg-[#dcd8d8] text-purple-900 border-purple-300 hover:bg-purple-200 shadow-sm";
                } else {
                    btn.className += "bg-slate-200 text-slate-500 border-slate-300 hover:bg-slate-300";
                }

                btn.innerHTML = `<span>${day}</span>`;
                if (hasOrders) {
                    btn.innerHTML += `<span class="w-1 h-1 bg-purple-600 rounded-full mt-0.5"></span>`;
                }

                btn.onclick = () => selectDate(dateKey, itemsByDateData[dateKey] || []);
                grid.appendChild(btn);
            }

            // Default selection: If today's date exists in this month view, select it. Otherwise select the 1st of the month.
            const defaultKey = itemsByDateData[todayStr] ? todayStr : firstValidDateKey;
            selectDate(defaultKey, itemsByDateData[defaultKey] || []);
        }

        function changeMonth(offset) {
            currentDate.setMonth(currentDate.getMonth() + offset);
            renderCalendar();
        }
        
        function getItemsForPeriod(dateKey) {
            const [year, month, day] = dateKey.split('-').map(Number);

            let startDate = new Date(year, month - 1, day);
            let endDate = new Date(year, month - 1, day);

            // Determine selected period
            if (selectedTopPeriod === 'weekly') {
                const dayOfWeek = startDate.getDay();

                // Monday is the first day of the week
                const difference = (dayOfWeek + 6) % 7;

                startDate.setDate(startDate.getDate() - difference);

                endDate = new Date(startDate);
                endDate.setDate(startDate.getDate() + 6);

            } else if (selectedTopPeriod === 'monthly') {
                startDate = new Date(year, month - 1, 1);
                endDate = new Date(year, month, 0);
            }

            // Combine quantities from all dates in the selected period
            const aggregatedItems = {};

            Object.entries(itemsByDateData).forEach(([date, items]) => {
                const [y, m, d] = date.split('-').map(Number);
                const itemDate = new Date(y, m - 1, d);

                if (itemDate >= startDate && itemDate <= endDate) {
                    items.forEach(item => {
                        const name = item.item_name;

                        if (!aggregatedItems[name]) {
                            aggregatedItems[name] = {
                                item_name: name,
                                total_qty: 0
                            };
                        }

                        aggregatedItems[name].total_qty += parseInt(item.total_qty) || 0;
                    });
                }
            });

            return {
                items: Object.values(aggregatedItems),
                startDate,
                endDate
            };
        }

        function formatLocalDate(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');

            return `${year}-${month}-${day}`;
        }

        function renderTopItems() {
            if (!selectedDateKey) return;

            const result = getItemsForPeriod(selectedDateKey);
            const items = result.items;

            const tbody = document.getElementById('top-items-tbody');
            tbody.innerHTML = '';

            // Update period label
            if (selectedTopPeriod === 'daily') {
                document.getElementById('top-date-label').textContent = selectedDateKey;

            } else if (selectedTopPeriod === 'weekly') {
                document.getElementById('top-date-label').textContent =
                    `${formatLocalDate(result.startDate)} - ${formatLocalDate(result.endDate)}`;

            } else {
                document.getElementById('top-date-label').textContent =
                    result.startDate.toLocaleDateString('en-US', {
                        month: 'long',
                        year: 'numeric'
                    });
            }

            let totalQty = 0;

            if (items.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="2" class="py-4 text-center text-slate-500 font-medium">
                            No order items recorded for this period.
                        </td>
                    </tr>
                `;
            } else {
                let filteredItems = [...items];

                // Apply minimum quantity only if there are more than 5 items
                if (items.length > 5) {
                    filteredItems = filteredItems.filter(
                        entry => parseInt(entry.total_qty) >= 2
                    );
                }

                // Sort by quantity and display top 5
                const sortedItems = filteredItems
                    .sort((a, b) => b.total_qty - a.total_qty)
                    .slice(0, 5);

                sortedItems.forEach(entry => {
                    const qty = parseInt(entry.total_qty);
                    totalQty += qty;

                    const tr = document.createElement('tr');
                    tr.className = "hover:bg-[#dcd8d8]/55 transition";

                    tr.innerHTML = `
                        <td class="py-3 px-3 flex items-center gap-2">
                            <div class="w-2 h-2 rounded-full bg-purple-600"></div>
                            ${entry.item_name}
                        </td>
                        <td class="py-3 px-3 text-right font-black text-purple-900">
                            ${qty}
                        </td>
                    `;

                    tbody.appendChild(tr);
                });
            }

            document.getElementById('selected-date-total').textContent = totalQty;
        }


        function selectDate(dateKey, items) {
            selectedDateKey = dateKey;

            document.getElementById('selected-date-title').textContent = dateKey;

            renderTopItems();
        }

        // Initialize calendar on load
        document.addEventListener('DOMContentLoaded', function () {
            renderCalendar();
        });
        
        document.querySelectorAll('.top-period-btn').forEach(btn => {
            btn.addEventListener('click', function() {

                selectedTopPeriod = this.dataset.topPeriod;

                // Update active button appearance
                document.querySelectorAll('.top-period-btn').forEach(button => {
                    button.classList.remove(
                        'bg-purple-200',
                        'text-purple-900'
                    );

                    button.classList.add(
                        'bg-purple-100',
                        'text-purple-800'
                    );
                });

                this.classList.remove(
                    'bg-purple-100',
                    'text-purple-800'
                );

                this.classList.add(
                    'bg-purple-200',
                    'text-purple-900'
                );

                // Refresh rankings using the currently selected date
                renderTopItems();
            });
        });
        

    </script>
</body>
</html>