@extends('layouts.app')

@section('content')
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
            <tr>
                <th>Kategori</th>
                <th>Saldo</th>
                <th>Terpakai</th>
                <th>Periode</th>
            </tr>
            </thead>
            <tbody>
            @foreach($budgets as $budget)
                <tr>
                    <td><strong>{{ $budget->category->name }}</strong></td>
                    <td>Rp {{ $budget->amount }}</td>
                    <td>Rp {{ $budget->used }}</td>
                    <td>{{ $budget->fiscal_year }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
