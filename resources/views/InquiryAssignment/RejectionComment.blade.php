@extends('layouts.adminlayout')
@section('content')
<style>
        .account-section {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
        }

        .account-icon {
            width: 35px;
            height: 35px;
            background: #4B5563;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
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

        .comment-container {
            background: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .inquiry-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #E5E7EB;
        }

        .info-item {
            display: flex;
            flex-direction: column;
        }

        .info-label {
            font-weight: bold;
            color: #374151;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .info-value {
            color: #6B7280;
            font-size: 14px;
        }

        .rejection-section {
            background: #FEF2F2;
            border: 1px solid #FECACA;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .rejection-title {
            font-size: 18px;
            font-weight: bold;
            color: #DC2626;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .rejection-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 15px;
        }

        .rejection-comment {
            background: white;
            border: 1px solid #E5E7EB;
            border-radius: 4px;
            padding: 15px;
            color: #374151;
            line-height: 1.5;
            margin-top: 10px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            margin-right: 10px;
        }

        .btn-back {
            background: #6B7280;
            color: white;
        }

        .btn-back:hover {
            background: #4B5563;
        }

        
</style>
    <div class="content">

        <main class="content">
            <h1 class="content-title">Rejection Comment Details</h1>
            
            <div class="comment-container">
                <div class="inquiry-info">
                    <div class="info-item">
                        <div class="info-label">Submission ID</div>
                        <div class="info-value">{{ $inquiry->inquiryID }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Submit Date</div>
                        <div class="info-value">{{ $inquiry->submissionDate }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Title</div>
                        <div class="info-value">{{ $inquiry->title }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Current Status</div>
                        <div class="info-value">{{ $inquiry->inquiryStatus }}</div>
                    </div>
                </div>

                <div class="rejection-section">
                    <div class="rejection-title">
                        ❌ Rejection Details
                    </div>
                    
                    <div class="rejection-details">
                        <div class="info-item">
                            <div class="info-label">Rejected By Agency</div>
                            <div class="info-value">{{ $latestRejection->agency->agencyType }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Rejection Date</div>
                            <div class="info-value">{{ $latestRejection->updated_at->format('Y-m-d H:i:s') }}</div>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Rejection Reason</div>
                        <div class="rejection-comment">
                            {{ $latestRejection->rejectionReason ?: 'No specific reason provided' }}
                        </div>
                    </div>
                    
                    @if($latestRejection->comments)
                    <div class="info-item" style="margin-top: 15px;">
                        <div class="info-label">Admin Comments</div>
                        <div class="rejection-comment">
                            {{ $latestRejection->comments }}
                        </div>
                    </div>
                    @endif
                </div>

                <div style="margin-top: 30px;">
                    <a href="/inquirylists" class="btn btn-back">Back to List</a>
                    <a href="{{ route('inquirylists.review', $inquiry->inquiryID) }}" class="btn btn-reassign">Reassign to Agency</a>
                </div>
            </div>
        </main>
    </div>
@endsection
