@extends('layouts.dashboard')

@section('content')
<div class="container py-5">
  <h2>My Wallet</h2>

  {{-- Wallet Balance --}}
  <div class="card mb-4">
    <div class="card-body">
      <h4>Balance: ₦{{ number_format($wallet->balance, 2) }}</h4>
    </div>
  </div>

  {{-- Flash Messages --}}
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  {{-- Fund via Paystack --}}
  <h4>Fund Wallet via Paystack</h4>
  <form method="POST" action="{{ route('wallet.fund.paystack') }}">
    @csrf
    <div class="mb-3">
      <label class="form-label">Amount (Min ₦100)</label>
      <input type="number" name="amount" class="form-control" required min="100">
    </div>
    <button class="btn btn-success">Fund via Paystack</button>
  </form>

  <hr class="my-4">

  {{-- Manual Credit Form --}}
  <h4>Manual Wallet Credit (Testing Only)</h4>
  <form method="POST" action="{{ route('wallet.fund') }}">
    @csrf
    <div class="mb-3">
      <label class="form-label">Amount</label>
      <input type="number" name="amount" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Description (optional)</label>
      <input type="text" name="description" class="form-control">
    </div>
    <button class="btn btn-primary">Credit Wallet</button>
  </form>

  {{-- Transactions --}}
  <h4 class="mt-5">Transaction History</h4>
  <table class="table table-bordered">
    <thead class="table-light">
      <tr>
        <th>Type</th>
        <th>Amount</th>
        <th>Description</th>
        <th>Date</th>
      </tr>
    </thead>
    <tbody>
      @forelse($wallet->transactions as $txn)
        <tr>
          <td>{{ ucfirst($txn->type) }}</td>
          <td>₦{{ number_format($txn->amount) }}</td>
          <td>{{ $txn->description }}</td>
          <td>{{ $txn->created_at->format('d M, Y h:i A') }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="4" class="text-center">No transactions yet.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
