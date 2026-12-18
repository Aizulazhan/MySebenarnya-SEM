
@extends('layouts.adminlayout')

@section('content')
<style>
.main-container {
    max-width: 1100px;
    margin: 30px auto 0 auto;
    background: #fff;
    border-radius: 10px;
    padding: 32px 32px 24px 32px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.07);
}
.page-title {
    font-size: 2rem;
    font-weight: bold;
    margin-bottom: 24px;
    color: #4b0082;
}
.filter-section {
    background: #f3f4f6;
    border-radius: 8px;
    padding: 24px;
    margin-bottom: 32px;
}
.filter-title {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 18px;
    color: #374151;
}
.filter-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 24px;
    margin-bottom: 18px;
}
.filter-group {
    flex: 1 1 200px;
    min-width: 200px;
}
.filter-label {
    font-weight: 500;
    margin-bottom: 6px;
    display: block;
    color: #374151;
}
.filter-input {
    width: 100%;
    padding: 8px 10px;
    border: 1.5px solid #d1d5db;
    border-radius: 5px;
    font-size: 1rem;
    background: #fff;
}
.filter-actions {
    display: flex;
    gap: 12px;
    margin-top: 10px;
}
.btn {
    padding: 8px 18px;
    border: none;
    border-radius: 4px;
    font-weight: 600;
    cursor: pointer;
    font-size: 1rem;
    transition: background 0.2s;
}
.btn-primary {
    background: #4b0082;
    color: #fff;
}
.btn-primary:disabled {
    background: #a78bfa;
    color: #fff;
    cursor: not-allowed;
}
.btn-secondary {
    background: #6b7280;
    color: #fff;
}
.chart-section {
    margin-bottom: 32px;
}
.chart-title {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 16px;
    color: #374151;
}
.chart-container {
    background: #f9fafb;
    border-radius: 8px;
    padding: 24px;
    min-height: 320px;
    position: relative;
}
#agencyChart {
    width: 100% !important;
    height: 350px !important;
}
.no-data {
    color: #9ca3af;
    font-size: 1.1rem;
    text-align: center;
    margin-top: 60px;
}
.download-section {
    background: #f3f4f6;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 0;
}
.download-title {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 12px;
    color: #374151;
}
.download-buttons {
    display: flex;
    gap: 16px;
}
.btn-download {
    padding: 10px 20px;
    border-radius: 5px;
    font-weight: 600;
    font-size: 1rem;
    border: none;
    cursor: pointer;
    transition: background 0.2s;
}
.btn-pdf {
    background: #ef4444;
    color: #fff;
}
.btn-pdf:disabled {
    background: #fca5a5;
    color: #fff;
    cursor: not-allowed;
}
.btn-excel {
    background: #10b981;
    color: #fff;
}
.btn-excel:disabled {
    background: #6ee7b7;
    color: #fff;
    cursor: not-allowed;
}
.alert-success {
    background-color: #D1FAE5;
    color: #065F46;
    border: 1px solid #A7F3D0;
    padding: 12px 20px;
    margin-bottom: 20px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 500;
}
.alert-error {
    background-color: #FECACA;
    color: #B91C1C;
    border: 1px solid #FCA5A5;
    padding: 12px 20px;
    margin-bottom: 20px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 500;
}
</style>



