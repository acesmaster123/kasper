<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $patientName }} - Patient History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f8f9fa;
            min-height: 100vh;
            padding: 20px;
        }
        
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .badge-waiting {
            background-color: #ffc107;
            color: #000;
        }
        
        .badge-served {
            background-color: #28a745;
            color: #fff;
        }
        
        .table-success {
            background-color: #d4edda !important;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h1 class="h3 mb-0">
                                    <i class="fas fa-user me-2"></i>{{ $patientName }}
                                </h1>
                                <p class="text-muted mb-0">Complete Patient Visit History</p>
                            </div>
                            <div>
                                <a href="{{ route('history.index') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-arrow-left me-2"></i>Back to History
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Patient Statistics -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h3 class="text-primary">{{ $stats->total_visits }}</h3>
                        <p class="text-muted mb-0">Total Visits</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h3 class="text-success">{{ $stats->served_visits }}</h3>
                        <p class="text-muted mb-0">Served Visits</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h3 class="text-warning">{{ $stats->waiting_visits }}</h3>
                        <p class="text-muted mb-0">Waiting Visits</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h3 class="text-info">{{ $stats->departments_visited }}</h3>
                        <p class="text-muted mb-0">Departments</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Stats -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">
                            <i class="fas fa-chart-line me-2"></i>Visit Statistics
                        </h6>
                        <p><strong>Service Rate:</strong> 
                            {{ $stats->total_visits > 0 ? number_format(($stats->served_visits / $stats->total_visits) * 100, 1) : 0 }}%
                        </p>
                        <p><strong>First Visit:</strong> 
                            {{ $stats->first_visit ? $stats->first_visit->format('F d, Y') : 'N/A' }}
                        </p>
                        <p><strong>Latest Visit:</strong> 
                            {{ $stats->last_visit ? $stats->last_visit->format('F d, Y') : 'N/A' }}
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">
                            <i class="fas fa-info-circle me-2"></i>Patient Information
                        </h6>
                        <p><strong>Total Visits:</strong> {{ $stats->total_visits }} times</p>
                        <p><strong>Served:</strong> {{ $stats->served_visits }} visits</p>
                        <p><strong>Currently Waiting:</strong> {{ $stats->waiting_visits }} visits</p>
                        <p><strong>Departments Visited:</strong> {{ $stats->departments_visited }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Visit History -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Date & Time</th>
                                        <th>Queue Number</th>
                                        <th>Department</th>
                                        <th>Status</th>
                                        <th>Age/Gender</th>
                                        <th>Case Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($history as $visit)
                                    <tr class="{{ $visit->deleted_at ? 'table-success' : '' }}">
                                        <td>
                                            {{ $visit->created_at->format('M d, Y') }}<br>
                                            <small>{{ $visit->created_at->format('h:i A') }}</small>
                                            @if($visit->deleted_at)
                                                <br>
                                                <small class="text-success">
                                                    Served: {{ $visit->deleted_at->format('h:i A') }}
                                                </small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-primary">{{ $visit->queue_number }}</span>
                                        </td>
                                        <td>{{ $visit->department }}</td>
                                        <td>
                                            @if($visit->deleted_at)
                                                <span class="badge badge-served">
                                                    <i class="fas fa-check-circle me-1"></i>Served
                                                </span>
                                            @else
                                                <span class="badge badge-waiting">
                                                    <i class="fas fa-clock me-1"></i>Waiting
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($visit->age || $visit->gender)
                                                {{ $visit->age ? $visit->age . 'y' : '' }}
                                                {{ $visit->gender ? '/ ' . $visit->gender : '' }}
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>{{ $visit->case_details ?: 'N/A' }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        @if($history->hasPages())
                        <div class="card-footer">
                            {{ $history->links() }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>