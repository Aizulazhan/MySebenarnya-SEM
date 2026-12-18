<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use App\Models\User;
use App\Models\Activity;
use App\Models\AgencyInquiryHistory;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    // ...existing methods...

    public function saveDraft(Request $request)
    {
        // Find existing submission or create new
        $submission = Submission::find($request->id) ?? new Submission();

        // Fill submission fields from request
        $submission->fill($request->all());

        // Set status to 'draft'
        $submission->status = 'draft';

        // Save submission
        $submission->save();

        // Optionally, return a response or redirect
        return response()->json(['success' => true, 'message' => 'Draft saved successfully.']);
    }

    public function deleteDraft(Request $request)
    {
        $submission = Submission::find($request->id);

        if ($submission && $submission->status === 'draft') {
            $submission->delete();
            return response()->json(['success' => true, 'message' => 'Draft deleted successfully.']);
        }

        return response()->json(['success' => false, 'message' => 'Draft not found or not deletable.'], 404);
    }

    public function publicView(Request $request)
    {
        $query = \App\Models\Submission::with(['serviceType', 'category', 'platform'])
            ->whereIn('status', ['Validated', 'Verified']);

        // Filtering
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        if ($request->filled('submission_date')) {
            $query->whereDate('created_at', $request->submission_date);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search by title
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $submissions = $query->orderBy('updated_at', 'desc')->get();

        // For filter dropdowns
        $categories = \App\Models\ReferenceType::where('type', 'category')->get();
        $statuses = ['Validated', 'Verified'];

        return view('submissions.publicView', compact('submissions', 'categories', 'statuses'));
    }

    public function index()
    {
        $submissions = Submission::with(['serviceType', 'category', 'platform'])->get();
        return view('submissions.index', compact('submissions'));
    }

    public function show($id)
    {
        $submission = Submission::with(['serviceType', 'category', 'platform'])->findOrFail($id);
        return view('submissions.show', compact('submission'));
    }

    public function store(Request $request)
    {
        // ...existing validation and logic...

        $data = $request->all();

        // Handle screenshots
        $screenshotPaths = [];
        if($request->hasFile('screenshots')) {
            foreach($request->file('screenshots') as $file) {
                $screenshotPaths[] = $file->store('screenshots', 'public');
            }
        }
        $data['screenshot_paths'] = $screenshotPaths;

        // Handle other attachments
        $otherPaths = [];
        if($request->hasFile('others')) {
            foreach($request->file('others') as $file) {
                $otherPaths[] = $file->store('attachments', 'public');
            }
        }
        $data['other_paths'] = $otherPaths;

        // Save submission
        Submission::create($data);

    }


    public function userInquirySubmit()
    {
        $serviceTypes = \App\Models\ReferenceType::where('type', 'service_type')->get();
        $categories = \App\Models\ReferenceType::where('type', 'category')->get();
        $platforms = \App\Models\ReferenceType::where('type', 'platform')->get();
        return view('submissions.userInquirySubmit', compact('serviceTypes', 'categories', 'platforms'));
    }

    // Store new submission (Step 1)
    public function storeUserInquirySubmit(Request $request)
    {
        $validated = $request->validate([
            'type_of_service' => 'required|string',
            'category' => 'required|string',
            'platform' => 'required|string',
        ]);
        $userId = 1; // fallback to user ID 1 for testing
        $submission = Submission::create([
            'user_id' => $userId,
            'service_type_id' => $validated['type_of_service'],
            'category_id' => $validated['category'],
            'platform_id' => $validated['platform'],
            'status' => 'Draft',
        ]);
        return redirect()->route('submissions.userInquirySubmit2', ['submission' => $submission->id]);
    }

    // Show user inquiry history
    public function userInquiryHistory()
    {
        $submissions = \App\Models\Submission::orderBy('created_at', 'desc')->get();
        return view('submissions.userInquiryHistory', compact('submissions'));
    }

    // Store additional details (Step 2)
    public function storeUserInquirySubmit2(Request $request, $submission)
    {
        return redirect()->route('submissions.userInquiryHistory')->with('success', 'Additional details submitted successfully!');
    }

    // Update submission (Step 1)
    public function updateUserInquirySubmit(Request $request, $submission)
    {
        $validated = $request->validate([
            'type_of_service' => 'required|string',
            'category' => 'required|string',
            'platform' => 'required|string',
            'content_urls' => 'sometimes|array',
        ]);
        $submission = Submission::findOrFail($submission);
        $submission->update([
            'service_type_id' => $validated['type_of_service'],
            'category_id' => $validated['category'],
            'platform_id' => $validated['platform'],
            'content_urls' => $validated['content_urls'] ?? $submission->content_urls,
        ]);
        return redirect()->route('submissions.userInquiryHistory')->with('success', 'Submission updated successfully!');
    }

    // Show user inquiry submit form (Step 2)
    public function userInquirySubmit2($submission)
    {
        $submissionData = Submission::with(['serviceType', 'category', 'platform'])->findOrFail($submission);
        $readonly = !in_array($submissionData->status, ['Draft', 'Pending']);
        return view('submissions.userInquirySubmit2', [
            'submission' => $submissionData,
            'readonly' => $readonly,
        ]);
    }

    // Update submission (Step 2)
    public function updateUserInquirySubmit2(Request $request, $submission)
    {
        $submission = Submission::findOrFail($submission);
        $validated = $request->validate([
            'content_urls' => 'sometimes|array',
            'account_id' => 'nullable|string',
            'inquiry_title' => 'required|string',
            'inquiry_description' => 'required|string',
            'screenshot' => 'sometimes|array',
            'screenshot.*' => 'image|max:20480',
            'others' => 'sometimes|array',
            'others.*' => 'file|max:20480',
            'agree' => 'required|accepted',
        ]);
        $screenshotPaths = [];
        if ($request->hasFile('screenshot')) {
            foreach ($request->file('screenshot') as $file) {
                if ($file && $file->isValid()) {
                    $screenshotPaths[] = $file->store('attachments/screenshots', 'public');
                }
            }
        }
        $otherPaths = [];
        if ($request->hasFile('others')) {
            foreach ($request->file('others') as $file) {
                if ($file && $file->isValid()) {
                    $otherPaths[] = $file->store('attachments/others', 'public');
                }
            }
        }
        $submission->update([
            'title' => $validated['inquiry_title'],
            'description' => $validated['inquiry_description'],
            'account_id' => $validated['account_id'],
            'status' => 'Pending',
            'content_urls' => $validated['content_urls'] ?? [],
            'screenshot_paths' => $screenshotPaths,
            'other_paths' => $otherPaths,
        ]);
        return redirect()->route('submissions.userInquiryHistory')->with('success', 'Submission completed successfully!');
    }

    // View submission
    public function view($submission)
    {
        $submissionData = \App\Models\Submission::findOrFail($submission);
        return view('submissions.adminView', ['submission' => $submissionData]);
    }

    // Delete submission (Draft only)
    public function destroy($submission)
    {
        $submission = Submission::findOrFail($submission);
        if ($submission->status === 'Draft') {
            $submission->delete();
            return redirect()->route('submissions.userInquiryHistory')->with('success', 'Draft submission deleted.');
        }
        return redirect()->route('submissions.userInquiryHistory')->with('error', 'Only draft submissions can be deleted.');
    }

    // === Admin-related methods integrated from AdminController ===

    // Show all submissions for admin inquiry history
    public function inquiryHistory()
    {
        $submissions = Submission::all();
        return view('submissions.adminViewInquiry', compact('submissions'));
    }

    // Handle forwarding a submission to the next party
    public function submitInquiryHistory(Request $request)
    {
        $submission = Submission::find($request->input('submission_id'));
        if ($submission && $submission->is_valid && $submission->status === 'submitted') {
            $submission->status = 'forwarded';
            $submission->save();
            // Optionally notify or assign to another party here
            return redirect()->route('submissions.adminViewInquiry')->with('status', 'Submission forwarded to next party.');
        }
        return redirect()->route('submissions.adminViewInquiry')->with('status', 'Invalid submission or already processed.');
    }

    // View a specific submission (admin)
    public function viewSubmission($id)
    {
        $submission = Submission::findOrFail($id);
        return view('submissions.viewSubmission', compact('submission'));
    }

    // Show all submissions for admin submission history
    public function submissionHistory(Request $request)
    {
        $query = Submission::query();

        // Keyword search (by id, category_id, service_type_id, platform_id)
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('id', $keyword)
                  ->orWhere('category_id', 'like', "%$keyword%")
                  ->orWhere('service_type_id', 'like', "%$keyword%")
                  ->orWhere('platform_id', 'like', "%$keyword%");
            });
        }

        // Filter by status (case-insensitive)
        if ($request->filled('status')) {
            $query->whereRaw('LOWER(status) = ?', [strtolower($request->status)]);
        }

        // Filter by date
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $submissions = $query->orderBy('created_at', 'desc')->get();

        return view('submissions.adminSubmissionHistory', compact('submissions'));
    }

    // Handle validation of a submission in admin submission history
    public function submitSubmissionHistory(Request $request)
    {
        $submission = Submission::find($request->input('submission_id'));
        if ($submission && strtolower($submission->status) === 'pending') {
            $submission->status = 'validated';
            $submission->save();
            return redirect()->route('admin.submission-history')->with('status', 'Submission has been validated.');
        }
        return redirect()->route('admin.submission-history')->with('status', 'Submission could not be validated.');
    }

    // === Integrated from adminViewInquiryController ===

    // Admin: View a specific submission in inquiry history
    public function adminInquiryView($id)
    {
        $submission = \App\Models\Submission::findOrFail($id);
        return view('submissions.adminView', compact('submission'));
    }

    // Admin: Validate a submission in inquiry history
    public function adminInquiryValidate($id)
    {
        $submission = \App\Models\Submission::findOrFail($id);
        // Only validate if status is pending
        if (strtolower($submission->status) === 'pending') {
            $submission->status = 'validated';
            $submission->save();
            return redirect()->route('submissions.adminViewInquiry')->with('status', 'Submission validated successfully!');
        }
        return redirect()->route('submissions.adminViewInquiry')->with('status', 'Submission status was not pending.');
    }

    // === Integrated from AdminSubmissionController ===

    // Admin: Validate a submission (accepts both 'pending' and 'Pending')
    public function validateSubmission(\App\Models\Submission $submission)
    {
        if (strtolower($submission->status) === 'pending') {
            $submission->status = 'Validated';
            $submission->save();
            return redirect()->route('submissions.adminViewInquiry')->with('status', 'Submission validated successfully.');
        }
        return redirect()->route('submissions.adminViewInquiry')->with('status', 'Submission status was not pending.');
    }

    public function discardSubmission($id)
    {
        $submission = Submission::findOrFail($id);
        $submission->status = 'discarded';
        $submission->save();

        return redirect()->back()->with('status', 'Submission discarded successfully.');
    }

    // Admin: Show submission statistics
    public function adminStatistics()
    {
        // Get status counts
        $statusCounts = Submission::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $total = array_sum($statusCounts);

        // Prepare chart data: array of ['status' => ..., 'percentage' => ...]
        $statusChartData = [];
        foreach ($statusCounts as $status => $count) {
            $statusChartData[] = [
                'status' => $status,
                'percentage' => $total > 0 ? round(($count / $total) * 100, 2) : 0
            ];
        }

        $totalUsers = User::count();
        $activeUsers = $totalUsers;
        $totalPosts = 0;
        $pendingApprovals = Submission::where('status', 'pending')->count();
        $recentActivities = Activity::orderBy('created_at', 'desc')->take(5)->get();

        return view('submissions.adminStatistics', [
            'statusChartData' => $statusChartData,
            'totalUsers' => $totalUsers,
            'activeUsers' => $activeUsers,
            'totalPosts' => $totalPosts,
            'pendingApprovals' => $pendingApprovals,
            'recentActivities' => $recentActivities,
        ]);
    }

    // Show agency inquiry history for a submission
    public function agencyInquiryHistory($submissionId, Request $request)
    {
        $query = AgencyInquiryHistory::where('inquiryID', $submissionId);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', 'like', '%' . $request->category . '%');
        }

        // Filter by date range
        if ($request->filled('from')) {
            $query->whereDate('statusChangedAt', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('statusChangedAt', '<=', $request->to);
        }

        $histories = $query->orderBy('statusChangedAt', 'desc')->get();

        return view('submissions.agencyInquiryHistory', compact('histories', 'submissionId'));
    }

    // Store a new agency inquiry history record for a submission
    public function storeAgencyInquiryHistory(Request $request, $submissionId)
    {
        $validated = $request->validate([
            'agencyID' => 'required|exists:agencies,agencyID',
            'status' => 'required|string',
            'category' => 'nullable|string',
            'updateDetails' => 'nullable|string',
            'communicationLog' => 'nullable|string',
        ]);

        $validated['inquiryID'] = $submissionId;
        $validated['updatedBy'] = auth()->id() ?? null;
        $validated['statusChangedAt'] = now();

        AgencyInquiryHistory::create($validated);

        return redirect()->route('submissions.agencyInquiryHistory', $submissionId)
            ->with('success', 'Agency inquiry history added.');
    }
}