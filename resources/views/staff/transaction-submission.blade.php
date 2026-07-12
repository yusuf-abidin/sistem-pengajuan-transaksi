@extends('layouts.app')

@section('content')
    <form method="POST" action="{{ isset($submission) ? route('transaction-submission.update', $submission) : route('transaction-submission.store') }}" enctype="multipart/form-data">
        @csrf

        @if(isset($submission))
            @method('PUT')
        @endif

        @if(isset($submission))
            <div class="mb-3 card bg-light border-1">
                <div class="card-body py-2 px-3 d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted d-block font-weight-bold uppercase-tracking text-xs">Nomor Pengajuan</small>
                        <span class="fs-5 fw-bold text-primary">{{ $submission->submission_number }}</span>
                    </div>
                </div>
            </div>
        @endif

        <div class="mb-3 form-floating">
            <select class="form-select @error('category') is-invalid @enderror" id="category" name="category">
                <option selected>Pilih Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category', $submission->category_id ?? '') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <label for="category">Kategori</label>
            @error('category')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror
        </div>

        <div class="mb-3 form-floating">
            <input type="number"  class="form-control  @error('amount') is-invalid @enderror" id="amount" name="amount" placeholder="Nominal pengajuan" value="{{ old('amount', $submission->amount ?? '') }}" required>
            <label for="amount">Nilai Pengajuan</label>
            @error('amount')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror
        </div>

        <div class="mb-3 form-floating">
            <textarea style="height: 100px" class="form-control" id="description" name="description" placeholder="Tambahkan deskripsi pengajuan">{{ old('description', $submission->description ?? '') }}</textarea>
            <label for="description">Deskripsi</label>
            @error('description')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror
        </div>

        <div class="card shadow-sm mb-3">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Upload Dokumen</h5>
                <button type="button" class="btn btn-light btn-sm" id="btn-add-file">
                    <i class="bi bi-plus-circle"></i> Tambah File
                </button>
            </div>

            <div class="card-body">
                @if(isset($submission) && $submission->attachments->count() > 0)
                    <div class="mb-3">
                        <label class="form-label font-weight-bold d-block">File Sebelumnya:</label>
                        <ul class="list-group">
                            @foreach($submission->attachments as $file)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank">{{ $file->file_name }}</a>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="delete_attachments[]" value="{{ $file->id }}" id="del-file-{{ $file->id }}">
                                        <label class="form-check-label text-danger" for="del-file-{{ $file->id }}">Hapus file ini</label>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div id="wrapper-input-file">
                    @if ($errors->has('attachment*'))
                        <div class="alert alert-danger pb-0">
                            <ul class="mb-2">
                                @foreach ($errors->all() as $error)
                                    @if (str_contains($error, 'attachment'))
                                        <li>{{ $error }}</li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="row mb-3 align-items-center file-row">
                        <div class="col-md-5">
                            <label class="form-label font-weight-bold">Pilih File</label>
                            <input type="file" name="attachment[]" class="form-control">
                        </div>
                        <div class="col-md-2 mt-4">
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="mb-3">
            <div class="d-flex gap-2">
                <button type="submit" name="status" value="submitted" class="btn btn-primary">
                    {{ isset($submission) && $submission->status == 'draft' ? 'Ajukan Transaksi' : 'Simpan Pengajuan' }}
                </button>
                @if(!isset($submission) || $submission->status == 'draft')
                    <button type="submit" name="status" value="draft" class="btn btn-secondary">
                        Simpan Draft
                    </button>
                @endif
            </div>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const wrapper = document.getElementById('wrapper-input-file');
            const addButton = document.getElementById('btn-add-file');

            addButton.addEventListener('click', function () {
                const newRow = document.createElement('div');
                newRow.className = 'row mb-3 align-items-center file-row';
                newRow.innerHTML = `
                    <div class="col-md-5">
                        <label class="form-label font-weight-bold">Pilih File</label>
                        <input type="file" name="attachment[]" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-outline-danger btn-sm btn-delete-file w-100">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </div>
                `;
                wrapper.appendChild(newRow);
            });

            wrapper.addEventListener('click', function (e) {
                if(e.target.classList.contains('btn-delete-file') || e.target.closest('.btn-delete-file')) {
                    const row = e.target.closest('.file-row');
                    row.remove();
                }
            })
        })
    </script>
@endpush
