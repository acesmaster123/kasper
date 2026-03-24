<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mobile Appointments - Hospital Queue System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- DataTables for enhanced table display -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <style>
        :root {
            --sidebar-width: 250px;
            --sidebar-collapsed: 70px;
            --primary-color: #1a73e8;
            --secondary-color: #34a853;
            --accent-color: #ea4335;
            --transition-speed: 0.3s;
        }

        body {
            overflow-x: hidden;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            height: 100vh;
            width: var(--sidebar-width);
            position: fixed;
            left: 0;
            top: 0;
            background: linear-gradient(180deg, #5d75e2 0%, #1971ff 100%);
            color: white;
            padding-top: 20px;
            transition: all var(--transition-speed) cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1000;
            box-shadow: 5px 0 25px rgba(0, 0, 0, 0.1);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            overflow-y: auto;
            overflow-x: hidden;
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed);
        }

        .sidebar-header {
            padding: 0 10px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.51);
            margin-bottom: 15px;
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .sidebar.collapsed .sidebar-header {
            padding: 0 5px 20px;
            margin-bottom: 10px;
        }

        .sidebar-header h4 {
            font-weight: 700;
            font-size: 1.5rem;
            margin: 10px 0 0 0;
            background: linear-gradient(90deg, #ffffff, #ffffff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-align: center;
            transition: all var(--transition-speed) ease;
            white-space: nowrap;
            overflow: hidden;
            max-height: 30px;
        }

        .sidebar.collapsed .sidebar-header h4 {
            opacity: 0;
            max-height: 0;
            margin: 0;
            overflow: hidden;
        }

        .hospital-icon {
            font-size: 2.2rem;
            display: block;
            text-align: center;
            margin: 0;
            color: #ffffff;
            transition: all var(--transition-speed);
            padding: 5px;
            border-radius: 8px;
            background: rgba(96, 165, 250, 0.1);
        }

        .sidebar.collapsed .hospital-icon {
            font-size: 1.8rem;
            background: transparent;
            padding: 0;
        }

        .toggle-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            border-radius: 8px;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            z-index: 1001;
        }

        .toggle-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-50%) scale(1.05);
        }

        .sidebar.collapsed .toggle-btn {
            position: relative;
            right: auto;
            top: auto;
            transform: none;
            margin: 10px auto 0;
            background: rgba(255, 255, 255, 0.05);
            width: 36px;
            height: 36px;
        }

        .sidebar.collapsed .toggle-btn i {
            transform: rotate(180deg);
        }

        .sidebar-nav {
            padding: 0 5px;
        }

        .sidebar a {
            color: #ffffff;
            text-decoration: none;
            padding: 12px 15px;
            display: flex;
            align-items: center;
            transition: all 0.2s ease;
            margin: 4px 5px;
            border-radius: 8px;
            position: relative;
            white-space: nowrap;
            overflow: hidden;
        }

        .sidebar.collapsed a {
            padding: 14px 10px;
            margin: 6px 8px;
            justify-content: center;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.03);
        }

        .sidebar a i {
            font-size: 1.2rem;
            width: 24px;
            text-align: center;
            margin-right: 12px;
            flex-shrink: 0;
            transition: all var(--transition-speed);
        }

        .sidebar.collapsed a i {
            margin-right: 0;
            font-size: 1.3rem;
            width: auto;
        }

        .link-text {
            transition: all var(--transition-speed) ease;
            overflow: hidden;
            flex-grow: 1;
        }

        .sidebar.collapsed .link-text {
            opacity: 0;
            width: 0;
            margin: 0;
            padding: 0;
            position: absolute;
        }

        .sidebar a:hover {
            background: rgba(44, 88, 160, 0.6);
            color: white;
            transform: translateX(5px);
        }

        .sidebar.collapsed a:hover {
            transform: translateX(0) scale(1.05);
            background: rgba(59, 130, 246, 0.3);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .sidebar a.active {
            background: #3b82f6;
            color: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3), 0 0 0 1px rgba(255, 255, 255, 0.2) inset;
            position: relative;
        }

        .sidebar:not(.collapsed) a.active::after {
            content: '';
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            width: 8px;
            height: 8px;
            background: white;
            border-radius: 50%;
            box-shadow: 0 0 8px rgba(255, 255, 255, 0.8);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: translateY(-50%) scale(1); opacity: 1; }
            50% { transform: translateY(-50%) scale(1.2); opacity: 0.8; }
            100% { transform: translateY(-50%) scale(1); opacity: 1; }
        }

        .dept-section {
            padding: 10px 15px 5px;
            position: relative;
        }

        .sidebar.collapsed .dept-section {
            padding: 10px 8px 5px;
        }

        .dept-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #fcfdff;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
            transition: all var(--transition-speed) ease;
            white-space: nowrap;
            overflow: hidden;
            padding-left: 5px;
        }

        .sidebar.collapsed .dept-label {
            opacity: 0;
            height: 0;
            margin: 0;
            padding: 0;
            overflow: hidden;
        }

        .section-indicator {
            position: absolute;
            left: 50%;
            top: -5px;
            transform: translateX(-50%);
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.7rem;
            opacity: 0;
            transition: opacity var(--transition-speed);
        }

        .sidebar.collapsed .section-indicator {
            opacity: 1;
        }

        .sidebar hr {
            border-color: rgba(255, 255, 255, 0.1);
            margin: 20px 15px;
            transition: all var(--transition-speed);
        }

        .sidebar.collapsed hr {
            margin: 15px 10px;
            opacity: 0.5;
        }

        /* Tooltip on collapsed state */
        .sidebar.collapsed a::after {
            content: attr(data-tooltip);
            position: absolute;
            left: calc(var(--sidebar-collapsed) + 10px);
            top: 50%;
            transform: translateY(-50%);
            background: rgba(15, 23, 42, 0.98);
            color: white;
            padding: 10px 15px;
            border-radius: 8px;
            font-size: 0.9rem;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.2s;
            z-index: 1001;
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(10px);
            pointer-events: none;
            font-weight: 500;
        }

        .sidebar.collapsed a:hover::after {
            opacity: 1;
            visibility: visible;
            animation: fadeInTooltip 0.3s ease;
        }

        @keyframes fadeInTooltip {
            from {
                opacity: 0;
                transform: translateY(-50%) translateX(-5px);
            }
            to {
                opacity: 1;
                transform: translateY(-50%) translateX(0);
            }
        }

        /* Content Area */
        .content {
            margin-left: calc(var(--sidebar-width) + 10px);
            padding: 30px;
            transition: all var(--transition-speed);
            min-height: 100vh;
        }

        .sidebar.collapsed ~ .content {
            margin-left: calc(var(--sidebar-collapsed) + 10px);
        }

        /* Mobile Toggle */
        .mobile-toggle {
            display: none;
            position: fixed;
            top: 20px;
            left: 20px;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 8px;
            width: 40px;
            height: 40px;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 999;
            box-shadow: 0 4px 12px rgba(26, 115, 232, 0.3);
        }

        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(2px);
            z-index: 999;
            display: none;
        }

        /* Custom styles for Mobile Appointments */
        .stats-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }

        .stats-icon {
            font-size: 2rem;
            color: var(--primary-color);
        }

        .appointment-card {
            background: white;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: all 0.3s;
            cursor: pointer;
        }

        .appointment-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .appointment-status {
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: bold;
            display: inline-block;
        }

        .status-scheduled {
            background: #e3f2fd;
            color: #1976d2;
        }

        .status-checked-in {
            background: #fff3e0;
            color: #f57c00;
        }

        .status-in-progress {
            background: #e8f5e9;
            color: #388e3c;
        }

        .status-completed {
            background: #e0f2f1;
            color: #00796b;
        }

        .status-cancelled {
            background: #ffebee;
            color: #d32f2f;
        }

        .btn-sm-custom {
            padding: 5px 12px;
            font-size: 0.8rem;
            border-radius: 20px;
        }

        .filter-badge {
            cursor: pointer;
            transition: all 0.2s;
        }

        .filter-badge:hover {
            transform: scale(1.05);
        }

        .filter-badge.active {
            background: var(--primary-color) !important;
            color: white !important;
        }

        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                width: 280px;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .sidebar.collapsed {
                transform: translateX(-100%);
                width: 280px;
            }

            .sidebar.collapsed.show {
                transform: translateX(0);
            }

            .content {
                margin-left: 0 !important;
                padding: 20px;
            }

            .mobile-toggle {
                display: flex;
            }

            .toggle-btn {
                display: none;
            }

            .sidebar.show .link-text,
            .sidebar.show .dept-label,
            .sidebar.show .sidebar-header h4 {
                opacity: 1 !important;
                width: auto !important;
                height: auto !important;
            }

            .sidebar.show a::after {
                display: none;
            }
        }

        @media (max-width: 576px) {
            .content {
                padding: 15px;
                margin-top: 60px;
            }

            .mobile-toggle {
                top: 15px;
                left: 15px;
            }
        }

        /* Scrollbar */
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 3px;
        }
    </style>
