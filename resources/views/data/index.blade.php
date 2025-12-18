@extends('layouts.dashboard')

@section('content')
<div class="container py-5">
  <h2 class="mb-4 text-success fw-bold">Buy Data</h2>

  @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @elseif (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  <div class="card mb-5">
    <div class="card-header bg-success text-white">Data Subscription Form</div>
    <div class="card-body">
      <form action="{{ route('data.store') }}" method="POST">
        @csrf

        <div class="mb-3">
          <label for="network" class="form-label">Select Network</label>
          <select name="network" id="network" class="form-select" required>
            <option value="">-- Select Network --</option>
            @foreach (collect($plans)->pluck('network_id')->unique() as $network)
              <option value="{{ $network }}">{{ strtoupper($network) }}</option>
            @endforeach
          </select>
        </div>

        <div class="mb-3">
          <label for="variation_code" class="form-label">Select Data Plan</label>
          <select name="variation_code" id="variation_code" class="form-select" required>
            <option value="">-- Choose Plan --</option>
            @foreach ($plans as $plan)
              <option
                value="{{ $plan['variation_code'] }}"
                data-network="{{ $plan['network_id'] }}"
                data-amount="{{ $plan['variation_amount'] }}"
                class="d-none">
                {{ strtoupper($plan['network_id']) }} - {{ $plan['name'] }} - ₦{{ number_format($plan['variation_amount']) }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="mb-3">
          <label for="amount" class="form-label">Amount</label>
          <input type="number" name="amount" id="amount" class="form-control" required readonly>
        </div>

        <div class="mb-3">
          <label for="phone" class="form-label">Phone Number</label>
          <input type="text" name="phone" id="phone" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Buy Data</button>
      </form>
    </div>
  </div>

  <h4 class="mb-3">Data Purchase History</h4>
  <div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Network</th>
          <th>Plan</th>
          <th>Phone</th>
          <th>Amount</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($data as $entry)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $entry->network }}</td>
            <td>{{ $entry->data_plan }}</td>
            <td>{{ $entry->phone }}</td>
            <td>₦{{ number_format($entry->amount) }}</td>
            <td>{{ $entry->created_at->format('d M, Y h:i A') }}</td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center text-muted">No data purchases yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<script>
  document.getElementById('network').addEventListener('change', function () {
    const selectedNetwork = this.value.toLowerCase();
    const planSelect = document.getElementById('variation_code');
    const options = planSelect.querySelectorAll('option');

    options.forEach(opt => {
      const optNetwork = opt.getAttribute('data-network');
      opt.classList.toggle('d-none', optNetwork !== selectedNetwork);
    });

    planSelect.value = '';
    document.getElementById('amount').value = '';
  });

  document.getElementById('variation_code').addEventListener('change', function () {
    const selected = this.options[this.selectedIndex];
    const amount = selected.getAttribute('data-amount');
    document.getElementById('amount').value = amount;
  });
</script>
@endsection
