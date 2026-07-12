<?php

namespace App\Services;

use App\Models\Approval;
use App\Models\Role;
use App\Models\Submission;
use App\Models\User;

class ApprovalService
{
    public static function getNextApproverRole(Submission $submission): ?Role
    {
        if ($submission->status == 'submitted') {
            $category = $submission->category;
            if ($category->bypass_role_id) {
                return Role::findOrFail($category->bypass_role_id);
            } else {
                if ($submission->amount > 5000000) {
                    if ($submission->amount > 10000000) {
                        return Role::where('slug', 'direktur')->firstOrFail();
                    } else {
                        if ($category->currentBudget && $category->currentBudget->amount >= $submission->amount) {
                            return Role::where('slug', 'manager')->firstOrFail();
                        } else {
                            $submission->approvals()->create([
                                'role_id' => null,
                                'user_id' => null,
                                'status' => 'rejected',
                                'notes' => 'Ditolak Sistem, budget tidak mencukupi'
                            ]);
                            return null;
                        }
                    }
                } else {
                    if ($category->currentBudget && $category->currentBudget->amount >= $submission->amount) {
                        return Role::where('slug', 'supervisor')->firstOrFail();
                    } else {
                        $submission->approvals()->create([
                            'role_id' => null,
                            'user_id' => null,
                            'status' => 'rejected',
                            'notes' => 'Ditolak Sistem, budget tidak mencukupi'
                        ]);
                        return null;
                    }
                }
            }
        } elseif ($submission->status == 'waiting_spv') {
            return Role::where('slug', 'direktur')->firstOrFail();
        } elseif ($submission->status == 'waiting_manager') {
            return Role::where('slug', 'direktur')->firstOrFail();
        } elseif ($submission->status == 'waiting_director') {
            return Role::where('slug', 'finance')->firstOrFail();
        } elseif ($submission->status == 'waiting_finance') {
            return null;
        } elseif ($submission->status == 'draft') {
            return null;
        }

        return null;
    }

    public static function getDisplayStatus($status): string
    {
        return match ($status) {
            'draft' => 'Draft',
            'submitted' => 'Submitted',
            'waiting_spv' => 'Menunggu Supervisor',
            'waiting_manager' => 'Menunggu Manager',
            'waiting_director' => 'Menunggu Direktur',
            'waiting_finance' => 'Menunggu Finance',
            'paid' => 'Dibayar',
            'rejected' => 'Ditolak',
        };
    }

}
