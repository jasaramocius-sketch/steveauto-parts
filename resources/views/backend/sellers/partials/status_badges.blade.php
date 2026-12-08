{{-- Seller state as badges. Expects $shop, $user. --}}
@if ($shop->verification_status == 1)
    <span class="badge badge-inline badge-success">{{ translate('Approved') }}</span>
@elseif ($shop->verification_info != null)
    <span class="badge badge-inline badge-info">{{ translate('Pending Verification') }}</span>
@else
    <span class="badge badge-inline badge-secondary">{{ translate('Not Approved') }}</span>
@endif
@if ($user->banned == 1)
    <span class="badge badge-inline badge-danger">{{ translate('Banned') }}</span>
@endif
@if ($user->email_verified_at == null)
    <span class="badge badge-inline badge-warning">{{ translate('Email Unverified') }}</span>
@endif
