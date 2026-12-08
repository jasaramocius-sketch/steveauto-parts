{{-- "More" dropdown for one seller. Expects $shop, $user. --}}
<div class="dropdown d-inline-block">
    <button type="button" class="btn btn-sm btn-circle btn-soft-secondary btn-icon dropdown-toggle no-arrow" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="{{ translate('More') }}">
        <i class="las la-ellipsis-v"></i>
    </button>
    <div class="dropdown-menu dropdown-menu-right">
        @if ($shop->slug)
            <a href="{{ route('shop.visit', $shop->slug) }}" target="_blank" class="dropdown-item">
                <i class="las la-external-link-alt mr-2"></i>{{ translate('Visit Shop') }}
            </a>
        @endif
        @can('login_as_seller')
            <a href="{{ route('sellers.login', encrypt($shop->id)) }}" class="dropdown-item">
                <i class="las la-sign-in-alt mr-2"></i>{{ translate('Log in as this Seller') }}
            </a>
        @endcan
        @can('pay_to_seller')
            <a href="#" onclick="show_seller_payment_modal('{{ $shop->id }}'); return false;" class="dropdown-item">
                <i class="las la-money-bill mr-2"></i>{{ $shop->admin_to_pay >= 0 ? translate('Pay to Seller') : translate('Clear Admin Due') }}
            </a>
        @endcan
        @can('seller_payment_history')
            <a href="{{ route('sellers.payment_history', encrypt($shop->user_id)) }}" class="dropdown-item">
                <i class="las la-history mr-2"></i>{{ translate('Payment History') }}
            </a>
        @endcan
        @can('ban_seller')
            <div class="dropdown-divider"></div>
            @if ($user->banned != 1)
                <a href="#" onclick="confirm_ban('{{ route('sellers.ban', $shop->id) }}'); return false;" class="dropdown-item text-danger">
                    <i class="las la-user-slash mr-2"></i>{{ translate('Ban this Seller') }}
                </a>
            @else
                <a href="#" onclick="confirm_unban('{{ route('sellers.ban', $shop->id) }}'); return false;" class="dropdown-item text-success">
                    <i class="las la-user-check mr-2"></i>{{ translate('Unban this Seller') }}
                </a>
            @endif
        @endcan
        @can('delete_seller')
            <a href="#" class="dropdown-item text-danger confirm-delete" data-href="{{ route('sellers.destroy', $shop->id) }}">
                <i class="las la-trash mr-2"></i>{{ translate('Delete') }}
            </a>
        @endcan
    </div>
</div>
