@extends('layouts.adminlayout')

@php
    $title = 'Admin Progress Tracking';
@endphp

@section('content')

<div class="container mt-4">
  <form method="GET" class="row mb-4">
    <div class="col-md-3">
        <label>Date Range:</label>
        <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
        <input type="date" name="end_date" class="form-control mt-1" value="{{ request('end_date') }}">
    </div>
    <div class="col-md-3">
        <label>Agency:</label>
        <select name="agencyType" class="form-control">
            <option value="">All</option>
            @foreach($agencies->unique('agencyType') as $agency)
                <option value="{{ $agency->agencyType }}" {{ request('agencyType') == $agency->agencyType ? 'selected' : '' }}>
                    {{ $agency->agencyType }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
      <label>Category:</label>
      <input type="text" name="category" class="form-control" value="{{ request('category') }}">
    </div>
    <div class="col-md-3 mt-4">
      <button class="btn btn-primary" type="submit">Filter</button>
        <a href="{{ route('admin.exportPDF', request()->all()) }}" class="btn btn-danger">PDF</a>
        <a href="{{ route('admin.exportExcel', request()->all()) }}" class="btn btn-success">Excel</a>
    </div>
  </form>

  <ul class="nav nav-tabs" id="reportTabs" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" id="table-tab" data-bs-toggle="tab" data-bs-target="#table-content" type="button" role="tab">
        Table
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="chart-tab" data-bs-toggle="tab" data-bs-target="#chart-content" type="button" role="tab">
        Chart
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="line-tab" data-bs-toggle="tab" data-bs-target="#line-content" type="button" role="tab">
        Graph
      </button>
    </li>
  </ul>
  @if ($reportData->isEmpty())
        <div class="alert alert-info">
            No performance data available for the selected criteria.
        </div>
  @else
  <div class="tab-content mt-3" id="reportTabsContent">
    <div class="tab-pane fade show active" id="table-content" role="tabpanel">
    <table class="table table-bordered">
      <thead>
          <tr>
              <th>Agency</th>
              <th>Assigned</th>
              <th>Resolved</th>
              <th>Pending</th>
              <th>Avg Resolution Time (Days)</th>
          </tr>
      </thead>
      <tbody>
          @foreach($reportData as $row)
          <tr>
              <td>{{ $row->agencyName }}</td>
              <td>{{ $row->totalAssigned }}</td>
              <td>{{ $row->totalResolved }}</td>
              <td>{{ $row->pendingCount }}</td>
              <td>{{ number_format($row->avgResolutionDays, 2) ?? 'N/A' }}</td>
          </tr>
          @endforeach
      </tbody>
    </table>
    @endif
  </div>

  <div class="tab-pane fade" id="chart-content" role="tabpanel">
    <canvas id="performanceChart" height="100"></canvas>
  </div>

  
  <div class="tab-pane fade" id="line-content" role="tabpanel">
    <canvas id="lineChart" height="100" class="mt-5"></canvas>
  </div>

</div>

<script>
  const ctx = document.getElementById('performanceChart').getContext('2d');
  const chart = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: {!! json_encode($reportData->pluck('agencyName')) !!},
      datasets: [
        {
          label: 'Assigned',
          data: {!! json_encode($reportData->pluck('totalAssigned')) !!},
          backgroundColor: 'rgba(54, 162, 235, 0.6)'
        },
        {
          label: 'Resolved',
          data: {!! json_encode($reportData->pluck('totalResolved')) !!},
          backgroundColor: 'rgba(75, 192, 192, 0.6)'
        },
        {
          label: 'Pending',
          data: {!! json_encode($reportData->pluck('pendingCount')) !!},
          backgroundColor: 'rgba(255, 159, 64, 0.6)'
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });

  const lineCtx = document.getElementById('lineChart').getContext('2d');
  const lineChart = new Chart(lineCtx, {
    type: 'line',
    data: {
      labels: {!! json_encode($reportData->pluck('agencyName')) !!},
      datasets: [{
        label: 'Avg Resolution Time (Days)',
        data: {!! json_encode($reportData->pluck('avgResolutionDays')) !!},
        fill: false,
        borderColor: 'rgba(153, 102, 255, 1)',
        tension: 0.1
      }]
    },
    options: {
      responsive: true,
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });
</script>
@endsection