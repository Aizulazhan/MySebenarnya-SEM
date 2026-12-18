<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\Request;
use App\Models\Agency;
use App\Models\InquiryAssignment;
use Carbon\Carbon; // Add this import
use Illuminate\Support\Facades\Response; // Add this import
use App\Models\Notification;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\InquiryAssignmentExport;


class AssignInquiryController extends Controller
{
    public function List()
    {
        \Log::info('adminID in session: ' . session('adminID'));
        $adminId = session('adminID') ?? 1; // Use 1 for testing if no login
        $inquiries = Inquiry::with(['assignments' => function($query) {
            $query->with('agency')->latest('assignDate');
        }])->orderBy('submissionDate', 'desc')->get();
        
        // Get unread notifications count for the admin (assuming admin ID is available in session)
        $adminId = session('adminID') ?? auth()->id(); // Adjust based on your auth system
        $notificationCount = Notification::forAdmin($adminId)->count();

        return view('InquiryAssignment.NewInquiry', compact('inquiries'));
    }
    
    public function Review(string $id)
    {
        $inquiry = Inquiry::find($id);
        $agencies = Agency::all();
        return view('InquiryAssignment.ReviewAssign',compact('inquiry','agencies'));
    }
    
    public function assignInquiry(Request $request)
{
    $request->validate([
        'inquiryID' => 'required|integer',
        'adminID' => 'required|integer',
        'agencyID' => 'required|integer',
        'comments' => 'nullable|string',
    ]);

    $assignment = InquiryAssignment::create([
        'inquiryID' => $request->inquiryID,
        'agencyID' => $request->agencyID,
        'adminID' => $request->adminID,
        'assignDate' => now(),
        'comments' => $request->comments,
        'assignmentStatus' => 'Pending', // or 'Pending', etc.
        'rejectionReason' => null,
    ]);

    
    

    Inquiry::where('inquiryID', $request->inquiryID)
        ->update(['inquiryStatus' => 'underInvestigate']);

    return redirect('/inquirylists')->with('success', 'Inquiry assigned successfully.');
}

public function inquiryDetails($assignmentID)
{
    $assignment = InquiryAssignment::with([
            'inquiry', 
            'agency',
            
        ])
        ->where('assignmentID', $assignmentID)
        ->firstOrFail();
        $agencyID = $assignment->agencyID;
        $agencies = Agency::all();

    return view('InquiryAssignment.AssignedInquiryDetails', compact('assignment','agencyID', 'agencies'));
}

public function viewComment($inquiryID)
    {
        $inquiry = Inquiry::with(['assignments' => function($query) {
            $query->with('agency')->where('assignmentStatus', 'false')->latest('assignDate');
        }])->findOrFail($inquiryID);
        
        $latestRejection = $inquiry->assignments->first();
        
        if (!$latestRejection || $latestRejection->assignmentStatus !== 'false') {
            return redirect()->back()->with('error', 'No rejection comment found.');
        }
        
        return view('InquiryAssignment.RejectionComment', compact('inquiry', 'latestRejection'));
    }

    

    // Load the report view with all agencies 
    public function showReportView()
    {
        $agencies = Agency::orderBy('agencyType')->get();
        return view('InquiryAssignment.AssignInquiryStatistic', compact('agencies'));
    }

    public function generateReport(Request $request)
    {
        try {
            $q = InquiryAssignment::with('agency');

            // Filter by date range if provided
            if ($request->filled(['dateFrom','dateTo'])) {
                $from = Carbon::parse($request->dateFrom)->startOfDay();
                $to = Carbon::parse($request->dateTo)->endOfDay();
                $q->whereBetween('assignDate', [$from, $to]);
            }

            // Filter by specific agency if provided
            if ($request->filled('agency')) {
                $q->where('agencyID', $request->agency);
            }

            $assignments = $q->get();

            // Group by agency and count assignments
            $grouped = $assignments
                ->groupBy(fn($a) => $a->agency?->agencyType ?? 'Unknown Agency')
                ->map(fn($group) => $group->count());

            return response()->json([
                'labels' => $grouped->keys()->toArray(),
                'data' => $grouped->values()->toArray(),
                'total' => $assignments->count(),
                'success' => true
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to generate report',
                'message' => $e->getMessage(),
                'success' => false
            ], 500);
        }
    }

