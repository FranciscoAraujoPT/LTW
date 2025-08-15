const buyButton = document.querySelector('.buy-button');

buyButton.addEventListener('click', async () => {
    const stripe = Stripe('pk_test_51RMW68FqQ4tjcML5LbP8eci8KhXt4WmS2NF9WjM94ictPWVdq2jNR01cv6LvB9csrYdmNzeoNawsuBZ1KTPIzKhW00ldLzuDmm');

    const urlParams = new URLSearchParams(window.location.search);
    const serviceId = parseInt(urlParams.get('id'), 10);
    const serviceName = buyButton.dataset.name;
    const servicePrice = parseFloat(buyButton.dataset.price);


    if (!serviceId) {
        alert("Missing service ID in URL!");
        return;
    }

    const res = await fetch('/../api/stripe/checkout.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            serviceName: serviceName,
            servicePrice: servicePrice,
            serviceId: serviceId
        })
    });

    const data = await res.json();

    if (data.id) {
        stripe.redirectToCheckout({ sessionId: data.id });
    } else {
        alert(data.error || 'An unknown error occurred.');
    }
});
