<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tibungco Doctors Hospital Queues - Patient View</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            --radius-sm: 12px;
            --radius-md: 16px;
            --radius-lg: 24px;
            --number-black: #000000;
        }
        
        body {
            background: linear-gradient(135deg, #f8fafc 0%, #e7f5ff 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: var(--text-primary);
            padding: 0;
            margin: 0;
        }
        
        .header-container {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-dark) 100%);
            padding: 2rem 0;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-lg);
            position: relative;
            overflow: hidden;
        }
        
        .header-container::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, var(--accent-green), var(--accent-orange), var(--accent-red));
        }
        
        .main-title {
            font-weight: 800;
            font-size: 3rem;
            color: white;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            margin: 0;
            line-height: 1.2;
        }
        
        .hospital-icon {
            color: rgba(255, 255, 255, 0.9);
            font-size: 3rem;
            margin-right: 1.5rem;
        }
        
        .header-subtitle {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.5rem;
            margin: 0.5rem 0 0;
            font-weight: 400;
        }
        
        .refresh-indicator {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 60px;
            padding: 1rem 2rem;
            font-size: 1.2rem;
            border: 2px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
            display: flex;
            align-items: center;
            gap: 1rem;
            color: white;
            font-weight: 600;
        }
        
        .refresh-indicator i {
            animation: spin 2s linear infinite;
            font-size: 1.4rem;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .department-card {
            background: var(--bg-white);
            border-radius: var(--radius-lg);
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
            box-shadow: var(--shadow-lg);
            border: 2px solid var(--border-light);
            position: relative;
        }
        
        .department-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
            border-color: var(--primary-blue);
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-dark) 100%);
            border-bottom: none;
            padding: 2rem 1.5rem;
            color: white;
            position: relative;
        }
        
        .department-name {
            font-weight: 800;
            font-size: 1.8rem;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 0;
            line-height: 1.3;
        }
        
        .department-icon {
            font-size: 2rem;
            opacity: 0.9;
        }
        
        /* Queue counter removed - element deleted */
        
        .now-serving-header {
            background: linear-gradient(135deg, var(--accent-green) 0%, #37b24d 100%);
            color: white;
            text-align: center;
            padding: 1.5rem;
            margin: 0;
            font-size: 1.8rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1.5rem;
            letter-spacing: 2px;
        }
        
        .now-serving-header i {
            font-size: 2rem;
            animation: pulse 1.5s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
        
        .card-body {
            padding: 2rem;
        }
        
        .current-patient {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, #ffffff 100%);
            border-radius: var(--radius-lg);
            padding: 2.5rem 1rem;
            margin: 1.5rem 0 2rem;
            font-size: 5rem;
            font-weight: 900;
            color: var(--number-black) !important;
            border: 4px solid var(--accent-green);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
            position: relative;
            overflow: hidden;
            text-align: center;
            line-height: 1;
            background-color: #ffffff;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .current-patient::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, var(--accent-green), #4ade80);
        }
        
        .queue-list {
            margin-top: 2rem;
        }
        
        .queue-title {
            color: var(--text-primary);
            font-size: 1.4rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 3px solid var(--border-light);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .queue-title i {
            color: var(--primary-blue);
            font-size: 1.6rem;
        }
        
        .queue-number {
            background: linear-gradient(135deg, #ffffff, #f8f9fa);
            border-radius: var(--radius-md);
            padding: 1.5rem 1rem;
            margin: 1rem 0;
            font-size: 3rem;
            font-weight: 800;
            color: var(--number-black) !important;
            border: 2px solid var(--primary-blue);
            box-shadow: var(--shadow-md);
            transition: all 0.2s ease;
            text-align: center;
            line-height: 1.2;
            background-color: #ffffff;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }
        
        .queue-number:hover {
            transform: translateY(-3px);
            border-color: var(--primary-dark);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }
        
        .no-queue {
            background: var(--bg-light);
            border-radius: var(--radius-lg);
            padding: 3rem 2rem;
            color: var(--text-secondary);
            font-weight: 700;
            font-size: 1.8rem;
            border: 3px dashed var(--border-light);
            margin-top: 2rem;
            text-align: center;
        }
        
        .no-queue i {
            font-size: 4rem;
            color: var(--accent-green);
            margin-bottom: 1.5rem;
        }
        
        .patient-counter {
            background: var(--bg-lighter);
            border-radius: var(--radius-md);
            padding: 1.25rem;
            text-align: center;
            margin-top: 1.5rem;
            border: 2px solid var(--border-light);
        }
        
        .patient-counter .current {
            color: var(--accent-green);
            font-weight: 800;
            font-size: 1.4rem;
        }
        
        .patient-counter .waiting {
            color: var(--accent-red);
            font-weight: 700;
            font-size: 1.4rem;
        }
        
        .footer-note {
            background: var(--bg-white);
            border-radius: var(--radius-lg);
            padding: 2rem;
            margin-top: 3rem;
            color: var(--text-secondary);
            font-size: 1.3rem;
            border: 2px solid var(--border-light);
            box-shadow: var(--shadow-lg);
            text-align: center;
        }
        
        .footer-note i {
            color: var(--primary-blue);
            margin-right: 0.75rem;
            font-size: 1.5rem;
        }
        
        .footer-note span {
            font-weight: 600;
        }
        
        .time-display {
            background: var(--bg-white);
            border-radius: var(--radius-md);
            padding: 1rem 2rem;
            color: var(--text-primary);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 1rem;
            border: 2px solid var(--border-light);
            margin-left: auto;
            font-size: 1.2rem;
        }
        
        .time-display i {
            color: var(--primary-blue);
            font-size: 1.4rem;
        }
        
        /* Make cards wider on large screens */
        @media (min-width: 1400px) {
            .col-xxl-3 {
                flex: 0 0 auto;
                width: 25%;
            }
        }
        
        @media (min-width: 1600px) {
            .container {
                max-width: 95%;
            }
        }
        
        @media (max-width: 768px) {
            .main-title {
                font-size: 2.5rem;
            }
            
            .header-subtitle {
                font-size: 1.2rem;
            }
            
            .refresh-indicator {
                margin-top: 1rem;
                justify-content: center;
                padding: 0.75rem 1.5rem;
                font-size: 1rem;
            }
            
            .current-patient {
                font-size: 3.5rem;
                padding: 1.5rem 0.5rem;
            }
            
            .queue-number {
                font-size: 2.2rem;
                padding: 1rem;
            }
            
            .time-display {
                margin: 1rem auto 0;
                justify-content: center;
                width: 100%;
            }
            
            .department-name {
                font-size: 1.5rem;
            }
            
            .now-serving-header {
                font-size: 1.4rem;
                padding: 1rem;
            }
        }
        
        .dept-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.25);
            border-radius: 8px;
            padding: 0.25rem 0.75rem;
            font-size: 1rem;
            margin-left: 0.75rem;
            vertical-align: middle;
            font-weight: 600;
        }

        /* Extract only the number part from queue display */
        .queue-number, .current-patient {
            font-family: 'Courier New', monospace;
            letter-spacing: 4px;
        }
        
        /* Badge for "Now Serving" */
        .serving-badge {
            background-color: var(--accent-green);
            color: white;
            font-size: 1rem;
            padding: 0.5rem 1rem;
            border-radius: 30px;
            display: inline-block;
            margin-top: 0.5rem;
            font-weight: 600;
        }
        
        /* Make row wider */
        .row {
            margin-right: -1rem;
            margin-left: -1rem;
        }
        
        .col-xl-3, .col-lg-4, .col-md-6 {
            padding-right: 1rem;
            padding-left: 1rem;
        }
        
        /* Add spacing for main content since stats bar is removed */
        .departments-grid {
            margin-top: 1rem;
        }
        
        /* High contrast mode for numbers */
        .current-patient, .queue-number {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            font-weight: 900;
        }
    </style>
    <meta http-equiv="refresh" content="5"> <!-- auto refresh -->
</head>
<body>

<div class="header-container">
    <div class="container">
        <div class="d-flex flex-column flex-md-row align-items-center justify-content-between">
            <div class="text-center text-md-start mb-3 mb-md-0">
                <div class="d-flex align-items-center justify-content-center justify-content-md-start">
                    <i class="fas fa-hospital-alt hospital-icon"></i>
                    <div>
                        <h1 class="main-title">Tibungco Doctors Hospital</h1>
                        <p class="header-subtitle">Real-time Patient Queue Display System</p>
                    </div>
                </div>
            </div>
            <div class="d-flex flex-column flex-sm-row align-items-center gap-3">
                <div class="time-display">
                    <i class="fas fa-clock"></i>
                    <span id="currentTime"></span>
                </div>
                <div class="refresh-indicator">
                    <i class="fas fa-sync-alt"></i>
                    <span>Auto-refresh: 5s</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <!-- Departments Grid - Stats Bar Removed -->
    <div class="row g-4 departments-grid">
        @foreach($queues as $department => $patients)
            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12">
                <div class="department-card">
                    <div class="card-header">
                        <h3 class="department-name">
                            <i class="fas fa-clinic-medical department-icon"></i>{{ $department }}
                            <span class="dept-badge">{{ substr($department, 0, 3) }}</span>
                        </h3>
                        <!-- Queue counter completely removed -->
                    </div>
                    
                    <!-- Now Serving Header - Larger -->
                    <div class="now-serving-header">
                        <i class="fas fa-user-md"></i>
                        NOW SERVING
                        <i class="fas fa-user-injured"></i>
                    </div>
                    
                    <div class="card-body">
                        @if($patients->count() > 0)
                            <!-- Current Patient (First in queue) - Extra Large Numbers in Black -->
                            @php
                                $currentPatient = $patients->first();
                                // Extract only the numeric part from the queue number
                                $currentNumber = preg_replace('/[^0-9]/', '', generateQueueNumber($department, $currentPatient->queue_number));
                                $remainingPatients = $patients->slice(1);
                            @endphp
                            
                            <div class="current-patient text-center">
                                {{ $currentNumber }}
                            </div>
                            
                            <!-- Upcoming Patients - Large Numbers in Black -->
                            @if($remainingPatients->count() > 0)
                                <div class="queue-list">
                                    <div class="queue-title">
                                        <i class="fas fa-clock"></i>
                                        Upcoming Patients
                                    </div>
                                    
                                    @foreach($remainingPatients->take(4) as $p)
                                        @php
                                            $queueNumber = preg_replace('/[^0-9]/', '', generateQueueNumber($department, $p->queue_number));
                                        @endphp
                                        <div class="queue-number text-center">
                                            {{ $queueNumber }}
                                        </div>
                                    @endforeach
                                    
                                    @if($patients->count() > 5)
                                        <div class="patient-counter text-center">
                                            <span class="waiting">{{ $patients->count() - 1 }} waiting</span>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="text-center mt-4">
                                    <span class="serving-badge">
                                        <i class="fas fa-check me-2"></i> No one waiting
                                    </span>
                                </div>
                            @endif
                        @else
                            <div class="no-queue">
                                <i class="fas fa-check-circle"></i>
                                <p class="mb-2">No patients in queue</p>
                                <small class="text-muted" style="font-size: 1.2rem;">Department available</small>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    
    <!-- Footer with larger text -->
    <div class="footer-note">
        <div class="row align-items-center">
            <div class="col-md-4 text-center text-md-start mb-3 mb-md-0">
                <i class="fas fa-exclamation-circle"></i>
                <span>Updates every 5 seconds</span>
            </div>
            <div class="col-md-4 text-center mb-3 mb-md-0">
                <i class="fas fa-user-clock"></i>
                <span>First number is being served</span>
            </div>
            <div class="col-md-4 text-center text-md-end">
                <i class="fas fa-hospital-user"></i>
                <span>Tibungco Doctors Hospital</span>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Update current time with larger format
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
        document.getElementById('currentTime').innerHTML = `${dateString}<br><span style="font-size: 1.4rem; font-weight: 700;">${timeString}</span>`;
    }
    
    // Update time immediately and every second
    updateTime();
    setInterval(updateTime, 1000);
    
    // Add subtle animation to queue numbers when page loads
    document.addEventListener('DOMContentLoaded', function() {
        // Animate current patient numbers
        const currentPatients = document.querySelectorAll('.current-patient');
        currentPatients.forEach((patient, index) => {
            patient.style.animationDelay = `${index * 0.1}s`;
        });
        
        // Add pulse animation to "Now Serving" icons
        const nowServingIcons = document.querySelectorAll('.now-serving-header i');
        nowServingIcons.forEach((icon, index) => {
            icon.style.animationDelay = `${index * 0.5}s`;
        });
        
        // Add hover effects to department cards
        const departmentCards = document.querySelectorAll('.department-card');
        departmentCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    });
    
    // Add visual feedback on auto-refresh
    let isRefreshing = false;
    document.addEventListener('visibilitychange', function() {
        if (!document.hidden && !isRefreshing) {
            isRefreshing = true;
            const refreshIndicator = document.querySelector('.refresh-indicator');
            refreshIndicator.style.background = 'rgba(255, 255, 255, 0.35)';
            
            setTimeout(() => {
                refreshIndicator.style.background = 'rgba(255, 255, 255, 0.2)';
                isRefreshing = false;
            }, 1000);
        }
    });
</script>

</body>
</html>