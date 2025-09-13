document.addEventListener("DOMContentLoaded", function () {

    function modifyOrderNotes() {
        const checkBox = document.querySelector('.wc-block-components-checkbox__input');
        const label = document.querySelector('.wc-block-components-checkbox label');
        const svgMark = document.querySelector('.wc-block-components-checkbox__mark');
        const textArea = document.querySelector('.wc-block-components-textarea');

        if (checkBox && label) {

            label.click();

            // check the checkbox
            checkBox.checked = true;
            
            // Dispatch WooCommerce expected events
            ['click', 'change', 'input'].forEach(eventType => {
                checkBox.dispatchEvent(new Event(eventType, { bubbles: true }));
            });

            // Remove the checkbox and SVG mark
            checkBox.style.display = "none";
            if (svgMark) svgMark.style.display = "none";

            // Ensure the textarea is visible
            if (textArea) {
                textArea.style.display = "block";
                textArea.style.visibility = "visible";
                textArea.style.opacity = "1";

            }

            // Apply CSS to disable clicking on the label
            if (label) {
                label.style.pointerEvents = "none"; 

                // Change Label Text using localized data
                if (typeof checkoutSettings !== "undefined" && checkoutSettings.noteLabel) {
                    label.textContent = checkoutSettings.noteLabel;
                } else {
                    label.textContent = "請求書宛名";
                }
            }

            setTimeout(function () {
                const reactTextArea = document.querySelector('.wc-block-components-textarea');

                if (reactTextArea) {
                    // Change the placeholder value using localized data
                    if (typeof checkoutSettings !== "undefined" && checkoutSettings.notePlaceholder) {
                        reactTextArea.placeholder = checkoutSettings.notePlaceholder;
                    } else {
                        reactTextArea.placeholder = "請求書宛名...";
                    }
                    
                    reactTextArea.dispatchEvent(new Event('input', { bubbles: true }));
                }
            }, 500);

            clearInterval(interval); // Stop checking once successful
        }
    }

	// Change Notes Label on Thank You Page
    function modifyThankYouPage() {
		const thankYouRows = document.querySelectorAll("tfoot tr");

		thankYouRows.forEach(row => {
			const header = row.querySelector("th");
			const noteContent = row.querySelector("td");

			if (header && header.textContent.includes("注:")) {
				if (typeof checkoutSettings !== "undefined" && checkoutSettings.noteLabel) {
					header.textContent = checkoutSettings.noteLabel;
				} else {
					header.textContent = "請求書宛名";
				}

				clearInterval(thankYouInterval);
			}
		});
	}


    // Keep checking until the elements are found
    const interval = setInterval(modifyOrderNotes, 100);

    // Stop checking after 5 seconds if not found
    setTimeout(() => {
        clearInterval(interval);
    }, 5000);

    // Apply changes on the Thank You page
    const thankYouInterval = setInterval(modifyThankYouPage, 100);
    setTimeout(() => { clearInterval(thankYouInterval); }, 5000);

    let tfoot = document.querySelector("tfoot");
    if (tfoot) {
        tfoot.remove();
    }

});