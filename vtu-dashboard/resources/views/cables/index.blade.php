@extends('layouts.dashboard')

@section('content')
<div class="container py-5">
  <h2 class="mb-4 text-success fw-bold">Subscribe to Cable TV</h2>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @elseif(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  <div class="card mb-5">
    <div class="card-header bg-success text-white">Cable Subscription Form</div>
    <div class="card-body">
      <form action="{{ route('cables.store') }}" method="POST">
        @csrf

        <div class="mb-3">
          <label class="form-label">Provider</label>
          <select name="provider" id="provider" class="form-select" required>
            <option value="">-- Select Provider --</option>
            @foreach (['dstv','gotv','startimes'] as $prov)
              <option value="{{ $prov }}">{{ strtoupper($prov) }}</option>
            @endforeach
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Select Package</label>
          <select name="variation_code" id="variation_code" class="form-select" required>
            <option value="">-- Select Package --</option>
            @foreach ($packages as $pkg)
              <option value="{{ $pkg['variation_code'] }}"
                      data-provider="{{ $pkg['provider'] }}"
                      data-amount="{{ $pkg['variation_amount'] }}"
                      class="d-none">
                {{ strtoupper($pkg['provider']) }} - {{ $pkg['name'] }} — ₦{{ number_format($pkg['variation_amount']) }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Amount (₦)</label>
          <input type="number" name="amount" id="amount" class="form-control" readonly required>
        </div>

        <div class="mb-3">
          <label class="form-label">Smart Card / IUC No.</label>
          <input type="text" name="smartcard_no" class="form-control" required>
        </div>

        <button class="btn btn-success">Subscribe</button>
      </form>
    </div>
  </div>

  <h4 class="mb-3">Subscription History</h4>
  <div class="table-responsive">
    <table class="table table-bordered">
      <thead class="table-dark">
        <tr>
          <th>#</th><th>Provider</th><th>Smartcard No</th><th>Package</th><th>Amount</th><th>Date</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($cables as $c)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $c->provider }}</td>
            <td>{{ $c->smartcard_no }}</td>
            <td>{{ $c->package }}</td>
            <td>₦{{ number_format($c->amount) }}</td>
            <td>{{ $c->created_at->format('d M, Y h:i A') }}</td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center text-muted">No subscriptions yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const provEl = document.getElementById('provider'),
        pkgEl = document.getElementById('variation_code'),
        amtEl = document.getElementById('amount');

  provEl.addEventListener('change', () => {
    const p = provEl.value;
    pkgEl.querySelectorAll('option').forEach(o => {
      o.classList.toggle('d-none', o.dataset.provider !== p);
    });
    pkgEl.value = '';
    amtEl.value = '';
  });

  pkgEl.addEventListener('change', () => {
    const opt = pkgEl.selectedOptions[0];
    amtEl.value = opt.dataset.amount || '';
  });
});
</script>
@endsection
