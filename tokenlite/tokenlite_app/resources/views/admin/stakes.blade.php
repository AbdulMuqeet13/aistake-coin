@extends('layouts.admin')
@section('title', 'Stakes List')
@section('content')

<div class="page-content">
    <div class="container">
        @include('layouts.messages')
        @include('vendor.notice')
        <div class="card content-area content-area-mh">
            <div class="card-innr">
                <div class="card-head has-aside">
                    <h4 class="card-title">Stakes List</h4>
                    <div class="relative d-inline-block d-md-none">
                        <a href="#" class="btn btn-light-alt btn-xs btn-icon toggle-tigger"><em class="ti ti-more-alt"></em></a>
                        <div class="toggle-class dropdown-content dropdown-content-center-left pd-2x">
                            <div class="card-opt data-action-list">
                                <ul class="btn-grp btn-grp-block guttar-20px guttar-vr-10px">
                                    <li>
                                        <a href="#" class="btn btn-auto btn-sm btn-primary" data-toggle="modal" data-target="#addStake">
                                            <em class="fas fa-plus-circle"> </em>
                                            <span>Add <span class="d-none d-md-inline-block">Stake</span></span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="card-opt data-action-list d-none d-md-inline-flex">
                        <ul class="btn-grp btn-grp-block guttar-20px">
                            <li>
                                <a href="#" class="btn btn-auto btn-sm btn-primary" data-toggle="modal" data-target="#addStake">
                                    <em class="fas fa-plus-circle"> </em><span>Add <span class="d-none d-md-inline-block">Stake</span></span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="page-nav-wrap">
                    <div class="page-nav-bar justify-content-between bg-lighter">
                        <div class="search flex-grow-1 pl-lg-4 w-100 w-sm-auto">
                            <form action="{{ route('admin.stakes') }}" method="GET" autocomplete="off">
                                <div class="input-wrap">
                                    <span class="input-icon input-icon-left"><em class="ti ti-search"></em></span>
                                    <input type="search" class="input-solid input-transparent" placeholder="Quick search with name" value="{{ request()->get('s', '') }}" name="s">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                @if($stakes->total() > 0)
                <table class="data-table user-list">
                    <thead>
                        <tr class="data-item data-head">
                            <th class="data-col data-col-wd-md filter-data dt-user">Name</th>
                            <th class="data-col data-col-wd-md dt-email">Token</th>
                            <th class="data-col dt-token">Total Stacking Coins</th>
                            <th class="data-col dt-verify">Profit Percentage</th>
                            <th class="data-col dt-status">Status</th>
                            <th class="data-col"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stakes as $stake)
                        <tr class="data-item">
                            <td class="data-col data-col-wd-md dt-email">
                                <span class="lead lead-btoken">{{ $stake->name }}</span>
                            </td>
                            <td class="data-col data-col-wd-md dt-email">
                                <span class="lead lead-btoken">{{ $stake->months }} months</span>
                            </td>
                            <td class="data-col data-col-wd-md dt-email">
                                <span class="lead lead-btoken">{{ $stake->min_coins }} - {{ $stake->max_coins }}</span>
                            </td>
                            <td class="data-col data-col-wd-md dt-email">
                                <span class="lead lead-btoken">{{ $stake->profit_percentage }} %</span>
                            </td>
                            <td class="data-col dt-status">
                                <span class="dt-status-md badge badge-outline badge-md badge-{{ __status($stake->status,'status') }}">{{ $stake->status ? "Active" : "Disabled" }}</span>
                            </td>
                            <td class="data-col text-right">
                                <div class="relative d-inline-block">
                                    <a href="#" class="btn btn-light-alt btn-xs btn-icon toggle-tigger"><em class="ti ti-more-alt"></em></a>
                                    <div class="toggle-class dropdown-content dropdown-content-top-left">
                                        <ul class="dropdown-list more-menu-{{$stake->id}}">
                                            <li>
                                                <a href="#" onclick="editStake({{$stake}})" class="user-action front">
                                                    <em class="fas fa-edit"> </em><span>Edit</span></span>
                                                </a>
                                            </li>

                                            <li>
                                                <a href="#" onclick="confirmDeleteStake({{ $stake->id }})" class="user-action text-danger">
                                                    <em class="fas fa-trash-alt"></em><span>Delete</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        {{-- .data-item --}}
                        @endforeach
                    </tbody>
                </table>
                @else
                    <div class="bg-light text-center rounded pdt-5x pdb-5x">
                        <p><em class="ti ti-server fs-24"></em><br>No stakes found!</p>
                    </div>
                @endif

                @if ($pagi->hasPages())
                <div class="pagination-bar">
                    <div class="d-flex flex-wrap justify-content-between guttar-vr-20px guttar-20px">
                        <div class="fake-class">
                            <ul class="btn-grp guttar-10px pagination-btn">
                                @if($pagi->previousPageUrl())
                                <li><a href="{{ $pagi->previousPageUrl() }}" class="btn ucap btn-auto btn-sm btn-light-alt">Prev</a></li>
                                @endif
                                @if($pagi->nextPageUrl())
                                <li><a href="{{ $pagi->nextPageUrl() }}" class="btn ucap btn-auto btn-sm btn-light-alt">Next</a></li>
                                @endif
                            </ul>
                        </div>
                        <div class="fake-class">
                            <div class="pagination-info guttar-10px justify-content-sm-end justify-content-mb-end">
                                <div class="pagination-info-text ucap">Page </div>
                                <div class="input-wrap w-80px">
                                    <select class="select select-xs select-bordered goto-page" data-dd-class="search-{{ ($pagi->lastPage() > 7) ? 'on' : 'off' }}">
                                        @for ($i = 1; $i <= $pagi->lastPage(); $i++)
                                        <option value="{{ $pagi->url($i) }}"{{ ($pagi->currentPage() ==$i) ? ' selected' : '' }}>{{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>
                            <div class="pagination-info-text ucap">of {{ $pagi->lastPage() }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
            {{-- .card-innr --}}
        </div>{{-- .card --}}
    </div>{{-- .container --}}
</div>{{-- .page-content --}}

@endsection

@section('modals')

<div class="modal fade" id="addStake" tabindex="-1">
    <div class="modal-dialog modal-dialog-md modal-dialog-centered">
        <div class="modal-content">
            <a href="#" class="modal-close" data-dismiss="modal" aria-label="Close"><em class="ti ti-close"></em></a>
            <div class="popup-body popup-body-md">
                <h3 class="popup-title">Add New Stake</h3>
                <form action="{{ route('admin.ajax.stakes.add') }}" method="POST" class="adduser-form validate-modern" id="addStakeForm" autocomplete="false">
                    @csrf
                    <div class="input-item input-with-label">
                        <label class="input-item-label">Name</label>
                        <div class="input-wrap">
                            <input name="name" class="input-bordered" minlength="3" required="required" type="text" placeholder="Stake Name">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="input-item input-with-label">
                                <label class="input-item-label">Months</label>
                                <div class="input-wrap">
                                    <input class="input-bordered" required="required" name="months" type="number" placeholder="Months">
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="input-item input-with-label">
                                <label class="input-item-label">Minimum Coins</label>
                                <div class="input-wrap">
                                    <input class="input-bordered" required="required" name="min_coins" type="number" placeholder="Minimum Coins">
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="input-item input-with-label">
                                <label class="input-item-label">Maximum Coins</label>
                                <div class="input-wrap">
                                    <input class="input-bordered" required="required" name="max_coins" type="number" placeholder="Maximum Coins">
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="input-item input-with-label">
                                <label class="input-item-label">Profit Percentage</label>
                                <div class="input-wrap">
                                    <input class="input-bordered" required="required" name="profit_percentage" type="number" placeholder="Profit Percentage">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="input-item input-with-label">
                        <label class="input-item-label">Status</label>
                        <div class="input-wrap">
                            <select class="select select-block select-bordered" name="status" aria-label="Status">
                                <option selected>Select Status</option>
                                <option value="0">Disabled</option>
                                <option value="1">Active</option>
                            </select>
                        </div>
                    </div>
                    <div class="gaps-1x"></div>
                    <button class="btn btn-md btn-primary" type="submit">Add Stake</button>
                </form>
            </div>
        </div>
        {{-- .modal-content --}}
    </div>
    {{-- .modal-dialog --}}
</div>

<div class="modal fade" id="updateStake" tabindex="-1">
    <div class="modal-dialog modal-dialog-md modal-dialog-centered">
        <div class="modal-content">
            <a href="#" class="modal-close" data-dismiss="modal" aria-label="Close">
                <em class="ti ti-close"></em>
            </a>
            <div class="popup-body popup-body-md">
                <h3 class="popup-title">Update Stake</h3>
                <form action="{{ route('admin.ajax.stakes.update') }}" method="POST" class="validate-modern" id="updateStakeForm" autocomplete="false">
                    @csrf
                    <input type="hidden" name="id" id="stake_id">

                    <div class="input-item input-with-label">
                        <label class="input-item-label">Name</label>
                        <div class="input-wrap">
                            <input name="name" id="stake_name" class="input-bordered" minlength="3" required="required" type="text" placeholder="Stake Name">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-6">
                            <div class="input-item input-with-label">
                                <label class="input-item-label">Months</label>
                                <div class="input-wrap">
                                    <input class="input-bordered" id="stake_months" required="required" name="months" type="number" placeholder="Months">
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="input-item input-with-label">
                                <label class="input-item-label">Minimum Coins</label>
                                <div class="input-wrap">
                                    <input class="input-bordered" id="stake_min_coins" required="required" name="min_coins" type="number" placeholder="Minimum Coins">
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="input-item input-with-label">
                                <label class="input-item-label">Maximum Coins</label>
                                <div class="input-wrap">
                                    <input class="input-bordered" id="stake_max_coins" required="required" name="max_coins" type="number" placeholder="Maximum Coins">
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="input-item input-with-label">
                                <label class="input-item-label">Profit Percentage</label>
                                <div class="input-wrap">
                                    <input class="input-bordered" id="stake_profit_percentage" required="required" name="profit_percentage" type="number" placeholder="Profit Percentage">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="input-item input-with-label">
                        <label class="input-item-label">Status</label>
                        <div class="input-wrap">
                            <select class="select select-block select-bordered" id="stake_status" name="status" aria-label="Status">
                                <option value="">Select Status</option>
                                <option value="0">Disabled</option>
                                <option value="1">Active</option>
                            </select>
                        </div>
                    </div>

                    <div class="gaps-1x"></div>
                    <button class="btn btn-md btn-primary" type="submit">Update Stake</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteStake" tabindex="-1">
    <div class="modal-dialog modal-dialog-sm modal-dialog-centered">
        <div class="modal-content">
            <a href="#" class="modal-close" data-dismiss="modal" aria-label="Close">
                <em class="ti ti-close"></em>
            </a>
            <div class="popup-body text-center">
                <div class="status status-warning">
                    <em class="ti ti-alert"></em>
                </div>
                <div class="gaps-1x"></div>
                <h4 class="popup-title">Confirm Delete</h4>
                <p>Are you sure you want to delete this stake? This action cannot be undone.</p>

                <form action="{{ route('admin.ajax.stakes.delete') }}" method="POST" id="deleteStakeForm">
                    @csrf
                    <input type="hidden" name="id" id="delete_stake_id">

                    <div class="gaps-1x"></div>
                    <div class="d-flex justify-content-center guttar-10px gap-3">
                        <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Yes, Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('footer')
    <script>
        function confirmDeleteStake(id) {
            $('#delete_stake_id').val(id);
            $('#deleteStake').modal('show');
        }

        function editStake(stake) {
            $('#stake_id').val(stake.id);
            $('#stake_name').val(stake.name);
            $('#stake_months').val(stake.months);
            $('#stake_min_coins').val(stake.min_coins);
            $('#stake_max_coins').val(stake.max_coins);
            $('#stake_profit_percentage').val(stake.profit_percentage);
            $('#stake_status').val(stake.status).change();

            $('#updateStake').modal('show');
        }
        $(document).ready(function () {

            {{--var $addTnx = $('.addTnx'), $ajax_modal = $('#ajax-modal');--}}

            {{--$addTnx.on('click', function () {--}}
            {{--    $.get(--}}
            {{--        "{{ route('admin.ajax.transactions.create') }}",--}}
            {{--        {user_id: $(this).data('uid')}--}}
            {{--    ).done(response => {--}}
            {{--        $ajax_modal.html(response);--}}
            {{--        init_inside_modal();--}}
            {{--        $ajax_modal.children('.modal').modal('show');--}}
            {{--    });--}}
            {{--});--}}
        });
    </script>
@endpush
