document.addEventListener('DOMContentLoaded', () => {

    /*
     * =========================================================
     * Toast уведомление
     * =========================================================
     */

    const toast = document.getElementById('toast-notification');

    if (toast) {
        setTimeout(() => {
            toast.classList.add('is-hidden');
        }, 6000);
    }

    /*
     * =========================================================
     * Галерея
     * =========================================================
     */
    const mainImage = document.getElementById('product-main-image');
    const thumbnails = document.querySelectorAll('.product-gallery__thumb');

    thumbnails.forEach((thumb) => {
        thumb.addEventListener('click', () => {
            if (!mainImage) {
                return;
            }

            mainImage.src = thumb.dataset.image;

            thumbnails.forEach((item) => {
                item.classList.remove('is-active');
            });

            thumb.classList.add('is-active');

        });
    });

    /*
     * =========================================================
     * Bootstrap Modal
     * =========================================================
     */
    const modalImage = document.getElementById('product-modal-image');
    const imageModal = document.getElementById('productImageModal');

    imageModal?.addEventListener(
        'show.bs.modal',
        () => {

            if (!mainImage || !modalImage) {
                return;
            }

            modalImage.src = mainImage.src;

        }
    );

    /*
     * =========================================================
     * Цвета и размеры
     * =========================================================
     */
    const colorButtons = document.querySelectorAll('.product-color');
    const sizeButtons = document.querySelectorAll('.product-size');
    const selectedColorName = document.getElementById('selected-color-name');

    /*
     * =========================================================
     * Поля формы корзины
     * =========================================================
     */
    const variantInput = document.getElementById('product-variant-id');
    const quantityInput = document.getElementById('product-quantity-input');

    /*
     * =========================================================
     * Выбранный вариант товара
     * =========================================================
     */
    const selectedVariant = {
        id: null,
        stock: 0,
    };

    /*
     * =========================================================
     * Количество
     * =========================================================
     */
    const quantityMinus = document.getElementById('product-quantity-minus');
    const quantityPlus = document.getElementById('product-quantity-plus');
    const quantityValue = document.getElementById('product-quantity-value');

    /*
     * =========================================================
     * Цены по количеству
     * =========================================================
     */
    const currentPriceElement = document.getElementById('product-current-price');
    const priceItems = document.querySelectorAll('.product-price-grid__item');
    let quantity = 1;

    /*
     * =========================================================
     * Форматирование цены
     * =========================================================
     */
    const formatPrice = (price) => {

        return new Intl.NumberFormat('ru-RU')
            .format(price)
            .replace(/\u00A0/g, ' ');

    };

    /*
     * =========================================================
     * Обновление цены
     * =========================================================
     */
    const updatePrice = () => {

        if (!priceItems.length || !currentPriceElement) {
            return;
        }

        let selectedPriceItem = null;

        priceItems.forEach((item) => {
            const minQuantity = Number(item.dataset.minQuantity);
            const maxQuantity = item.dataset.maxQuantity ? Number(item.dataset.maxQuantity) : null;
            const isAvailable = quantity >= minQuantity  && (maxQuantity === null || quantity <= maxQuantity);
            item.classList.toggle('is-active', isAvailable);

            if (isAvailable) {
                selectedPriceItem = item;
            }
        });


        if (!selectedPriceItem) {
            return;
        }

        const price = Number(selectedPriceItem.dataset.price);
        currentPriceElement.textContent = `${formatPrice(price)} сум`;

    };

    /*
     * =========================================================
     * Количество для каждого варианта
     *
     * variant.id => quantity
     *
     * Например:
     *
     * 1 => 2
     * 2 => 3
     * 3 => 1
     * =========================================================
     */

    const quantities = new Map();


    /*
     * =========================================================
     * Обновление количества
     * =========================================================
     */
    const updateQuantity = (value) => {

        quantity = value;


        /*
         * Сохраняем количество выбранного варианта
         */
        if (selectedVariant.id) {
            quantities.set(
                selectedVariant.id,
                quantity
            );
        }

        /*
         * Обновляем число на странице
         */
        if (quantityValue) {
            quantityValue.textContent = quantity;
        }

        /*
         * Обновляем hidden input формы
         */
        if (quantityInput) {
            quantityInput.value = quantity;
        }

        /*
         * Обновляем цену в зависимости от количества
         */

        updatePrice();

    };


    /*
     * =========================================================
     * Уменьшить количество
     * =========================================================
     */
    quantityMinus?.addEventListener(
        'click',
        () => {

            if (quantity <= 1) {
                return;
            }

            updateQuantity(quantity - 1);

        }
    );


    /*
     * =========================================================
     * Увеличить количество
     * =========================================================
     */
    quantityPlus?.addEventListener(
        'click',
        () => {

            /*
             * Вариант товара ещё не выбран
             */

            if (!selectedVariant.id) {
                return;
            }


            /*
             * Больше остатка заказать нельзя
             */

            if (quantity >= selectedVariant.stock) {
                return;
            }


            updateQuantity(quantity + 1);

        }
    );


    /*
     * =========================================================
     * Фильтрация размеров по цвету
     * =========================================================
     */
    const updateSizesByColor = (colorId) => {

        sizeButtons.forEach((sizeButton) => {

            sizeButton.hidden =
                sizeButton.dataset.colorId !== colorId;

        });

    };


    /*
     * =========================================================
     * Выбор цвета
     * =========================================================
     */

    colorButtons.forEach((colorButton) => {

        colorButton.addEventListener(
            'click',
            () => {

                const colorId = colorButton.dataset.colorId;

                if (selectedColorName) {
                    selectedColorName.textContent =
                        colorButton.dataset.colorName;
                }

                /*
                 * Активный цвет
                 */

                colorButtons.forEach((button) => {

                    button.classList.remove(
                        'is-active'
                    );

                });

                colorButton.classList.add(
                    'is-active'
                );


                /*
                 * Сбрасываем активный размер
                 */

                sizeButtons.forEach((button) => {

                    button.classList.remove(
                        'is-active'
                    );

                });


                /*
                 * Сбрасываем выбранный variant
                 */

                selectedVariant.id = null;
                selectedVariant.stock = 0;


                /*
                 * Очищаем выбранный variant
                 * в hidden input формы
                 */

                if (variantInput) {

                    variantInput.value = '';

                }


                /*
                 * Для нового цвета начинаем с 1
                 *
                 * Старые количества других вариантов
                 * при этом НЕ удаляются.
                 */

                updateQuantity(1);


                /*
                 * Показываем размеры выбранного цвета
                 */

                updateSizesByColor(colorId);

            }
        );

    });


    /*
     * =========================================================
     * Выбор размера
     * =========================================================
     */

    sizeButtons.forEach((sizeButton) => {

        sizeButton.addEventListener(
            'click',
            () => {

                /*
                 * Скрытый размер выбрать нельзя
                 */

                if (sizeButton.hidden) {
                    return;
                }


                /*
                 * Активный размер
                 */

                sizeButtons.forEach((button) => {

                    button.classList.remove(
                        'is-active'
                    );

                });

                sizeButton.classList.add(
                    'is-active'
                );


                /*
                 * Получаем variant
                 */

                selectedVariant.id =
                    Number(
                        sizeButton.dataset.variantId
                    );

                selectedVariant.stock =
                    Number(
                        sizeButton.dataset.stock
                    );


                /*
                 * Передаём variant в форму
                 */

                if (variantInput) {

                    variantInput.value =
                        selectedVariant.id;

                }


                /*
                 * Получаем сохранённое количество
                 *
                 * Если пользователь этот вариант
                 * ещё не выбирал — ставим 1.
                 */

                const savedQuantity =
                    quantities.get(
                        selectedVariant.id
                    ) ?? 1;


                /*
                 * Показываем количество
                 */

                updateQuantity(
                    Math.min(
                        savedQuantity,
                        selectedVariant.stock
                    )
                );


                console.log(
                    'Выбранный variant:',
                    selectedVariant
                );

            }
        );

    });


    /*
     * =========================================================
     * Первый цвет активен при загрузке
     * =========================================================
     */

    const activeColor = document.querySelector(
        '.product-color.is-active'
    );


    if (activeColor) {

        updateSizesByColor(
            activeColor.dataset.colorId
        );

    }


    /*
     * =========================================================
     * Инициализация первой цены
     * =========================================================
     */

    updatePrice();


    /*
     * =========================================================
     * Product details tabs
     * =========================================================
     */

    const detailTabs = document.querySelectorAll(
        '.product-details__tab'
    );

    const detailPanels = document.querySelectorAll(
        '.product-details__panel'
    );


    detailTabs.forEach((tab) => {

        tab.addEventListener(
            'click',
            () => {

                const target =
                    tab.dataset.tab;


                if (!target) {
                    return;
                }


                /*
                 * Ищем соответствующую панель
                 */

                const activePanel =
                    document.querySelector(
                        `.product-details__panel[data-panel="${target}"]`
                    );


                if (!activePanel) {
                    return;
                }


                /*
                 * Сбрасываем активную вкладку
                 */

                detailTabs.forEach((item) => {

                    item.classList.remove(
                        'is-active'
                    );

                });


                /*
                 * Скрываем все панели
                 */

                detailPanels.forEach((panel) => {

                    panel.hidden = true;

                    panel.classList.remove(
                        'is-active'
                    );

                });


                /*
                 * Активируем выбранную вкладку
                 */

                tab.classList.add(
                    'is-active'
                );


                /*
                 * Показываем выбранную панель
                 */

                activePanel.hidden = false;

                activePanel.classList.add(
                    'is-active'
                );

            }
        );

    });

});