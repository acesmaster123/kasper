@extends('layouts.app')

@section('content')
<div class="statistics-container">
    <!-- Header -->
    <div class="stats-header">
        <div class="container">
            <div class="header-content">
                <div class="header-main">
                    <h1 class="stats-title">
                        <i class="fas fa-chart-bar"></i>Hospital Statistics Dashboard
                    </h1>
                    <p class="stats-subtitle">
                        Comprehensive analysis of patient queue data
                    </p>
                </div>
                <div class="header-actions">
                    <div class="time-display">
                        <i class="fas fa-clock"></i>
                        <span id="currentTime"></span>
                    </div>
                    <button class="btn btn-light refresh-btn" onclick="window.location.reload()">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <!-- Period Info -->
        <div class="period-info-card">
            <div class="period-content">
                <div class="period-main">
                    <h4><i class="fas fa-calendar-alt"></i> Reporting Period</h4>
                    <div class="period-details">
                        <div class="period-item">
                            <span class="period-label">Period:</span>
                            <span class="period-value">{{ $periodLabel ?? 'Monthly' }}</span>
                        </div>
                        <div class="period-item">
                            <span class="period-label">Date Range:</span>
                            <span class="period-value">
                                {{ date('F d, Y', strtotime($startDate ?? 'now')) }} to {{ date('F d, Y', strtotime($endDate ?? 'now')) }}
                            </span>
                        </div>
                        <div class="period-item">
                            <span class="period-label">Days:</span>
                            <span class="period-value">{{ $daysInPeriod ?? '30' }} days</span>
                        </div>
                    </div>
                </div>
                <div class="period-badge">
                    <span class="badge">{{ ucfirst($range) ?? 'Monthly' }}</span>
                </div>
            </div>
        </div>

        <!-- Control Panel -->
        <div class="control-section">
            <div class="control-grid">
                <!-- Filter Panel -->
                <div class="control-panel">
                    <div class="control-header">
                        <i class="fas fa-filter"></i>
                        <h4>Filter Statistics</h4>
                    </div>
                    <div class="control-body">
                        <div class="period-buttons">
                            <a href="/statistics?range=monthly&date={{ $selectedDate ?? '' }}" 
                               class="period-btn {{ $range=='monthly'?'active':'' }}">
                                <i class="fas fa-calendar-alt"></i>
                                <span>Monthly</span>
                            </a>
                            <a href="/statistics?range=quarterly&date={{ $selectedDate ?? '' }}" 
                               class="period-btn {{ $range=='quarterly'?'active':'' }}">
                                <i class="fas fa-calendar"></i>
                                <span>Quarterly</span>
                            </a>
                            <a href="/statistics?range=semi&date={{ $selectedDate ?? '' }}" 
                               class="period-btn {{ $range=='semi'?'active':'' }}">
                                <i class="fas fa-calendar-week"></i>
                                <span>Half-Year</span>
                            </a>
                            <a href="/statistics?range=annual&date={{ $selectedDate ?? '' }}" 
                               class="period-btn {{ $range=='annual'?'active':'' }}">
                                <i class="fas fa-calendar-year"></i>
                                <span>Annual</span>
                            </a>
                        </div>
                        
                        <!-- Date Selection -->
                        <div class="date-selector">
                            <label class="form-label">
                                <i class="fas fa-calendar-check"></i>
                                <span>Select Period</span>
                            </label>
                            <div class="date-input-group">
                                @if($range == 'annual')
                                    <input type="number" 
                                           id="periodSelect" 
                                           class="form-control" 
                                           min="2020" 
                                           max="2030"
                                           value="{{ Carbon\Carbon::parse($startDate)->format('Y') }}"
                                           onchange="updateYear(this.value)">
                                @else
                                    <input type="month" 
                                           id="periodSelect" 
                                           class="form-control" 
                                           value="{{ Carbon\Carbon::parse($startDate)->format('Y-m') }}"
                                           onchange="updatePeriod(this.value)">
                                @endif
                                <button class="btn btn-outline" onclick="goToCurrentPeriod()" title="Current Period">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Report Panel -->
                <div class="report-panel">
                    <div class="report-header">
                        <i class="fas fa-file-export"></i>
                        <h4>Export Reports</h4>
                    </div>
                    <div class="report-body">
                        <div class="export-options">
                            <button class="btn btn-primary export-btn" onclick="printReport()">
                                <i class="fas fa-print"></i>
                                <span>Print Report</span>
                            </button>
                            <a href="{{ route('statistics.export') }}?range={{ $range }}&date={{ $selectedDate }}" 
                               class="btn btn-success export-btn">
                                <i class="fas fa-file-excel"></i>
                                <span>Export Excel</span>
                            </a>
                        </div>
                        
                        <!-- Print Options -->
                        <div class="print-options">
                            <label class="form-label">
                                <i class="fas fa-cog"></i>
                                <span>Report Format</span>
                            </label>
                            <select id="printFormat" class="form-select">
                                <option value="summary">Summary Report</option>
                                <option value="detailed">Detailed Report</option>
                                <option value="charts">Charts Only</option>
                                <option value="table">Table Only</option>
                            </select>
                        </div>
                        
                        <!-- Report Summary -->
                        <div class="report-summary">
                            <div class="summary-item">
                                <i class="fas fa-users"></i>
                                <div>
                                    <span class="summary-value">{{ $stats['total_patients'] ?? 0 }}</span>
                                    <span class="summary-label">Total Patients</span>
                                </div>
                            </div>
                            <div class="summary-item">
                                <i class="fas fa-check-circle"></i>
                                <div>
                                    <span class="summary-value">{{ $stats['served_patients'] ?? 0 }}</span>
                                    <span class="summary-label">Served</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="summary-grid">
            <div class="summary-card">
                <div class="summary-icon patients">
                    <i class="fas fa-users"></i>
                </div>
                <div class="summary-content">
                    <h3>{{ $stats['total_patients'] ?? 0 }}</h3>
                    <p>Total Patients</p>
                    <div class="summary-details">
                        <span class="detail-served">{{ $stats['served_patients'] ?? 0 }} served</span>
                        <span class="detail-waiting">{{ $stats['waiting_patients'] ?? 0 }} waiting</span>
                    </div>
                </div>
            </div>
            
            <div class="summary-card">
                <div class="summary-icon daily">
                    <i class="fas fa-calendar-day"></i>
                </div>
                <div class="summary-content">
                    <h3>{{ $stats['average_daily'] ?? 0 }}</h3>
                    <p>Average Daily</p>
                    <div class="summary-details">
                        <span class="detail-days">{{ $stats['days_in_period'] ?? 0 }} days</span>
                    </div>
                </div>
            </div>
            
            <div class="summary-card">
                <div class="summary-icon rate">
                    <i class="fas fa-percentage"></i>
                </div>
                <div class="summary-content">
                    <h3>{{ $stats['service_rate'] ?? 0 }}%</h3>
                    <p>Service Rate</p>
                    <div class="summary-details">
                        <span class="detail-success">{{ $stats['served_patients'] ?? 0 }}/{{ $stats['total_patients'] ?? 0 }}</span>
                    </div>
                </div>
            </div>
            
            <div class="summary-card">
                <div class="summary-icon unique">
                    <i class="fas fa-user-check"></i>
                </div>
                <div class="summary-content">
                    <h3>{{ $stats['unique_patients'] ?? 0 }}</h3>
                    <p>Unique Patients</p>
                    <div class="summary-details">
                        <span class="detail-peak">{{ $peakAnalysis['busiest_day'] ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="charts-section">
            <div class="chart-main">
                <div class="chart-card">
                    <div class="chart-header">
                        <div class="chart-title">
                            <i class="fas fa-chart-bar"></i>
                            <h4>Department Patient Distribution</h4>
                        </div>
                        <div class="chart-controls">
                            <button class="btn btn-outline chart-btn" onclick="toggleChartType()" title="Toggle Chart Type">
                                <i class="fas fa-exchange-alt"></i>
                            </button>
                            <button class="btn btn-outline chart-btn" onclick="downloadChart('deptChart')" title="Download Chart">
                                <i class="fas fa-download"></i>
                            </button>
                            <button class="btn btn-outline chart-btn" onclick="zoomChart('deptChart', 'in')" title="Zoom In">
                                <i class="fas fa-search-plus"></i>
                            </button>
                            <button class="btn btn-outline chart-btn" onclick="zoomChart('deptChart', 'out')" title="Zoom Out">
                                <i class="fas fa-search-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="chart-body chart-large">
                        <canvas id="deptChart"></canvas>
                    </div>
                </div>
            </div>
            
            <div class="chart-sidebar">
                <div class="chart-card">
                    <div class="chart-header">
                        <div class="chart-title">
                            <i class="fas fa-chart-pie"></i>
                            <h4>Service Status</h4>
                        </div>
                    </div>
                    <div class="chart-body chart-medium">
                        <canvas id="pieChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table Section -->
        <div class="table-section">
            <div class="table-card">
                <div class="table-header">
                    <div class="table-title">
                        <i class="fas fa-table"></i>
                        <h4>Department Statistics</h4>
                        <span class="table-badge">{{ $periodLabel ?? 'Monthly' }}</span>
                    </div>
                    <div class="table-actions">
                        <button class="btn btn-outline table-btn" onclick="exportTable()" title="Export Table">
                            <i class="fas fa-download"></i>
                            <span>Export</span>
                        </button>
                        <button class="btn btn-outline table-btn" onclick="printTable()" title="Print Table">
                            <i class="fas fa-print"></i>
                            <span>Print</span>
                        </button>
                    </div>
                </div>
                <div class="table-body">
                    <div class="table-responsive">
                        <table class="modern-table" id="statsTable">
                            <thead>
                                <tr>
                                    <th width="5%">#</th>
                                    <th width="20%">Department</th>
                                    <th width="12%" class="text-center">Total</th>
                                    <th width="12%" class="text-center">Served</th>
                                    <th width="12%" class="text-center">Waiting</th>
                                    <th width="12%" class="text-center">Service Rate</th>
                                    <th width="15%" class="text-center">Avg. Daily</th>
                                    <th width="12%" class="text-center">Trend</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tableStats as $index => $row)
                                @php
                                    $serviceRate = $row->total > 0 ? round(($row->served / $row->total) * 100, 1) : 0;
                                    $trend = $row->trend ?? 'stable';
                                    $trendIcons = [
                                        'up' => 'fas fa-arrow-up',
                                        'down' => 'fas fa-arrow-down',
                                        'stable' => 'fas fa-minus',
                                        'new' => 'fas fa-star'
                                    ];
                                    $trendColors = [
                                        'up' => '#40c057',
                                        'down' => '#fa5252',
                                        'stable' => '#ff922b',
                                        'new' => '#2c7be5'
                                    ];
                                    $trendText = [
                                        'up' => 'Increasing',
                                        'down' => 'Decreasing',
                                        'stable' => 'Stable',
                                        'new' => 'New'
                                    ];
                                @endphp
                                <tr>
                                    <td class="row-number">{{ $index + 1 }}</td>
                                    <td>
                                        <div class="department-cell">
                                            <i class="fas fa-clinic-medical"></i>
                                            <span>{{ $row->department }}</span>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="data-badge total">{{ $row->total }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="data-badge served">{{ $row->served }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="data-badge waiting">{{ $row->waiting }}</span>
                                    </td>
                                    <td class="text-center">
                                        <div class="progress-container">
                                            <div class="progress-bar" style="width: {{ $serviceRate }}%">
                                                <span class="progress-text">{{ $serviceRate }}%</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="avg-daily">{{ round($row->daily_avg, 1) }}</span>
                                    </td>
                                    <td class="text-center">
                                        <div class="trend-indicator">
                                            <i class="{{ $trendIcons[$trend] ?? 'fas fa-minus' }}" 
                                               style="color: {{ $trendColors[$trend] ?? '#ff922b' }}"></i>
                                            <span class="trend-text">{{ $trendText[$trend] ?? 'Stable' }}</span>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="table-footer">
                                    <td colspan="2" class="text-end"><strong>Total:</strong></td>
                                    <td class="text-center">
                                        <strong class="total-value">{{ $stats['total_patients'] ?? 0 }}</strong>
                                    </td>
                                    <td class="text-center">
                                        <strong class="served-value">{{ $stats['served_patients'] ?? 0 }}</strong>
                                    </td>
                                    <td class="text-center">
                                        <strong class="waiting-value">{{ $stats['waiting_patients'] ?? 0 }}</strong>
                                    </td>
                                    <td class="text-center">
                                        <strong class="rate-value">{{ $stats['service_rate'] ?? 0 }}%</strong>
                                    </td>
                                    <td class="text-center">
                                        <strong class="avg-value">{{ $stats['average_daily'] ?? 0 }}</strong>
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Time Series Chart -->
        <div class="trend-section">
            <div class="chart-card">
                <div class="chart-header">
                    <div class="chart-title">
                        <i class="fas fa-chart-line"></i>
                        <h4>Patient Trends Over Time</h4>
                    </div>
                    <div class="chart-controls">
                        <button class="btn btn-outline chart-btn" onclick="downloadChart('trendChart')" title="Download Chart">
                            <i class="fas fa-download"></i>
                        </button>
                        <button class="btn btn-outline chart-btn" onclick="zoomChart('trendChart', 'in')" title="Zoom In">
                            <i class="fas fa-search-plus"></i>
                        </button>
                        <button class="btn btn-outline chart-btn" onclick="zoomChart('trendChart', 'out')" title="Zoom Out">
                            <i class="fas fa-search-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="chart-body chart-xlarge">
                    <canvas id="trendChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Print Template (unchanged) -->
<div id="printTemplate" style="display: none;">
    <div class="print-header">
        <h2>Tibungco Doctors Hospital</h2>
        <h3>Queue Statistics Report</h3>
        <div class="print-meta">
            <div>Period: {{ $periodLabel ?? 'Monthly' }} ({{ $selectedDate ?? date('F Y') }})</div>
            <div>Date Range: {{ date('F d, Y', strtotime($startDate ?? 'now')) }} to {{ date('F d, Y', strtotime($endDate ?? 'now')) }}</div>
            <div>Generated: {{ date('F d, Y h:i A') }}</div>
            <div>Report ID: STAT-{{ date('Ymd-His') }}</div>
        </div>
    </div>
    
    <div class="print-summary">
        <h4>Summary Statistics</h4>
        <table>
            <tr>
                <td>Total Patients:</td>
                <td><strong>{{ $stats['total_patients'] ?? 0 }}</strong></td>
            </tr>
            <tr>
                <td>Served Patients:</td>
                <td><strong>{{ $stats['served_patients'] ?? 0 }}</strong></td>
            </tr>
            <tr>
                <td>Waiting Patients:</td>
                <td><strong>{{ $stats['waiting_patients'] ?? 0 }}</strong></td>
            </tr>
            <tr>
                <td>Service Rate:</td>
                <td><strong>{{ $stats['service_rate'] ?? 0 }}%</strong></td>
            </tr>
            <tr>
                <td>Average Daily:</td>
                <td><strong>{{ $stats['average_daily'] ?? 0 }}</strong></td>
            </tr>
            <tr>
                <td>Unique Patients:</td>
                <td><strong>{{ $stats['unique_patients'] ?? 0 }}</strong></td>
            </tr>
            <tr>
                <td>Days in Period:</td>
                <td><strong>{{ $stats['days_in_period'] ?? 0 }}</strong></td>
            </tr>
        </table>
    </div>
    
    <div class="print-table">
        <h4>Department Statistics</h4>
        <table>
            <thead>
                <tr>
                    <th>Department</th>
                    <th>Total</th>
                    <th>Served</th>
                    <th>Waiting</th>
                    <th>Service Rate</th>
                    <th>Avg. Daily</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tableStats as $row)
                @php
                    $serviceRate = $row->total > 0 ? round(($row->served / $row->total) * 100, 1) : 0;
                @endphp
                <tr>
                    <td>{{ $row->department }}</td>
                    <td>{{ $row->total }}</td>
                    <td>{{ $row->served }}</td>
                    <td>{{ $row->waiting }}</td>
                    <td>{{ $serviceRate }}%</td>
                    <td>{{ round($row->daily_avg, 1) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th>Total</th>
                    <th>{{ $stats['total_patients'] ?? 0 }}</th>
                    <th>{{ $stats['served_patients'] ?? 0 }}</th>
                    <th>{{ $stats['waiting_patients'] ?? 0 }}</th>
                    <th>{{ $stats['service_rate'] ?? 0 }}%</th>
                    <th>{{ $stats['average_daily'] ?? 0 }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
    
    <div class="print-footer">
        <p>Confidential - For Internal Use Only</p>
        <p>Tibungco Doctors Hospital Queue Management System</p>
        <p>Note: Statistics include both served and waiting patients</p>
    </div>
</div>

<style>
    :root {
        --primary-blue: #2c7be5;
        --primary-light: #4dabf7;
        --primary-dark: #1864ab;
        --secondary-blue: #e7f5ff;
        --accent-green: #40c057;
        --accent-orange: #ff922b;
        --accent-red: #fa5252;
        --text-primary: #2c3e50;
        --text-secondary: #6c757d;
        --text-light: #868e96;
        --bg-white: #ffffff;
        --bg-light: #f8f9fa;
        --bg-lighter: #f1f3f5;
        --border-light: #dee2e6;
        --border-lighter: #e9ecef;
        --shadow-sm: 0 1px 3px rgba(0,0,0,0.12);
        --shadow-md: 0 4px 6px rgba(0,0,0,0.1);
        --shadow-lg: 0 10px 25px rgba(0,0,0,0.1);
        --radius-sm: 8px;
        --radius-md: 12px;
        --radius-lg: 16px;
    }

    .statistics-container {
        background: linear-gradient(135deg, #f8fafc 0%, #e7f5ff 100%);
        min-height: 100vh;
        padding-bottom: 3rem;
    }

    .stats-header {
        background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-dark) 100%);
        color: white;
        padding: 2rem 0;
        margin-bottom: 2rem;
        box-shadow: var(--shadow-md);
    }

    .header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1.5rem;
    }

    .header-main {
        flex: 1;
        min-width: 300px;
    }

    .stats-title {
        font-size: 2rem;
        font-weight: 700;
        margin: 0;
        color: white;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .stats-subtitle {
        font-size: 1rem;
        opacity: 0.9;
        margin: 0.5rem 0 0;
        color: rgba(255, 255, 255, 0.9);
    }

    .header-actions {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .time-display {
        background: rgba(255, 255, 255, 0.1);
        padding: 0.75rem 1.25rem;
        border-radius: var(--radius-sm);
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        min-width: 200px;
    }

    .refresh-btn {
        background: white;
        color: var(--primary-blue);
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: var(--radius-sm);
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.2s;
    }

    .refresh-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(255, 255, 255, 0.2);
    }

    /* Period Info Card */
    .period-info-card {
        background: var(--bg-white);
        border-radius: var(--radius-lg);
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: var(--shadow-md);
        border: 1px solid var(--border-light);
    }

    .period-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .period-main h4 {
        margin: 0 0 1rem;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .period-details {
        display: flex;
        gap: 2rem;
        flex-wrap: wrap;
    }

    .period-item {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .period-label {
        font-size: 0.875rem;
        color: var(--text-secondary);
    }

    .period-value {
        font-weight: 600;
        color: var(--text-primary);
    }

    .period-badge .badge {
        background: var(--primary-blue);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 600;
    }

    /* Control Section */
    .control-section {
        margin-bottom: 2rem;
    }

    .control-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 1.5rem;
    }

    @media (max-width: 992px) {
        .control-grid {
            grid-template-columns: 1fr;
        }
    }

    .control-panel, .report-panel {
        background: var(--bg-white);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-md);
        border: 1px solid var(--border-light);
        overflow: hidden;
    }

    .control-header, .report-header {
        background: var(--bg-light);
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--border-lighter);
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .control-header h4, .report-header h4 {
        margin: 0;
        color: var(--text-primary);
        font-size: 1.1rem;
    }

    .control-header i, .report-header i {
        color: var(--primary-blue);
        font-size: 1.1rem;
    }

    .control-body, .report-body {
        padding: 1.5rem;
    }

    .period-buttons {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 0.75rem;
        margin-bottom: 1.5rem;
    }

    .period-btn {
        background: var(--bg-light);
        border: 1px solid var(--border-light);
        border-radius: var(--radius-sm);
        padding: 0.75rem;
        text-align: center;
        text-decoration: none;
        color: var(--text-secondary);
        transition: all 0.2s;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
    }

    .period-btn:hover {
        border-color: var(--primary-blue);
        color: var(--primary-blue);
        transform: translateY(-2px);
    }

    .period-btn.active {
        background: var(--primary-blue);
        border-color: var(--primary-blue);
        color: white;
    }

    .period-btn i {
        font-size: 1.25rem;
    }

    .date-selector {
        margin-top: 1.5rem;
    }

    .form-label {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.5rem;
        color: var(--text-primary);
        font-weight: 500;
        font-size: 0.875rem;
    }

    .form-label i {
        color: var(--primary-blue);
    }

    .date-input-group {
        display: flex;
        gap: 0.5rem;
    }

    .date-input-group .form-control {
        flex: 1;
        padding: 0.75rem 1rem;
        border: 1px solid var(--border-light);
        border-radius: var(--radius-sm);
        font-size: 0.9375rem;
    }

    .date-input-group .btn-outline {
        background: transparent;
        border: 1px solid var(--border-light);
        color: var(--text-secondary);
        padding: 0.75rem;
        border-radius: var(--radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Report Panel */
    .export-options {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.75rem;
        margin-bottom: 1.5rem;
    }

    .export-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.75rem;
        border-radius: var(--radius-sm);
        border: none;
        font-weight: 500;
        transition: all 0.2s;
    }

    .export-btn.btn-primary {
        background: var(--primary-blue);
        color: white;
    }

    .export-btn.btn-success {
        background: var(--accent-green);
        color: white;
    }

    .export-btn:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .print-options {
        margin-bottom: 1.5rem;
    }

    .form-select {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid var(--border-light);
        border-radius: var(--radius-sm);
        font-size: 0.9375rem;
        background: var(--bg-white);
    }

    .report-summary {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        padding-top: 1rem;
        border-top: 1px solid var(--border-lighter);
    }

    .summary-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .summary-item i {
        font-size: 1.5rem;
        color: var(--primary-blue);
        width: 40px;
        height: 40px;
        background: var(--secondary-blue);
        border-radius: var(--radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .summary-value {
        display: block;
        font-weight: 700;
        font-size: 1.25rem;
        color: var(--text-primary);
    }

    .summary-label {
        display: block;
        font-size: 0.75rem;
        color: var(--text-secondary);
    }

    /* Summary Grid */
    .summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .summary-card {
        background: var(--bg-white);
        border-radius: var(--radius-lg);
        padding: 1.5rem;
        box-shadow: var(--shadow-md);
        border: 1px solid var(--border-light);
        display: flex;
        align-items: center;
        gap: 1.25rem;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .summary-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-lg);
        border-color: var(--primary-light);
    }

    .summary-card::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
    }

    .summary-card.patients::before { background: var(--primary-blue); }
    .summary-card.daily::before { background: var(--accent-orange); }
    .summary-card.rate::before { background: var(--accent-green); }
    .summary-card.unique::before { background: #9334e6; }

    .summary-icon {
        width: 56px;
        height: 56px;
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
        flex-shrink: 0;
    }

    .summary-icon.patients { background: var(--primary-blue); }
    .summary-icon.daily { background: var(--accent-orange); }
    .summary-icon.rate { background: var(--accent-green); }
    .summary-icon.unique { background: #9334e6; }

    .summary-content h3 {
        font-size: 1.75rem;
        font-weight: 700;
        margin: 0;
        color: var(--text-primary);
        line-height: 1.2;
    }

    .summary-content p {
        font-size: 0.875rem;
        color: var(--text-secondary);
        margin: 0.25rem 0 0;
    }

    .summary-details {
        display: flex;
        gap: 0.75rem;
        margin-top: 0.5rem;
        flex-wrap: wrap;
    }

    .detail-served, .detail-waiting, .detail-days, .detail-success, .detail-peak {
        font-size: 0.75rem;
        padding: 0.125rem 0.5rem;
        border-radius: 10px;
        font-weight: 500;
    }

    .detail-served { background: rgba(76, 175, 80, 0.1); color: var(--accent-green); }
    .detail-waiting { background: rgba(234, 67, 53, 0.1); color: var(--accent-red); }
    .detail-days { background: rgba(255, 146, 43, 0.1); color: var(--accent-orange); }
    .detail-success { background: rgba(76, 175, 80, 0.1); color: var(--accent-green); }
    .detail-peak { background: rgba(147, 52, 230, 0.1); color: #9334e6; }

    /* Charts Section - LARGER CHARTS */
    .charts-section {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    @media (max-width: 992px) {
        .charts-section {
            grid-template-columns: 1fr;
        }
    }

    .chart-card {
        background: var(--bg-white);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-md);
        border: 1px solid var(--border-light);
        overflow: hidden;
        height: 100%;
    }

    .chart-header {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--border-lighter);
        background: var(--bg-light);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .chart-title {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .chart-title h4 {
        margin: 0;
        color: var(--text-primary);
        font-size: 1.1rem;
    }

    .chart-title i {
        color: var(--primary-blue);
        font-size: 1.1rem;
    }

    .chart-controls, .table-actions {
        display: flex;
        gap: 0.5rem;
    }

    .chart-btn, .table-btn {
        background: transparent;
        border: 1px solid var(--border-light);
        color: var(--text-secondary);
        padding: 0.5rem 0.75rem;
        border-radius: var(--radius-sm);
        font-size: 0.875rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.2s;
    }

    .chart-btn:hover, .table-btn:hover {
        border-color: var(--primary-blue);
        color: var(--primary-blue);
    }

    /* LARGER CHART CONTAINERS */
    .chart-body {
        position: relative;
        width: 100%;
    }

    .chart-large {
        height: 400px; /* Increased from 300px */
        padding: 1.5rem;
    }

    .chart-medium {
        height: 350px; /* Increased from 250px */
        padding: 1.5rem;
    }

    .chart-xlarge {
        height: 450px; /* Increased from 250px */
        padding: 1.5rem;
    }

    .chart-body canvas {
        width: 100% !important;
        height: 100% !important;
    }

    /* Table Section */
    .table-section {
        margin-bottom: 2rem;
    }

    .table-header {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--border-lighter);
        background: var(--bg-light);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .table-title {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .table-title h4 {
        margin: 0;
        color: var(--text-primary);
        font-size: 1.1rem;
    }

    .table-title i {
        color: var(--primary-blue);
        font-size: 1.1rem;
    }

    .table-badge {
        background: var(--primary-blue);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .table-body {
        padding: 0;
    }

    .modern-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .modern-table thead {
        background: var(--bg-light);
    }

    .modern-table th {
        padding: 1rem;
        text-align: left;
        font-weight: 600;
        color: var(--text-primary);
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid var(--border-light);
    }

    .modern-table td {
        padding: 1rem;
        border-bottom: 1px solid var(--border-lighter);
        vertical-align: middle;
        color: var(--text-primary);
    }

    .modern-table tbody tr {
        transition: all 0.2s;
    }

    .modern-table tbody tr:hover {
        background: var(--bg-lighter);
    }

    .row-number {
        font-weight: 600;
        color: var(--text-secondary);
    }

    .department-cell {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .department-cell i {
        color: var(--primary-blue);
        font-size: 1rem;
    }

    .data-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.875rem;
        min-width: 50px;
        text-align: center;
    }

    .data-badge.total { background: var(--secondary-blue); color: var(--primary-blue); }
    .data-badge.served { background: rgba(76, 175, 80, 0.1); color: var(--accent-green); }
    .data-badge.waiting { background: rgba(255, 146, 43, 0.1); color: var(--accent-orange); }

    .progress-container {
        background: var(--bg-lighter);
        border-radius: 10px;
        height: 20px;
        overflow: hidden;
        position: relative;
    }

    .progress-bar {
        height: 100%;
        background: linear-gradient(90deg, var(--accent-green), #4ade80);
        border-radius: 10px;
        position: relative;
    }

    .progress-text {
        position: absolute;
        right: 8px;
        top: 50%;
        transform: translateY(-50%);
        color: white;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .avg-daily {
        font-weight: 600;
        color: var(--text-primary);
    }

    .trend-indicator {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        justify-content: center;
    }

    .trend-indicator i {
        font-size: 0.875rem;
    }

    .trend-text {
        font-size: 0.875rem;
        color: var(--text-secondary);
    }

    .table-footer {
        background: var(--bg-light) !important;
        font-weight: 600;
    }

    .total-value { color: var(--primary-blue); }
    .served-value { color: var(--accent-green); }
    .waiting-value { color: var(--accent-orange); }
    .rate-value { color: var(--accent-green); }
    .avg-value { color: var(--text-primary); }

    /* Trend Section */
    .trend-section {
        margin-bottom: 2rem;
    }

    .chart-period {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* Print Styles */
    @media print {
        .statistics-container, .sidebar, .content-header, .btn, .chart-controls, .table-actions {
            display: none !important;
        }
        
        #printTemplate {
            display: block !important;
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        
        .print-header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        
        .print-header h2 {
            color: #1a73e8;
            margin: 0;
        }
        
        .print-header h3 {
            color: #333;
            margin: 10px 0;
        }
        
        .print-meta {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: #666;
            margin-top: 10px;
        }
        
        .print-summary {
            margin: 20px 0;
        }
        
        .print-summary table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .print-summary table td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
        
        .print-table {
            margin: 20px 0;
        }
        
        .print-table table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #ddd;
        }
        
        .print-table th, .print-table td {
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }
        
        .print-table th {
            background: #f5f5f5;
            font-weight: bold;
        }
        
        .print-footer {
            text-align: center;
            margin-top: 40px;
            font-size: 12px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
    }

    @media (max-width: 768px) {
        .header-content {
            flex-direction: column;
            text-align: center;
        }
        
        .stats-title {
            justify-content: center;
        }
        
        .period-buttons {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .export-options {
            grid-template-columns: 1fr;
        }
        
        .modern-table {
            font-size: 0.9rem;
        }
        
        .table-actions {
            flex-direction: column;
            gap: 0.5rem;
        }
        
        /* Adjust chart heights for mobile */
        .chart-large {
            height: 350px;
            padding: 1rem;
        }
        
        .chart-medium {
            height: 300px;
            padding: 1rem;
        }
        
        .chart-xlarge {
            height: 350px;
            padding: 1rem;
        }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Update current time
    function updateTime() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('en-US', { 
            hour: '2-digit', 
            minute: '2-digit',
            second: '2-digit',
            hour12: true 
        });
        const dateString = now.toLocaleDateString('en-US', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
        document.getElementById('currentTime').innerHTML = `${dateString}<br>${timeString}`;
    }
    
    // Update time immediately and every second
    updateTime();
    setInterval(updateTime, 1000);
    
    // Initialize charts with larger sizes and better visibility
    let barChart, pieChart, trendChart;
    let chartType = 'bar';
    let chartScales = {
        deptChart: { y: 1 },
        trendChart: { y: 1 }
    };
    
    document.addEventListener('DOMContentLoaded', function() {
        // Bar Chart - Department Distribution (LARGER and CLEARER)
        const barCtx = document.getElementById('deptChart').getContext('2d');
        const departments = @json($tableStats->pluck('department')->toArray() ?? []);
        const servedData = @json($tableStats->pluck('served')->toArray() ?? []);
        const waitingData = @json($tableStats->pluck('waiting')->toArray() ?? []);
        
        barChart = new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: departments,
                datasets: [
                    {
                        label: 'Served Patients',
                        data: servedData,
                        backgroundColor: '#40c057',
                        borderColor: '#37b24d',
                        borderWidth: 2,
                        borderRadius: 8,
                        hoverBorderWidth: 3,
                        hoverBorderColor: '#2e8b57'
                    },
                    {
                        label: 'Waiting Patients',
                        data: waitingData,
                        backgroundColor: '#fa5252',
                        borderColor: '#e03131',
                        borderWidth: 2,
                        borderRadius: 8,
                        hoverBorderWidth: 3,
                        hoverBorderColor: '#c92a2a'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { 
                        position: 'top',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            font: {
                                size: 14,
                                weight: 'bold'
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleFont: {
                            size: 14,
                            weight: 'bold'
                        },
                        bodyFont: {
                            size: 14
                        },
                        padding: 12,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                label += context.raw + ' patients';
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            font: {
                                size: 12
                            },
                            callback: function(value) {
                                return value;
                            }
                        },
                        title: {
                            display: true,
                            text: 'Number of Patients',
                            font: {
                                size: 14,
                                weight: 'bold'
                            },
                            padding: {top: 10, bottom: 10}
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.1)',
                            lineWidth: 1
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 12
                            }
                        },
                        title: {
                            display: true,
                            text: 'Departments',
                            font: {
                                size: 14,
                                weight: 'bold'
                            },
                            padding: {top: 10, bottom: 10}
                        },
                        grid: {
                            display: false
                        }
                    }
                },
                animation: {
                    duration: 1000,
                    easing: 'easeOutQuart'
                },
                elements: {
                    bar: {
                        borderWidth: 2,
                        borderSkipped: false
                    }
                }
            }
        });

        // Pie Chart - Service Status Distribution (LARGER)
        const pieCtx = document.getElementById('pieChart').getContext('2d');
        const totalServed = {{ $stats['served_patients'] ?? 0 }};
        const totalWaiting = {{ $stats['waiting_patients'] ?? 0 }};

        pieChart = new Chart(pieCtx, {
            type: 'doughnut',
            data: {
                labels: ['Served Patients', 'Waiting Patients'],
                datasets: [{
                    data: [totalServed, totalWaiting],
                    backgroundColor: ['#40c057', '#fa5252'],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverBorderWidth: 3,
                    hoverBorderColor: '#f8f9fa'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            pointStyle: 'circle',
                            font: {
                                size: 14,
                                weight: 'bold'
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleFont: {
                            size: 14,
                            weight: 'bold'
                        },
                        bodyFont: {
                            size: 14
                        },
                        padding: 12,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = Math.round((context.raw / total) * 100);
                                return `${context.label}: ${context.raw} patients (${percentage}%)`;
                            }
                        }
                    }
                },
                cutout: '60%',
                animation: {
                    animateScale: true,
                    animateRotate: true,
                    duration: 1000,
                    easing: 'easeOutQuart'
                }
            }
        });

        // Trend Chart - Patient Trends Over Time (LARGER and CLEARER)
        const trendCtx = document.getElementById('trendChart').getContext('2d');
        @if(isset($trendData) && count($trendData) > 0)
            const trendLabels = @json($trendData->pluck('label')->toArray() ?? []);
            const trendTotal = @json($trendData->pluck('count')->toArray() ?? []);
            const trendServed = @json($trendData->pluck('served')->toArray() ?? []);
            const trendWaiting = @json($trendData->pluck('waiting')->toArray() ?? []);
        @else
            const trendLabels = ['No Data'];
            const trendTotal = [0];
            const trendServed = [0];
            const trendWaiting = [0];
        @endif

        trendChart = new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: trendLabels,
                datasets: [
                    {
                        label: 'Total Patients',
                        data: trendTotal,
                        borderColor: '#2c7be5',
                        backgroundColor: 'rgba(44, 123, 229, 0.1)',
                        borderWidth: 4,
                        fill: true,
                        tension: 0.3,
                        pointBackgroundColor: '#2c7be5',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 6,
                        pointHoverRadius: 8,
                        pointHoverBorderWidth: 3
                    },
                    {
                        label: 'Served Patients',
                        data: trendServed,
                        borderColor: '#40c057',
                        backgroundColor: 'rgba(64, 192, 87, 0.1)',
                        borderWidth: 3,
                        fill: false,
                        tension: 0.3,
                        borderDash: [5, 5],
                        pointBackgroundColor: '#40c057',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        pointHoverBorderWidth: 3
                    },
                    {
                        label: 'Waiting Patients',
                        data: trendWaiting,
                        borderColor: '#fa5252',
                        backgroundColor: 'rgba(250, 82, 82, 0.1)',
                        borderWidth: 3,
                        fill: false,
                        tension: 0.3,
                        borderDash: [10, 5],
                        pointBackgroundColor: '#fa5252',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        pointHoverBorderWidth: 3
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { 
                        position: 'top',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            font: {
                                size: 14,
                                weight: 'bold'
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleFont: {
                            size: 14,
                            weight: 'bold'
                        },
                        bodyFont: {
                            size: 14
                        },
                        padding: 12,
                        cornerRadius: 8,
                        mode: 'index',
                        intersect: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            font: {
                                size: 12
                            },
                            callback: function(value) {
                                return value;
                            }
                        },
                        title: {
                            display: true,
                            text: 'Number of Patients',
                            font: {
                                size: 14,
                                weight: 'bold'
                            },
                            padding: {top: 10, bottom: 10}
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.1)',
                            lineWidth: 1
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 12
                            }
                        },
                        title: {
                            display: true,
                            text: '{{ $range === "annual" ? "Month" : "Day" }}',
                            font: {
                                size: 14,
                                weight: 'bold'
                            },
                            padding: {top: 10, bottom: 10}
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)',
                            lineWidth: 1
                        }
                    }
                },
                animation: {
                    duration: 1000,
                    easing: 'easeOutQuart'
                },
                interaction: {
                    intersect: false,
                    mode: 'nearest'
                },
                elements: {
                    line: {
                        tension: 0.3
                    }
                }
            }
        });
    });
    
    // Chart controls
    function toggleChartType() {
        chartType = chartType === 'bar' ? 'line' : 'bar';
        barChart.config.type = chartType;
        barChart.update();
        
        // Update button icon
        const icon = event.target.closest('button').querySelector('i');
        if (chartType === 'bar') {
            icon.className = 'fas fa-exchange-alt';
        } else {
            icon.className = 'fas fa-chart-bar';
        }
    }
    
    function zoomChart(chartId, direction) {
        const chart = chartId === 'deptChart' ? barChart : trendChart;
        const currentScale = chartScales[chartId].y;
        
        if (direction === 'in' && currentScale < 3) {
            chartScales[chartId].y = currentScale * 1.2;
        } else if (direction === 'out' && currentScale > 0.5) {
            chartScales[chartId].y = currentScale * 0.8;
        }
        
        chart.options.scales.y.max = Math.max(...chart.data.datasets.flatMap(d => d.data)) * chartScales[chartId].y;
        chart.update();
        
        // Show zoom level
        showNotification(`Zoom: ${Math.round(chartScales[chartId].y * 100)}%`, 'info');
    }
    
    function downloadChart(chartId) {
        const link = document.createElement('a');
        link.download = `chart-${new Date().getTime()}.png`;
        link.href = document.getElementById(chartId).toDataURL('image/png', 1.0);
        link.click();
    }
    
    // Table export
    function exportTable() {
        const table = document.getElementById('statsTable');
        const html = table.outerHTML;
        const blob = new Blob([html], { type: 'application/vnd.ms-excel' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = `department-statistics-${new Date().getTime()}.xls`;
        link.click();
    }
    
    function printTable() {
        const printContent = document.getElementById('statsTable').outerHTML;
        const printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <html>
                <head>
                    <title>Print Department Statistics</title>
                    <style>
                        body { font-family: Arial, sans-serif; padding: 20px; }
                        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                        th { background-color: #f5f5f5; font-weight: bold; }
                        .badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; }
                        .bg-primary { background: #1a73e8; color: white; }
                        .bg-success { background: #34a853; color: white; }
                        .bg-warning { background: #fbbc05; color: black; }
                    </style>
                </head>
                <body>
                    <h2>Department Statistics - {{ $periodLabel }}</h2>
                    <p>Date Range: {{ date('F d, Y', strtotime($startDate)) }} to {{ date('F d, Y', strtotime($endDate)) }}</p>
                    ${printContent}
                </body>
            </html>
        `);
        printWindow.document.close();
        printWindow.print();
    }
    
    // Report printing
    function printReport() {
        const printFormat = document.getElementById('printFormat').value;
        const printTemplate = document.getElementById('printTemplate');
        
        const printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Hospital Statistics Report</title>
                <style>
                    @media print {
                        @page { size: A4 portrait; margin: 20mm; }
                        body { font-family: Arial, sans-serif; font-size: 12pt; }
                        h2 { color: #1a73e8; margin-bottom: 10px; }
                        h3 { color: #333; margin-bottom: 20px; }
                        h4 { color: #555; margin: 15px 0; }
                        table { width: 100%; border-collapse: collapse; margin: 10px 0; }
                        th { background: #f5f5f5; padding: 10px; text-align: left; border: 1px solid #ddd; }
                        td { padding: 8px; border: 1px solid #ddd; }
                        .print-header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 20px; }
                        .print-meta { display: flex; justify-content: space-between; margin-top: 10px; font-size: 11pt; }
                        img { max-width: 100%; height: auto; }
                    }
                    @media screen {
                        body { padding: 20px; }
                        table { border: 1px solid #ddd; }
                    }
                </style>
            </head>
            <body>
                ${printTemplate.innerHTML}
                <script>
                    window.onload = function() {
                        window.print();
                        setTimeout(function() { window.close(); }, 500);
                    };
                <\/script>
            </body>
            </html>
        `);
        printWindow.document.close();
    }
    
    function showNotification(message, type = 'info') {
        // Remove any existing notifications
        const existingNotifications = document.querySelectorAll('.custom-notification');
        existingNotifications.forEach(notification => notification.remove());
        
        const notification = document.createElement('div');
        notification.className = `custom-notification alert alert-${type === 'error' ? 'danger' : type === 'success' ? 'success' : 'info'}`;
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            border-radius: var(--radius-md);
            padding: 1rem 1.5rem;
            animation: slideIn 0.3s ease;
        `;
        
        const icon = type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle';
        const color = type === 'success' ? 'var(--accent-green)' : type === 'error' ? 'var(--accent-red)' : 'var(--primary-blue)';
        
        notification.innerHTML = `
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <i class="fas ${icon}" style="color: ${color}; font-size: 1.25rem;"></i>
                <div style="flex: 1;">
                    <strong>${type === 'success' ? 'Success' : type === 'error' ? 'Error' : 'Info'}</strong>
                    <div style="font-size: 0.875rem; margin-top: 0.25rem;">${message}</div>
                </div>
                <button type="button" class="btn-close" onclick="this.parentElement.parentElement.remove()"></button>
            </div>
        `;
        
        document.body.appendChild(notification);
        
        // Auto-remove after 3 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 3000);
    }
    
    // Date navigation functions
    function updatePeriod(date) {
        const url = new URL(window.location.href);
        url.searchParams.set('date', date);
        window.location.href = url.toString();
    }
    
    function updateYear(year) {
        const url = new URL(window.location.href);
        url.searchParams.set('date', year);
        window.location.href = url.toString();
    }
    
    function goToCurrentPeriod() {
        const currentDate = new Date();
        const range = '{{ $range }}';
        
        let periodSelect = document.getElementById('periodSelect');
        
        if (range === 'annual') {
            // Format: YYYY
            periodSelect.value = currentDate.getFullYear();
            updateYear(periodSelect.value);
        } else {
            // Format: YYYY-MM (for monthly, quarterly, semi-annual)
            const year = currentDate.getFullYear();
            const month = String(currentDate.getMonth() + 1).padStart(2, '0');
            periodSelect.value = `${year}-${month}`;
            updatePeriod(periodSelect.value);
        }
    }
    
    // Auto-refresh data every 5 minutes
    setInterval(() => {
        if (!document.hidden) {
            window.location.reload();
        }
    }, 300000); // 5 minutes
</script>
@endsection