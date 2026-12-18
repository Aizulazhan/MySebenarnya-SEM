<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Models\Inquiry;
use App\Models\InquiryProgress;
use App\Models\InquiryAssignment;
use App\Models\User;
use App\Models\Notification;
use App\Models\Administrator;
use App\Models\Agency;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Exports\AgencyPerformanceExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;


class InquiryProgressController extends Controller
{
    //function to display the inquiry status in user's 
    public function displayInquiryStatus() {
        $id = Auth::id();

        $inquiries = Inquiry::where('userID', $id)
        ->get();

        return view('ManageInquiryProgressTracking.userInquiryLog', [
            'inquiries' => $inquiries
        ]);
    }

    //function to display the inquiry in user's dashboard
    public function displayDashboard(Request $request) {
        $query = Inquiry::query(); // Filter by keyword (inquiry ID or title) 
        if ($request->filled('keyword')) { 
            $keyword = $request->keyword; 
            $query->where(function ($q) use ($keyword) { 
                $q->where('inquiryID', 'like', "%$keyword%") 
                ->orWhere('title', 'like', "%$keyword%"); 
            }); 
        } // Filter by date range (optional) 

        if ($request->filled('start_date')) { 
            $query->whereDate('submissionDate', '>=', $request->start_date); 
        } 
        
        if ($request->filled('end_date')) { 
            $query->whereDate('submissionDate', '<=', $request->end_date); 
        } 
        
        $inquiries = $query->latest()
        ->get(); 
        return view('userDashboard', compact('inquiries')); 
    }

    //function to display the inquiry changes in user's userInquiryChangesLog
    public function displayInquiryChangesLog() {
        $userId = Auth::id();

        $progressLogs = InquiryProgress::with('inquiry')
                    ->where('userID', $userId)
                    ->orderBy('updateAt', 'desc')
                    ->get();

        return view('ManageInquiryProgressTracking.userInquiryChangesLog', compact('progressLogs'));
    }

    //function to display the inquiry status in admin's adminProgressTracking
    public function displayProgress() {

        $assignments = InquiryAssignment::with(['inquiry', 'agency', 'notifications'])
        ->where('assignmentStatus', 'true')
        ->get();

        return view('ManageInquiryProgressTracking.adminProgressTracking', compact('assignments'));
    }

    //function to display the related inquiry status in agency's agencyViewInquiry
    public function displayAgencyInquiry() {
        $agencyID = Auth::guard('agency')->id();

        $assignedInquiries = InquiryAssignment::where('agencyID', $agencyID)
            ->whereIn('assignmentStatus', ['pending', 'true'])            
            ->with('inquiry')
            ->get();

        return view('ManageInquiryProgressTracking.agencyViewInquiry', [
            'assignedInquiries' => $assignedInquiries
        ]);
    }

