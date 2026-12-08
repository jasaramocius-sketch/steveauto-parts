{{-- Seller create/edit fields. $shop is null on create. --}}
@php
    $f_user = $shop ? $shop->user : null;
    $f_req  = '<span class="text-danger">*</span>';
@endphp

@if ($errors->any())
    <div class="ap-notice mb-3" style="background:rgba(253,93,125,.10);border-color:rgba(253,93,125,.3);color:var(--ap-red-ink)">
        <i class="las la-exclamation-circle"></i>
        <div>{{ translate('Please fix the highlighted fields.') }}</div>
    </div>
@endif

<div class="row gutters-10">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><h5 class="mb-0 h6">{{ translate('Account') }}</h5></div>
            <div class="card-body">
                <div class="form-group">
                    <label for="name">{{ translate('Owner Name') }} {!! $f_req !!}</label>
                    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', optional($f_user)->name) }}" maxlength="191" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="email">{{ translate('Email Address') }} {!! $f_req !!}</label>
                    <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', optional($f_user)->email) }}" maxlength="191" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="phone">{{ translate('Phone') }}</label>
                    <input type="text" id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', optional($f_user)->phone) }}" maxlength="30">
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="password">{{ translate('Password') }} {!! $shop ? '' : $f_req !!}</label>
                        <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" minlength="6" autocomplete="new-password" {{ $shop ? '' : 'required' }}>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        @if ($shop)<small class="text-muted">{{ translate('Leave blank to keep the current password.') }}</small>@endif
                    </div>
                    <div class="form-group col-md-6">
                        <label for="password_confirmation">{{ translate('Confirm Password') }}</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" minlength="6" autocomplete="new-password" {{ $shop ? '' : 'required' }}>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><h5 class="mb-0 h6">{{ translate('Shop') }}</h5></div>
            <div class="card-body">
                <div class="form-group">
                    <label for="shop_name">{{ translate('Shop Name') }} {!! $f_req !!}</label>
                    <input type="text" id="shop_name" name="shop_name" class="form-control @error('shop_name') is-invalid @enderror" value="{{ old('shop_name', optional($shop)->name) }}" maxlength="200" required>
                    @error('shop_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="shop_phone">{{ translate('Shop Phone') }}</label>
                    <input type="text" id="shop_phone" name="shop_phone" class="form-control @error('shop_phone') is-invalid @enderror" value="{{ old('shop_phone', optional($shop)->phone) }}" maxlength="30">
                    @error('shop_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="shop_address">{{ translate('Shop Address') }}</label>
                    <textarea id="shop_address" name="shop_address" rows="3" class="form-control @error('shop_address') is-invalid @enderror" maxlength="500">{{ old('shop_address', optional($shop)->address) }}</textarea>
                    @error('shop_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                @if (!$shop)
                    @can('approve_seller')
                        <div class="form-group mb-0 d-flex align-items-center justify-content-between">
                            <span>
                                <span class="d-block fw-600">{{ translate('Approve immediately') }}</span>
                                <small class="text-muted">{{ translate('Skip the verification step for this seller.') }}</small>
                            </span>
                            <label class="aiz-switch aiz-switch-success mb-0">
                                <input type="checkbox" name="approve" value="1" @if (old('approve', 1)) checked @endif>
                                <span class="slider round"></span>
                            </label>
                        </div>
                    @endcan
                @endif
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end mb-4" style="gap:8px">
    <a href="{{ $shop ? route('sellers.show', $shop->id) : route('sellers.index') }}" class="btn btn-light">{{ translate('Cancel') }}</a>
    <button type="submit" class="btn btn-primary">{{ $shop ? translate('Save Changes') : translate('Create Seller') }}</button>
</div>
