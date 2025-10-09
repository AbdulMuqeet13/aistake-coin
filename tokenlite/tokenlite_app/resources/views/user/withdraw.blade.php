@extends('layouts.user')
@section('title', 'Withdraw Tokens')

@section('content')
    @include('layouts.messages')

    <div class="content-area card p-4">
        <h4 class="mb-3">Withdraw Tokens</h4>

        <form action="{{ route('user.withdraw.store') }}" method="POST" class="mb-4" id="withdrawForm">
            @csrf
            <div class="form-group mb-3">
                <label for="amount">Amount (Tokens)</label>
                <input type="number" name="amount" id="amount" step="any" class="form-control" required>

                {{-- Show validation errors --}}
                @error('amount')
                <small class="text-danger">{{ $message }}</small>
                @enderror

                {{-- Dynamic conversion display --}}
                <small id="convertedAmount" class="text-muted d-block mt-1"></small>

                {{-- Hidden input to send calculated amount --}}
                <input type="hidden" name="converted_value" value="0" id="converted_value">
            </div>

            <div class="form-group mb-3">
                <label for="wallet_address">Wallet Address</label>
                <input type="text" name="wallet_address" id="wallet_address" class="form-control" required>
                @error('wallet_address') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <button type="submit" class="btn btn-primary">Submit Withdrawal</button>
        </form>

        <h5>Your Withdrawal Requests</h5>
        <table class="data-table user-list">
            <thead>
            <tr class="data-item data-head">
                <th class="data-col data-col-wd-md">Coins</th>
                <th class="data-col data-col-wd-md">Amount</th>
                <th class="data-col data-col-wd-md">Wallet</th>
                <th class="data-col data-col-wd-md">Status</th>
                <th class="data-col data-col-wd-md">Requested</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($requests as $req)
                <tr>
                    <td>{{ number_format($req->coins, 2) }}</td>
                    <td>{{ number_format($req->amount, 2) }}</td>
                    <td>{{ $req->wallet_address }}</td>
                    <td>
                        @if($req->status == 'pending')
                            <span class="badge bg-warning">Pending</span>
                        @elseif($req->status == 'approved')
                            <span class="badge bg-success">Approved</span>
                        @else
                            <span class="badge bg-danger">Rejected</span>
                        @endif
                    </td>
                    <td>{{ $req->created_at->format('d M Y h:i A') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">No withdrawal requests yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection

@push('footer')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const tokenRate = {{ floatval(to_num($token_1price, 'max', ',', true)) }}; // PHP value passed to JS
            const currency = "{{ $_CUR ?? 'USD' }}";
            const amountInput = document.getElementById('amount');
            const convertedText = document.getElementById('convertedAmount');
            const convertedValue = document.getElementById('converted_value');

            amountInput.addEventListener('input', function() {
                const tokens = parseFloat(this.value) || 0;
                const amount = tokens * tokenRate;

                if (tokens > 0) {
                    convertedText.textContent = `You will receive approximately ${amount.toFixed(2)} ${currency}`;
                    convertedValue.value = amount.toFixed(2);
                } else {
                    convertedText.textContent = '';
                    convertedValue.value = '';
                }
            });
        });
    </script>
@endpush
