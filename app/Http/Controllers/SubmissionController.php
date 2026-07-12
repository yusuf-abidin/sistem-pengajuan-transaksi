<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateSubmissionRequest;
use App\Models\Category;
use App\Models\Role;
use App\Models\Submission;
use App\Services\SubmissionNumberService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SubmissionController extends Controller
{
    public function create()
    {
        return view('staff.transaction-submission', [
            'categories' => Category::select('id', 'name')->get()
        ]);
    }

    public function edit(Submission $submission)
    {
        $this->authorize('can-update', $submission);

        $submission->load(['category', 'attachments']);
        $categories = Category::select('id', 'name')->get();

        return view('staff.transaction-submission', [
            'submission' => $submission,
            'categories' => $categories
        ]);
    }

    public function history()
    {
        $user = auth()->user();
        $submissions = Submission::where('user_id', $user->id)
            ->with(['category'])
            ->orderBy('submission_date', 'desc')
            ->get();

        return view('staff.submission-history', [
            'submissions' => $submissions
        ]);
    }

    public function show(Submission $submission)
    {
        $submission->load(['category', 'approvals' => function ($query) {
            $query->orderBy('created_at', 'desc');
        }, 'approvals.user', 'attachments']);
        return view('approval.review', [
            'submission' => $submission
        ]);

    }

    public function update(CreateSubmissionRequest $request, Submission $submission)
    {
        $this->authorize('can-update', $submission);

        $validated = $request->validated();

        $approvalData = $this->determineStatusAndApprover($validated);
        $status = $approvalData['status'];
        $currentApproverRoleId = $approvalData['current_approver_role_id'];

        DB::transaction(function () use ($validated, $status, $currentApproverRoleId, $request, $submission) {
           $submission->update([
               'category_id' => $validated['category'],
               'submission_date' => ($submission->submission_date == null && $status !== 'draft') ? now() : $submission->submission_date,
               'amount' => $validated['amount'],
               'description' => $validated['description'],
               'status' => $status,
               'current_approver_role_id' => $currentApproverRoleId,
           ]);

           if ($request->has('delete_attachments')) {
               foreach ($request->input('delete_attachments') as $attachmentId) {
                   $file = $submission->attachments()->find($attachmentId);
                   if ($file) {
                       Storage::disk('public')->delete($file->file_path);
                       $file->delete();
                   }
               }
           }

            if ($request->hasFile('attachment')) {
                $files = $request->file('attachment');
                foreach ($files as $file) {
                    $originalName = $file->getClientOriginalName();
                    $path = $file->store('uploads/attachments', 'public');
                    $submission->attachments()->create([
                        'file_path' => $path,
                        'file_name' => $originalName,
                        'file_type' => $file->getMimeType(),
                        'file_size' => $file->getSize(),
                    ]);
                }
            }
        });

        return redirect()->route('transaction-submission.history')->with('success', 'Data pengajuan berhasil diperbarui.');
    }

    public function store(CreateSubmissionRequest $request)
    {
        $this->authorize('can-store', Submission::class);

        $validated = $request->validated();
        $user = auth()->user();

        $approvalData = $this->determineStatusAndApprover($validated);
        $status = $approvalData['status'];
        $currentApproverRoleId = $approvalData['current_approver_role_id'];

        DB::transaction(function () use ($validated, $user, $status, $currentApproverRoleId, $request) {
           $submission = Submission::create([
               'user_id' => $user->id,
               'category_id' => $validated['category'],
               'submission_number' => SubmissionNumberService::generateSubmissionNumber(),
               'submission_date' => $status !== 'draft' ? now() : null,
               'amount' => $validated['amount'],
               'description' => $validated['description'],
               'status' => $status,
               'current_approver_role_id' => $currentApproverRoleId,
           ]);

           if ($status !== 'draft' && $status !== 'rejected') {

           }

            if ($request->hasFile('attachment')) {
                $files = $request->file('attachment');
                foreach ($files as $file) {
                    $originalName = $file->getClientOriginalName();
                    $path = $file->store('uploads/attachments', 'public');
                    $submission->attachments()->create([
                        'file_path' => $path,
                        'file_name' => $originalName,
                        'file_type' => $file->getMimeType(),
                        'file_size' => $file->getSize(),
                    ]);
                }
            }

        });

        return redirect()->route('transaction-submission.history')->with('success', 'Data pengajuan berhasil disimpan.');
    }

    private function determineStatusAndApprover(array $validated): array
    {
        $status = $validated['status'];
        $currentApproverRoleId = null;

        if ($status == 'submitted') {
            $category = Category::findOrFail($validated['category']);
            $availableBudget = $category->currentBudget;

            if ($category->bypass_role_id) {
                $currentApproverRoleId = $category->bypass_role_id;
                $role = Role::findOrFail($currentApproverRoleId);

                $status = match ($role->slug) {
                    'manager' => 'waiting_manager',
                    'direktur' => 'waiting_director',
                    'finance' => 'waiting_finance',
                    default => 'submitted',
                };
            } else {
                if ($validated['amount'] > 5000000) {
                    if ($validated['amount'] > 10000000) {
                        $directorRole = Role::where('slug', 'direktur')->firstOrFail();
                        $currentApproverRoleId = $directorRole->id;
                        $status = 'waiting_director';
                    } else {
                        if ($availableBudget && $availableBudget->amount >= $validated['amount']) {
                            $managerRole = Role::where('slug', 'manager')->firstOrFail();
                            $currentApproverRoleId = $managerRole->id;
                            $status = 'waiting_manager';
                        } else {
                            $status = 'rejected';
                        }
                    }
                } else {
                    if ($availableBudget && $availableBudget->amount >= $validated['amount']) {
                        $supervisorRole = Role::where('slug', 'supervisor')->firstOrFail();
                        $currentApproverRoleId = $supervisorRole->id;
                        $status = 'waiting_spv';
                    } else {
                        $status = 'rejected';
                    }
                }
            }
        } else {
            $status = 'draft';
        }

        return [
            'status' => $status,
            'current_approver_role_id' => $currentApproverRoleId
        ];
    }
}
