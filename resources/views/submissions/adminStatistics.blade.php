@extends('layouts.adminlayout')

@section('content')
<div class="container">
    <h1 class="mb-4">Report and Statistics</h1>
    <div class="row">
        <!-- Total Users Card -->
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-4">
                <div class="card-body text-center">
                    <h5 class="card-title">Total Users</h5>
                    <h2>{{ $totalUsers ?? '0' }}</h2>
                </div>
            </div>
        </div>
        <!-- Active Users Card -->
        <div class="col-md-3">
            <div class="card text-white bg-success mb-4">
                <div class="card-body text-center">
                    <h5 class="card-title">Active Users</h5>
                    <h2>{{ $activeUsers ?? '0' }}</h2>
                </div>
            </div>
        </div>
        <!-- Total Posts Card -->
        <div class="col-md-3">
            <div class="card text-white bg-info mb-4">
                <div class="card-body text-center">
                    <h5 class="card-title">Total Posts</h5>
                    <h2>{{ $totalPosts ?? '0' }}</h2>
                </div>
            </div>
        </div>
        <!-- Pending Approvals Card -->
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-4">
                <div class="card-body text-center">
                    <h5 class="card-title">Pending Approvals</h5>
                    <h2>{{ $pendingApprovals ?? '0' }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Percentage Chart -->
    <div class="card mb-4">
        <div class="card-header">
            Status Percentage
        </div>
        <div class="card-body d-flex justify-content-center">
            <canvas id="statusChart" width="400" height="400" style="max-width:400px;max-height:400px;"></canvas>
        </div>
    </div>

    <!-- Generate Report Button -->
    <div class="d-flex justify-content-end mb-4">
        <form action="{{ route('admin.generateReport') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-file-alt"></i> Generate Report
            </button>
        </form>
    </div>
</div>
@endsection

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var ctx = document.getElementById('statusChart').getContext('2d');
    var chartData = {!! json_encode($statusChartData ?? []) !!};
    var statusLabels = chartData.map(function(item) { return item.status; });
    var statusData = chartData.map(function(item) { return item.percentage; });
    var statusColors = [
        '#007bff', '#ffc107', '#dc3545', '#28a745', '#17a2b8', '#6c757d'
    ];

    if (statusLabels.length > 0) {
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: statusLabels,
                datasets: [{
                    data: statusData,
                    backgroundColor: statusColors,
                }]
            },
            options: {
                responsive: false,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.label || '';
                                let value = context.parsed || 0;
                                return label + ': ' + value + '%';
                            }
                        }
                    }
                }
            }
        });
    }
});
</script>