@extends('layouts.app')

@section('content')
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
            <tr>
                <th>Nomor Pengajuan</th>
                <th>Pengaju</th>
                <th>Kategori</th>
                <th>Tanggal Pengajuan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            </thead>
            <tbody>
                @foreach($submissions as $submission)
                    <tr>
                        <td><strong>{{ $submission->submission_number }}</strong></td>
                        <td>{{ $submission->user->name }}</td>
                        <td>{{ $submission->category->name }}</td>
                        <td>{{ \App\Services\DateService::getFormattedDate($submission->submission_date) }}</td>
                        <td><span class="badge bg-warning text-dark">{{ \App\Services\ApprovalService::getDisplayStatus($submission->status) }}</span></td>
                        <td>

                            @if($submission->status == 'draft')
                                <a href="{{ route('transaction-submission.edit', $submission) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            @else
                                <a href="{{ route('transaction-submission.show', $submission) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