    //function to start the investigation in agency's agencyViewInquiry
    public function startInvestigation(Request $request, $inquiryID)
    {
        $request->validate([
            'officer_name' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $inquiry = Inquiry::findOrFail($inquiryID);

        // Step 1: Update inquiry status
        $inquiry->update([
            'inquiryStatus' => 'underInvestigate',
        ]);

        // Step 2: Retrieve active assignment for this inquiry
        $assignment = InquiryAssignment::where('inquiryID', $inquiry->inquiryID)
            ->where('assignmentStatus', 'true')
            ->where('agencyID', Auth::guard('agency')->id())
            ->first();

        if (!$assignment) {
            return back()->with('error', 'Assignment not found.');
        }

        // Get agencyID from assignment
        $agencyID = $assignment->agencyID;

        // Step 2: Send notification to the user
        Notification::create([
            'sender' => $agencyID, 
            'senderType' => 'agency',
            'receiver' => $inquiry->userID,
            'receiverType' => 'user',
            'assignmentID' => $assignment->assignmentID,
            'notification_type' => 'message',
            'message' => $request->description,
        ]);

        // Step 3: Insert inquiry progress
        InquiryProgress::create([
            'assignmentID' => $assignment->assignmentID,
            'inquiryID' => $inquiryID,
            'userID' => $inquiry->userID,
            'updateAt' => Carbon::now(),
            'updateBy' => Auth::user()->name ?? 'Agency Officer',
            'tempStatus' => 'underInvestigate',
            'officerName' => $request->officer_name,
            'action' => $request->description,
        ]);

        return redirect()->back()->with('success', 'Investigation started and progress logged.');
    }

    //function to update the inquiry status in agency's agencyViewInquiry
    public function updateStatus(Request $request, $inquiry)
    {
        $request->validate([
            'status' => 'required|in:true,fake,rejected,lackOfInfo',
            'important_note' => 'required|string',
            'action_description' => 'required|string',
            'officer_name' => 'required|string|max:255',
            'notification_message' => 'required|string',
            'supporting_file' => 'nullable|file|max:2048',
        ]);

        // Handle file upload if present
        $filePath = null;
        if ($request->hasFile('supporting_file')) {
            $filePath = $request->file('supporting_file')->store('supporting_files', 'public');
        }

        // Step 1: Update inquiry status
        $inquiry = Inquiry::findOrFail($inquiry);
        $inquiry->update([
            'inquiryStatus' => $request->status,
        ]);

        // Get the active assignment for this inquiry
        $assignment = InquiryAssignment::where('inquiryID', $inquiry->inquiryID)
            ->where('assignmentStatus', 'true')//where agencyID is login = Auth::guard('agency')->id()
            ->where('agencyID', Auth::guard('agency')->id())
            ->first();

        if (!$assignment) {
            return back()->with('error', 'Assignment not found.');
        }

        // Get agencyID from assignment
        $agencyID = $assignment->agencyID;

        // Step 2: Send notification to the user
        Notification::create([
            'sender' => $agencyID,
            'senderType' => 'agency',
            'receiver' => $inquiry->userID,
            'receiverType' => 'user',
            'assignmentID' => $assignment->assignmentID,
            'notification_type' => 'message',
            'message' => $request->notification_message,
        ]);

        Notification::create([
            'sender' => $agencyID,
            'senderType' => 'agency',
            'receiver' => $assignment->adminID, 
            'receiverType' => 'admin',
            'assignmentID' => $assignment->assignmentID,
            'notification_type' => 'message',
            'message' => "The inquiry with ID {$inquiry->inquiryID} has been marked as {$request->status}. ".$request->important_note,
        ]);
        
        // Step 4: Log inquiry progress
        InquiryProgress::create([
            'assignmentID' => $assignment->assignmentID,
            'inquiryID'    => $inquiry->inquiryID,
            'userID'       => $inquiry->userID,
            'updateAt'     => Carbon::now(),
            'updateBy'     => Auth::guard('agency')->user()->agencyType ?? 'Agency Officer',
            'tempStatus'   => $request->status,
            'officerName'  => $request->officer_name,
            'action'       => $request->notification_message,
        ]);

        // Step 5: Update assignment details
        $assignment->update([
            'comments'        => $request->important_note,
            'note'            => $request->action_description,
            'file_path'       => $filePath,
            'assignmentStatus'=> in_array($request->status, ['rejected', 'lackOfInfo']) ? 'false' : 'true',
        ]);

        return redirect()->back()->with('success', 'Inquiry status updated.');
    }

    //function to add a progress note in agency's agencyViewInquiry
    public function addProgressNote(Request $request, Inquiry $inquiry)
    {
        $request->validate([
            'message' => 'required|string',
        ]);

        // Step 1: Get the agency ID (sender)
        $agencyID = Auth::guard('agency')->id();

        // Step 2: Get the relevant assignment for this inquiry and agency
        $assignment = InquiryAssignment::where('inquiryID', $inquiry->inquiryID)
            ->where('agencyID', $agencyID)
            ->where('assignmentStatus', 'true')
            ->first();

        if (!$assignment) {
            return back()->with('error', 'Assignment not found.');
        }

        // Step 4: Send notification to admin
        Notification::create([
            'sender'         => $agencyID,
            'senderType'     => 'agency',
            'receiver'       => $assignment->adminID,
            'receiverType'   => 'admin',
            'assignmentID'   => $assignment->assignmentID,
            'notification_type' => 'progressNote',
            'message'        => $request->message,
        ]);

        return redirect()->back()->with('success', 'Progress note added and admin notified.');
    }

    //function to display the user notification in user's userNotification
    public function displayUserNotification() {
        $userId = Auth::id();

        $notifications = Notification::where('receiver', $userId)
            ->where('notification_type', 'message')
            ->where('receiverType', 'user')
            ->with(['assignment.inquiry'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('userNotification', compact('notifications'));
    }

    //function to generate the performance report for admin
    public function displayPerformance(Request $request) {
        $agencies = DB::table('agencies')->get();
        $reportData = $this->generatePerformanceData($request);

        return view('ManageInquiryProgressTracking.adminPerformanceShow', compact('reportData', 'agencies'));
    }

    public function exportExcel(Request $request)
    {
        $reportData = $this->generatePerformanceData($request);

        // Transform for FromArray export format
        $reportArray = $reportData->map(function ($item) {
            return [
                'agency_name'         => $item->agencyName,
                'assigned'            => $item->totalAssigned,
                'resolved'            => $item->totalResolved,
                'avg_resolution_time' => round($item->avgResolutionDays, 2),
                'pending'             => $item->pendingCount,
            ];
        });

        return Excel::download(new AgencyPerformanceExport($reportArray), 'agency_performance.xlsx');
    }

    public function exportPDF(Request $request)
    {
        $data = $this->generatePerformanceData($request);
        $pdf = Pdf::loadView('ManageInquiryProgressTracking.adminReportView', compact('data'));
        return $pdf->download('agency_performance.pdf');
    }

    private function generatePerformanceData(Request $request)
    {
        $query = DB::table('inquiry_assignments')
            ->join('inquiries', 'inquiry_assignments.inquiryID', '=', 'inquiries.inquiryID')
            ->join('agencies', 'inquiry_assignments.agencyID', '=', 'agencies.agencyID')
            ->leftJoin(DB::raw('
                (SELECT assignmentID, MAX(updateAt) as lastUpdateAt
                FROM inquiry_progress
                GROUP BY assignmentID) as latest_progress
            '), 'inquiry_assignments.assignmentID', '=', 'latest_progress.assignmentID');

        if ($request->filled('start_date')) {
            $query->whereDate('inquiry_assignments.assignDate', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('inquiry_assignments.assignDate', '<=', $request->end_date);
        }

        if ($request->filled('agencyType')) {
            $query->where('agencies.agencyType', $request->agencyType);
        }

        if ($request->filled('category')) {
            $query->where('inquiries.categoryName', 'LIKE', '%' . $request->category . '%');
        }

        return $query->select(
                'agencies.agencyType as agencyName',

                DB::raw("SUM(CASE WHEN inquiry_assignments.assignmentStatus = 'true' THEN 1 ELSE 0 END) as totalAssigned"),

                DB::raw("SUM(CASE 
                            WHEN inquiry_assignments.assignmentStatus = 'true' 
                            AND inquiries.inquiryStatus IN ('true', 'fake') 
                        THEN 1 ELSE 0 END) as totalResolved"),

                DB::raw("AVG(CASE 
                            WHEN inquiry_assignments.assignmentStatus = 'true'
                            AND inquiries.inquiryStatus IN ('true', 'fake')
                            AND latest_progress.lastUpdateAt IS NOT NULL
                        THEN DATEDIFF(latest_progress.lastUpdateAt, inquiry_assignments.assignDate)
                        ELSE NULL END) as avgResolutionDays"),

                DB::raw("SUM(CASE 
                            WHEN inquiries.inquiryStatus IN ('underReview', 'underInvestigate') 
                        THEN 1 ELSE 0 END) as pendingCount")
            )
            ->groupBy('agencies.agencyType')
            ->get();
    }
}
