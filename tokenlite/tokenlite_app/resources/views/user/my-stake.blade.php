@extends('layouts.user') {{-- Or layouts.main depending on TokenLite structure --}}
@section('title', 'My Stake')

@section('content')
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
                            {{-- 6-Month Staking Option --}}
                            <div class="col-md-6">
                                <div class="card card-bordered h-100">
                                    <div class="card-inner text-center">
                                        <h5 class="title mb-2">6-Month Staking</h5>
                                        <p class="sub-text text-soft mb-1">Period: <strong>6 Months</strong></p>
                                        <p class="small text-muted">
                                            Lock your tokens for 6 months and receive a reward after the period ends.
                                        </p>
                                        <div class="my-3">
                                            <h4 class="text-success mb-0">12% Reward</h4>
                                            <span class="text-soft small">After completion</span>
                                        </div>
                                        <button class="btn btn-primary btn-block mt-2">Stake Now</button>
                                    </div>
                                </div>
                            </div>

                            {{-- 1-Year Staking Option --}}
                            <div class="col-md-6">
                                <div class="card card-bordered h-100">
                                    <div class="card-inner text-center">
                                        <h5 class="title mb-2">1-Year Staking</h5>
                                        <p class="sub-text text-soft mb-1">Period: <strong>12 Months</strong></p>
                                        <p class="small text-muted">
                                            Commit your tokens for one year to gain higher rewards at the end of the term.
                                        </p>
                                        <div class="my-3">
                                            <h4 class="text-success mb-0">25% Reward</h4>
                                            <span class="text-soft small">After completion</span>
                                        </div>
                                        <button class="btn btn-primary btn-block mt-2">Stake Now</button>
                                    </div>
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
                                        <th>Amount</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th>Status</th>
                                        <th>Reward</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td>6-Month Plan</td>
                                        <td>500 NIO</td>
                                        <td>2025-10-01</td>
                                        <td>2026-04-01</td>
                                        <td><span class="badge badge-outline-info">Active</span></td>
                                        <td>Pending</td>
                                    </tr>
                                    {{-- Repeat rows dynamically from DB --}}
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
