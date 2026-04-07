
@if($ad 
    && !empty($ad->adunit_id) 
    && !empty($ad->ad_unit_code)
)
    @php
        $path = "/23313619427/{$ad->ad_unit_code}";
        $containerId = "anchor-{$ad->adunit_id}";
    @endphp

    <div
      id="{{ $containerId }}"
      class="gpt-oop-slot"
      data-ad-unit="{{ $path }}"
      data-ad-format="BOTTOM_ANCHOR"
    ></div>
@endif
