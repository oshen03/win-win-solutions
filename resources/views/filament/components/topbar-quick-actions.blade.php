@php
    use App\Filament\Pages\FieldLandFeasibilityIntakePage;
    use App\Filament\Pages\TakePaymentPage;
    use App\Filament\Resources\CustomerResource;
    use App\Filament\Resources\ProjectReservationResource;

    $canNewSale = auth()->check() && ProjectReservationResource::canCreate();
    $canTakePayment = auth()->check() && TakePaymentPage::canAccess();
    $canNewCustomer = auth()->check() && CustomerResource::canCreate();
    $canNewLand = auth()->check() && FieldLandFeasibilityIntakePage::canAccess();
@endphp

@if ($canNewSale || $canTakePayment || $canNewCustomer || $canNewLand)
    <div class="hidden lg:flex items-center gap-2 mr-2">
        @if ($canNewSale)
            <a
                href="{{ ProjectReservationResource::getUrl('create') }}"
                class="inline-flex items-center gap-1.5 rounded-lg bg-primary-600 px-3 py-1.5 text-xs font-semibold text-white shadow-sm transition hover:bg-primary-500"
            >
                <x-filament::icon icon="heroicon-m-plus" class="h-3.5 w-3.5" />
                <span>New Sale</span>
            </a>
        @endif

        @if ($canTakePayment)
            <a
                href="{{ TakePaymentPage::getUrl() }}"
                class="ww-btn-emerald inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold shadow-sm transition"
            >
                <x-filament::icon icon="heroicon-m-banknotes" class="h-3.5 w-3.5" />
                <span>Take Payment</span>
            </a>
        @endif

        @if ($canNewCustomer)
            <a
                href="{{ CustomerResource::getUrl('create') }}"
                class="ww-btn-outline inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-xs font-medium transition"
            >
                <x-filament::icon icon="heroicon-m-user-plus" class="h-3.5 w-3.5" />
                <span>Customer</span>
            </a>
        @endif

        @if ($canNewLand)
            <a
                href="{{ FieldLandFeasibilityIntakePage::getUrl() }}"
                class="ww-btn-outline inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-xs font-medium transition"
            >
                <x-filament::icon icon="heroicon-m-map-pin" class="h-3.5 w-3.5" />
                <span>New Land</span>
            </a>
        @endif
    </div>
@endif