</head>
<body>

<!-- Mobile Toggle Button -->
<button class="mobile-toggle" id="mobileToggle">
    <i class="fas fa-bars"></i>
</button>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="hospital-icon">
            <i class="fas fa-hospital-alt"></i>
        </div>
        <h4>TDH Queue</h4>
        <div class="toggle-btn" id="toggleSidebar">
            <i class="fas fa-chevron-left"></i>
        </div>
    </div>

    <div class="sidebar-nav">
        <a href="/" data-tooltip="Home" data-page="home">
            <i class="fas fa-home"></i>
            <span class="link-text"> Home</span>
        </a>

        <div class="dept-section">
            <strong class="dept-label">Departments</strong>
            <span class="section-indicator">DEPT</span>
            <a href="/queues/Triage" data-tooltip="Triage" data-page="triage">
                <i class="fas fa-stethoscope"></i>
                <span class="link-text">Triage</span>
            </a>
            <a href="/queues/Pharmacy" data-tooltip="Pharmacy" data-page="pharmacy">
                <i class="fas fa-prescription-bottle-medical"></i>
                <span class="link-text">Pharmacy</span>
            </a>
            <a href="/queues/Resident on Duty" data-tooltip="Resident on Duty" data-page="resident">
                <i class="fas fa-user-md"></i>
                <span class="link-text">Resident on Duty</span>
            </a>
            <a href="/queues/Pediatrician" data-tooltip="Pediatrician" data-page="pediatrician">
                <i class="fas fa-baby"></i>
                <span class="link-text">Pediatrician</span>
            </a>
            <a href="/queues/Internal Medicine" data-tooltip="Internal Medicine" data-page="medicine">
                <i class="fas fa-heartbeat"></i>
                <span class="link-text">Internal Medicine</span>
            </a>
            <a href="/queues/Animal Bite" data-tooltip="Animal Bite" data-page="animal-bite">
                <i class="fas fa-paw"></i>
                <span class="link-text">Animal Bite</span>
            </a>
            <a href="/queues/Laboratory" data-tooltip="Laboratory" data-page="laboratory">
                <i class="fas fa-flask"></i>
                <span class="link-text">Laboratory</span>
            </a>
            <a href="/queues/X-ray" data-tooltip="X-ray" data-page="xray">
                <i class="fas fa-x-ray"></i>
                <span class="link-text">X-ray</span>
            </a>
            <a href="/queues/Billing" data-tooltip="Billing" data-page="billing">
                <i class="fas fa-file-invoice-dollar"></i>
                <span class="link-text">Billing</span>
            </a>
        </div>
        
        <hr>

        <!-- Reports Section -->
        <div class="dept-section">
            <span class="section-indicator">REPORTS</span>
            <a href="/statistics" data-tooltip="Statistics" data-page="statistics">
                <i class="fas fa-chart-line"></i>
                <span class="link-text">Statistics</span>
            </a>
            <a href="/history" data-tooltip="Patient History" data-page="history">
                <i class="fas fa-history"></i>
                <span class="link-text">Patient History</span>
            </a>
            <a href="/mobile-appointments" data-tooltip="Mobile Appointments" data-page="mobile-appointments">
                <i class="fas fa-mobile-alt"></i>
                <span class="link-text">Mobile Appointments</span>
            </a>
        </div>
        <hr>
        
        <a href="/monitor" data-tooltip="Monitor Screen" data-page="monitor">
            <i class="fas fa-tv"></i>
            <span class="link-text">Monitor Screen</span>
        </a>
    </div>
