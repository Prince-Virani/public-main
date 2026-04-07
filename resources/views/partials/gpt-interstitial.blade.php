
@if($ad && !empty($ad->ad_unit_code))
    @php
      
        $path = "/23313619427/{$ad->ad_unit_code}";
    
        $containerId = "interstitial-{$ad->adunit_id}";
    @endphp

    <div
      id="{{ $containerId }}"
      class="gpt-oop-slot"
      data-ad-unit="{{ $path }}"
      data-ad-format="INTERSTITIAL"
    ></div>
@endif
