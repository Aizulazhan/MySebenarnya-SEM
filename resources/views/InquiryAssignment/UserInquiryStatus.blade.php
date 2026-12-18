@extends('layouts.userlayout')
@section('content')

<style>
        
        /* Main Container */
        .main-container {
            display: flex;
            height: calc(100vh - 70px);
        }
        
        /* Sidebar */
        .sidebar {
            width: 250px;
            background: #008080;
            padding: 20px 0;
            color: white;
        }
        
        .sidebar-header {
            padding: 0 20px 20px;
            color: white;
            font-size: 18px;
            font-weight: bold;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }
        
        .menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            cursor: pointer;
        }
        
        .menu-item:hover {
            background: rgba(255,255,255,0.1);
        }
        
        .menu-item.active {
            background: rgba(255,255,255,0.15);
            border-left-color: #F59E0B;
            font-weight: 600;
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
            border-left: none;
        }
        
        .submenu .menu-item.active {
            background: rgba(255,255,255,0.2);
            border-left: none;
        }
        
        /* Content Area */
        .content-area {
            flex: 1;
            background: #f5f5f5;
            padding: 30px;
            overflow-y: auto;
        }
        
        .content-header {
            margin-bottom: 30px;
        }
        
        .content-title {
            font-size: 28px;
            font-weight: 700;
            color: #1F2937;
            margin: 0;
        }
        
        .content-body {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
            padding: 30px;
            display: flex;
            gap: 30px;
        }

        /* Left Form Section */
        .form-section {
            flex: 2;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e1e8ed;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        .form-input:focus {
            outline: none;
            border-color: #008080;
            background: white;
            box-shadow: 0 0 0 3px rgba(0, 128, 128, 0.1);
        }

        .form-textarea {
            min-height: 120px;
            resize: vertical;
            font-family: inherit;
        }

        .inquiry-title {
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 15px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #008080;
        }

        /* Right Status Section */
        .status-section {
            flex: 1;
            position: relative;
        }

        .status-card {
            background: linear-gradient(135deg, #008080, #20B2AA);
            border-radius: 15px;
            padding: 25px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .status-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            border-radius: 50%;
        }

        .status-badge {
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 20px;
            display: inline-block;
        }

        .status-info {
            margin-bottom: 15px;
        }

        .status-label {
            font-size: 14px;
            opacity: 0.9;
            margin-bottom: 5px;
        }

        .status-value {
            font-size: 16px;
            font-weight: 600;
        }

        .status-result {
            margin-top: 20px;
            padding: 15px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }

        .result-days {
            font-size: 18px;
            font-weight: bold;
        }

        .website-link {
            color: #FFE4B5;
            text-decoration: none;
            font-size: 12px;
            margin-top: 10px;
            display: inline-block;
        }

        .website-link:hover {
            text-decoration: underline;
        }

        /* Action Buttons */
        .action-buttons {
            margin-top: 30px;
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-primary {
            background: #008080;
            color: white;
        }

        .btn-primary:hover {
            background: #006666;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 128, 128, 0.3);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(108, 117, 125, 0.3);
        }

        /* Additional Status Fields */
        .status-fields {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
        }

        .status-field {
            flex: 1;
        }

        .select-input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e1e8ed;
            border-radius: 8px;
            font-size: 14px;
            background: #f8f9fa;
            cursor: pointer;
        }

        .select-input:focus {
            outline: none;
            border-color: #008080;
            background: white;
            box-shadow: 0 0 0 3px rgba(0, 128, 128, 0.1);
        }

        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .sidebar {
                width: 60px;
            }
            
            .sidebar-header,
            .menu-item span {
                display: none;
            }
            
            .menu-item {
                justify-content: center;
                padding: 15px 0;
            }
            
            .content-body {
                flex-direction: column;
                gap: 20px;
            }
            
            .status-fields {
                flex-direction: column;
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }
    </style>

<div class="content">

        <!-- Content Area -->
        <div class="content-area">
            <div class="content-header">
                <h1 class="content-title">Inquiry Status</h1>
            </div>
            <div class="content-body">
                <!-- Left Form Section -->
                <div class="form-section">
                
                    <div class="form-group">
                        <label class="form-label">User Name</label>
                        <input type="text" class="form-input" value="{{ $inquiry->user->username }}" readonly>
                    </div>
                    

                    <div class="form-group">
                        <label class="form-label">Title *</label>
                        <input type="text" class="form-input" value="{{$inquiry->title}}">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Category</label>
                        <input type="text" class="form-input" value="{{$inquiry->categoryName}}" readonly>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Inquiry Description</label>
                        <textarea class="form-input" readonly>{{$inquiry->categoryDescription}}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Date</label>
                        <input type="text" class="form-input" value="{{$inquiry->submissionDate}}" readonly>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Uploaded Attachment</label>
                        <input type="text" class="form-input" value="-" readonly>
                    </div>


                    <div class="action-buttons">
                        
                        <button class="btn btn-secondary">Back</button>
                    </div>
                </div>
           

                <!-- Right Status Section -->
<div class="status-section">
    <div class="status-card">
        <div class="status-badge">
            {{ $inquiry->inquiryStatus == 'underInvestigate' ? 'Under Investigation' : 'Under Review' }}
        </div>
        
        @if($inquiry->inquiryStatus == 'underInvestigate' && $inquiry->assignments->isNotEmpty())
            <div class="status-info">
                <div class="status-label">TO AGENCY:</div>
                <div class="status-value">{{ $inquiry->assignments->first()->agency->agencyType ?? 'N/A' }}</div>
            </div>
            
            <div class="status-info">
                <div class="status-label">ON:</div>
                <div class="status-value">
                    {{ $inquiry->assignments->first()->assignDate ? \Carbon\Carbon::parse($inquiry->assignments->first()->assignDate)->format('F j, Y') : 'N/A' }}
                </div>
            </div>
        @elseif($inquiry->inquiryStatus == 'underReview')
            <div class="status-info">
                <div class="status-value">This inquiry is currently under review and has not been assigned to any agency yet.</div>
            </div>
        @endif
        
        <div class="status-result">
            <!-- Status result content -->
        </div>
    </div>
</div>
    </div>
</div>
@endsection