</div>

<!-- Overlay for Mobile -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Content Area -->
<div class="content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="mb-2">
                    <i class="fas fa-mobile-alt me-2 text-primary"></i>
                    Mobile Appointments
                </h2>
                <p class="text-muted">Manage and track all appointments booked through mobile devices</p>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Total Appointments</h6>
                            <h3 class="mb-0" id="totalAppointments">0</h3>
                        </div>
                        <div class="stats-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Today's Appointments</h6>
                            <h3 class="mb-0" id="todayAppointments">0</h3>
                        </div>
                        <div class="stats-icon">
                            <i class="fas fa-calendar-day"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Checked In</h6>
                            <h3 class="mb-0" id="checkedInCount">0</h3>
                        </div>
                        <div class="stats-icon">
                            <i class="fas fa-check-circle text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Waiting</h6>
                            <h3 class="mb-0" id="waitingCount">0</h3>
                        </div>
                        <div class="stats-icon">
                            <i class="fas fa-clock text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-3 mb-2 mb-md-0">
                                <input type="text" id="searchAppointment" class="form-control" placeholder="Search by patient name or number...">
                            </div>
                            <div class="col-md-3 mb-2 mb-md-0">
                                <select id="statusFilter" class="form-select">
                                    <option value="all">All Status</option>
                                    <option value="scheduled">Scheduled</option>
                                    <option value="checked-in">Checked In</option>
                                    <option value="in-progress">In Progress</option>
                                    <option value="completed">Completed</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-2 mb-md-0">
                                <select id="departmentFilter" class="form-select">
                                    <option value="all">All Departments</option>
                                    <option value="Triage">Triage</option>
                                    <option value="Pharmacy">Pharmacy</option>
                                    <option value="Resident on Duty">Resident on Duty</option>
                                    <option value="Pediatrician">Pediatrician</option>
                                    <option value="Internal Medicine">Internal Medicine</option>
                                    <option value="Animal Bite">Animal Bite</option>
                                    <option value="Laboratory">Laboratory</option>
                                    <option value="X-ray">X-ray</option>
                                    <option value="Billing">Billing</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input type="date" id="dateFilter" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Appointments List -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-list me-2"></i>
                                Mobile Appointments List
                            </h5>
                            <button class="btn btn-sm btn-primary" id="refreshAppointments">
                                <i class="fas fa-sync-alt me-1"></i> Refresh
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="appointmentsTable">
                                <thead>
                                    <tr>
                                        <th>Queue #</th>
                                        <th>Patient Name</th>
                                        <th>Department</th>
                                        <th>Appointment Time</th>
                                        <th>Status</th>
                                        <th>Contact</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="appointmentsTableBody">
                                    <tr>
                                        <td colspan="7" class="text-center">
                                            <div class="spinner-border text-primary" role="status">
                                                <span class="visually-hidden">Loading...</span>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Appointment Details Modal -->
