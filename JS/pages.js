/* Ref: https://www.codingnepalweb.com/button-increment-decrement-number/ */
const qtyContainer = document.querySelector(".qtybuttons");
const plus = document.querySelector(".plus");
const minus = document.querySelector(".minus");
const num = document.querySelector(".num");

const min = parseInt(qtyContainer.dataset.min, 10) || 1;
const max = parseInt(qtyContainer.dataset.max, 10) || 9;

let a = min;
num.innerText = a;

plus.addEventListener("click", () => {
    if (a < max) {
        a++;
        num.innerText = a;
    }
});
minus.addEventListener("click", () => {
    if (a > min) {
        a--;
        num.innerText = a;
    }
});

document.addEventListener("DOMContentLoaded", async function() {

    const priceDisplay = document.getElementById("product-price");
    
    try {    
        const response = await fetch("../PHP/prices.php");
        const data = await response.json();

        // Gets keyboard ID and its price
        const caseId = document.querySelector(
            'input[name="case_id"]'
        ).value;

        const keyboard = data.cases.find(
            item => item.case_id == caseId
        )

        // Calculates the selected price
        function updatePrice() {
            const theme = document.querySelector(
                'input[name="theme"]:checked'
            )?.value;

            const profile = document.querySelector(
                'input[name="profile"]:checked'
            )?.value;

            const switchType = document.querySelector(
                'input[name="switch"]:checked'
            )?.value;

            const keycaps = data.keycaps.find(
                item => item.theme === theme && item.profile === profile
            );

            const switches = data.switches.find(
                item => item.switch_name === switchType
            )

            if (!keycaps || !switches) {
                priceDisplay.textContent = "₱ 0";
                return;
            }

            const total = Number(keyboard.price) + Number(keycaps.price) + Number(switches.price);
            priceDisplay.textContent = "₱ " + total.toLocaleString("en-PH");
        }

        document.querySelectorAll(
            'input[name="theme"], input[name="profile"], input[name="switch"]'
        ).forEach(input => {
            input.addEventListener("change", updatePrice);
        });

        updatePrice();
    } catch (error) {
        console.error("Error fetching prices:", error);
        priceDisplay.textContent = "₱ 0";
    }
});