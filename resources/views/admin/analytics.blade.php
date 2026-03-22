@extends('layouts.admin')

@section('title', 'Analytics - HMS Platform')

@section('content')
<div class="px-8 py-8 lg:px-10 lg:py-10 w-full relative">
    {{-- Background pattern --}}
    <div class="fixed inset-0 pointer-events-none z-0"
         style="background-image: url('{{ asset('images/hexagon-pattern.png') }}');
                background-repeat: repeat;
                background-size: 750px;
                opacity: 0.085;"></div>

    <div class="w-full relative z-10">

        {{-- Header --}}
        <div class="mb-8 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <h1 class="font-sans text-4xl font-semibold text-theme-text-primary mb-2" style="letter-spacing: -0.03em; line-height: 1.1">Analytics</h1>
                <p class="text-sm text-theme-text-muted">System-wide data insights across all booking activity.</p>
            </div>

            {{-- Period Selector --}}
            <div id="period-tabs" class="flex bg-theme-surface border border-theme-border rounded-2xl p-1 gap-1 shadow-sm self-start sm:self-auto">
                @foreach(['day' => 'Day', 'week' => 'Week', 'month' => 'Month', 'year' => 'Year'] as $key => $label)
                <button
                    data-period="{{ $key }}"
                    onclick="setPeriod('{{ $key }}')"
                    class="period-btn px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-widest transition-all duration-200
                           {{ $key === 'week' ? 'bg-accent-gradient text-white shadow-btn-primary' : 'text-theme-text-muted hover:text-charcoal hover:bg-theme-accent-subtle' }}">
                    {{ $label }}
                </button>
                @endforeach
            </div>

            {{-- Download Button --}}
            <a id="download-csv"
               href="{{ route('admin.analytics.export', ['period' => 'week']) }}"
               class="flex items-center gap-2 px-5 py-2.5 bg-theme-surface border border-theme-border rounded-xl text-xs font-bold uppercase tracking-widest text-theme-text-muted hover:text-amber hover:border-amber transition-all duration-200 shadow-sm group">
                <svg class="w-4 h-4 text-theme-text-muted group-hover:text-amber transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
                <span>Download CSV</span>
            </a>
        </div>

        {{-- KPI Cards --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            @php
            $kpis = [
                ['id' => 'kpi-bookings',    'label' => 'Total Bookings',  'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                ['id' => 'kpi-fines',       'label' => 'Fines Collected', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                ['id' => 'kpi-members',     'label' => 'New Members',     'icon' => 'M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z'],
                ['id' => 'kpi-approval',    'label' => 'Approval Rate',   'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
            ];
            @endphp
            @foreach($kpis as $kpi)
            <div class="bg-theme-surface rounded-2xl p-5 border border-theme-border hover:border-amber shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden flex flex-col">
                <div class="absolute right-0 top-0 w-24 h-24 bg-theme-bg rounded-full blur-2xl -mr-8 -mt-8 pointer-events-none"></div>
                <div class="flex justify-between items-start mb-4">
                    <div class="w-10 h-10 bg-theme-bg rounded-xl flex items-center justify-center text-theme-text-muted group-hover:bg-amber group-hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $kpi['icon'] }}"></path></svg>
                    </div>
                    <span id="{{ $kpi['id'] }}" class="text-2xl font-bold text-theme-text-primary group-hover:text-amber transition-colors">—</span>
                </div>
                <h3 class="text-xs font-semibold text-theme-text-muted uppercase tracking-wider">{{ $kpi['label'] }}</h3>
            </div>
            @endforeach
        </div>

        {{-- Charts row --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

            {{-- Booking Volume chart (line) --}}
            <div class="lg:col-span-2 bg-theme-surface rounded-[1.25rem] p-7 border border-theme-border shadow-sm flex flex-col">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="font-sans text-xl font-bold text-theme-text-primary tracking-tight mb-0.5">Booking Volume</h2>
                        <p id="volume-subtitle" class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">7-Day Rolling</p>
                    </div>
                    <div class="flex gap-4">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 bg-[#854d0e]/40 rounded-md shadow-sm"></span>
                            <span class="text-[10px] font-semibold text-[#854d0e]/80 uppercase tracking-widest">Books</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 bg-amber rounded-md shadow-sm"></span>
                            <span class="text-[10px] font-semibold text-amber uppercase tracking-widest">Tables</span>
                        </div>
                    </div>
                </div>
                <div class="relative w-full" style="height: 280px;">
                    <canvas id="volumeChart"></canvas>
                    <div id="volumeLoader" class="absolute inset-0 flex items-center justify-center">
                        <div class="w-7 h-7 border-2 border-amber border-t-transparent rounded-full animate-spin"></div>
                    </div>
                </div>
            </div>

            {{-- Status Distribution chart (doughnut) --}}
            <div class="bg-theme-surface rounded-[1.25rem] p-7 border border-theme-border shadow-sm flex flex-col">
                <div class="mb-6">
                    <h2 class="font-sans text-xl font-bold text-theme-text-primary tracking-tight mb-0.5">Request Status</h2>
                    <p class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">Distribution</p>
                </div>
                <div class="flex-1 flex flex-col items-center justify-center">
                    <div class="relative mx-auto" style="width: 220px; height: 220px;">
                        <canvas id="statusChart"></canvas>
                        <div id="statusLoader" class="absolute inset-0 flex items-center justify-center">
                            <div class="w-7 h-7 border-2 border-amber border-t-transparent rounded-full animate-spin"></div>
                        </div>
                    </div>
                </div>
                {{-- Legend --}}
                <div id="status-legend" class="mt-4 grid grid-cols-2 gap-x-3 gap-y-2"></div>
            </div>
        </div>

        {{-- Second row: type breakdown + top members --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Booking type split (horizontal bar) --}}
            <div class="bg-theme-surface rounded-[1.25rem] p-7 border border-theme-border shadow-sm flex flex-col">
                <div class="mb-6">
                    <h2 class="font-sans text-xl font-bold text-theme-text-primary tracking-tight mb-0.5">Booking Type</h2>
                    <p class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">Books vs Tables</p>
                </div>
                <div class="flex-1 min-h-[200px] flex flex-col justify-center gap-5 relative">
                    {{-- Books bar --}}
                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <span class="text-[10px] font-semibold text-[#854d0e]/80 uppercase tracking-widest">Books</span>
                            <span id="type-books-count" class="text-sm font-bold text-theme-text-primary">—</span>
                        </div>
                        <div class="w-full h-3 bg-theme-bg rounded-full overflow-hidden">
                            <div id="type-books-bar" class="h-full bg-[#854d0e]/40 rounded-full transition-all duration-700" style="width:0%"></div>
                        </div>
                    </div>
                    {{-- Tables bar --}}
                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <span class="text-[10px] font-semibold text-amber uppercase tracking-widest">Tables</span>
                            <span id="type-tables-count" class="text-sm font-bold text-theme-text-primary">—</span>
                        </div>
                        <div class="w-full h-3 bg-theme-bg rounded-full overflow-hidden">
                            <div id="type-tables-bar" class="h-full bg-amber rounded-full transition-all duration-700" style="width:0%"></div>
                        </div>
                    </div>
                    <div id="typeLoader" class="absolute inset-0 flex items-center justify-center">
                        <div class="w-7 h-7 border-2 border-amber border-t-transparent rounded-full animate-spin"></div>
                    </div>
                </div>
            </div>

            {{-- Top Members table --}}
            <div class="lg:col-span-2 bg-theme-surface rounded-[1.25rem] p-7 border border-theme-border shadow-sm flex flex-col">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="font-sans text-xl font-bold text-theme-text-primary tracking-tight mb-0.5">Top Members</h2>
                        <p class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">By Booking Count in Period</p>
                    </div>
                </div>
                <div class="flex-1 relative overflow-hidden">
                    <div id="membersLoader" class="absolute inset-0 flex items-center justify-center z-10">
                        <div class="w-7 h-7 border-2 border-amber border-t-transparent rounded-full animate-spin"></div>
                    </div>
                    <div id="top-members-table" class="divide-y divide-theme-border"></div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const ANALYTICS_URL = '{{ route("admin.analytics.data") }}';
const EXPORT_URL = '{{ route("admin.analytics.export") }}';
let volumeChart = null;
let statusChart = null;
let currentPeriod = 'week';

const STATUS_COLORS = {
    pending:  { bg: 'rgba(251, 191, 36, 0.85)',  border: '#F59E0B' },
    approved: { bg: 'rgba(52, 211, 153, 0.85)',  border: '#10B981' },
    out:      { bg: 'rgba(96, 165, 250, 0.85)',  border: '#3B82F6' },
    returned: { bg: 'rgba(167, 139, 250, 0.85)', border: '#8B5CF6' },
    rejected: { bg: 'rgba(248, 113, 113, 0.85)', border: '#EF4444' },
};

const STATUS_LABELS = {
    pending: 'Pending', approved: 'Approved', out: 'Out', returned: 'Returned', rejected: 'Rejected'
};

const PERIOD_SUBTITLES = {
    day:   'Last 24 Hours',
    week:  '7-Day Rolling',
    month: '30-Day Rolling',
    year:  '12-Month Rolling',
};

function setPeriod(period) {
    currentPeriod = period;
    // Update tab styles
    document.querySelectorAll('.period-btn').forEach(btn => {
        const isActive = btn.dataset.period === period;
        btn.className = btn.className
            .replace(/bg-accent-gradient text-white shadow-btn-primary|text-theme-text-muted hover:text-charcoal hover:bg-theme-accent-subtle/g, '').trim();
        btn.classList.add(...(isActive
            ? ['bg-accent-gradient', 'text-white', 'shadow-btn-primary']
            : ['text-theme-text-muted', 'hover:text-charcoal', 'hover:bg-theme-accent-subtle']));
    });

    // Update download link
    const downloadBtn = document.getElementById('download-csv');
    if (downloadBtn) {
        downloadBtn.href = `${EXPORT_URL}?period=${period}`;
    }

    loadData(period);
}

function showLoaders() {
    ['volumeLoader','statusLoader','typeLoader','membersLoader'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.style.display = 'flex';
    });
}
function hideLoaders() {
    ['volumeLoader','statusLoader','typeLoader','membersLoader'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.style.display = 'none';
    });
}

async function loadData(period) {
    showLoaders();
    try {
        const res = await fetch(`${ANALYTICS_URL}?period=${period}`);
        const data = await res.json();
        renderKPIs(data.kpi);
        renderVolumeChart(data.chart, period);
        renderStatusChart(data.status);
        renderTypeBreakdown(data.type_breakdown);
        renderTopMembers(data.top_members);
    } catch (e) {
        console.error('Analytics fetch error:', e);
    } finally {
        hideLoaders();
    }
}

function renderKPIs(kpi) {
    document.getElementById('kpi-bookings').textContent = kpi.total_bookings;
    document.getElementById('kpi-fines').textContent    = 'Rs. ' + Number(kpi.fines_collected).toLocaleString();
    document.getElementById('kpi-members').textContent  = kpi.new_members;
    document.getElementById('kpi-approval').textContent = kpi.approval_rate + '%';
}

function renderVolumeChart(chart, period) {
    document.getElementById('volume-subtitle').textContent = PERIOD_SUBTITLES[period] || '';

    const ctx = document.getElementById('volumeChart').getContext('2d');
    if (volumeChart) volumeChart.destroy();

    volumeChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: chart.labels,
            datasets: [
                {
                    label: 'Books',
                    data: chart.books,
                    backgroundColor: 'rgba(133, 77, 14, 0.3)',
                    borderColor: 'rgba(133, 77, 14, 0.7)',
                    borderWidth: 2,
                    borderRadius: 6,
                    borderSkipped: false,
                },
                {
                    label: 'Tables',
                    data: chart.tables,
                    backgroundColor: 'rgba(255, 193, 7, 0.75)',
                    borderColor: '#F59E0B',
                    borderWidth: 2,
                    borderRadius: 6,
                    borderSkipped: false,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1a1a1a',
                    titleColor: '#FFC107',
                    bodyColor: '#fff',
                    padding: 12,
                    cornerRadius: 10,
                    titleFont: { weight: 'bold', size: 11 },
                    bodyFont: { size: 11 },
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: '#8B7355', font: { size: 10, weight: 'semibold' }, maxRotation: 45 },
                },
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(245, 230, 195, 0.6)' },
                    ticks: { color: '#8B7355', font: { size: 10 }, precision: 0 },
                }
            }
        }
    });
}