<div class="modal fade" id="appointmentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-info-circle me-2"></i>
                    Appointment Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="appointmentModalBody">
                <!-- Details will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="updateStatusBtn">Update Status</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    // DOM Elements
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('toggleSidebar');
    const mobileToggle = document.getElementById('mobileToggle');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const allLinks = document.querySelectorAll('.sidebar a');
    
    let appointmentsTable;
    let currentAppointmentId = null;
    let currentStatus = null;

    // Active Link Management
    function normalizePath(path) {
        if (path === '/') return '/';
        return path.replace(/\/$/, '');
    }

    function findLinkByIdentifier(identifier) {
        for (let link of allLinks) {
            if (link.dataset.page === identifier || link.getAttribute('href') === identifier) {
                return link;
            }
        }
        return null;
    }

    function removeActiveFromAll() {
        allLinks.forEach(link => link.classList.remove('active'));
    }

    function setActiveLink(link, save = true) {
        if (!link) return false;
        removeActiveFromAll();
        link.classList.add('active');
        if (save) {
            const pageId = link.dataset.page || link.getAttribute('href');
            localStorage.setItem('activePage', pageId);
        }
        return true;
    }

    function setActiveByUrl() {
        const currentPath = normalizePath(window.location.pathname);
        for (let link of allLinks) {
            const href = link.getAttribute('href');
            const normalizedHref = normalizePath(href);
            if (normalizedHref === currentPath) {
                setActiveLink(link, true);
                return link;
            }
        }
        return null;
    }

    function restoreActiveFromStorage() {
        const savedPage = localStorage.getItem('activePage');
        if (!savedPage) return false;
        const link = findLinkByIdentifier(savedPage);
        if (link) {
            setActiveLink(link, false);
            return true;
        }
        return false;
    }

    // Click handler for links
    allLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            setActiveLink(this, true);
            if (window.innerWidth <= 992) {
                closeMobileSidebar();
            }
        });
    });

    // Sidebar functions
    function toggleSidebar() {
        sidebar.classList.toggle('collapsed');
        const icon = toggleBtn.querySelector('i');
        if (sidebar.classList.contains('collapsed')) {
            icon.classList.remove('fa-chevron-left');
            icon.classList.add('fa-chevron-right');
        } else {
            icon.classList.remove('fa-chevron-right');
            icon.classList.add('fa-chevron-left');
        }
        localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
    }

    function toggleMobileSidebar() {
        sidebar.classList.toggle('show');
        sidebarOverlay.style.display = sidebar.classList.contains('show') ? 'block' : 'none';
    }

    function closeMobileSidebar() {
        sidebar.classList.remove('show');
        sidebarOverlay.style.display = 'none';
    }

    function loadSidebarState() {
        const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
        if (isCollapsed && window.innerWidth > 992) {
            sidebar.classList.add('collapsed');
            const icon = toggleBtn.querySelector('i');
            icon.classList.remove('fa-chevron-left');
            icon.classList.add('fa-chevron-right');
        }
    }

    // Load Mobile Appointments
    function loadAppointments() {
        const search = $('#searchAppointment').val();
        const status = $('#statusFilter').val();
        const department = $('#departmentFilter').val();
        const date = $('#dateFilter').val();
        
        $.ajax({
            url: '/api/mobile-appointments',
            method: 'GET',
            data: {
                search: search,
                status: status,
                department: department,
                date: date
            },
            success: function(response) {
                if (response.success) {
                    updateStatistics(response.statistics);
                    renderAppointments(response.appointments);
                } else {
                    showNotification('Error loading appointments', 'error');
                }
            },
            error: function() {
                showNotification('Failed to load appointments', 'error');
            }
        });
    }

    function updateStatistics(stats) {
        $('#totalAppointments').text(stats.total || 0);
        $('#todayAppointments').text(stats.today || 0);
        $('#checkedInCount').text(stats.checked_in || 0);
        $('#waitingCount').text(stats.waiting || 0);
    }

    function renderAppointments(appointments) {
        const tbody = $('#appointmentsTableBody');
        tbody.empty();
        
        if (!appointments || appointments.length === 0) {
            tbody.html('<tr><td colspan="7" class="text-center text-muted">No appointments found</td></tr>');
            return;
        }
        
        appointments.forEach(apt => {
            const statusClass = getStatusClass(apt.status);
            const statusText = apt.status ? apt.status.charAt(0).toUpperCase() + apt.status.slice(1) : 'Scheduled';
            
            const row = `
                <tr onclick="viewAppointmentDetails(${apt.id})" style="cursor: pointer;">
                    <td><strong>#${apt.queue_number || 'N/A'}</strong></td>
                    <td>
                        <i class="fas fa-user me-2"></i>
                        ${apt.patient_name || 'Unknown'}
                        ${apt.is_mobile ? '<span class="badge bg-info ms-2"><i class="fas fa-mobile-alt"></i> Mobile</span>' : ''}
                    </td>
                    <td>${apt.department || 'N/A'}</td>
                    <td>${formatDateTime(apt.appointment_time)}</td>
                    <td><span class="appointment-status ${statusClass}">${statusText}</span></td>
                    <td>
                        ${apt.contact_number ? `<i class="fas fa-phone me-1"></i> ${apt.contact_number}` : 'N/A'}
                    </td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary btn-sm-custom" onclick="event.stopPropagation(); viewAppointmentDetails(${apt.id})">
                            <i class="fas fa-eye"></i> View
                        </button>
                    </td>
                </tr>
            `;
            tbody.append(row);
        });
        
        if (appointmentsTable) {
            appointmentsTable.destroy();
        }
        
        appointmentsTable = $('#appointmentsTable').DataTable({
            paging: true,
            searching: false,
            ordering: true,
            info: true,
            pageLength: 10,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
            order: [[3, 'desc']]
        });
    }

    function getStatusClass(status) {
        switch(status) {
            case 'scheduled': return 'status-scheduled';
            case 'checked-in': return 'status-checked-in';
            case 'in-progress': return 'status-in-progress';
            case 'completed': return 'status-completed';
            case 'cancelled': return 'status-cancelled';
            default: return 'status-scheduled';
        }
    }

    function formatDateTime(dateTime) {
        if (!dateTime) return 'N/A';
        const date = new Date(dateTime);
        return date.toLocaleString();
    }

    // View Appointment Details
    window.viewAppointmentDetails = function(appointmentId) {
        currentAppointmentId = appointmentId;
        
        $.ajax({
            url: `/api/mobile-appointments/${appointmentId}`,
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    const apt = response.appointment;
                    currentStatus = apt.status;
                    
                    const modalBody = `
                        <div class="mb-3">
                            <label class="fw-bold">Patient Name:</label>
                            <div>${apt.patient_name || 'N/A'}</div>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold">Queue Number:</label>
                            <div>#${apt.queue_number || 'N/A'}</div>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold">Department:</label>
                            <div>${apt.department || 'N/A'}</div>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold">Appointment Time:</label>
                            <div>${formatDateTime(apt.appointment_time)}</div>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold">Status:</label>
                            <div>
                                <select id="statusSelect" class="form-select">
                                    <option value="scheduled" ${apt.status === 'scheduled' ? 'selected' : ''}>Scheduled</option>
                                    <option value="checked-in" ${apt.status === 'checked-in' ? 'selected' : ''}>Checked In</option>
                                    <option value="in-progress" ${apt.status === 'in-progress' ? 'selected' : ''}>In Progress</option>
                                    <option value="completed" ${apt.status === 'completed' ? 'selected' : ''}>Completed</option>
                                    <option value="cancelled" ${apt.status === 'cancelled' ? 'selected' : ''}>Cancelled</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold">Contact Number:</label>
                            <div>${apt.contact_number || 'N/A'}</div>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold">Email:</label>
                            <div>${apt.email || 'N/A'}</div>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold">Notes:</label>
                            <div>${apt.notes || 'No notes'}</div>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold">Booked Via:</label>
                            <div><i class="fas fa-mobile-alt me-1"></i> Mobile Application</div>
                        </div>
                    `;
                    
                    $('#appointmentModalBody').html(modalBody);
                    const modal = new bootstrap.Modal(document.getElementById('appointmentModal'));
                    modal.show();
                }
            },
            error: function() {
                showNotification('Error loading appointment details', 'error');
            }
        });
    };
    
    // Update Status
    $('#updateStatusBtn').click(function() {
        if (!currentAppointmentId) return;
        
        const newStatus = $('#statusSelect').val();
        
        if (newStatus === currentStatus) {
            showNotification('No change in status', 'info');
            return;
        }
        
        $.ajax({
            url: `/api/mobile-appointments/${currentAppointmentId}/status`,
            method: 'PUT',
            data: {
                status: newStatus,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    showNotification('Status updated successfully', 'success');
                    bootstrap.Modal.getInstance(document.getElementById('appointmentModal')).hide();
                    loadAppointments();
                } else {
                    showNotification(response.message || 'Error updating status', 'error');
                }
            },
            error: function() {
                showNotification('Error updating status', 'error');
            }
        });
    });
    
    // Show Notification
    function showNotification(message, type = 'info') {
        const notification = $(`
            <div class="alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show position-fixed" 
                 style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
                <strong>${type === 'success' ? '✓ Success' : type === 'error' ? '✗ Error' : 'ℹ Info'}</strong>
                <div>${message}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `);
        
        $('body').append(notification);
        
        setTimeout(() => {
            notification.fadeOut(() => notification.remove());
        }, 5000);
    }
    
    // Event Listeners
    toggleBtn.addEventListener('click', toggleSidebar);
    mobileToggle.addEventListener('click', toggleMobileSidebar);
    sidebarOverlay.addEventListener('click', closeMobileSidebar);
    
    $('#searchAppointment').on('keyup', function() {
        loadAppointments();
    });
    
    $('#statusFilter, #departmentFilter, #dateFilter').on('change', function() {
        loadAppointments();
    });
    
    $('#refreshAppointments').click(function() {
        loadAppointments();
    });
    
    // Window resize handler
    window.addEventListener('resize', () => {
        if (window.innerWidth > 992) {
            sidebar.classList.remove('show');
            sidebarOverlay.style.display = 'none';
        }
    });
    
    // Escape key handler
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            if (window.innerWidth <= 992 && sidebar.classList.contains('show')) {
                closeMobileSidebar();
            }
        }
    });
    
    // Initialize
    document.addEventListener('DOMContentLoaded', () => {
        if (!setActiveByUrl()) {
            restoreActiveFromStorage();
        }
        loadSidebarState();
        loadAppointments();
        
        // Auto refresh every 30 seconds
        setInterval(() => {
            loadAppointments();
        }, 30000);
    });
</script>
</body>
</html>