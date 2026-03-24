@extends('layouts.app')

@section('content')
@php
    // Function to get department-specific icon
    function getDepartmentIcon($department) {
        $department = strtolower(trim($department));
        
        $iconMap = [
            // Emergency & Critical Care
            'emergency' => 'fa-ambulance',
            'triage' => 'fa-stethoscope',
            'urgent care' => 'fa-first-aid',
            'critical care' => 'fa-heartbeat',
            'icu' => 'fa-procedures',
            
            // Medical Departments
            'internal medicine' => 'fa-heartbeat',
            'general medicine' => 'fa-stethoscope',
            'family medicine' => 'fa-users',
            
            // Specialized Medical
            'cardiology' => 'fa-heart',
            'neurology' => 'fa-brain',
            'orthopedics' => 'fa-bone',
            'dermatology' => 'fa-allergies',
            'gastroenterology' => 'fa-stomach',
            'pulmonology' => 'fa-lungs',
            'nephrology' => 'fa-kidneys',
            'urology' => 'fa-bladder',
            'hematology' => 'fa-tint',
            
            // Surgical
            'surgery' => 'fa-syringe',
            'operating room' => 'fa-cut',
            'or' => 'fa-cut',
            'anesthesia' => 'fa-vial',
            
            // Women & Children
            'pediatrician' => 'fa-baby',
            'obstetrics' => 'fa-baby-carriage',
            'gynecology' => 'fa-female',
            'ob-gyn' => 'fa-female',
            'maternity' => 'fa-baby',
            'neonatal' => 'fa-baby',
            
            // Support Services
            'pharmacy' => 'fa-prescription-bottle-medical',
            'laboratory' => 'fa-flask',
            'lab' => 'fa-flask',
            'radiology' => 'fa-x-ray',
            'x-ray' => 'fa-x-ray',
            'imaging' => 'fa-x-ray',
            'ultrasound' => 'fa-wave-square',
            'mri' => 'fa-magnet',
            'ct scan' => 'fa-layer-group',
            
            // Outpatient Services
            'opd' => 'fa-clinic-medical',
            'outpatient' => 'fa-clinic-medical',
            'clinic' => 'fa-clinic-medical',
            
            // Specialty Clinics
            'dental' => 'fa-tooth',
            'eye' => 'fa-eye',
            'ophthalmology' => 'fa-eye',
            'ent' => 'fa-ear',
            'ear nose throat' => 'fa-ear',
            'psychiatry' => 'fa-brain',
            'mental health' => 'fa-brain',
            
            // Rehabilitation
            'physical therapy' => 'fa-hands-helping',
            'rehabilitation' => 'fa-wheelchair',
            'physiotherapy' => 'fa-hands-helping',
            
            // Administrative
            'billing' => 'fa-file-invoice-dollar',
            'cashier' => 'fa-cash-register',
            'registration' => 'fa-clipboard-check',
            'admitting' => 'fa-clipboard-check',
            'records' => 'fa-folder',
            'medical records' => 'fa-folder',
            
            // Diagnostic
            'ecg' => 'fa-heartbeat',
            'ekg' => 'fa-heartbeat',
            'endoscopy' => 'fa-microscope',
            'pathology' => 'fa-microscope',
            
            // Special Services
            'dialysis' => 'fa-filter',
            'oncology' => 'fa-ribbon',
            'cancer' => 'fa-ribbon',
            'radiotherapy' => 'fa-radiation',
            'vaccination' => 'fa-syringe',
            'immunization' => 'fa-syringe',
            
            // Animal Related
            'animal bite' => 'fa-paw',
            'rabies' => 'fa-paw',
            'veterinary' => 'fa-paw',
            
            // Staff & Support
            'resident' => 'fa-user-md',
            'rod' => 'fa-user-md',
            'doctor' => 'fa-user-md',
            'nurse' => 'fa-user-nurse',
            'staff' => 'fa-users',
            
            // Default fallback
            'default' => 'fa-hospital'
        ];
        
        // Check for exact matches first
        foreach ($iconMap as $key => $icon) {
            if (strpos($department, $key) !== false) {
                return $icon;
            }
        }
        
        // Check for partial matches
        $words = explode(' ', $department);
        foreach ($words as $word) {
            if (isset($iconMap[$word])) {
                return $iconMap[$word];
            }
        }
        
        return $iconMap['default'];
    }
    
    // CHANGED: Function to format queue number (now 3 digits only)
  function formatQueueNumber($queueNumber) {
    return str_pad($queueNumber, 3, '0', STR_PAD_LEFT);
}
    $departmentIcon = getDepartmentIcon($department);
@endphp

