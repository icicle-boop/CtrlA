const paymentMethods = document.querySelectorAll('.pay-mtd-btn');

paymentMethods.forEach(button => {
    button.addEventListener('click', () => {
        paymentMethods.forEach(method => {
            method.classList.remove('selected');
        });
        button.classList.add('selected');
    });
});