document.addEventListener('DOMContentLoaded', () => {
    const copyButton = document.querySelector(
        '.order-success__copy'
    );

    if (!copyButton) {
        return;
    }

    copyButton.addEventListener('click', async () => {
        const orderNumber = copyButton.dataset.orderNumber;

        if (!orderNumber) {
            return;
        }

        try {
            await navigator.clipboard.writeText(orderNumber);

            copyButton.classList.add('is-copied');

            copyButton.innerHTML = `
                <i class="bi bi-check-lg"></i>
            `;

            copyButton.setAttribute(
                'aria-label',
                'Номер заказа скопирован'
            );

            setTimeout(() => {
                copyButton.classList.remove('is-copied');

                copyButton.innerHTML = `
                    <i class="bi bi-copy"></i>
                `;

                copyButton.setAttribute(
                    'aria-label',
                    'Скопировать номер заказа'
                );
            }, 2000);
        } catch (error) {
            console.error(
                'Не удалось скопировать номер заказа:',
                error
            );
        }
    });
});