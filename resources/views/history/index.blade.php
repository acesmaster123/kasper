<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient History - Hospital Queue System</title>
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
        
        .table th {
            background: #f8f9fa;
        }
        
        .status-badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h1 class="h3 mb-0">
                            <i class="fas fa-history text-primary me-2"></i>Patient History
                        </h1>
                        <p class="text-muted mb-0">Track all patient visits (including served patients)</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form method="GET" action="{{ route('history.index') }}">
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label>Start Date</label>
                                    <input type="date" name="start_date" class="form-control" 
                                           value="{{ $startDate }}">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label>End Date</label>
                                    <input type="date" name="end_date" class="form-control" 
                                           value="{{ $endDate }}">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label>Status</label>
                                    <select name="status" class="form-control">
                                        <option value="all" {{ $status == 'all' ? 'selected' : '' }}>All Patients</option>
                                        <option value="waiting" {{ $status == 'waiting' ? 'selected' : '' }}>Waiting Only</option>
                                        <option value="served" {{ $status == 'served' ? 'selected' : '' }}>Served Only</option>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label>Search Patient</label>
                                    <input type="text" name="search" class="form-control" 
                                           value="{{ $search }}" placeholder="Patient name or queue number...">
                                </div>
                            </div>
                            <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search me-2"></i>Search
                                </button>
                                <a href="{{ route('history.export') }}?start_date={{ $startDate }}&end_date={{ $endDate }}" 
                                   class="btn btn-success">
                                    <i class="fas fa-file-export me-2"></i>Export CSV
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="text-muted mb-1">Total Patients</h6>
                                <h3 class="mb-0">{{ $summary['total_patients'] }}</h3>
                            </div>
                            <div class="flex-shrink-0">
                                <i class="fas fa-users fa-2x text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="text-muted mb-1">Served Patients</h6>
                                <h3 class="mb-0">{{ $summary['served_patients'] }}</h3>
                            </div>
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="text-muted mb-1">Waiting Patients</h6>
                                <h3 class="mb-0">{{ $summary['waiting_patients'] }}</h3>
                            </div>
                            <div class="flex-shrink-0">
                                <i class="fas fa-clock fa-2x text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="text-muted mb-1">Unique Patients</h6>
                                <h3 class="mb-0">{{ $summary['unique_patients'] }}</h3>
                            </div>
                            <div class="flex-shrink-0">
                                <i class="fas fa-user-check fa-2x text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- History Table -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Patient Name</th>
                                        <th>Queue Number</th>
                                        <th>Department</th>
                                        <th>Date & Time</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($history as $index => $record)
                                    <tr class="{{ $record->deleted_at ? 'table-success' : '' }}">
                                        <td>{{ ($history->currentPage() - 1) * $history->perPage() + $index + 1 }}</td>
                                        <td>
                                            <i class="fas fa-user me-2"></i>
                                            {{ $record->patient_name }}
                                        </td>
                                        <td>
                                            <span class="badge bg-primary">{{ $record->queue_number }}</span>
                                        </td>
                                        <td>{{ $record->department }}</td>
                                        <td>
                                            {{ $record->created_at->format('M d, Y') }}<br>
                                            <small>{{ $record->created_at->format('h:i A') }}</small>
                                            @if($record->deleted_at)
                                                <br>
                                                <small class="text-success">
                                                    Served: {{ $record->deleted_at->format('h:i A') }}
                                                </small>
                                            @endif
                                        </td>
                                        <td>
                                            @if($record->deleted_at)
                                                <span class="badge badge-served status-badge">
                                                    <i class="fas fa-check-circle me-1"></i>Served
                                                </span>
                                            @else
                                                <span class="badge badge-waiting status-badge">
                                                    <i class="fas fa-clock me-1"></i>Waiting
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            No records found for selected criteria
                                        </td>
                                    </tr>
                                    @endforelse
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
        
        <!-- Date Range Info -->
        <div class="row mt-3">
            <div class="col-12">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    Showing patient history from 
                    <strong>{{ date('F d, Y', strtotime($startDate)) }}</strong> to 
                    <strong>{{ date('F d, Y', strtotime($endDate)) }}</strong>
                    | Total records: <strong>{{ $summary['total_patients'] }}</strong>
                    | Served: <strong>{{ $summary['served_patients'] }}</strong>
                    | Waiting: <strong>{{ $summary['waiting_patients'] }}</strong>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Set today as max date for date inputs
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            document.querySelectorAll('input[type="date"]').forEach(input => {
                input.max = today;
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>