function renderStatusChart(status) {
    const ctx = document.getElementById('statusChart').getContext('2d');
    if (statusChart) statusChart.destroy();

    const bgs     = status.labels.map(l => STATUS_COLORS[l]?.bg     ?? '#ccc');
    const borders = status.labels.map(l => STATUS_COLORS[l]?.border ?? '#999');

    statusChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: status.labels.map(l => STATUS_LABELS[l] ?? l),
            datasets: [{
                data: status.data,
                backgroundColor: bgs,
                borderColor: borders,
                borderWidth: 2,
                hoverOffset: 8,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1a1a1a',
                    titleColor: '#FFC107',
                    bodyColor: '#fff',
                    padding: 10,
                    cornerRadius: 10,
                }
            }
        }
    });

    // Render custom legend
    const total = status.data.reduce((a, b) => a + b, 0);
    const legend = document.getElementById('status-legend');
    legend.innerHTML = status.labels.map((l, i) => {
        const pct = total > 0 ? Math.round(status.data[i] / total * 100) : 0;
        return `
        <div class="flex items-center gap-1.5">
            <span class="w-2.5 h-2.5 rounded-sm shrink-0" style="background:${bgs[i]}"></span>
            <span class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-wide">${STATUS_LABELS[l] ?? l}</span>
            <span class="ml-auto text-[10px] font-bold text-theme-text-primary">${status.data[i]} <span class="text-theme-text-muted font-medium">(${pct}%)</span></span>
        </div>`;
    }).join('');
}

