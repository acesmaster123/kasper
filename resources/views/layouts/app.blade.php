<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Hospital Queue System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- SortableJS for drag and drop -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <style>
        /* === SIDEBAR THEME (from first dashboard) === */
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

        /* 🔥 Active state – solid bright blue */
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

        .sidebar.collapsed a.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 60%;
            background: linear-gradient(to bottom, var(--primary-color), #60a5fa);
            border-radius: 0 4px 4px 0;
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

        /* Responsive */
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

        /* === YOUR CUSTOM STYLES (drag & drop, department zone, etc.) === */
        /* Drag Drop Zones */
        .drag-drop-zone {
            padding: 12px 15px;
            margin: 10px 5px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            border: 2px dashed rgba(255, 255, 255, 0.8);
            text-align: center;
            min-height: 50px;
            transition: all var(--transition-speed);
        }

        .sidebar.collapsed .drag-drop-zone {
            padding: 15px 10px;
            margin: 10px 8px;
            min-height: 60px;
            border-width: 1px;
        }

        .drag-drop-zone.highlight {
            background: rgba(255, 255, 255, 0.2);
            border-color: var(--primary-color);
        }

        .drag-drop-zone p {
            margin: 0;
            font-size: 0.8rem;
            color: #ffffff;
            transition: all var(--transition-speed);
        }

        .sidebar.collapsed .drag-drop-zone p {
            opacity: 0;
            height: 0;
            overflow: hidden;
            margin: 0;
        }

        .drag-drop-icon {
            font-size: 1.5rem;
            color: #94a3b8;
            margin-bottom: 5px;
            display: none;
        }

        .sidebar.collapsed .drag-drop-icon {
            display: block;
        }

        /* Draggable Patient Items (in content) */
        .draggable-patient {
            cursor: move;
            padding: 8px 12px;
            margin: 4px 0;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 6px;
            border-left: 3px solid var(--primary-color);
            transition: all 0.2s;
        }

        .draggable-patient:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateX(5px);
        }

        .draggable-patient.dragging {
            opacity: 0.5;
            background: rgba(59, 130, 246, 0.3);
        }

        .patient-info-small {
            font-size: 0.8rem;
        }

        .patient-number {
            font-weight: bold;
            color: #60a5fa;
        }

        /* Department Drop Zone (floating panel) */
        .department-drop-zone {
            position: fixed;
            right: 20px;
            top: 100px;
            width: 300px;
            max-height: 80vh;
            overflow-y: auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            z-index: 100;
            display: none;
        }

        .department-drop-zone.show {
            display: block;
            animation: slideInRight 0.3s ease;
        }

        .drop-zone-header {
            background: linear-gradient(90deg, var(--primary-color), #2d8cf0);
            color: white;
            padding: 15px;
            border-radius: 12px 12px 0 0;
            font-weight: 600;
        }

        .drop-zone-list {
            padding: 15px;
            max-height: 400px;
            overflow-y: auto;
        }

        .drop-zone-item {
            padding: 10px;
            margin: 5px 0;
            background: #f8fafc;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            cursor: pointer;
            transition: all 0.2s;
        }

        .drop-zone-item:hover {
            background: #e0f2fe;
            border-color: var(--primary-color);
            transform: translateY(-2px);
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(100px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Mobile adjustments for department drop zone */
        @media (max-width: 992px) {
            .department-drop-zone {
                position: fixed;
                bottom: 0;
                top: auto;
                right: 0;
                width: 100%;
                max-height: 50vh;
                border-radius: 12px 12px 0 0;
            }

            .department-drop-zone.show {
                animation: slideUp 0.3s ease;
            }

            @keyframes slideUp {
                from {
                    transform: translateY(100%);
                }
                to {
                    transform: translateY(0);
                }
            }
        }

        /* History link extra styling (optional) */
        .sidebar a[href="/history"] {
            position: relative;
        }
        .sidebar a[href="/history"]::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(to bottom, #9334e6, #00acc1);
            opacity: 0;
            transition: opacity 0.3s;
            border-radius: 8px 0 0 8px;
        }
        .sidebar a[href="/history"]:hover::before,
        .sidebar a[href="/history"].active::before {
            opacity: 1;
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
        
        <!-- Drag Drop Zone for Quick Transfer -->
        <div class="drag-drop-zone" id="sidebarDropZone">
            <i class="fas fa-exchange-alt drag-drop-icon"></i>
            <p><strong>Reports & Analytics</strong></p>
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
        <i class="fas fa-calendar-check"></i>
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

<!-- Department Drop Zone (floating transfer panel) -->
<div class="department-drop-zone" id="departmentDropZone">
    <div class="drop-zone-header">
        <i class="fas fa-exchange-alt me-2"></i>Transfer Patient to Department
    </div>
    <div class="drop-zone-list" id="departmentList">
        <!-- Departments will be populated here -->
    </div>
</div>

<!-- Overlay for Mobile -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Content Area -->
<div class="content" id="mainContent">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // === DOM ELEMENTS ===
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('toggleSidebar');
    const mobileToggle = document.getElementById('mobileToggle');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const allLinks = document.querySelectorAll('.sidebar a');
    const sidebarDropZone = document.getElementById('sidebarDropZone');
    const departmentDropZone = document.getElementById('departmentDropZone');
    const departmentList = document.getElementById('departmentList');

    // Departments for transfer (used in drag-drop)
    const departments = [
        { name: 'Triage', icon: 'fa-stethoscope', color: '#4CAF50' },
        { name: 'Pharmacy', icon: 'fa-prescription-bottle-medical', color: '#9C27B0' },
        { name: 'Resident on Duty', icon: 'fa-user-md', color: '#2196F3' },
        { name: 'Pediatrician', icon: 'fa-baby', color: '#FF9800' },
        { name: 'Internal Medicine', icon: 'fa-heartbeat', color: '#F44336' },
        { name: 'Animal Bite', icon: 'fa-paw', color: '#795548' },
        { name: 'Laboratory', icon: 'fa-flask', color: '#00BCD4' },
        { name: 'X-ray', icon: 'fa-x-ray', color: '#673AB7' },
        { name: 'Billing', icon: 'fa-file-invoice-dollar', color: '#607D8B' }
    ];

    let draggedPatient = null;  // for drag-drop

    // === ACTIVE LINK MANAGEMENT (from first dashboard) ===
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
            setActiveLink(link, false); // don't re-save
            return true;
        }
        return false;
    }

    // Click handler for links
    allLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            setActiveLink(this, true);
            // Close mobile sidebar if needed
            if (window.innerWidth <= 992) {
                closeMobileSidebar();
            }
        });
    });

    // === SIDEBAR COLLAPSE TOGGLE ===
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

    // === DRAG & DROP FUNCTIONALITY (from your original) ===
    function initializeDragDrop() {
        const queueRows = document.querySelectorAll('tbody tr');
        queueRows.forEach(row => {
            row.setAttribute('draggable', 'true');
            
            row.addEventListener('dragstart', function(e) {
                const patientId = this.getAttribute('data-patient-id');
                const patientName = this.getAttribute('data-patient-name');
                const queueNumber = this.getAttribute('data-queue-number');
                const currentDepartment = this.getAttribute('data-current-dept');
                
                if (!patientId || patientId === 'null') {
                    console.error('Invalid patient ID found:', patientId);
                    e.preventDefault();
                    return;
                }
                
                draggedPatient = {
                    id: patientId,
                    name: patientName || 'Unknown Patient',
                    queueNumber: queueNumber || 'Unknown',
                    currentDepartment: currentDepartment || getCurrentDepartment()
                };
                
                this.classList.add('dragging');
                e.dataTransfer.setData('text/plain', patientId);
                e.dataTransfer.effectAllowed = 'move';
                
                showDepartmentDropZone();
            });
            
            row.addEventListener('dragend', function() {
                this.classList.remove('dragging');
            });
        });
        
        if (sidebarDropZone) {
            sidebarDropZone.addEventListener('dragover', function(e) {
                e.preventDefault();
                e.dataTransfer.dropEffect = 'move';
                this.classList.add('highlight');
            });
            
            sidebarDropZone.addEventListener('dragleave', function() {
                this.classList.remove('highlight');
            });
            
            sidebarDropZone.addEventListener('drop', function(e) {
                e.preventDefault();
                this.classList.remove('highlight');
                if (draggedPatient) {
                    showDepartmentDropZone();
                }
            });
        }
        
        populateDepartmentList();
    }

    function populateDepartmentList() {
        const currentDept = getCurrentDepartment();
        departmentList.innerHTML = '';
        
        departments.forEach(dept => {
            if (dept.name !== currentDept) {
                const div = document.createElement('div');
                div.className = 'drop-zone-item';
                div.innerHTML = `
                    <i class="fas ${dept.icon} me-2" style="color: ${dept.color}"></i>
                    <strong>${dept.name}</strong>
                    <small class="text-muted ms-2">Click to transfer</small>
                `;
                
                div.addEventListener('click', function() {
                    transferPatientToDepartment(dept.name);
                });
                
                div.addEventListener('dragover', function(e) {
                    e.preventDefault();
                    this.style.background = '#e0f2fe';
                });
                
                div.addEventListener('dragleave', function() {
                    this.style.background = '';
                });
                
                div.addEventListener('drop', function(e) {
                    e.preventDefault();
                    this.style.background = '';
                    transferPatientToDepartment(dept.name);
                });
                
                departmentList.appendChild(div);
            }
        });
    }

    function showDepartmentDropZone() {
        departmentDropZone.classList.add('show');
        populateDepartmentList();
    }

    function hideDepartmentDropZone() {
        departmentDropZone.classList.remove('show');
    }

    function getCurrentDepartment() {
        const path = window.location.pathname;
        if (path.startsWith('/queues/')) {
            return decodeURIComponent(path.replace('/queues/', ''));
        }
        return '';
    }

    function transferPatientToDepartment(targetDepartment) {
        if (!draggedPatient) {
            alert('No patient selected');
            return;
        }
        
        if (draggedPatient.currentDepartment === targetDepartment) {
            alert('Patient is already in this department');
            return;
        }
        
        if (!confirm(`Transfer ${draggedPatient.name} to ${targetDepartment}?`)) {
            return;
        }
        
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        
        fetch('/queues/transfer', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                patient_id: draggedPatient.id,
                to_department: targetDepartment
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification(`✅ Patient transferred to ${targetDepartment}`, 'success');
                setTimeout(() => window.location.reload(), 1000);
            } else {
                showNotification(`❌ ${data.message}`, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('❌ Transfer failed. Please try again.', 'error');
        })
        .finally(() => {
            hideDepartmentDropZone();
            draggedPatient = null;
        });
    }

    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show position-fixed`;
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        `;
        notification.innerHTML = `
            <strong>${type === 'success' ? '✓ Success' : type === 'error' ? '✗ Error' : 'ℹ Info'}</strong>
            <div>${message}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 5000);
    }

    // === EVENT LISTENERS ===
    toggleBtn.addEventListener('click', toggleSidebar);
    mobileToggle.addEventListener('click', toggleMobileSidebar);
    sidebarOverlay.addEventListener('click', closeMobileSidebar);

    // Close department drop zone when clicking outside
    document.addEventListener('click', (e) => {
        if (!departmentDropZone.contains(e.target) && !e.target.closest('tbody tr')) {
            hideDepartmentDropZone();
        }
    });

    // Handle window resize
    window.addEventListener('resize', () => {
        if (window.innerWidth > 992) {
            sidebar.classList.remove('show');
            sidebarOverlay.style.display = 'none';
        }
    });

    // Handle browser back/forward
    window.addEventListener('popstate', () => {
        if (!setActiveByUrl()) {
            restoreActiveFromStorage();
        }
    });

    // Close with Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            if (window.innerWidth <= 992 && sidebar.classList.contains('show')) {
                closeMobileSidebar();
            }
            if (departmentDropZone.classList.contains('show')) {
                hideDepartmentDropZone();
            }
        }
    });

    // === INITIALIZATION ===
    document.addEventListener('DOMContentLoaded', () => {
        // Active link: first try URL, then saved state
        if (!setActiveByUrl()) {
            restoreActiveFromStorage();
        }
        loadSidebarState();
        initializeDragDrop();  // your drag-drop setup
    });
</script>
</body>
</html>