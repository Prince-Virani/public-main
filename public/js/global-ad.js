
document.addEventListener("DOMContentLoaded", () => {
    debugger;
    const path = window.location.pathname;
    const root = document.getElementById("page-root");

    // ✅ Custom logic for article ID
    let articleId;
    if (path.includes("/lender/world-mystery")) {
        articleId = "travel.topsocialkhabar.com_113";
    } else if (path.includes("/lender/eco-energy")) {
        articleId = "everglowinfotech.com_34";
    } else {
        articleId = root?.dataset.targetingValue || path;
    }

    window.googletag = window.googletag || { cmd: [] };

    googletag.cmd.push(() => {
        const eagerIds = [],
              lazyIds = [],
              oopSlots = [],
              interstitialSlots = [];

        // ✅ Apply article_id globally to all ad slots
        googletag.pubads().setTargeting("article_id", articleId);

        // 📦 Define in-page display slots
        document.querySelectorAll(".gpt-ad-block").forEach((el) => {
            const id = el.id;
            if (!id) return;

            googletag
                .defineSlot(
                    el.dataset.adUnit,
                    JSON.parse(el.dataset.adSizes),
                    id
                )
                .addService(googletag.pubads());

            if (el.dataset.lazy === "false") eagerIds.push(id);
            else lazyIds.push(id);
        });

        // 🧱 Define out-of-page ads (e.g. interstitial, anchor)
        document.querySelectorAll(".gpt-oop-slot").forEach((el) => {
            const format = el.dataset.adFormat;
            const slot = googletag.defineOutOfPageSlot(
                el.dataset.adUnit,
                googletag.enums.OutOfPageFormat[format]
            );

            if (slot) {
                slot.addService(googletag.pubads());
                if (format === "INTERSTITIAL") {
                    interstitialSlots.push(slot);
                } else {
                    oopSlots.push(slot);
                }
            }
        });

        // ⚙️ GPT setup
        const pubads = googletag.pubads();
        pubads.collapseEmptyDivs(true);
        pubads.setForceSafeFrame(false);
        pubads.enableVideoAds();
        pubads.enableSingleRequest();

        // Clean up placeholders after render
        pubads.addEventListener("slotRenderEnded", (e) => {
            const container = document.getElementById(e.slot.getSlotElementId());
            container?.querySelector(".ad-placeholder")?.remove();
            if (!e.isEmpty && e.size) {
                container.style.minHeight = e.size[1] + "px";
            }
        });

        googletag.enableServices();

        // ▶️ Show all display ads
        eagerIds.forEach((id) => googletag.display(id));
        lazyIds.forEach((id) => googletag.display(id));

        // ▶️ Show anchor/out-of-page ads
        oopSlots.forEach((slot) => googletag.display(slot));

        // ✅ Show interstitial ad on page load
        interstitialSlots.forEach((slot) => googletag.display(slot));
    });
});
