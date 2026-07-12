<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Role;
use App\Models\Submission;
use App\Services\ApprovalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApprovalController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $submissions = Submission::where('current_approver_role_id', $user->role_id)
            ->with(['user', 'category'])
            ->orderBy('submission_date')
            ->get();

        return view('approval.index', [
            'submissions' => $submissions
        ]);
    }

    public function review(Submission $submission)
    {
        $this->authorize('can-process', $submission);

        $submission->load(['approvals' => function ($query) {
            $query->orderBy('created_at', 'desc')->with('user', 'role');
        }]);

        return view('approval.review', [
            'submission' => $submission,
        ]);
    }
    public function approve(Request $request, Submission $submission)
    {
        $this->authorize('can-process', $submission);
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
            'notes' => 'nullable|string',
        ]);
        $user = auth()->user();

        \DB::transaction(function () use ($submission, $user, $validated) {
            if ($validated['status'] == 'approved'){
                $nextApproverRole = ApprovalService::getNextApproverRole($submission);
                $submissionStatus = match ($nextApproverRole?->slug) {
                    'supervisor' => 'waiting_spv',
                    'manager' => 'waiting_manager',
                    'direktur' => 'waiting_director',
                    'finance' => 'waiting_finance',
                    default => 'approved',
                };
            } else if ($validated['status'] == 'rejected'){
                $submissionStatus = 'rejected';
                $nextApproverRole = null;
            }

            $submission->update([
                'status' => $submissionStatus ?? $submission->status,
                'current_approver_role_id' => $nextApproverRole?->id ?? null,
            ]);

            $submission->approvals()->create([
                'user_id' => $user->id,
                'role_id' => $user->role_id,
                'status' => $validated['status'],
                'notes' => $validated['notes'],
            ]);
        });

        return redirect()->route('approvals.index')->with('success', 'Submission updated successfully.');

    }

    public function waitingPayment()
    {
        $user = auth()->user();
        $submissions = Submission::where('status', 'waiting_finance')
            ->with(['user', 'category'])
            ->orderBy('submission_date')
            ->get();

        return view('finance.waiting-payment', [
            'submissions' => $submissions
        ]);
    }

    public function reviewToPayment(Submission $submission)
    {
        $submission->load(['approvals' => function ($query) {
            $query->orderBy('created_at', 'desc')->with('user', 'role');
        }]);

        $budget = $submission->category->currentBudget;

        return view('finance.review', [
            'submission' => $submission,
            'budget' => $budget
        ]);
    }

    public function pay(Request $request, Submission $submission)
    {
        $this->authorize('can-process', $submission);
        if ($submission->category->currentBudget->amount < $submission->amount) {
            return redirect()->back()->with('error', 'Saldo kategori ini tidak mencukupi untuk melakukan pembayaran.');
        }
        $validated = $request->validate([
            'notes' => 'nullable|string',
        ]);
        DB::transaction(function () use ($submission, $validated) {
            $submission->update([
                'status' => 'paid',
                'current_approver_role_id' => null,
            ]);

            $submission->approvals()->create([
                'user_id' => auth()->id(),
                'role_id' => auth()->user()->role_id,
                'status' => 'approved',
                'notes' => $validated['notes'],
            ]);

            $submission->category->currentBudget->update([
                'amount' => $submission->category->currentBudget->amount - $submission->amount,
                'used' => $submission->category->currentBudget->used + $submission->amount,
            ]);

            Payment::create([
                'submission_id' => $submission->id,
                'user_id' => auth()->id(),
                'payment_date' => now(),
            ]);
        });

        return redirect()->route('transaction-submission.waiting-payment')->with('success', 'Pembayaran berhasil dilakukan.');
    }

    public function rejectPayment(Request $request, Submission $submission)
    {
        $this->authorize('can-process', $submission);
        $validated = $request->validate([
            'notes' => 'nullable|string',
        ]);
        DB::transaction(function () use ($submission, $validated) {
            $submission->update([
                'status' => 'rejected',
                'current_approver_role_id' => null,
            ]);

            $submission->approvals()->create([
                'user_id' => auth()->id(),
                'role_id' => auth()->user()->role_id,
                'status' => 'rejected',
                'notes' => $validated['notes'],
            ]);
        });

        return redirect()->route('transaction-submission.waiting-payment')->with('success', 'Pembayaran Ditolak');
    }
}
