document.addEventListener('DOMContentLoaded', () => {
    const deliveryMethods = document.querySelectorAll(
        'input[name="delivery_method"]'
    );

    const addressField = document.querySelector(
        '#delivery-address-field'
    );

    const addressInput = document.querySelector(
        '#delivery_address'
    );

    if (!deliveryMethods.length || !addressField || !addressInput) {
        return;
    }

    const updateDeliveryAddress = () => {
        const selectedMethod = document.querySelector(
            'input[name="delivery_method"]:checked'
        );

        const isCourier = selectedMethod?.value === 'courier';

        addressField.hidden = !isCourier;

        addressInput.required = isCourier;

        if (!isCourier) {
            addressInput.value = '';
        }
    };

    deliveryMethods.forEach((method) => {
        method.addEventListener(
            'change',
            updateDeliveryAddress
        );
    });

    updateDeliveryAddress();
});