<div class="queue-container">
    <!-- Department Header -->
    <div class="department-header">
        <div class="container">
            <div class="header-content">
                <div class="department-info">
                    <div class="department-icon-header">
                        <i class="fas {{ $departmentIcon }}"></i>
                    </div>
                    <div class="department-text">
                        <h1 class="department-title">
                            {{ $department }} Department
                        </h1>
                        <p class="department-subtitle">
                            <i class="fas fa-clock"></i> Real-time Queue Management
                        </p>
                    </div>
                </div>
                <div class="header-actions">
                    <div class="current-time">
                        <i class="fas fa-clock me-2"></i>
                        <span id="liveTime"></span>
                    </div>
                    <div class="header-badges">
                        <span class="badge status-badge">
                            <i class="fas fa-circle"></i> Live
                        </span>
                        <span class="badge patient-badge">
                            <i class="fas fa-users"></i> {{ $queues->count() }} Waiting
                        </span>
                    </div>
                    <button class="btn btn-outline-light refresh-btn" onclick="window.location.reload()">
                        <i class="fas fa-sync-alt me-2"></i>Refresh
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <!-- Stats Overview -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-card-icon patients">
                    <i class="fas {{ $departmentIcon }}"></i>
                </div>
                <div class="stat-card-content">
                    <h3>{{ $queues->count() }}</h3>
                    <p>Patients in Queue</p>
                    <div class="stat-tag">
                        <i class="fas fa-arrow-up"></i> Active
                    </div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-card-icon serving">
                    <i class="fas fa-user-check"></i>
                </div>
                <div class="stat-card-content">
                    <!-- CHANGED: Changed from 0000 to 000 -->
                    <h3>{{ $queues->count() > 0 ? formatQueueNumber($queues->first()->queue_number) : '000' }}</h3>
                    <p>Currently Serving</p>
                    @if($queues->count() > 0)
                    <div class="patient-name-sm">
                        {{ $queues->first()->patient_name }}
                    </div>
                    @endif
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-card-icon today">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-card-content">
                    <h3>{{ $todayCount ?? '0' }}</h3>
                    <p>Today's Total</p>
                    <div class="stat-tag">
                        <i class="fas fa-history"></i> {{ now()->format('M d') }}
                    </div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-card-icon wait">
                    <i class="fas fa-stopwatch"></i>
                </div>
                <div class="stat-card-content">
                    <h3>{{ max(15, $queues->count() * 15) }}m</h3>
                    <p>Est. Wait Time</p>
                    <div class="stat-tag">
                        <i class="fas fa-users"></i> {{ $queues->count() }} in line
                    </div>
                </div>
            </div>
        </div>

        <!-- Announcement Control -->
        <div class="announcement-control mb-3">
            <div class="announce-card">
                <div class="announce-icon">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <div class="announce-content">
                    <h4>Announce Patient</h4>
                    <p>Call patient to consultation room. You can announce current patient or select any patient from the queue.</p>
                </div>
                <button class="btn btn-primary announce-btn" id="announceCurrentBtn" 
                        {{ $queues->count() == 0 ? 'disabled' : '' }}>
                    <i class="fas fa-bullhorn me-2"></i>
                    Announce Now
                </button>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="content-grid">
            <!-- Add Patient Form -->
            <div class="content-card form-section">
                <div class="card-header">
                    <div class="header-title">
                        <div class="header-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div>
                            <h3>New Patient Registration</h3>
                            <p class="header-subtitle">Quick add to {{ $department }} queue</p>
                        </div>
                    </div>
                    <div class="header-badge">
                        <span class="badge"><i class="fas fa-bolt"></i> Fast Track</span>
                    </div>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('queues.store') }}" id="patientForm" class="modern-form">
                        @csrf
                        <input type="hidden" name="department" value="{{ $department }}">
                        <input type="hidden" name="print_ticket" id="printTicket" value="1">
                        
                        <div class="form-group">
                            <label for="patientName" class="form-label">
                                <div class="label-icon">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div class="label-text">
                                    <span>Patient Full Name</span>
                                    <small>Required field</small>
                                </div>
                            </label>
                            <div class="input-with-icon">
                                <input type="text" 
                                       name="patient_name" 
                                       id="patientName"
                                       class="form-control" 
                                       placeholder="Enter patient's complete name" 
                                       required
                                       autofocus>
                                <div class="input-icon">
                                    <i class="fas fa-user-edit"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="patientAge" class="form-label">
                                    <div class="label-icon">
                                        <i class="fas fa-birthday-cake"></i>
                                    </div>
                                    <div class="label-text">
                                        <span>Age</span>
                                        <small>Years</small>
                                    </div>
                                </label>
                                <div class="input-with-icon">
                                    <input type="number" 
                                           name="age" 
                                           id="patientAge"
                                           class="form-control" 
                                           placeholder="0" 
                                           min="0" 
                                           max="120">
                                    <div class="input-icon">
                                        <i class="fas fa-calendar-alt"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">
                                    <div class="label-icon">
                                        <i class="fas fa-venus-mars"></i>
                                    </div>
                                    <div class="label-text">
                                        <span>Gender</span>
                                        <small>Optional</small>
                                    </div>
                                </label>
                                <div class="select-with-icon">
                                    <select name="gender" class="form-control">
                                        <option value="">Select Gender</option>
                                        <option value="M">Male</option>
                                        <option value="F">Female</option>
                                        <option value="O">Other</option>
                                    </select>
                                    <div class="select-icon">
                                        <i class="fas fa-chevron-down"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="patientCase" class="form-label">
                                <div class="label-icon">
                                    <i class="fas fa-stethoscope"></i>
                                </div>
                                <div class="label-text">
                                    <span>Medical Case / Reason</span>
                                    <small>Brief description</small>
                                </div>
                            </label>
                            <div class="input-with-icon">
                                <textarea name="case_details" 
                                          id="patientCase" 
                                          class="form-control" 
                                          rows="2" 
                                          placeholder="Describe the patient's condition or reason for visit"></textarea>
                                <div class="input-icon">
                                    <i class="fas fa-file-medical"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="button" class="btn btn-outline" id="previewBtn">
                                <i class="fas fa-eye"></i>
                                <span>Preview Ticket</span>
                            </button>
                            <button type="submit" class="btn btn-primary" id="addPatientBtn">
                                <i class="fas fa-plus-circle"></i>
                                <span>Add to Queue</span>
                            </button>
                        </div>
                        
                        <div class="form-footer">
                            <div class="form-note">
                                <i class="fas fa-info-circle"></i>
                                <span>Ticket will be printed automatically</span>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Current Queue -->
            <div class="content-card queue-section">
                <div class="card-header">
                    <div class="header-title">
                        <div class="header-icon">
                            <i class="fas fa-list-ol"></i>
                        </div>
                        <div>
                            <h3>Active Queue</h3>
                            <p class="header-subtitle">Real-time patient flow</p>
                        </div>
                    </div>
                    <div class="header-actions">
                        <div class="queue-info">
                            <div class="refresh-indicator">
                                <i class="fas fa-sync-alt spinning"></i>
                                <span>Auto-refreshes every 1Min</span>
                            </div>
                            <div class="queue-stats">
                                <span class="stat">
                                    <i class="fas fa-users"></i>
                                    {{ $queues->count() }} Waiting
                                </span>
                                <span class="stat">
                                    <i class="fas fa-clock"></i>
                                    {{ $queues->count() * 15 }} min avg
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card-body">
                    @if($queues->count() > 0)
                        <div class="table-container">
                            <table class="modern-table">
                                <thead>
                                    <tr>
                                        <th>
                                            <div class="th-content">
                                                <i class="fas fa-hashtag"></i>
                                                <span>Queue No.</span>
                                            </div>
                                        </th>
                                        <th>
                                            <div class="th-content">
                                                <i class="fas fa-user-injured"></i>
                                                <span>Patient Details</span>
                                            </div>
                                        </th>
                                        <th>
                                            <div class="th-content">
                                                <i class="fas fa-history"></i>
                                                <span>Time & Status</span>
                                            </div>
                                        </th>
                                        <th class="text-center">
                                            <div class="th-content">
                                                <i class="fas fa-cogs"></i>
                                                <span>Actions</span>
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($queues as $index => $q)
                                    <tr class="{{ $loop->first ? 'current-serving' : '' }}"
                                        data-patient-id="{{ $q->id }}"
                                        data-patient-name="{{ $q->patient_name }}"
                                        data-queue-number="{{ formatQueueNumber($q->queue_number) }}"
                                        data-current-dept="{{ $department }}">
                                        <td>
                                            <div class="queue-number-container">
                                                <div class="queue-number">
                                                    {{ formatQueueNumber($q->queue_number) }}
                                                </div>
                                                @if($loop->first)
                                                    <div class="current-badge">
                                                        <i class="fas fa-bullhorn"></i>
                                                        <span>NOW SERVING</span>
                                                    </div>
                                                @elseif($index == 1)
                                                    <div class="next-badge">
                                                        <span>NEXT</span>
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="patient-info">
                                                <div class="patient-name">
                                                    <div class="patient-icon">
                                                        <i class="fas fa-user"></i>
                                                    </div>
                                                    <div class="patient-details">
                                                        <strong>{{ $q->patient_name }}</strong>
                                                        <div class="patient-meta">
                                                            @if($q->age)
                                                                <span class="meta-item">
                                                                    <i class="fas fa-birthday-cake"></i>
                                                                    {{ $q->age }} years
                                                                </span>
                                                            @endif
                                                            @if($q->gender)
                                                                <span class="meta-item">
                                                                    <i class="fas fa-{{ $q->gender == 'M' ? 'mars' : ($q->gender == 'F' ? 'venus' : 'genderless') }}"></i>
                                                                    {{ $q->gender == 'M' ? 'Male' : ($q->gender == 'F' ? 'Female' : 'Other') }}
                                                                </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                                @if($q->case_details)
                                                    <div class="case-details">
                                                        <i class="fas fa-file-medical-alt"></i>
                                                        <span>{{ $q->case_details }}</span>
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="time-status">
                                                <div class="time-info">
                                                    <div class="time-icon">
                                                        <i class="fas fa-clock"></i>
                                                    </div>
                                                    <div class="time-details">
                                                        <span class="arrival-time">{{ $q->created_at->format('h:i A') }}</span>
                                                        <small class="elapsed-time">Arrived {{ $q->created_at->diffForHumans() }}</small>
                                                    </div>
                                                </div>
                                                <div class="status-indicator">
                                                    @if($loop->first)
                                                        <span class="status active">
                                                            <i class="fas fa-circle"></i>
                                                            In Consultation
                                                        </span>
                                                    @else
                                                        <span class="status waiting">
                                                            <i class="fas fa-clock"></i>
                                                            Waiting
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                @if(!$loop->first)

                                                @endif
                                                
                                                <!-- Announce Button for All Patients -->
                                                <button type="button" class="btn btn-info btn-action announce-btn-row" 
                                                        data-patient-name="{{ $q->patient_name }}"
                                                        data-queue-number="{{ formatQueueNumber($q->queue_number) }}"
                                                        title="Announce Patient">
                                                    <i class="fas fa-bullhorn"></i>
                                                </button>
                                                
                                                <button type="button" class="btn btn-outline btn-action reprint-btn" 
                                                        data-patient-name="{{ $q->patient_name }}"
                                                        data-queue-number="{{ formatQueueNumber($q->queue_number) }}"
                                                        title="Reprint Ticket">
                                                    <i class="fas fa-print"></i>
                                                </button>
                                                

                                                <form method="POST" action="{{ route('queues.destroy', $q->id) }}" 
                                                      class="action-form" onsubmit="return confirmMarkServed()">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-success btn-action" 
                                                            title="Mark as Served">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="queue-summary">
                            <div class="summary-item">
                                <i class="fas fa-users"></i>
                                <span>Total in Queue: <strong>{{ $queues->count() }}</strong></span>
                            </div>
                            <div class="summary-item">
                                <i class="fas fa-clock"></i>
                                <span>Estimated Wait: <strong>{{ $queues->count() * 15 }} minutes</strong></span>
                            </div>
                            <div class="summary-item">
                                <i class="fas fa-chart-line"></i>
                                <span>Queue Speed: <strong>15 min/patient</strong></span>
                            </div>
                        </div>
                    @else
                        <div class="empty-state">
                            <div class="empty-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <h4>Queue is Currently Empty</h4>
                            <p>No patients are waiting in the {{ $department }} queue. Add a new patient to begin.</p>
                            <button class="btn btn-primary" onclick="document.getElementById('patientName').focus()">
                                <i class="fas fa-user-plus me-2"></i>Add First Patient
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Ticket Preview Modal -->
<div class="modal fade" id="ticketPreviewModal" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-ticket-alt me-2"></i>Queue Ticket Preview
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="ticket-preview-wrapper">
                    <div class="thermal-ticket" id="ticketPreview">
                        <!-- Ticket content will be generated here -->
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Cancel
                </button>
                <button type="button" class="btn btn-primary" id="printTicketBtn">
                    <i class="fas fa-print me-2"></i>Print & Add
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Department Transfer Modal -->
<!-- Update the transfer modal to show arrival time -->
<!-- Department Transfer Modal -->
<div class="modal fade" id="transferModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-exchange-alt me-2"></i>Transfer Patient
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="transfer-info">
                    <div class="patient-detail">
                        <i class="fas fa-user"></i>
                        <div>
                            <strong id="transferPatientName"></strong>
                            <small>Queue: <span id="transferQueueNumber"></span></small>
                            <small class="d-block text-muted mt-1">
                                <i class="fas fa-clock me-1"></i>
                                Arrived: <span id="transferArrivalTime"></span>
                            </small>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-warning mt-3">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Important:</strong> Transferred patient will be placed at the <strong>END</strong> of the queue in the destination department.
                </div>
                
                <div class="form-group mt-3">
                    <label class="form-label">Select Destination Department</label>
                    <select class="form-control" id="transferDepartment">
                        <option value="">Choose department...</option>
                        @foreach(['Emergency', 'Triage', 'Pharmacy', 'Pediatrcian', 'Internal Medicine', 'Animal Bite', 'Laboratory', 'X-ray', 'Billing', 'Resident On Duty'] as $dept)
                            @if($dept != $department)
                                <option value="{{ $dept }}">{{ $dept }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                
                <div class="form-group mt-3">
                    <label class="form-label">Transfer Reason (Optional)</label>
                    <textarea class="form-control" id="transferReason" rows="2" placeholder="Reason for transfer..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirmTransferBtn">
                    <i class="fas fa-exchange-alt me-2"></i>Transfer to End of Queue
                </button>
            </div>
        </div>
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
        --accent-purple: #9775fa;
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

    .queue-container {
        background: linear-gradient(135deg, #f8fafc 0%, #e7f5ff 100%);
        min-height: 100vh;
        padding-bottom: 3rem;
    }

    /* Department Header */
    .department-header {
        background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-dark) 100%);
        color: white;
        padding: 1.25rem 0;
        margin-bottom: 2rem;
        box-shadow: var(--shadow-md);
        position: relative;
        overflow: hidden;
    }

    .department-header::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
        background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23ffffff' fill-opacity='0.05' fill-rule='evenodd'/%3E%3C/svg%3E");
        opacity: 0.1;
    }

    .header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1.5rem;
        position: relative;
        z-index: 1;
    }

    .department-info {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        flex: 1;
        min-width: 300px;
    }

    .department-icon-header {
        width: 70px;
        height: 70px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: var(--radius-lg);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: white;
        border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .department-text {
        flex: 1;
    }

    .department-title {
        font-size: 1.75rem;
        font-weight: 700;
        margin: 0;
        color: white;
        line-height: 1.2;
    }

    .department-subtitle {
        font-size: 0.9rem;
        opacity: 0.9;
        margin: 0.25rem 0 0;
        color: rgba(255, 255, 255, 0.9);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .header-actions {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .current-time {
        background: rgba(255, 255, 255, 0.15);
        padding: 0.5rem 1rem;
        border-radius: var(--radius-sm);
        font-weight: 500;
        display: flex;
        align-items: center;
        font-size: 0.875rem;
    }

    .header-badges {
        display: flex;
        gap: 0.5rem;
    }

    .header-badges .badge {
        padding: 0.5rem 0.75rem;
        border-radius: var(--radius-sm);
        font-size: 0.75rem;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .status-badge {
        background: var(--accent-green);
        color: white;
    }

    .patient-badge {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .refresh-btn {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: var(--radius-sm);
        font-size: 0.875rem;
        transition: all 0.2s;
    }

    .refresh-btn:hover {
        background: rgba(255, 255, 255, 0.2);
        border-color: white;
        transform: translateY(-1px);
    }

    /* Announcement Control */
    .announcement-control {
        margin-bottom: 2rem;
    }

    .announce-card {
        background: var(--bg-white);
        border-radius: var(--radius-lg);
        padding: 1.5rem;
        box-shadow: var(--shadow-md);
        border: 1px solid var(--border-light);
        display: flex;
        align-items: center;
        gap: 1.25rem;
        transition: all 0.3s ease;
        height: 100%;
        position: relative;
        overflow: hidden;
        border-left: 4px solid var(--primary-blue);
    }

    .announce-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
    }

    .announce-icon {
        width: 50px;
        height: 50px;
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
        flex-shrink: 0;
        background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-light) 100%);
    }

    .announce-content {
        flex: 1;
    }

    .announce-content h4 {
        font-size: 1.1rem;
        font-weight: 600;
        margin: 0 0 0.25rem;
        color: var(--text-primary);
    }

    .announce-content p {
        font-size: 0.85rem;
        color: var(--text-secondary);
        margin: 0;
        line-height: 1.4;
    }

    .announce-card .btn {
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        font-size: 0.875rem;
        white-space: nowrap;
    }

    /* Announce Button in Table */
    .announce-btn-row {
        background: var(--primary-blue);
        color: white;
        border: none;
    }

    .announce-btn-row:hover {
        background: var(--primary-dark);
        color: white;
    }

    /* Stats Grid - Enhanced */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 1.25rem;
        margin-bottom: 2rem;
    }

    .stat-card {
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

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-lg);
        border-color: var(--primary-light);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: var(--primary-blue);
    }

    .stat-card.serving::before { background: var(--accent-green); }
    .stat-card.today::before { background: var(--accent-orange); }
    .stat-card.wait::before { background: var(--accent-red); }

    .stat-card-icon {
        width: 60px;
        height: 60px;
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        color: white;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .stat-card-icon.patients { 
        background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-light) 100%); 
    }
    .stat-card-icon.serving { 
        background: linear-gradient(135deg, var(--accent-green) 0%, #51cf66 100%); 
    }
    .stat-card-icon.today { 
        background: linear-gradient(135deg, var(--accent-orange) 0%, #ffa94d 100%); 
    }
    .stat-card-icon.wait { 
        background: linear-gradient(135deg, var(--accent-red) 0%, #ff6b6b 100%); 
    }

    .stat-card-content {
        flex: 1;
    }

    .stat-card-content h3 {
        font-size: 2rem;
        font-weight: 800;
        margin: 0;
        color: var(--text-primary);
        line-height: 1.2;
        letter-spacing: -0.5px;
    }

    .stat-card-content p {
        font-size: 0.875rem;
        color: var(--text-secondary);
        margin: 0.25rem 0;
        font-weight: 500;
    }

    .patient-name-sm {
        font-size: 0.8rem;
        color: var(--accent-green);
        font-weight: 600;
        margin-top: 0.25rem;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .patient-name-sm::before {
        content: '👤';
        font-size: 0.7rem;
    }

    .stat-tag {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        background: var(--bg-light);
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-size: 0.75rem;
        color: var(--text-light);
        margin-top: 0.5rem;
    }

    /* Enhanced Form Styles */
    .form-section {
        background: var(--bg-white);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border-light);
    }

    .card-header {
        padding: 1.5rem;
        border-bottom: 1px solid var(--border-lighter);
        background: linear-gradient(90deg, var(--bg-light) 0%, var(--bg-lighter) 100%);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .header-title {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .header-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-light) 100%);
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.25rem;
        box-shadow: 0 4px 6px rgba(44, 123, 229, 0.2);
    }

    .header-title h3 {
        font-size: 1.25rem;
        font-weight: 600;
        margin: 0;
        color: var(--text-primary);
    }

    .header-subtitle {
        font-size: 0.875rem;
        color: var(--text-secondary);
        margin: 0.25rem 0 0;
    }

    .header-badge .badge {
        background: linear-gradient(135deg, var(--accent-orange) 0%, #ffa94d 100%);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 2px 4px rgba(255, 146, 43, 0.2);
    }

    .modern-form {
        padding: 1.5rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 0.75rem;
    }

    .label-icon {
        width: 36px;
        height: 36px;
        background: var(--bg-light);
        border-radius: var(--radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-blue);
        font-size: 0.875rem;
    }

    .label-text {
        flex: 1;
    }

    .label-text span {
        display: block;
        font-weight: 600;
        color: var(--text-primary);
        font-size: 0.9375rem;
    }

    .label-text small {
        display: block;
        font-size: 0.75rem;
        color: var(--text-light);
        margin-top: 0.125rem;
    }

    .input-with-icon {
        position: relative;
    }

    .input-with-icon .form-control {
        padding-right: 3rem;
        height: 48px;
        font-size: 0.9375rem;
        border: 1px solid var(--border-light);
        border-radius: var(--radius-md);
        transition: all 0.2s;
    }

    .input-with-icon .form-control:focus {
        border-color: var(--primary-blue);
        box-shadow: 0 0 0 3px rgba(44, 123, 229, 0.1);
    }

    .input-icon {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-light);
        font-size: 0.875rem;
    }

    textarea.form-control {
        min-height: 80px;
        resize: vertical;
        padding-top: 0.75rem;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    .select-with-icon {
        position: relative;
    }

    .select-with-icon select {
        padding-right: 2.5rem;
        height: 48px;
        appearance: none;
    }

    .select-icon {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-light);
        pointer-events: none;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }

    .btn {
        padding: 0.875rem 1.5rem;
        border-radius: var(--radius-md);
        font-weight: 600;
        font-size: 0.875rem;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        min-width: 120px;
    }

    .btn-outline {
        background: transparent;
        border: 2px solid var(--border-light);
        color: var(--text-secondary);
    }

    .btn-outline:hover {
        background: var(--bg-light);
        border-color: var(--primary-blue);
        color: var(--primary-blue);
        transform: translateY(-1px);
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-dark) 100%);
        color: white;
        flex: 1;
        box-shadow: 0 4px 6px rgba(44, 123, 229, 0.2);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(44, 123, 229, 0.3);
    }

    .form-footer {
        margin-top: 1.5rem;
        padding-top: 1rem;
        border-top: 1px solid var(--border-lighter);
    }

    .form-note {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--text-light);
        font-size: 0.875rem;
    }

    .form-note i {
        color: var(--primary-blue);
    }

    /* Enhanced Table Styles */
    .queue-section {
        background: var(--bg-white);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border-light);
    }

    .queue-info {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .refresh-indicator {
        font-size: 0.875rem;
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .refresh-indicator .spinning {
        animation: spin 2s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .queue-stats {
        display: flex;
        gap: 1rem;
    }

    .queue-stats .stat {
        font-size: 0.75rem;
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        gap: 0.25rem;
        background: var(--bg-light);
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
    }

    .table-container {
        overflow-x: auto;
        border-radius: var(--radius-md);
    }

    .modern-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 0.875rem;
    }

    .modern-table thead {
        background: linear-gradient(90deg, var(--primary-blue) 0%, var(--primary-light) 100%);
    }

    .modern-table th {
        padding: 1rem;
        text-align: left;
        font-weight: 600;
        color: white;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        white-space: nowrap;
    }

    .modern-table td {
        padding: 1rem;
        border-bottom: 1px solid var(--border-lighter);
        vertical-align: middle;
        background: var(--bg-white);
    }

    .modern-table tbody tr {
        transition: all 0.2s;
    }

    .modern-table tbody tr:hover {
        background: var(--bg-lighter);
        transform: scale(1.002);
    }

    .modern-table tbody tr.current-serving {
        background: linear-gradient(90deg, rgba(76, 175, 80, 0.05) 0%, rgba(76, 175, 80, 0.02) 100%);
        border-left: 4px solid var(--accent-green);
        box-shadow: 0 2px 8px rgba(76, 175, 80, 0.1);
    }

    .th-content {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .th-content i {
        font-size: 0.875rem;
        opacity: 0.9;
    }

    /* Queue Number Styling */
    .queue-number-container {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .queue-number {
        font-family: 'Courier New', monospace;
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--primary-blue);
        background: var(--secondary-blue);
        padding: 0.5rem;
        border-radius: var(--radius-sm);
        text-align: center;
        border: 2px solid var(--primary-light);
    }

    .current-badge {
        background: var(--accent-green);
        color: white;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 0.25rem;
        width: fit-content;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.7; }
    }

    .next-badge {
        background: var(--accent-orange);
        color: white;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-size: 0.7rem;
        font-weight: 600;
        width: fit-content;
    }

    /* Patient Info Styling */
    .patient-info {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .patient-name {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .patient-icon {
        width: 40px;
        height: 40px;
        background: var(--bg-light);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-blue);
        font-size: 1rem;
    }

    .patient-details {
        flex: 1;
    }

    .patient-details strong {
        display: block;
        color: var(--text-primary);
        font-size: 0.9375rem;
        margin-bottom: 0.25rem;
    }

    .patient-meta {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .meta-item {
        font-size: 0.75rem;
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        gap: 0.25rem;
        background: var(--bg-lighter);
        padding: 0.125rem 0.5rem;
        border-radius: 12px;
    }

    .case-details {
        background: var(--bg-light);
        padding: 0.5rem 0.75rem;
        border-radius: var(--radius-sm);
        font-size: 0.8125rem;
        color: var(--text-secondary);
        display: flex;
        align-items: flex-start;
        gap: 0.5rem;
        line-height: 1.4;
    }

    .case-details i {
        color: var(--primary-blue);
        font-size: 0.75rem;
        margin-top: 0.125rem;
    }

    /* Time & Status Styling */
    .time-status {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .time-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .time-icon {
        width: 32px;
        height: 32px;
        background: var(--bg-light);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-blue);
        font-size: 0.75rem;
    }

    .time-details {
        flex: 1;
    }

    .arrival-time {
        display: block;
        font-weight: 600;
        color: var(--text-primary);
        font-size: 0.875rem;
    }

    .elapsed-time {
        display: block;
        font-size: 0.75rem;
        color: var(--text-light);
    }

    .status-indicator .status {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.25rem 0.75rem;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .status.active {
        background: rgba(76, 175, 80, 0.1);
        color: var(--accent-green);
    }

    .status.waiting {
        background: rgba(255, 146, 43, 0.1);
        color: var(--accent-orange);
    }

    .status i {
        font-size: 0.5rem;
    }

    /* Enhanced Action Buttons */
    .action-buttons {
        display: flex;
        gap: 0.5rem;
        justify-content: center;
    }

    .action-form {
        margin: 0;
    }

    .btn-action {
        width: 36px;
        height: 36px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: var(--radius-sm);
        font-size: 0.75rem;
        transition: all 0.2s;
    }

    .btn-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .move-up {
        border-color: var(--primary-blue);
        color: var(--primary-blue);
    }

    .move-up:hover {
        background: var(--primary-blue);
        color: white;
    }

    .transfer-btn {
        border-color: var(--accent-purple);
        color: var(--accent-purple);
    }

    .transfer-btn:hover {
        background: var(--accent-purple);
        color: white;
    }

    .btn-success {
        background: var(--accent-green);
        color: white;
        border: none;
    }

    .btn-success:hover {
        background: #37b24d;
        box-shadow: 0 2px 4px rgba(76, 175, 80, 0.2);
    }

    /* Queue Summary */
    .queue-summary {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 1.5rem;
        padding: 1rem;
        background: var(--bg-light);
        border-radius: var(--radius-md);
        border: 1px solid var(--border-lighter);
    }

    .summary-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        color: var(--text-secondary);
    }

    .summary-item i {
        color: var(--primary-blue);
    }

    .summary-item strong {
        color: var(--text-primary);
        font-weight: 600;
    }

    /* Empty State */
    .empty-state {
        padding: 3rem 2rem;
        text-align: center;
    }

    .empty-icon {
        font-size: 4rem;
        color: var(--accent-green);
        margin-bottom: 1.5rem;
        opacity: 0.8;
    }

    .empty-state h4 {
        color: var(--text-primary);
        margin-bottom: 1rem;
        font-weight: 600;
        font-size: 1.25rem;
    }

    .empty-state p {
        color: var(--text-secondary);
        margin-bottom: 2rem;
        max-width: 400px;
        margin-left: auto;
        margin-right: auto;
        font-size: 0.9375rem;
        line-height: 1.6;
    }

    /* Transfer Modal */
    .transfer-info {
        padding: 1rem;
        background: var(--bg-light);
        border-radius: var(--radius-md);
        border: 1px solid var(--border-lighter);
        margin-bottom: 1.5rem;
    }

    .patient-detail {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .patient-detail i {
        font-size: 1.5rem;
        color: var(--primary-blue);
        background: var(--secondary-blue);
        padding: 0.75rem;
        border-radius: 50%;
    }

    .patient-detail strong {
        display: block;
        color: var(--text-primary);
        margin-bottom: 0.25rem;
    }

    .patient-detail small {
        color: var(--text-secondary);
        font-size: 0.875rem;
    }

    /* Ticket Preview Styling */
    .thermal-ticket {
        background: white;
        color: black;
        font-family: 'Courier New', monospace;
        padding: 8px 3px;
        width: 58mm;
        max-width: 58mm;
        min-height: auto;
        margin: 0 auto;
        border: 1px dashed #ccc;
        text-align: center;
        font-size: 10px;
        line-height: 1.3;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
        .content-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .department-info {
            flex-direction: column;
            text-align: center;
            gap: 1rem;
        }
        
        .department-icon-header {
            width: 60px;
            height: 60px;
            font-size: 1.5rem;
        }
        
        .header-actions {
            justify-content: center;
        }
        
        .announce-card {
            flex-direction: column;
            text-align: center;
            gap: 1rem;
        }
        
        .announce-card .btn {
            width: 100%;
        }
        
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .form-row {
            grid-template-columns: 1fr;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .btn {
            width: 100%;
        }
        
        .queue-summary {
            flex-direction: column;
            gap: 0.75rem;
            align-items: flex-start;
        }
        
        .action-buttons {
            flex-wrap: wrap;
        }
        
        .patient-meta {
            flex-direction: column;
            gap: 0.5rem;
        }
    }

    @media (max-width: 480px) {
        .container {
            padding: 0 1rem;
        }
        
        .department-title {
            font-size: 1.5rem;
        }
        
        .header-badges {
            flex-direction: column;
            width: 100%;
        }
        
        .header-badges .badge {
            width: 100%;
            justify-content: center;
        }
        
        .queue-stats {
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .modern-table th,
        .modern-table td {
            padding: 0.75rem 0.5rem;
        }
        
        .patient-name {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }
        
        .patient-icon {
            width: 32px;
            height: 32px;
            font-size: 0.875rem;
        }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Live Time Update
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
        document.getElementById('liveTime').innerHTML = `${dateString} - ${timeString}`;
    }
    
    // Update time immediately and every second
    updateTime();
    setInterval(updateTime, 1000);
    
    // Department Icon Function (for reference)
    function getDepartmentIcon(departmentName) {
        const department = departmentName.toLowerCase().trim();
        const iconMap = {
            'emergency': 'fa-ambulance',
            'triage': 'fa-stethoscope',
            'pharmacy': 'fa-prescription-bottle-medical',
            'pediatrician': 'fa-baby',
            'internal medicine': 'fa-heartbeat',
            'animal bite': 'fa-paw',
            'laboratory': 'fa-flask',
            'x-ray': 'fa-x-ray',
            'billing': 'fa-file-invoice-dollar',
            'resident': 'fa-user-md'
        };
        
        for (const [key, icon] of Object.entries(iconMap)) {
            if (department.includes(key)) {
                return icon;
            }
        }
        
        return 'fa-hospital';
    }
    
    // CHANGED: Helper function to generate queue number (3 digits only)
    function generateQueueNumber(department, queueNumber) {
    // Return only the number padded to 3 digits
    return String(queueNumber).padStart(3, '0');
}

    // Create a simple text-based barcode
    function generateSimpleBarcode(queueNumber) {
        const num = queueNumber.replace('-', '');
        let barcode = '';
        for(let i = 0; i < num.length; i++) {
            barcode += '█';
        }
        return barcode;
    }

    // Mark as served confirmation
    function confirmMarkServed() {
        return confirm('Are you sure you want to mark this patient as served? This action cannot be undone.');
    }

    // Play announcement sound
    function playAnnouncementSound() {
        try {
            // Create a simple beep sound using Web Audio API
            const audioContext = new (window.AudioContext || window.webkitAudioContext)();
            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();
            
            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);
            
            oscillator.frequency.value = 800;
            oscillator.type = 'sine';
            
            gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
            gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.5);
            
            oscillator.start(audioContext.currentTime);
            oscillator.stop(audioContext.currentTime + 0.5);
        } catch (error) {
            console.log('Audio context not supported:', error);
        }
    }

    // Text-to-Speech function for announcement
    function speakAnnouncement(text, rate = 0.9) {
        if ('speechSynthesis' in window) {
            const speech = new SpeechSynthesisUtterance();
            speech.text = text;
            speech.rate = rate;
            speech.volume = 1;
            speech.pitch = 1;
            speech.lang = 'en-US';
            
            window.speechSynthesis.speak(speech);
        } else {
            console.log('Text-to-speech not supported');
        }
    }

    // Show announcement toast
    function showAnnouncementToast(patientName, queueNumber, department) {
        // Create toast element
        const toast = document.createElement('div');
        toast.className = 'position-fixed top-0 end-0 p-3 announce-toast';
        toast.style.zIndex = '9999';
        
        toast.innerHTML = `
            <div class="toast show" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header bg-primary text-white">
                    <strong class="me-auto">
                        <i class="fas fa-bullhorn me-2"></i>
                        Announcement Made
                    </strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-user-md fa-2x text-primary"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-1">${patientName}</h6>
                            <p class="mb-0">Queue: <strong>${queueNumber}</strong></p>
                            <small class="text-muted">${department} Department</small>
                        </div>
                    </div>
                    <div class="mt-2">
                        <small><i class="fas fa-info-circle me-1"></i> Patient has been called to consultation room</small>
                    </div>
                </div>
            </div>
        `;
        
        document.body.appendChild(toast);
        
        // Auto-remove toast after 10 seconds
        setTimeout(() => {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 10000);
    }

    // Start announcement function
    function startAnnouncement(patientName, queueNumber, department) {
        // Create announcement message
        const announcementText = `Attention please. Now serving  queue number ${queueNumber}. Please proceed to ${department} Department `;
        
        // Show announcement toast
        showAnnouncementToast(patientName, queueNumber, department);
        
        // Play sound
        playAnnouncementSound();
        
        // Schedule additional sounds for 2 more times
        let soundCount = 0;
        const announcementInterval = setInterval(() => {
            playAnnouncementSound();
            soundCount++;
            
            if (soundCount >= 2) { // Total 3 sounds
                clearInterval(announcementInterval);
            }
        }, 2000);
        
        // Text-to-speech announcement
        speakAnnouncement(announcementText);
        
        // Log announcement
        console.log(`Announcement made: ${announcementText}`);
    }

    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('patientForm');
        const previewBtn = document.getElementById('previewBtn');
        const addPatientBtn = document.getElementById('addPatientBtn');
        const printTicketBtn = document.getElementById('printTicketBtn');
        const announceCurrentBtn = document.getElementById('announceCurrentBtn');
        const ticketPreviewModal = new bootstrap.Modal(document.getElementById('ticketPreviewModal'));
        const transferModal = new bootstrap.Modal(document.getElementById('transferModal'));
        const confirmTransferBtn = document.getElementById('confirmTransferBtn');
        
        const department = "{{ $department }}";
        const departmentIcon = "{{ $departmentIcon }}";
        
        let currentTransferData = null;
        
        function getNextQueueNumber() {
            const lastNumber = {{ $queues->count() }};
            return lastNumber + 1;
        }

        // Preview ticket function - with hospital name on left
        function previewTicket(patientData) {
            const nextNumber = getNextQueueNumber();
            const queueNumber = generateQueueNumber(department, nextNumber);
            const simpleBarcode = generateSimpleBarcode(queueNumber);
            const now = new Date();
            const timeString = now.toLocaleTimeString('en-US', { 
                hour: '2-digit', 
                minute: '2-digit',
                hour12: true 
            });
            const dateString = now.toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric'
            });

            const ticketHTML = `
                <div style="width:100%;">
                    <div style="font-size:10px; font-weight:bold; margin-bottom:2px; text-align:left; white-space: nowrap;">TIBUNGCO DOCTORS HOSPITAL</div>
                    <div style="font-size:11px; font-weight:bold; margin-bottom:4px; border-bottom:1px dashed #000; padding-bottom:2px; text-align:center;">${department.toUpperCase()}</div>
                    
                    <div style="font-size:9px; margin:2px 0; text-align:center;">QUEUE NUMBER</div>
                    <div style="font-size:24px; font-weight:bold; margin:2px 0; border-top:1px solid #000; border-bottom:1px solid #000; padding:2px 0; text-align:center;">${queueNumber}</div>
                    
                    <div style="font-size:16px; letter-spacing:1px; margin:3px 0; font-weight:bold; text-align:center;">${simpleBarcode}</div>
                    
                    <div style="font-size:10px; margin:3px 0; border-top:1px dashed #ccc; border-bottom:1px dashed #ccc; padding:2px 0; text-align:center;">
                        <div><strong>${patientData.name || 'N/A'}</strong></div>
                        ${patientData.age ? `<div style="font-size:9px;">${patientData.age}${patientData.gender ? '/' + patientData.gender : ''}</div>` : ''}
                    </div>
                    
                    <div style="font-size:8px; margin-top:2px; border-top:1px dashed #000; padding-top:2px; text-align:center;">
                        <div>${timeString}  ${dateString}</div>
                    </div>
                </div>
            `;

            document.getElementById('ticketPreview').innerHTML = ticketHTML;
            ticketPreviewModal.show();
        }

        // PRINT FUNCTION - with hospital name on left
        function printTicket() {
            const patientName = document.getElementById('patientName').value;
            const patientAge = document.getElementById('patientAge').value;
            const patientGender = document.querySelector('select[name="gender"]').value;
            const queueNumber = generateQueueNumber(department, getNextQueueNumber());
            const simpleBarcode = generateSimpleBarcode(queueNumber);
            const now = new Date();
            const timeString = now.toLocaleTimeString('en-US', { 
                hour: '2-digit', 
                minute: '2-digit',
                hour12: true 
            });
            const dateString = now.toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric'
            });
            
            const printWindow = window.open('', '_blank');
            
            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Queue Ticket</title>
                    <meta charset="UTF-8">
                    <style>
                        * {
                            margin: 0;
                            padding: 0;
                            box-sizing: border-box;
                            font-family: 'Courier New', monospace;
                        }
                        
                        body {
                            width: 58mm;
                            max-width: 58mm;
                            margin: 0 auto;
                            padding: 2px 0;
                            background: white;
                            color: black;
                            font-size: 10px;
                            line-height: 1.3;
                        }
                        
                        .ticket {
                            width: 58mm;
                            padding: 5px 2px;
                            margin: 0 auto;
                        }
                        
                        .hospital {
                            font-size: 10px;
                            font-weight: bold;
                            margin: 2px 0;
                            margin-left: 20px;
                            text-align: left;
                            white-space: nowrap;
                        }
                        
                        .dept {
                            font-size: 11px;
                            font-weight: bold;
                            margin: 2px 0 4px 0;
                            border-bottom: 1px dashed #000;
                            padding-bottom: 2px;
                            text-align: center;
                        }
                        
                        .queue-label {
                            font-size: 9px;
                            margin: 3px 0 2px 0;
                            text-align: center;
                        }
                        
                        .queue-num {
                            font-size: 24px;
                            font-weight: bold;
                            margin: 3px 0;
                            border-top: 1px solid #000;
                            border-bottom: 1px solid #000;
                            padding: 2px 0;
                            text-align: center;
                        }
                        
                        .barcode {
                            font-family: 'Courier New', monospace;
                            font-size: 16px;
                            letter-spacing: 1px;
                            margin: 4px 0;
                            font-weight: bold;
                            text-align: center;
                        }
                        
                        .patient-info {
                            font-size: 10px;
                            margin: 4px 0;
                            border-top: 1px dashed #ccc;
                            border-bottom: 1px dashed #ccc;
                            padding: 2px 0;
                            text-align: center;
                        }
                        
                        .patient-name {
                            font-weight: bold;
                            margin: 1px 0;
                        }
                        
                        .patient-details {
                            font-size: 9px;
                            margin: 1px 0;
                        }
                        
                        .footer {
                            margin-top: 3px;
                            font-size: 8px;
                            border-top: 1px dashed #000;
                            padding-top: 2px;
                            text-align: center;
                        }
                        
                        @media print {
                            @page {
                                margin: 0;
                                padding: 0;
                                size: 58mm auto;
                            }
                            body {
                                margin: 0 auto;
                                padding: 0;
                                width: 58mm;
                            }
                            .ticket {
                                padding: 3px 1px;
                            }
                        }
                    </style>
                </head>
                <body onload="window.print(); setTimeout(() => window.close(), 500);">
                    <div class="ticket">
                        <div style="font-size:10px; font-weight:bold; margin-bottom:2px; margin-left:20px; text-align:left; white-space: nowrap;">TIBUNGCO DOCTORS HOSPITAL</div>
                        <div class="dept">${department.toUpperCase()}</div>
                        
                        <div class="queue-label">QUEUE NUMBER</div>
                        <div class="queue-num">${queueNumber}</div>
                        
                        <div class="barcode">${simpleBarcode}</div>
                        
                        <div class="patient-info">
                            <div class="patient-name">${patientName || 'N/A'}</div>
                            ${patientAge ? `<div class="patient-details">${patientAge}${patientGender ? '/' + patientGender : ''}</div>` : ''}
                        </div>
                        
                        <div class="footer">
                            <div>${timeString}  ${dateString}</div>
                        </div>
                    </div>
                </body>
                </html>
            `);
            
            printWindow.document.close();
        }

        // Form submission
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const originalText = addPatientBtn.innerHTML;
            addPatientBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Adding Patient...</span>';
            addPatientBtn.disabled = true;
            
            // Add slight delay to show loading state
            setTimeout(() => {
                form.submit();
            }, 1500);
        });

        // Preview button click
        previewBtn.addEventListener('click', function() {
            const patientName = document.getElementById('patientName').value;
            const patientAge = document.getElementById('patientAge').value;
            const patientGender = document.querySelector('select[name="gender"]').value;
            
            if (!patientName) {
                alert('Please enter patient name first');
                document.getElementById('patientName').focus();
                return;
            }
            
            previewTicket({
                name: patientName,
                age: patientAge,
                gender: patientGender
            });
        });

        // Print ticket button in modal
        printTicketBtn.addEventListener('click', function() {
            printTicket();
            
            // Submit the form after printing
            setTimeout(() => {
                const originalText = addPatientBtn.innerHTML;
                addPatientBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Processing...</span>';
                addPatientBtn.disabled = true;
                form.submit();
            }, 1000);
        });

        // Announce Current Patient
        announceCurrentBtn.addEventListener('click', function() {
            if ({{ $queues->count() }} === 0) {
                alert('No patients in queue to announce');
                return;
            }
            
            const currentPatientRow = document.querySelector('.current-serving');
            if (!currentPatientRow) {
                alert('No current patient found');
                return;
            }
            
            const patientName = currentPatientRow.getAttribute('data-patient-name');
            const queueNumber = currentPatientRow.getAttribute('data-queue-number');
            
            // Show loading state
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Announcing...';
            this.disabled = true;
            
            // Start announcement immediately
            startAnnouncement(patientName, queueNumber, department);
            
            // Reset button after announcement
            setTimeout(() => {
                this.innerHTML = originalText;
                this.disabled = false;
            }, 3000);
        });

        // Announce buttons in table rows
        document.querySelectorAll('.announce-btn-row').forEach(btn => {
            btn.addEventListener('click', function() {
                const patientName = this.getAttribute('data-patient-name');
                const queueNumber = this.getAttribute('data-queue-number');
                
                // Show loading state
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                this.disabled = true;
                
                // Start announcement immediately
                startAnnouncement(patientName, queueNumber, department);
                
                // Reset button after announcement
                setTimeout(() => {
                    this.innerHTML = '<i class="fas fa-bullhorn"></i>';
                    this.disabled = false;
                }, 3000);
            });
        });

        // Transfer button functionality
        document.querySelectorAll('.transfer-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const row = this.closest('tr');
                const patientId = row.getAttribute('data-patient-id');
                const patientName = row.getAttribute('data-patient-name');
                const queueNumber = row.getAttribute('data-queue-number');
                const arrivalTime = row.querySelector('.arrival-time')?.textContent || 'Unknown';
                
                document.getElementById('transferPatientName').textContent = patientName;
                document.getElementById('transferQueueNumber').textContent = queueNumber;
                document.getElementById('transferArrivalTime').textContent = arrivalTime;
                
                currentTransferData = {
                    patientId: patientId,
                    patientName: patientName,
                    queueNumber: queueNumber,
                    arrivalTime: arrivalTime
                };
                
                transferModal.show();
            });
        });

        // Confirm transfer with proper API call - PLACES AT END OF QUEUE
        confirmTransferBtn.addEventListener('click', function() {
            const targetDepartment = document.getElementById('transferDepartment').value;
            const reason = document.getElementById('transferReason').value;
            
            if (!targetDepartment) {
                alert('Please select a destination department');
                return;
            }
            
            // Show loading state
            confirmTransferBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Transferring to end...';
            confirmTransferBtn.disabled = true;
            
            // Make API call to transfer patient
            fetch(`/queues/transfer/${currentTransferData.patientId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    new_department: targetDepartment,
                    transfer_reason: reason
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message with position info
                    showNotification(data.message, 'success');
                    // Close modal
                    transferModal.hide();
                    
                    // Refresh the page after 1.5 seconds to show updated queue
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    alert('Error transferring patient: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while transferring patient');
            })
            .finally(() => {
                // Reset button
                confirmTransferBtn.innerHTML = '<i class="fas fa-exchange-alt me-2"></i>Transfer to End of Queue';
                confirmTransferBtn.disabled = false;
                
                // Reset form
                document.getElementById('transferDepartment').value = '';
                document.getElementById('transferReason').value = '';
            });
        });

        // Add this function to show notifications
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `position-fixed top-0 end-0 p-3`;
            notification.style.zIndex = '9999';
            
            const bgColor = type === 'success' ? 'bg-success' : (type === 'error' ? 'bg-danger' : 'bg-info');
            
            notification.innerHTML = `
                <div class="toast show" role="alert">
                    <div class="toast-header ${bgColor} text-white">
                        <strong class="me-auto">
                            <i class="fas fa-${type === 'success' ? 'check-circle' : 'info-circle'} me-2"></i>
                            ${type === 'success' ? 'Success' : 'Information'}
                        </strong>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                    </div>
                    <div class="toast-body">
                        ${message}
                    </div>
                </div>
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 5000);
        }

        // Reprint button functionality - with hospital name on left
        document.querySelectorAll('.reprint-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const patientName = this.getAttribute('data-patient-name');
                const queueNumber = this.getAttribute('data-queue-number');
                const simpleBarcode = generateSimpleBarcode(queueNumber);
                const now = new Date();
                const timeString = now.toLocaleTimeString('en-US', { 
                    hour: '2-digit', 
                    minute: '2-digit',
                    hour12: true 
                });
                const dateString = now.toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'short',
                    day: 'numeric'
                });

                // Create reprint ticket preview
                const ticketHTML = `
                    <div style="width:100%;">
                        <div style="font-size:10px; font-weight:bold; margin-bottom:2px; text-align:left; white-space: nowrap;">TIBUNGCO DOCTORS HOSPITAL</div>
                        <div style="font-size:11px; font-weight:bold; margin-bottom:2px; text-align:center;">${department.toUpperCase()}</div>
                        <div style="color:red; font-size:9px; margin-bottom:4px; border-bottom:1px dashed #000; padding-bottom:2px; text-align:center;">REPRINT</div>
                        
                        <div style="font-size:9px; margin:2px 0; text-align:center;">QUEUE NUMBER</div>
                        <div style="font-size:24px; font-weight:bold; margin:2px 0; border-top:1px solid #000; border-bottom:1px solid #000; padding:2px 0; text-align:center;">${queueNumber}</div>
                        
                        <div style="font-size:16px; letter-spacing:1px; margin:3px 0; font-weight:bold; text-align:center;">${simpleBarcode}</div>
                        
                        <div style="font-size:10px; margin:3px 0; border-top:1px dashed #ccc; border-bottom:1px dashed #ccc; padding:2px 0; text-align:center;">
                            <div><strong>${patientName}</strong></div>
                            <div style="color:red; font-size:9px;">REPRINT</div>
                        </div>
                        
                        <div style="font-size:8px; margin-top:2px; border-top:1px dashed #000; padding-top:2px; text-align:center;">
                            <div>${timeString}  ${dateString}</div>
                        </div>
                    </div>
                `;

                document.getElementById('ticketPreview').innerHTML = ticketHTML;
                ticketPreviewModal.show();
                
                // Auto-print reprint ticket
                setTimeout(() => {
                    const printWindow = window.open('', '_blank');
                    
                    printWindow.document.write(`
                        <!DOCTYPE html>
                        <html>
                        <head>
                            <title>Reprint Ticket</title>
                            <meta charset="UTF-8">
                            <style>
                                * {
                                    margin: 0;
                                    padding: 0;
                                    box-sizing: border-box;
                                    font-family: 'Courier New', monospace;
                                }
                                
                                body {
                                    width: 58mm;
                                    max-width: 58mm;
                                    margin: 0 auto;
                                    padding: 2px 0;
                                    background: white;
                                    color: black;
                                    font-size: 10px;
                                    line-height: 1.3;
                                }
                                
                                .ticket {
                                    width: 58mm;
                                    padding: 5px 2px;
                                    margin: 0 auto;
                                }
                                
                                .hospital {
                                font-size: 10px;
                                font-weight: bold;
                                margin: 2px 0;
                                margin-left: 15px;
                                text-align: left;
                                white-space: nowrap;
                            }
                                
                                .dept {
                                    font-size: 11px;
                                    font-weight: bold;
                                    margin: 2px 0;
                                    text-align: center;
                                }
                                
                                .reprint-label {
                                    color: red;
                                    font-size: 9px;
                                    margin: 2px 0 4px 0;
                                    border-bottom: 1px dashed #000;
                                    padding-bottom: 2px;
                                    text-align: center;
                                }
                                
                                .queue-label {
                                    font-size: 9px;
                                    margin: 3px 0 2px 0;
                                    text-align: center;
                                }
                                
                                .queue-num {
                                    font-size: 24px;
                                    font-weight: bold;
                                    margin: 3px 0;
                                    border-top: 1px solid #000;
                                    border-bottom: 1px solid #000;
                                    padding: 2px 0;
                                    text-align: center;
                                }
                                
                                .barcode {
                                    font-family: 'Courier New', monospace;
                                    font-size: 16px;
                                    letter-spacing: 1px;
                                    margin: 4px 0;
                                    font-weight: bold;
                                    text-align: center;
                                }
                                
                                .patient-info {
                                    font-size: 10px;
                                    margin: 4px 0;
                                    border-top: 1px dashed #ccc;
                                    border-bottom: 1px dashed #ccc;
                                    padding: 2px 0;
                                    text-align: center;
                                }
                                
                                .patient-name {
                                    font-weight: bold;
                                    margin: 1px 0;
                                }
                                
                                .reprint-status {
                                    color: red;
                                    font-size: 9px;
                                    margin: 1px 0;
                                }
                                
                                .footer {
                                    margin-top: 3px;
                                    font-size: 8px;
                                    border-top: 1px dashed #000;
                                    padding-top: 2px;
                                    text-align: center;
                                }
                                
                                @media print {
                                    @page {
                                        margin: 0;
                                        padding: 0;
                                        size: 58mm auto;
                                    }
                                    body {
                                        margin: 0 auto;
                                        padding: 0;
                                        width: 58mm;
                                    }
                                }
                            </style>
                        </head>
                        <body onload="window.print(); setTimeout(() => window.close(), 500);">
                            <div class="ticket">
                                <div class="hospital">TIBUNGCO DOCTORS HOSPITAL</div>
                                <div class="dept">${department.toUpperCase()}</div>
                                <div class="reprint-label">REPRINT</div>
                                
                                <div class="queue-label">QUEUE NUMBER</div>
                                <div class="queue-num">${queueNumber}</div>
                                
                                <div class="barcode">${simpleBarcode}</div>
                                
                                <div class="patient-info">
                                    <div class="patient-name">${patientName}</div>
                                    <div class="reprint-status">REPRINT</div>
                                </div>
                                
                                <div class="footer">
                                    <div>${timeString}  ${dateString}</div>
                                </div>
                            </div>
                        </body>
                        </html>
                    `);
                    
                    printWindow.document.close();
                }, 500);
            });
        });

        // Auto-refresh queue every 30 seconds
        setInterval(() => {
            if (!document.hidden) {
                const refreshIndicator = document.querySelector('.refresh-indicator');
                if (refreshIndicator) {
                    refreshIndicator.innerHTML = '<i class="fas fa-sync-alt spinning"></i> Refreshing now...';
                }
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            }
        }, 60000);

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl+P for preview
            if (e.ctrlKey && e.key === 'p') {
                e.preventDefault();
                previewBtn.click();
            }
            
            // Ctrl+A for announce current patient
            if (e.ctrlKey && e.key === 'a') {
                e.preventDefault();
                announceCurrentBtn.click();
            }
            
            // Enter to submit when in name field
            if (e.key === 'Enter' && document.activeElement === document.getElementById('patientName')) {
                e.preventDefault();
                document.getElementById('patientAge').focus();
            }
            
            // Ctrl+Enter to submit form
            if (e.ctrlKey && e.key === 'Enter') {
                e.preventDefault();
                addPatientBtn.click();
            }
            
            // F5 to refresh
            if (e.key === 'F5') {
                e.preventDefault();
                window.location.reload();
            }
        });
        
        // Focus on patient name field on page load
        document.getElementById('patientName').focus();
        
        // Add input validation
        document.getElementById('patientAge').addEventListener('input', function(e) {
            if (this.value < 0) this.value = 0;
            if (this.value > 120) this.value = 120;
        });
    });
    
</script>
@endsection