function renderTypeBreakdown(typeData) {
    const books  = typeData.books;
    const tables = typeData.tables;
    const total  = books + tables;

    document.getElementById('type-books-count').textContent  = books;
    document.getElementById('type-tables-count').textContent = tables;

    const booksW  = total > 0 ? Math.round(books  / total * 100) : 0;
    const tablesW = total > 0 ? Math.round(tables / total * 100) : 0;

    setTimeout(() => {
        document.getElementById('type-books-bar').style.width  = booksW  + '%';
        document.getElementById('type-tables-bar').style.width = tablesW + '%';
    }, 50);
}

function renderTopMembers(members) {
    const container = document.getElementById('top-members-table');
    if (!members || members.length === 0) {
        container.innerHTML = '<p class="text-sm text-theme-text-muted italic py-4">No member activity in this period.</p>';
        return;
    }
    container.innerHTML = members.map((m, i) => `
    <div class="flex items-center gap-4 py-3 hover:bg-theme-accent-subtle px-3 rounded-xl -mx-3 transition-colors cursor-default">
        <div class="w-7 h-7 rounded-full bg-theme-bg border border-theme-border flex items-center justify-center text-[10px] font-bold text-theme-text-muted shrink-0">
            ${i + 1}
        </div>
        <div class="w-9 h-9 rounded-xl overflow-hidden border border-theme-border shrink-0">
            <img src="${m.avatar_url}" class="w-full h-full object-cover grayscale hover:grayscale-0 transition-all duration-300" alt="">
        </div>
        <div class="flex-1 min-w-0">
            <div class="text-sm font-semibold text-theme-text-secondary truncate">${m.name}</div>
            <div class="text-[10px] text-theme-text-muted uppercase font-semibold tracking-wider truncate">${m.email}</div>
        </div>
        <div class="text-right shrink-0">
            <div class="text-base font-bold text-theme-text-primary">${m.bookings_count}</div>
            <div class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">Bookings</div>
        </div>
    </div>`).join('');
}

// Init
document.addEventListener('DOMContentLoaded', () => loadData('week'));

// Debounced ResizeObserver to prevent Chart.js resize thrashing at non-100% zoom
function setupResizeObserver() {
    if (window._chartResizeObserver) window._chartResizeObserver.disconnect();
    window._chartResizeObserver = new ResizeObserver(() => {
        clearTimeout(window._chartResizeTimer);
        window._chartResizeTimer = setTimeout(() => {
            if (volumeChart) volumeChart.resize();
            if (statusChart) statusChart.resize();
        }, 100);
    });
    const chartWrapper = document.querySelector('.lg\\:col-span-2');
    if (chartWrapper) window._chartResizeObserver.observe(chartWrapper);
}
document.addEventListener('DOMContentLoaded', setupResizeObserver);
</script>
@endpush
