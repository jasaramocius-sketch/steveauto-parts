<div class="bg-white mb-4 border p-3 p-sm-4">
    <!-- Description -->
    <div class="nav aiz-nav-tabs">
        <span class="mr-5 pb-2 fs-16 fw-700 text-reset active">{{ translate('Description') }}</span>
    </div>
    <div class="py-4">
        <div class="mw-100 overflow-hidden text-left aiz-editor-data">
            <?php echo $detailedProduct->description ?>
        </div>
        @if (!empty($detailedProduct->overview))
            <div class="mw-100 overflow-hidden text-left aiz-editor-data mt-3">
                <?php echo $detailedProduct->overview ?>
            </div>
        @endif
    </div>
</div>

@php
    $features = [];
    if (!empty($detailedProduct->features_json)) {
        $decoded = is_array($detailedProduct->features_json)
            ? $detailedProduct->features_json
            : json_decode($detailedProduct->features_json, true);
        $features = array_values(array_filter(array_map('trim', (array) $decoded)));
    }
@endphp
@if (!empty($features))
    <div class="bg-white mb-4 border p-3 p-sm-4">
        <!-- Features -->
        <div class="nav aiz-nav-tabs">
            <span class="mr-5 pb-2 fs-16 fw-700 text-reset active">{{ translate('Features') }}</span>
        </div>
        <div class="py-4">
            <ul class="pl-4 mb-0">
                @foreach ($features as $feature)
                    <li class="mb-2">{{ $feature }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

{{-- Specifications section hidden on the storefront (2026-10-07). Remove this comment wrapper to show it again.
@php
    $specs = [];
    if (!empty($detailedProduct->specs_json)) {
        $decoded = is_array($detailedProduct->specs_json)
            ? $detailedProduct->specs_json
            : json_decode($detailedProduct->specs_json, true);
        foreach ((array) $decoded as $spec) {
            $title = trim($spec['title'] ?? '');
            $value = trim($spec['value'] ?? '');
            if ($title !== '' && $value !== '') {
                $specs[] = ['title' => $title, 'value' => $value];
            }
        }
    }
@endphp
@if (!empty($specs))
    <div class="bg-white mb-4 border p-3 p-sm-4">
        <!-- Specifications -->
        <div class="nav aiz-nav-tabs">
            <span class="mr-5 pb-2 fs-16 fw-700 text-reset active">{{ translate('Specifications') }}</span>
        </div>
        <div class="py-4">
            <table class="table table-bordered mb-0">
                <tbody>
                    @foreach ($specs as $spec)
                        <tr>
                            <th class="w-30 bg-light">{{ $spec['title'] }}</th>
                            <td>{{ $spec['value'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
--}}
