@extends('layouts.dashboard')

@section('content')
<div class="container py-5">
  <h2 class="mb-4 text-primary fw-bold">Buy Airtime</h2>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  <div class="card mb-5">
    <div class="card-header bg-primary text-white">Recharge Form</div>
    <div class="card-body">
      <form action="{{ route('airtimes.store') }}" method="POST">
        @csrf

        <div class="mb-3">
          <label for="network" class="form-label">Select Network</label>
          <select name="network" id="network" class="form-select" required>
            <option value="">Choose Network</option>
            <option value="mtn">MTN</option>
            <option value="glo">GLO</option>
            <option value="airtel">AIRTEL</option>
            <option value="etisalat">9MOBILE</option>
          </select>
        </div>

        <div class="mb-3">
          <label for="phone" class="form-label">Phone Number</label>
          <input type="text" name="phone" id="phone" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="amount" class="form-label">Amount (₦)</label>
          <input type="number" name="amount" id="amount" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Buy Airtime</button>
      </form>
    </div>
  </div>

  <h4 class="mb-3">Recharge History</h4>
  <div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Network</th>
          <th>Phone</th>
          <th>Amount</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($airtimes as $airtime)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $airtime->network }}</td>
            <td>{{ $airtime->phone }}</td>
            <td>₦{{ number_format($airtime->amount) }}</td>
            <td>{{ $airtime->created_at->format('d M, Y h:i A') }}</td>
          </tr>
        @empty
          <tr><td colspan="5" class="text-center text-muted">No airtime purchases yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
