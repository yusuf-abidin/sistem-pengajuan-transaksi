@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="row g-4">

            <div class="col-lg-8">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-transparent border-bottom py-3 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">Detail Pengajuan</h5>
                        <span class="badge bg-warning text-dark px-3 py-2">{{ \App\Services\ApprovalService::getDisplayStatus($submission->status) }}</span>
                    </div>
                    <div class="card-body p-4">
                        <div class="row mb-3">
                            <div class="col-sm-3 text-muted">Pengaju</div>
                            <div class="col-sm-9 fw-semibold">{{ $submission->user->name }}</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-3 text-muted">Nomor Pengajuan</div>
                            <div class="col-sm-9">{{ $submission->submission_number }}</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-3 text-muted">Tanggal Pengajuan</div>
                            <div class="col-sm-9">{{ \App\Services\DateService::getFormattedDate($submission->submission_date) }}</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-3 text-muted">Kategori</div>
                            <div class="col-sm-9">{{ $submission->category->name }}</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-3 text-muted">Nominal</div>
                            <div class="col-sm-9 fw-bold text-primary">Rp {{ $submission->amount }}</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-3 text-muted">Deskripsi</div>
                            <div class="col-sm-9">{{ $submission->description ?? '-' }}</div>
                        </div>
                        @if($submission->attachments)
                            <div class="row mb-3">
                                <div class="col-sm-3 text-muted">File</div>
                                <div class="col-sm-9">
                                    @foreach($submission->attachments as $attachment)
                                        <a href="{{ Storage::url($attachment->file_path) }}"
                                           target="_blank"
                                           class="btn btn-sm btn-outline-primary me-2 mb-2">
                                            {{ $attachment->file_name }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>

                        @endif
                    </div>
                </div>

                <div class="card shadow-sm border-0 mb-4 bg-lightr">
                    <div class="card-body p-4">
                        <h4>Budget Kategori {{ $submission->category->name }}</h4>
                        <p><strong>Rp {{ $budget->amount }}</strong></p>

                        @if($budget->amount < $submission->amount)
                            <div class="alert alert-danger" role="alert">
                                <strong>Perhatian!</strong> Budget kategori ini tidak mencukupi untuk pengajuan ini.
                            </div>
                        @endif
                    </div>
                </div>

                @can('can-process', $submission)
                    <div class="card shadow-sm border-0 mb-4 bg-light">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-3 text-center">Ambil Keputusan</h6>
                            <form class="d-flex gap-2" method="POST">
                                @csrf
                                <textarea
                                    name="notes"
                                    class="form-control form-control-sm"
                                    rows="2"
                                    placeholder="Catatan (opsional)"
                                ></textarea>

                                <button
                                    type="submit"
                                    class="btn btn-success fw-semibold"
                                    name="status"
                                    value="approved"
                                    formaction="{{ route('transaction-submission.pay', $submission) }}"
                                >
                                    Lakukan Pembayaran
                                </button>

                                <button
                                    type="submit"
                                    class="btn btn-danger fw-semibold"
                                    name="status"
                                    formaction="{{ route('transaction-submission.reject-payment', $submission) }}"
                                    value="rejected"
                                >
                                    Tolak Pengajuan
                                </button>

                            </form>
                        </div>

                    </div>
                @endcan
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-transparent border-bottom py-3">
                        <h6 class="mb-0 fw-bold">Riwayat Persetujuan</h6>
                    </div>
                    <div class="card-body p-4">
                        <ul class="list-unstyled position-relative border-start border-2 ps-3 ms-2 mb-0">

                            @foreach($submission->approvals as $log)
                                <li class="mb-4 position-relative">
                                    <span class="position-absolute start-0 top-0 translate-middle badge rounded-circle bg-success p-1" style="margin-left: -16px;"></span>
                                    <div class="small text-muted">{{ \App\Services\DateService::getFormattedDate($log->created_at) }}</div>
                                    <div class="fw-semibold">
                                        {{ $log->status === 'approved' ? 'Disetujui' : 'Ditolak' }} oleh
                                        {{ $log->user?->name ?? 'Sistem' }} ({{ $log->role?->name ?? '' }})
                                    </div>
                                    @if($log->notes)
                                        <div class="text-secondary small italic">"{{ $log->notes }}"</div>
                                    @endif
                                </li>
                            @endforeach

                            <li class="position-relative">
                                <span class="position-absolute start-0 top-0 translate-middle badge rounded-circle bg-secondary p-1" style="margin-left: -16px;"></span>
                                <div class="small text-muted">{{ \App\Services\DateService::getFormattedDate($submission->submission_date) }}</div>
                                <div class="fw-semibold">Diajukan oleh {{ $submission->user->name }} ({{ $submission->user->role->name }})</div>
                                <div class="text-secondary small">Sistem menerima pengajuan baru.</div>
                            </li>

                        </ul>
                    </div>
                </div>

            </div>

        </div>
    </div>
@endsection