<!-- Main Container -->
<div class="main-container">
    <h1 class="page-title">Inquiry Assignment Reporting</h1>
    
    <!-- Alert Messages -->
    <div id="alertContainer"></div>
    
    <!-- Filter Section -->
    <div class="filter-section">
        <div class="filter-title">
            🔍 Report Filters
        </div>
        <form id="reportForm">
            @csrf
            <div class="filter-grid">
                <div class="filter-group">
                    <label class="filter-label">Date Range From</label>
                    <input type="date" class="filter-input" id="dateFrom" name="dateFrom" value="{{ date('Y-01-01') }}">
                </div>
                <div class="filter-group">
                    <label class="filter-label">Date Range To</label>
                    <input type="date" class="filter-input" id="dateTo" name="dateTo" value="{{ date('Y-m-d') }}">
                </div>
                <div class="filter-group">
                    <label class="filter-label">Agency Name</label>
                    <select class="filter-input" id="agencySelect" name="agency">
                        <option value="">All Agencies</option>
                        @foreach($agencies as $agency)
                            <option value="{{ $agency->agencyID }}">{{ $agency->agencyType }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Report Period</label>
                    <select class="filter-input" id="periodSelect" name="period">
                        <option value="monthly">Monthly</option>
                        <option value="quarterly">Quarterly</option>
                        <option value="yearly">Yearly</option>
                    </select>
                </div>
            </div>
            <div class="filter-actions">
                <button type="button" class="btn btn-secondary" onclick="clearFilters()">Clear Filters</button>
                <button type="submit" class="btn btn-primary" id="generateBtn">Generate Report</button>
            </div>
        </form>
    </div>

    <!-- Chart Section -->
    <div class="chart-section">
        <div class="chart-title">
            📊 Number of Inquiries Assigned to Each Agency
        </div>
        <div class="chart-container">
            <canvas id="agencyChart" style="display: none;"></canvas>
            <div class="no-data" id="noDataMessage">
                Please click "Generate Report" to view the statistics
            </div>
        </div>
    </div>

    <!-- Download Section -->
    <div class="download-section">
        <div class="download-title">
            📥 Download Reports
        </div>
        <div class="download-buttons">
            <button class="btn-download btn-pdf" onclick="downloadPDF()" id="pdfBtn" disabled>
                📄 Download PDF Report
            </button>
            <button class="btn-download btn-excel" onclick="downloadExcel()" id="excelBtn" disabled>
                📊 Download Excel Report
            </button>
        </div>
    </div>
</div>



<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let agencyChart;
let currentReportData = null;

$(document).ready(function() {
    // Setup CSRF token for AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Initialize Chart
    function initializeChart() {
        const ctx = document.getElementById('agencyChart').getContext('2d');
        agencyChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: [],
                datasets: [{
                    label: 'Number of Inquiries Assigned',
                    data: [],
                    backgroundColor: [
                        '#8f99fb','#10B981','#F59E0B','#EF4444','#8B5CF6',
                        '#06B6D4','#EC4899','#F97316','#84CC16','#06B6D4'
                    ],
                    borderColor: [
                        '#7b85f7','#059669','#D97706','#DC2626','#7C3AED',
                        '#0891B2','#DB2777','#EA580C','#65A30D','#0284C7'
                    ],
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#2c3e50',
                        titleColor: 'white',
                        bodyColor: 'white',
                        borderColor: '#8f99fb',
                        borderWidth: 1,
                        callbacks: {
                            label: function(context) {
                                return context.parsed.y + ' inquiries assigned';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0,0,0,0.1)' },
                        ticks: { color: '#2c3e50', font: { weight: '500' }, precision: 0 },
                        title: {
                            display: true,
                            text: 'Number of Inquiries',
                            color: '#2c3e50',
                            font: { size: 14, weight: '600' }
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: '#2c3e50', font: { weight: '500' }, maxRotation: 45 }
                    }
                },
                animation: { duration: 1000, easing: 'easeOutQuart' }
            }
        });
    }

    // Utility function to show alerts
    function showAlert(message, type) {
        const alertContainer = document.getElementById('alertContainer');
        const alertClass = type === 'success' ? 'alert-success' : 'alert-error';
        const alertHtml = `
            <div class="alert ${alertClass}" id="tempAlert">
                ${message}
            </div>
        `;
        alertContainer.innerHTML = alertHtml;
        setTimeout(() => {
            const tempAlert = document.getElementById('tempAlert');
            if (tempAlert) tempAlert.remove();
        }, 5000);
    }

    // Clear filters
    window.clearFilters = function() {
        $('#dateFrom').val('{{ date("Y-01-01") }}');
        $('#dateTo').val('{{ date("Y-m-d") }}');
        $('#agencySelect').val('');
        $('#periodSelect').val('monthly');
        agencyChart.data.labels = [];
        agencyChart.data.datasets[0].data = [];
        agencyChart.update();
        $('#agencyChart').hide();
        $('#noDataMessage').show().text('Please click "Generate Report" to view the statistics');
        $('#pdfBtn').prop('disabled', true);
        $('#excelBtn').prop('disabled', true);
        currentReportData = null;
        showAlert('Filters cleared successfully', 'success');
    };

    // Handle form submission
    $('#reportForm').on('submit', function(e) {
        e.preventDefault();
        generateReport();
    });

    function generateReport() {
        const generateBtn = $('#generateBtn');
        const originalText = generateBtn.text();
        generateBtn.text('Generating...').prop('disabled', true);

        const formData = $('#reportForm').serialize();

        $.ajax({
            url: '{{ route("admin.generateReport") }}',
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response.labels && response.data) {
                    agencyChart.data.labels = response.labels;
                    agencyChart.data.datasets[0].data = response.data;
                    agencyChart.update('active');
                    $('#agencyChart').show();
                    $('#noDataMessage').hide();
                    $('#pdfBtn').prop('disabled', false);
                    $('#excelBtn').prop('disabled', false);
                    currentReportData = {
                        labels: response.labels,
                        data: response.data,
                        filters: $('#reportForm').serializeArray().reduce((obj, item) => {
                            obj[item.name] = item.value;
                            return obj;
                        }, {})
                    };
                    showAlert('Report generated successfully', 'success');
                } else {
                    agencyChart.data.labels = [];
                    agencyChart.data.datasets[0].data = [];
                    agencyChart.update();
                    $('#agencyChart').hide();
                    $('#noDataMessage').show().text('No data found for the selected filters');
                    $('#pdfBtn').prop('disabled', true);
                    $('#excelBtn').prop('disabled', true);
                    currentReportData = null;
                    showAlert('No data found for the selected filters', 'error');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error generating report:', error);
                showAlert('Error generating report. Please try again.', 'error');
            },
            complete: function() {
                generateBtn.text(originalText).prop('disabled', false);
            }
        });
    }

    // Download PDF
    window.downloadPDF = function() {
        if (!currentReportData) {
            showAlert('Please generate a report first', 'error');
            return;
        }
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("admin.downloadPDF") }}';
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);
        for (const [key, value] of Object.entries(currentReportData.filters)) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = value;
            form.appendChild(input);
        }
        document.body.appendChild(form);
        form.submit();
        document.body.removeChild(form);
        showAlert('PDF download started', 'success');
    };

    // Download Excel
    window.downloadExcel = function() {
        if (!currentReportData) {
            showAlert('Please generate a report first', 'error');
            return;
        }
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("admin.downloadExcel") }}';
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);
        for (const [key, value] of Object.entries(currentReportData.filters)) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = value;
            form.appendChild(input);
        }
        document.body.appendChild(form);
        form.submit();
        document.body.removeChild(form);
        showAlert('Excel download started', 'success');
    };

    // Initialize chart on page load
    initializeChart();
});
</script>
@endsection