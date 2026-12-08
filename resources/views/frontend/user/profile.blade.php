@extends('frontend.layouts.user_panel')

@section('panel_content')
    <div class="aiz-titlebar mb-4">
      <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="fs-20 fw-700 text-dark">{{ translate('Manage Profile') }}</h1>
        </div>
      </div>
    </div>

    <!-- Basic Info-->
    <div class="card rounded-0 shadow-none border">
        <div class="card-header pt-4 border-bottom-0 d-flex align-items-center justify-content-between">
            <h5 class="mb-0 fs-18 fw-700 text-dark">{{ translate('Basic Info')}}</h5>
            <button type="button" id="edit_profile_btn" class="btn btn-primary btn-sm rounded-0"
                onclick="document.getElementById('profile_view').style.display='none';document.getElementById('profile_edit').style.display='block';this.style.display='none';">
                <i class="las la-edit"></i> {{ translate('Update Profile') }}
            </button>
        </div>

        <div class="card-body">
            {{-- ============ VIEW MODE (read-only) ============ --}}
            <div id="profile_view">
                <div class="row mb-4">
                    <div class="col-md-2 text-secondary fs-14">{{ translate('Photo') }}</div>
                    <div class="col-md-10">
                        <span class="avatar" style="width:70px;height:70px;border-radius:50%;overflow:hidden;display:inline-block;">
                            @if (Auth::user()->avatar_original != null)
                                <img src="{{ uploaded_asset(Auth::user()->avatar_original) }}" style="width:100%;height:100%;object-fit:cover;" onerror="this.onerror=null;this.src='{{ static_asset('assets/img/avatar-place.png') }}';">
                            @else
                                <span class="d-flex align-items-center justify-content-center h-100 w-100 text-white fw-700 fs-24"
                                    style="background: {{ name_to_color(Auth::user()->name) }};">{{ name_initial(Auth::user()->name) }}</span>
                            @endif
                        </span>
                    </div>
                </div>
                <div class="row fs-14 mb-3">
                    <div class="col-md-2 text-secondary">{{ translate('Your Name') }}</div>
                    <div class="col-md-10 text-dark fw-600">{{ Auth::user()->name ?: '—' }}</div>
                </div>
                <div class="row fs-14 mb-3">
                    <div class="col-md-2 text-secondary">{{ translate('Your Email') }}</div>
                    <div class="col-md-10 text-dark fw-600">{{ Auth::user()->email ?: '—' }}</div>
                </div>
                <div class="row fs-14 mb-0">
                    <div class="col-md-2 text-secondary">{{ translate('Your Phone') }}</div>
                    <div class="col-md-10 text-dark fw-600">{{ Auth::user()->phone ?: '—' }}</div>
                </div>
            </div>

            {{-- ============ EDIT MODE (hidden until "Update Profile" clicked) ============ --}}
            <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data" id="profile_edit" style="display:none;">
                @csrf
                <!-- Name-->
                <div class="form-group row">
                    <label class="col-md-2 col-form-label fs-14">{{ translate('Your Name') }}</label>
                    <div class="col-md-10">
                        <input type="text" class="form-control rounded-0" placeholder="{{ translate('Your Name') }}" name="name" value="{{ Auth::user()->name }}">
                    </div>
                </div>
                <!-- Email (read-only: cannot be changed after registration) -->
                <div class="form-group row">
                    <label class="col-md-2 col-form-label fs-14">{{ translate('Your Email') }}</label>
                    <div class="col-md-10">
                        <input type="email" class="form-control rounded-0 bg-light" value="{{ Auth::user()->email }}" readonly disabled>
                        <small class="text-secondary fs-12">{{ translate('Email cannot be changed.') }}</small>
                    </div>
                </div>
                <!-- Phone-->
                <div class="form-group row">
                    <label class="col-md-2 col-form-label fs-14">{{ translate('Your Phone') }}</label>
                    <div class="col-md-10">
                        <input type="text" class="form-control rounded-0" placeholder="{{ translate('Your Phone')}}" name="phone" value="{{ Auth::user()->phone }}">
                    </div>
                </div>
                <!-- Photo-->
                <div class="form-group row">
                    <label class="col-md-2 col-form-label fs-14">{{ translate('Photo') }}</label>
                    <div class="col-md-10">
                        <div class="input-group" data-toggle="aizuploader" data-type="image">
                            <div class="input-group-prepend">
                                <div class="input-group-text bg-soft-secondary font-weight-medium rounded-0">{{ translate('Browse')}}</div>
                            </div>
                            <div class="form-control file-amount">{{ translate('Choose File') }}</div>
                            <input type="hidden" name="photo" value="{{ Auth::user()->avatar_original }}" class="selected-files">
                        </div>
                        <div class="file-preview box sm">
                        </div>
                    </div>
                </div>
                <!-- Current Password (needed to change the password) -->
                @if (Auth::user()->provider_id == null)
                <div class="form-group row">
                    <label class="col-md-2 col-form-label fs-14">{{ translate('Current Password') }}</label>
                    <div class="col-md-10">
                        <input type="password" class="form-control rounded-0" placeholder="{{ translate('Only needed to change your password') }}" name="current_password" autocomplete="current-password">
                    </div>
                </div>
                @endif
                <!-- Password-->
                <div class="form-group row">
                    <label class="col-md-2 col-form-label fs-14">{{ translate('Your Password') }}</label>
                    <div class="col-md-10">
                        <input type="password" class="form-control rounded-0" placeholder="{{ translate('New Password') }}" name="new_password">
                    </div>
                </div>
                <!-- Confirm Password-->
                <div class="form-group row">
                    <label class="col-md-2 col-form-label fs-14">{{ translate('Confirm Password') }}</label>
                    <div class="col-md-10">
                        <input type="password" class="form-control rounded-0" placeholder="{{ translate('Confirm Password') }}" name="confirm_password">
                    </div>
                </div>
                <!-- Buttons-->
                <div class="form-group mb-0 text-right">
                    <button type="button" id="cancel_edit_btn" class="btn btn-soft-secondary rounded-0 w-150px mt-3"
                        onclick="document.getElementById('profile_edit').style.display='none';document.getElementById('profile_view').style.display='block';document.getElementById('edit_profile_btn').style.display='inline-block';">{{ translate('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary rounded-0 w-150px mt-3">{{translate('Update Profile')}}</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Address -->
    <div class="card rounded-0 shadow-none border">
        <div class="card-header pt-4 border-bottom-0">
            <h5 class="mb-0 fs-18 fw-700 text-dark">{{ translate('Address')}}</h5>
        </div>
        <div class="card-body">
            @foreach (Auth::user()->addresses as $key => $address)
                <div class="">
                    <div class="border p-4 mb-4 position-relative">
                        <div class="row fs-14 mb-2 mb-md-0">
                            <span class="col-md-2 text-secondary">{{ translate('Address') }}:</span>
                            <span class="col-md-8 text-dark">{{ $address->address }}</span>
                        </div>
                        <div class="row fs-14 mb-2 mb-md-0">
                            <span class="col-md-2 text-secondary">{{ translate('Postal Code') }}:</span>
                            <span class="col-md-10 text-dark">{{ $address->postal_code }}</span>
                        </div>
                        <div class="row fs-14 mb-2 mb-md-0">
                            <span class="col-md-2 text-secondary">{{ translate('City') }}:</span>
                            <span class="col-md-10 text-dark">{{ optional($address->city)->name }}</span>
                        </div>
                        <div class="row fs-14 mb-2 mb-md-0">
                            <span class="col-md-2 text-secondary">{{ translate('State') }}:</span>
                            <span class="col-md-10 text-dark">{{ optional($address->state)->name }}</span>
                        </div>
                        <div class="row fs-14 mb-2 mb-md-0">
                            <span class="col-md-2 text-secondary">{{ translate('Country') }}:</span>
                            <span class="col-md-10 text-dark">{{ optional($address->country)->name }}</span>
                        </div>
                        <div class="row fs-14 mb-2 mb-md-0">
                            <span class="col-md-2 text-secondary text-secondary">{{ translate('Phone') }}:</span>
                            <span class="col-md-10 text-dark">{{ $address->phone }}</span>
                        </div>
                        @if ($address->set_default)
                            <div class="absolute-md-top-right pt-2 pt-md-4 pr-md-5">
                                <span class="badge badge-inline badge-warning text-white p-3 fs-12" style="border-radius: 25px; min-width: 80px !important;">{{ translate('Default') }}</span>
                            </div>
                        @endif
                        <div class="dropdown position-absolute right-0 top-0 pt-4 mr-1">
                            <button class="btn bg-gray text-white px-1 py-1" type="button" data-toggle="dropdown">
                                <i class="la la-ellipsis-v"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton">
                                <a class="dropdown-item" onclick="edit_address('{{$address->id}}')">
                                    {{ translate('Edit') }}
                                </a>
                                @if (!$address->set_default)
                                    <a class="dropdown-item" href="{{ route('addresses.set_default', $address->id) }}">{{ translate('Make This Default') }}</a>
                                @endif
                                <a class="dropdown-item confirm-delete" href="javascript:void(0)" data-href="{{ route('addresses.destroy', $address->id) }}">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
            <!-- Add New Address -->
            <div class="" onclick="add_new_address()">
                <div class="border p-3 mb-3 c-pointer text-center bg-light has-transition hov-bg-soft-light">
                    <i class="la la-plus la-2x"></i>
                    <div class="alpha-7 fs-14 fw-700">{{ translate('Add New Address') }}</div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('modal')
    <!-- Address modal -->
    @include('frontend.partials.address_modal')
    <!-- Delete confirmation (address delete) -->
    @include('modals.delete_modal')
@endsection

@section('script')
    @if (get_setting('google_map') == 1)
        @include('frontend.partials.google_map')
    @endif
@endsection