   public function downloadPDF(Request $request)
{
    // ... your data gathering logic ...
    $q = InquiryAssignment::with(['agency', 'inquiry']);
    // ... apply filters from $request ...
    $assignments = $q->get();
    $grouped = $assignments
        ->groupBy(fn($a) => $a->agency?->agencyType ?? 'Unknown Agency')
        ->map(fn($group) => $group->count());

    // Generate PDF from Blade view
    $pdf = Pdf::loadView('pdf.report', [
        'grouped' => $grouped,
        'request' => $request
    ]);

    return $pdf->download('inquiry_assignment_report_' . date('Y-m-d') . '.pdf');
}

public function downloadExcel(Request $request)
{
    $q = InquiryAssignment::with(['agency', 'inquiry']);
    // ... apply filters from $request ...
    $assignments = $q->get();
    $grouped = $assignments
        ->groupBy(fn($a) => $a->agency?->agencyType ?? 'Unknown Agency')
        ->map(fn($group) => $group->count());

    return Excel::download(
        new InquiryAssignmentExport($grouped, $request),
        'inquiry_assignment_report_' . date('Y-m-d') . '.xlsx'
    );
}

public function accept( Request $request, $assignmentID)
{
    try {
    $assignment = InquiryAssignment::findOrFail($assignmentID);
    $assignment->assignmentStatus = 'true';
    $assignment->save();

    if ($request->expectsJson()) {
        return response()->json(['success' => true, 'message' => 'Inquiry accepted successfully']);
    }

    return redirect()->route('agencyViewInquiry', ['agencyID' => $assignment->agencyID, 'viewOnly'=>true])
    
        ->with('success', 'Inquiry accepted successfully');
} catch (\Exception $e) {
    if ($request->expectsJson()) {
        return response()->json(['success' => false, 'message' => 'Failed to accept inquiry'], 500);
    }
    
    return back()->with('error', 'Failed to accept inquiry');
}
}


public function reject(Request $request, $assignmentID)
{
    $request->validate([
        'reason' => 'required|string|max:255'
    ]);

    try {
        $assignment = InquiryAssignment::findOrFail($assignmentID);
        $assignment->assignmentStatus = 'false';
        $assignment->rejectionReason = $request->reason;
        $assignment->save();

        Inquiry::where('inquiryID', $assignment->inquiryID)
                ->update(['inquiryStatus' => 'underReview']);
//new
        Notification::forceCreate([
                    'sender' => $assignment->agencyID,
                    'senderType' => 'agency',
                    'receiver' => $assignment->adminID,
                    'receiverType' => 'admin',
                    'assignmentID' => $assignmentID,
                    'notification_type' => 'inquiry_rejected',
                    'message' => "Assignment ID {$assignmentID} was rejected by agency. Reason: {$request->reason}",
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
//new
        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Inquiry rejected successfully']);
        }
        return redirect()->route('agencyViewInquiry', ['agencyID' => $assignment->agencyID])
            ->with('success', 'Inquiry rejected successfully');
    } catch (\Exception $e) {
        if ($request->expectsJson()) {
            return response()->json(['success' => false, 'message' => 'Failed to reject inquiry'], 500);
        }
        
        return back()->with('error', 'Failed to reject inquiry');
    }
}
public function getInquirystatus($inquiryID) {
    $inquiry = Inquiry::with([
        'user',
        'assignments' => function($query) {
            $query->with('agency')->latest('assignDate');
        }
    ])->findOrFail($inquiryID);
    
    return view('InquiryAssignment.UserInquiryStatus', compact('inquiry'));
}

public function assignedList($agencyID)
{
    $assignments = InquiryAssignment::with('inquiry')
                    ->where('agencyID', $agencyID)
                    ->whereHas('inquiry')
                    ->orderBy('assignDate', 'desc')
                    ->get();

    return view('AssignedInquiryList', compact('assignments', 'agencyID'));
}

// Get notifications for the current admin (for AJAX)
public function getNotifications(Request $request)
{
   $adminId = session('adminID');
    if (!$adminId) {
        return response()->json(['success' => false, 'notifications' => [], 'error' => 'No adminID in session']);
    }
    $notifications = \App\Models\Notification::where('receiver', $adminId)
        ->where('receiverType', 'admin')
        ->orderBy('created_at', 'desc')
        ->take(10)
        ->get()
        ->map(function($n) {
            // Add agencyName and time_ago for frontend
            $n->agencyName = $n->senderType === 'agency'
                ? optional(\App\Models\Agency::find($n->sender))->agencyType
                : ucfirst($n->senderType);
            $n->time_ago = $n->created_at ? $n->created_at->diffForHumans() : '';
            return $n;
        });

    return response()->json([
        'success' => true,
        'notifications' => $notifications
    ]);
}
// Get notification count for badge (for AJAX polling)
public function getNotificationCount(Request $request)
{
    $adminId = session('adminID');
    if (!$adminId) {
        return response()->json(['success' => true, 'count' => 0]);
    }
    $count = Notification::where('receiver', $adminId)
        ->where('receiverType', 'admin')
        ->count();

    return response()->json([
        'success' => true,
        'count' => $count
    ]);
}

//Clear all notifications for the current admin
public function clearNotifications(Request $request)
{
    $adminId = session('adminID');
    if (!$adminId) {
        return response()->json(['success' => false, 'error' => 'No adminID in session']);
    }

    Notification::where('receiver', $adminId)
        ->where('receiverType', 'admin')
        ->delete();

    return response()->json(['success' => true]);
}
public function userInquiryList()
{
    $user = auth()->guard('web')->user();
    // Use userID, not id
    $userID = $user->userID ?? $user->id;
    $inquiries = \App\Models\Inquiry::where('userID', $userID)
        ->orderByDesc('submissionDate')
        ->get();
    return view('InquiryAssignment.userInquiryList', compact('inquiries'));
}


}