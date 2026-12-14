document.addEventListener("DOMContentLoaded", async function() {
    const priceDisplay = document.getElementById("product-price");
    
    // Quantity elements
    const qtyContainer = document.querySelector(".qtybuttons");
    const plus = document.querySelector(".plus");
    const minus = document.querySelector(".minus");
    const num = document.querySelector(".num");
    const qtyInput = document.getElementById("quantity");

    const min = parseInt(qtyContainer.dataset.min, 10) || 1;
    const max = parseInt(qtyContainer.dataset.max, 10) || 9;
    let quantity = min;
    num.innerText = quantity;

    try {    
        // 1. Fixed path relative to the HTML file
        const response = await fetch("PHP/prices.php");
        const data = await response.json();

        const caseId = document.querySelector('input[name="case_id"]').value;
        const keyboard = data.cases.find(item => item.case_id == caseId);

        function updatePrice() {
            const theme = document.querySelector('input[name="theme"]:checked')?.value;
            const profile = document.querySelector('input[name="profile"]:checked')?.value;
            const switchType = document.querySelector('input[name="switch"]:checked')?.value;

            const keycaps = data.keycaps.find(
                item => item.theme === theme && item.profile === profile
            );
            const switches = data.switches.find(
                item => item.switch_name === switchType
            );

            if (!keyboard || !keycaps || !switches) {
                priceDisplay.textContent = "₱ 0";
                return;
            }

            // 2. Multiply unit price by quantity
            const unitPrice = Number(keyboard.price) + Number(keycaps.price) + Number(switches.price);
            const total = unitPrice * quantity;
            
            priceDisplay.textContent = "₱ " + total.toLocaleString("en-PH");
        }

        // Listen for radio button changes
        document.querySelectorAll(
            'input[name="theme"], input[name="profile"], input[name="switch"]'
        ).forEach(input => {
            input.addEventListener("change", updatePrice);
        });

        // 3. Listen for + and - clicks, update hidden input, and recalculate price
        plus.addEventListener("click", () => {
            if (quantity < max) {
                quantity++;
                num.innerText = quantity;
                if (qtyInput) qtyInput.value = quantity;
                updatePrice();
            }
        });

        minus.addEventListener("click", () => {
            if (quantity > min) {
                quantity--;
                num.innerText = quantity;
                if (qtyInput) qtyInput.value = quantity;
                updatePrice();
            }
        });

        // Initial calculation on page load
        updatePrice();

    } catch (error) {
        console.error("Error fetching prices:", error);
        priceDisplay.textContent = "₱ 0";
    }
});