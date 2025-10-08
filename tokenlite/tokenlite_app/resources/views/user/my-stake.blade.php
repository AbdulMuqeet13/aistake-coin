@extends('layouts.user') {{-- Or layouts.main depending on TokenLite structure --}}
@section('title', 'My Stake')

@section('content')
    @include('layouts.messages')
    <div class="nk-content">
        <div class="container">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="nk-block-head nk-block-head-sm">
                        <div class="nk-block-between">
                            <div class="nk-block-head-content">
                                <h4 class="nk-block-title page-title">My Stake</h4>
                                <div class="nk-block-des text-soft">
                                    <p>Choose a staking plan to lock your tokens and earn rewards over time.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="nk-block">
                            <div class="row g-gs">
                                @foreach($stakeOptions as $stakeOption)
                                    <div class="col-md-6 mt-2">
                                        <div class="card card-bordered h-100">
                                            <div class="card-inner text-center">
                                                <h5 class="title mb-2">{{ $stakeOption->name }}</h5>
                                                <p class="sub-text text-soft mb-1">
                                                    Period: <strong>{{ $stakeOption->months }} Months</strong>
                                                </p>
                                                <p class="small text-muted">
                                                    Lock your tokens for {{ $stakeOption->months }} months to earn rewards at the end of the period. <br>
                                                    You can stake between {{ $stakeOption->min_coins }} and {{ $stakeOption->max_coins }} coins.
                                                </p>
                                                <div class="my-3">
                                                    <h4 class="text-success mb-0">{{ $stakeOption->profit_percentage }}% Reward</h4>
                                                    <span class="text-soft small">After completion</span>
                                                </div>

                                                <button
                                                    class="btn btn-primary btn-block mt-2 btn-stake"
                                                    data-id="{{ $stakeOption->id }}"
                                                    data-name="{{ $stakeOption->name }}"
                                                    data-months="{{ $stakeOption->months }}"
                                                    data-reward="{{ $stakeOption->profit_percentage }}"
                                                    data-min="{{ $stakeOption->min_coins }}"
                                                    data-max="{{ $stakeOption->max_coins }}"
                                                >
                                                    Stake Now
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            {{-- Confirmation Modal --}}
                            <div class="modal fade" id="stakeConfirmModal" tabindex="-1" role="dialog" aria-labelledby="stakeConfirmLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <form method="POST" action="{{ route('user.stake.store') }}" id="stakeForm">
                                            @csrf
                                            <input type="hidden" name="stake_id" id="stakeOptionId">

                                            <div class="modal-header">
                                                <h5 class="modal-title" id="stakeConfirmLabel">Confirm Staking</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <em class="icon ni ni-cross"></em>
                                                </button>
                                            </div>

                                            <div class="modal-body">
                                                <p id="stakeConfirmationText" class="text-center mb-3"></p>

                                                <div class="form-group">
                                                    <label for="stakeAmount">Enter number of coins to stake</label>
                                                    <input
                                                        type="number"
                                                        name="coins"
                                                        id="stakeAmount"
                                                        class="form-control text-center"
                                                        placeholder="Enter amount"
                                                        min="0"
                                                        required
                                                    >
                                                    <small id="stakeError" class="text-danger d-none"></small>
                                                    <small class="text-muted d-block text-center mt-1">
                                                        Available Balance: <strong>{{ number_format($token_account->current, 2) }}</strong> coins
                                                    </small>
                                                </div>
                                            </div>

                                            <div class="modal-footer justify-content-center">
                                                <button type="submit" class="btn btn-primary" id="confirmStakeBtn">Confirm</button>
                                                <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                    </div>

                    {{-- Optional: User's Current Stakes --}}
                    <div class="nk-block mt-5">
                        <div class="card card-bordered">
                            <div class="card-inner">
                                <h6 class="title">Your Active Stakes</h6>
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th>Plan</th>
                                        <th>Coins</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th>Status</th>
                                        <th>Reward</th>
                                        <th>Reward status</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($userStakes as $userStake)
                                            <tr>
                                                <td>{{ $userStake->stake->name }}</td>
                                                <td>{{ $userStake->coins }}</td>
                                                <td>{{ \Carbon\Carbon::parse($userStake->start_date)->format('d M Y, h:i A') }}</td>
                                                <td>{{ \Carbon\Carbon::parse($userStake->end_date)->format('d M Y, h:i A') }}</td>
                                                <td>{{ $userStake->status ? "Active" : "Inactive" }}</td>
                                                <td>{{ $userStake->total_reward }}</td>
                                                <td>{{ $userStake->reward_status }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div> {{-- nk-content-body --}}
            </div>
        </div>
    </div>
@endsection

@push('footer')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            let minCoins = 0;
            let maxCoins = 0;
            const userBalance = {{ $token_account->current ?? 0 }};
            const errorText = document.getElementById('stakeError');
            const amountInput = document.getElementById('stakeAmount');

            // Handle opening modal
            document.querySelectorAll('.btn-stake').forEach(button => {
                button.addEventListener('click', function () {
                    const id = this.dataset.id;
                    const name = this.dataset.name;
                    const months = this.dataset.months;
                    const reward = this.dataset.reward;

                    minCoins = parseFloat(this.dataset.min);
                    maxCoins = parseFloat(this.dataset.max);

                    document.getElementById('stakeOptionId').value = id;
                    document.getElementById('stakeConfirmationText').innerHTML = `
                You are about to stake in the <strong>${name}</strong> plan
                for <strong>${months} months</strong> and earn <strong>${reward}% reward</strong>.
                <br>Please enter the number of coins you want to stake below.
            `;

                    // Reset modal state
                    amountInput.value = '';
                    errorText.classList.add('d-none');
                    $('#stakeConfirmModal').modal('show');
                });
            });

            // Validate amount in real-time
            amountInput.addEventListener('input', function () {
                const val = parseFloat(this.value);
                errorText.classList.add('d-none');

                if (isNaN(val) || val <= 0) {
                    errorText.textContent = "Please enter a valid number.";
                    errorText.classList.remove('d-none');
                } else if (val < minCoins) {
                    errorText.textContent = `Minimum stake is ${minCoins} coins.`;
                    errorText.classList.remove('d-none');
                } else if (val > maxCoins) {
                    errorText.textContent = `Maximum stake is ${maxCoins} coins.`;
                    errorText.classList.remove('d-none');
                } else if (val > userBalance) {
                    errorText.textContent = "You don’t have enough balance for this stake.";
                    errorText.classList.remove('d-none');
                }
            });

            // Final form validation before submission
            document.getElementById('stakeForm').addEventListener('submit', function (e) {
                const val = parseFloat(amountInput.value);

                if (isNaN(val) || val < minCoins || val > maxCoins || val > userBalance) {
                    e.preventDefault();
                    errorText.classList.remove('d-none');
                    errorText.textContent = "Please enter a valid staking amount before confirming.";
                }
            });
        });
    </script>
@endpush
