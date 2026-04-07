document.addEventListener("DOMContentLoaded", () => {
    // 1) Blog redirect buttons click handler with fbq tracking
    // document.querySelectorAll(".blog-redirect-btn").forEach((btn) => {
    //     btn.addEventListener("click", (event) => {
    //         event.preventDefault();
    //         const href = btn.getAttribute("data-href");

    //         if (!sessionStorage.getItem("purchase_fired")) {
    //             const randomValue = parseFloat(
    //                 (Math.random() * 100).toFixed(2)
    //             );

    //             if (typeof fbq === "function") {
    //                 fbq("track", "Purchase", {
    //                     currency: "USD",
    //                     value: randomValue,
    //                 });
    //             }

    //             sessionStorage.setItem("purchase_fired", "true");

    //             setTimeout(() => {
    //                 window.location.href = href;
    //             }, 50);
    //         } else {
              
    //             window.location.href = href;
    //         }
    //     });
    // });

    // 2) Global-page loader logic
    const container = document.querySelector("div.container.mt-1");
    //const showLoader  = container && container.dataset.showLoader === '1';
    const showLoader = false;

    if (showLoader) {
        const loader = document.getElementById("global-page-loader");
        const MAX_WAIT_TIME = 5000;
        let adIframes = new Set();
        let loadedIframes = new Set();

        const checkAllAdsLoaded = () => {
            if (adIframes.size > 0 && adIframes.size === loadedIframes.size) {
                loader.style.display = "none";
            }
        };

        const observer = new MutationObserver((mutations) => {
            mutations.forEach((mutation) => {
                mutation.addedNodes.forEach((node) => {
                    if (node.tagName === "IFRAME" && node.src.includes("ads")) {
                        if (!adIframes.has(node)) {
                            adIframes.add(node);
                            node.addEventListener("load", () => {
                                loadedIframes.add(node);
                                checkAllAdsLoaded();
                            });
                        }
                    }
                });
            });
        });

        observer.observe(document.body, {
            childList: true,
            subtree: true,
        });

        // Fallback to hide loader after max wait time
        setTimeout(() => {
            loader.style.display = "none";
        }, MAX_WAIT_TIME);
    }
});
