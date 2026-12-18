
@extends('layouts.adminlayout')
@section('content')


<style>


        /* Notification Styles */
        .notification-container {
            position: relative;
        }

        .notification-btn {
            position: relative;
            background: #3B82F6;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: all 0.3s ease;
        }

        .notification-btn:hover {
            background: #2563EB;
            transform: translateY(-2px);
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #EF4444;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .notification-dropdown {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border: 1px solid #E5E7EB;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            width: 400px;
            max-height: 400px;
            overflow-y: auto;
            z-index: 1000;
            display: none;
            margin-top: 5px;
        }

        .notification-dropdown.show {
            display: block;
        }

        .notification-header {
            padding: 15px;
            border-bottom: 1px solid #E5E7EB;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #F9FAFB;
            border-radius: 8px 8px 0 0;
        }

        .notification-header strong {
            color: #1F2937;
            font-size: 16px;
        }

        .notification-item {
            padding: 15px;
            border-bottom: 1px solid #F3F4F6;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .notification-item:hover {
            background-color: #F9FAFB;
        }

        .notification-item:last-child {
            border-bottom: none;
        }

        .notification-message {
            font-size: 14px;
            color: #374151;
            margin-bottom: 5px;
            line-height: 1.4;
        }

        .notification-time {
            font-size: 12px;
            color: #6B7280;
        }

        .notification-agency {
            font-size: 12px;
            color: #3B82F6;
            font-weight: 500;
            margin-bottom: 3px;
        }

        .clear-all-btn {
            background: #EF4444;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 12px;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .clear-all-btn:hover {
            background: #DC2626;
        }

        .no-notifications {
            padding: 30px;
            text-align: center;
            color: #6B7280;
            font-style: italic;
        }

        /* Bell icon animation */
        @keyframes ring {
            0% { transform: rotate(0deg); }
            10% { transform: rotate(10deg); }
            20% { transform: rotate(-10deg); }
            30% { transform: rotate(10deg); }
            40% { transform: rotate(-10deg); }
            50% { transform: rotate(0deg); }
            100% { transform: rotate(0deg); }
        }

        .notification-btn.has-notifications {
            animation: ring 2s ease-in-out infinite;
        }

        .main-container {
            display: flex;
            flex: 1;
        }

        .sidebar {
            background: #4b0082;
            width: 250px;
            padding: 20px 0;
            color: white;
        }

        .sidebar-title {
            padding: 0 20px 20px;
            font-size: 18px;
            font-weight: bold;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            cursor: pointer;
            transition: background 0.3s;
            gap: 12px;
        }

        .menu-item:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .menu-item.active {
            background: rgba(255, 255, 255, 0.15);
        }

        .menu-icon {
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .submenu {
            margin-left: 20px;
            border-left: 2px solid rgba(255, 255, 255, 0.1);
        }

        .submenu .menu-item {
            padding: 8px 20px;
            font-size: 14px;
        }

        .content {
            flex: 1;
            background: #f5f5f5;
            padding: 30px;
        }

        .content-title {
            font-size: 28px;
            color: #1F2937;
            margin-bottom: 30px;
            font-weight: bold;
        }

        .alert {
            padding: 12px 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
        }

        .alert-success {
            background-color: #D1FAE5;
            color: #065F46;
            border: 1px solid #A7F3D0;
        }

        .table-container {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #E5E7EB;
        }

        th {
            background: #F3F4F6;
            font-weight: bold;
            color: #374151;
            font-size: 14px;
        }

        td {
            color: #4B5563;
            background: white;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-align: center;
            min-width: 80px;
            display: inline-block;
        }

        .status-approve {
            background: #10B981;
            color: white;
        }

        .status-reject {
            background: #EF4444;
            color: white;
        }

        .status-pending {
            background: #F59E0B;
            color: white;
        }

        .status-assigned {
            background: #3B82F6;
            color: white;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            font-weight: bold;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            margin: 2px;
        }

        .btn-view {
            background: #1F2937;
            color: white;
        }

        .btn-view:hover {
            background: #374151;
        }

        .btn-reassign {
            background: #F59E0B;
            color: white;
        }

        .btn-reassign:hover {
            background: #D97706;
        }

        .btn-comment {
            background: #3B82F6;
            color: white;
        }

        .btn-comment:hover {
            background: #2563EB;
        }

        .action-buttons {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }

        .footer {
            background: #4b0082;
            color: white;
            padding: 15px 20px;
            font-size: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-links {
            display: flex;
            gap: 15px;
        }

        .footer-links a {
            color: #D1D5DB;
            text-decoration: none;
        }

        .footer-links a:hover {
            color: white;
        }

        @media (max-width: 768px) {
            .main-container {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                order: 2;
            }

            .content {
                margin: 10px;
                padding: 20px;
            }

            .table-container {
                font-size: 14px;
                overflow-x: auto;
            }

            th, td {
                padding: 10px 8px;
                white-space: nowrap;
            }

            .notification-dropdown {
                width: 90vw;
                right: -50px;
            }

            .account-section {
                gap: 10px;
            }
        }
    </style>
    

<div class="account-section">
            <!-- Notification Button -->
            <div class="notification-container">
                <button class="notification-btn" id="notificationBtn">
                    <span>🔔</span>
                    Notifications
                    <span class="notification-badge" id="notificationBadge" style="display: none;">0</span>
                </button>
                
                <!-- Notification Dropdown -->
                <div class="notification-dropdown" id="notificationDropdown">
                    <div class="notification-header">
                        <strong>Notifications</strong>
                        <button class="clear-all-btn" id="clearAllBtn">Clear All</button>
                    </div>
                    <div id="notificationList">
                        <div class="no-notifications">No notifications</div>
                    </div>
                </div>
            </div>

<main class="content">
    <h1 class="content-title">List of New Submission</h1>
    @if(session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Submission ID</th>
                    <th>Submit Date</th>
                    <th>Status</th>
                    <th>Action</th>
                    <th>Agency</th>
                    <th>Do</th>
                </tr>
            </thead>
            <tbody>
                @foreach($inquiries as $key => $inquiry)
                @php
                    $latestAssignment = $inquiry->assignments->first();
                    $assignmentStatus = $latestAssignment ? $latestAssignment->assignmentStatus : 'Not true';
                    $assignedAgency = $latestAssignment && $latestAssignment->agency ? $latestAssignment->agency->agencyType : '-';
                @endphp
                
                <tr>
                    <td>{{$key+1}}</td>
                    <td>{{$inquiry->inquiryID}}</td>
                    <td>{{$inquiry->submissionDate}}</td>
                    <td>
                        <span class="status-badge
                            @if($inquiry->inquiryStatus == 'underReview') status-pending
                            @elseif($inquiry->inquiryStatus == 'underInvestigate') status-assigned
                            @elseif($inquiry->inquiryStatus == 'true') status-approve
                            @elseif($inquiry->inquiryStatus == 'fake' || $inquiry->inquiryStatus == 'rejected') status-reject
                            @else status-pending
                            @endif">
                            @if($inquiry->inquiryStatus == 'underReview')
                                Under Review
                            @elseif($inquiry->inquiryStatus == 'underInvestigate')
                                Under Investigation
                            @elseif($inquiry->inquiryStatus == 'true')
                                Verified as True
                            @elseif($inquiry->inquiryStatus
                             == 'fake')
                                Identified as Fake
                            @elseif($inquiry->inquiryStatus == 'rejected')
                                Rejected
                            @else
                                {{ ucfirst($inquiry->inquiryStatus) }}
                            @endif
                        </span>
                    </td>
                    <td>
                           @if($latestAssignment)
                            <span class="status-badge
                                @if($assignmentStatus == 'Pending' || $assignmentStatus == 'underReview') status-pending
                                @elseif($assignmentStatus == 'true' || $assignmentStatus == 'underInvestigate') status-approve
                                @elseif($assignmentStatus == 'false' || $assignmentStatus == 'rejected' || $assignmentStatus == 'fake') status-reject
                                @else status-pending
                                @endif">
                                @if($assignmentStatus == 'Pending' || $assignmentStatus == 'underReview')
                                    Pending
                                @elseif($assignmentStatus == 'Accepted' || $assignmentStatus == 'true')
                                    Accepted
                                @elseif($assignmentStatus == 'Rejected' || $assignmentStatus == 'rejected')
                                    Rejected
                                @elseif($assignmentStatus == 'fake')
                                    Identified as Fake
                                @else
                                    {{ ucfirst($assignmentStatus) }}
                                @endif
                            </span>
                        @else
                            <span class="status-badge status-pending">Not Assigned</span>
                        @endif
                    </td>
                    <td>{{$assignedAgency}}</td>
                    <td>
                        <div class="action-buttons">
                            @if($assignmentStatus == 'false')
                                <a href="{{route('inquirylists.review', $inquiry->inquiryID)}}" class="btn btn-reassign">Reassign</a>
                                <a href="/inquirylists/comment/{{$inquiry->inquiryID}}" class="btn btn-comment">Comment</a>
                            @else
                                <a href="{{route('inquirylists.review', $inquiry->inquiryID)}}?viewOnly=true" class="btn btn-view">
                                    @if($latestAssignment) View @else Assign @endif
                                </a>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</main>
<footer class="footer">
    <div class="footer-links">
        <a href="#">Disclaimer</a>
        <a href="#">Privacy Policy</a>
        <a href="#">Security Policy</a>
    </div>
    <div>Copyright © 2025 MySebenarnya. All Rights Reserved.</div>
</footer>
@endsection


<script>
document.addEventListener('DOMContentLoaded', function() {
    let notificationCount = 0;


// Notification functionality
const notificationBtn = document.getElementById('notificationBtn');
const notificationDropdown = document.getElementById('notificationDropdown');
const notificationBadge = document.getElementById('notificationBadge');
const notificationList = document.getElementById('notificationList');
const clearAllBtn = document.getElementById('clearAllBtn');
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

// Toggle notification dropdown
notificationBtn.addEventListener('click', function(e) {
    e.stopPropagation();
    if (notificationDropdown.classList.contains('show')) {
        notificationDropdown.classList.remove('show');
    } else {
        loadNotifications();
        notificationDropdown.classList.add('show');
    }
});

// Close dropdown when clicking outside
document.addEventListener('click', function(e) {
    if (!e.target.closest('.notification-container')) {
        notificationDropdown.classList.remove('show');
    }
});

// Load notifications
function loadNotifications() {
    fetch('/admin/notifications', {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayNotifications(data.notifications);
        }
    })
    .catch(error => {
        console.error('Error loading notifications:', error);
        notificationList.innerHTML = '<div class="no-notifications">Error loading notifications</div>';
    });
}

// Display notifications in dropdown
function displayNotifications(notifications) {
    if (notifications.length === 0) {
        notificationList.innerHTML = '<div class="no-notifications">No notifications</div>';
        return;
    }

    let html = '';
    notifications.forEach(notification => {
        html += `
            <div class="notification-item">
            <div class="notification-agency">From: ${notification.agencyName}</div>
            <div class="notification-message">${notification.message}</div>
            <div class="notification-time">${notification.time_ago}</div>
            </div>
        `;
    });
    notificationList.innerHTML = html;
}

// View specific notification
function viewNotification(notificationId) {
    window.location.href = `/admin/notification/${notificationId}/view`;
}

// Clear all notifications
clearAllBtn.addEventListener('click', function(e) {
    e.stopPropagation();
    if (confirm('Are you sure you want to clear all notifications?')) {
        fetch('/admin/notifications/clear', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                notificationCount = 0;
                updateNotificationBadge();
                notificationList.innerHTML = '<div class="no-notifications">No notifications</div>';
                // Optional: Show success message
                console.log('All notifications cleared');
            }
        })
        .catch(error => {
            console.error('Error clearing notifications:', error);
            alert('Failed to clear notifications. Please try again.');
        });
    }
});

// Update notification badge
function updateNotificationBadge() {
    if (notificationCount > 0) {
        notificationBadge.textContent = notificationCount > 99 ? '99+' : notificationCount;
        notificationBadge.style.display = 'flex';
        notificationBtn.classList.add('has-notifications');
    } else {
        notificationBadge.style.display = 'none';
        notificationBtn.classList.remove('has-notifications');
    }
}

// Poll for new notifications every 30 seconds
setInterval(function() {
    fetch('/admin/notifications/count', {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.count !== notificationCount) {
            notificationCount = data.count;
            updateNotificationBadge();
        }
    })
    .catch(error => {
        console.error('Error checking notification count:', error);
    });
}, 30000);
});
</script>
