@extends('layouts.dashboard')

@section('content')
<div class="container py-5">
  <h2 class="mb-4 text-warning fw-bold">Pay Electricity Bill</h2>

  @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @elseif (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  <div class="card mb-5">
    <div class="card-header bg-warning text-white">Electricity Payment Form</div>
    <div class="card-body">
      <form action="{{ route('electricities.store') }}" method="POST">
        @csrf

        <div class="mb-3">
          <label for="disco" class="form-label">Disco</label>
          <select name="disco" id="disco" class="form-select" required>
            <option value="">-- Select Disco --</option>
            @foreach($discos as $key => $value)
              <option value="{{ $key }}">{{ $value }}</option>
            @endforeach
          </select>
        </div>

        <div class="mb-3">
          <label for="meter_no" class="form-label">Meter Number</label>
          <input type="text" name="meter_no" id="meter_no" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="meter_type" class="form-label">Meter Type</label>
          <select name="meter_type" id="meter_type" class="form-select" required>
            <option value="">-- Select Type --</option>
            <option value="prepaid">Prepaid</option>
            <option value="postpaid">Postpaid</option>
          </select>
        </div>

        <div class="mb-3">
          <label for="amount" class="form-label">Amount (₦)</label>
          <input type="number" name="amount" id="amount" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-warning">Pay Now</button>
      </form>
    </div>
  </div>

  <!-- Payment History -->
  <h4 class="mb-3">Payment History</h4>
  <div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Disco</th>
          <th>Meter No</th>
          <th>Meter Type</th>
          <th>Amount</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($electricities as $entry)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ ucwords(str_replace('-', ' ', $entry->disco)) }}</td>
          <td>{{ $entry->meter_no }}</td>
          <td>{{ ucfirst($entry->meter_type) }}</td>
          <td>₦{{ number_format($entry->amount) }}</td>
          <td>{{ $entry->created_at->format('d M, Y h:i A') }}</td>
        </tr>
        @empty
        <tr>
          <td colspan="6" class="text-center text-muted">No electricity payments yet.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
