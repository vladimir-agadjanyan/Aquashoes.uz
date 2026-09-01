document.addEventListener('DOMContentLoaded', () => {

    /*
     * =========================================================
     * Галерея
     * =========================================================
     */

    const gallery = document.getElementById('product-gallery');
    const mainMedia = document.getElementById('product-main-media');
    const thumbnails = document.querySelectorAll('.product-gallery__thumb');
    const galleryTabs = document.querySelectorAll('.product-gallery__tab');
    const zoomButton = document.getElementById('product-gallery-zoom');

    function showMedia(thumbnail) {
        if (!mainMedia) {
            return;
        }

        const type = thumbnail.dataset.galleryType;
        const src = thumbnail.dataset.mediaSrc;

        if (!type || !src) {
            return;
        }

        thumbnails.forEach((item) => {
            item.classList.remove('is-active');
        });

        thumbnail.classList.add('is-active');

        if (type === 'image') {
            mainMedia.innerHTML = `
                <img
                    id="product-main-image"
                    src="${src}"
                    alt="Товар"
                >
            `;

            if (zoomButton) {
                zoomButton.hidden = false;
            }

            return;
        }

        const videoType = thumbnail.dataset.videoType || 'video/mp4';

        mainMedia.innerHTML = `
            <video
                id="product-main-video"
                controls
                playsinline
                preload="metadata"
            >
                <source
                    src="${src}"
                    type="${videoType}"
                >
                Ваш браузер не поддерживает видео.
            </video>
        `;

        if (zoomButton) {
            zoomButton.hidden = true;
        }
    }

    function switchGalleryTab(type) {
        galleryTabs.forEach((tab) => {
            tab.classList.toggle(
                'is-active',
                tab.dataset.galleryTab === type
            );
        });

        thumbnails.forEach((thumbnail) => {
            thumbnail.hidden = thumbnail.dataset.galleryType !== type;
        });

        const activeThumbnail = Array.from(thumbnails).find(
            (thumbnail) =>
                thumbnail.dataset.galleryType === type
                && thumbnail.classList.contains('is-active')
        );

        const firstThumbnail = activeThumbnail || Array.from(thumbnails).find(
            (thumbnail) => thumbnail.dataset.galleryType === type
        );

        if (firstThumbnail) {
            showMedia(firstThumbnail);
        }
    }

    thumbnails.forEach((thumbnail) => {
        thumbnail.addEventListener('click', () => {
            showMedia(thumbnail);
        });
    });

    galleryTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const type = tab.dataset.galleryTab;

            if (!type) {
                return;
            }

            switchGalleryTab(type);
        });
    });

    if (gallery) {
        const activeTab = gallery.querySelector('.product-gallery__tab.is-active');

        if (activeTab) {
            switchGalleryTab(activeTab.dataset.galleryTab);
        }
    }


    /*
     * =========================================================
     * Bootstrap Modal
     * =========================================================
     */

    const modalImage = document.getElementById('product-modal-image');
    const imageModal = document.getElementById('productImageModal');

    imageModal?.addEventListener('show.bs.modal', () => {
        const mainImage = document.getElementById('product-main-image');

        if (!mainImage || !modalImage) {
            return;
        }

        modalImage.src = mainImage.src;
        modalImage.alt = mainImage.alt;
    });


    /*
     * =========================================================
     * Цвета и размеры
     * =========================================================
     */

    const colorButtons = document.querySelectorAll('.product-color');
    const sizeButtons = document.querySelectorAll('.product-size');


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
            const maxQuantity = item.dataset.maxQuantity
                ? Number(item.dataset.maxQuantity)
                : null;

            const isAvailable =
                quantity >= minQuantity
                && (maxQuantity === null || quantity <= maxQuantity);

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

        if (selectedVariant.id) {
            quantities.set(selectedVariant.id, quantity);
        }

        if (quantityValue) {
            quantityValue.textContent = quantity;
        }

        updatePrice();
    };


    /*
     * =========================================================
     * Уменьшить количество
     * =========================================================
     */

    quantityMinus?.addEventListener('click', () => {
        if (quantity <= 1) {
            return;
        }

        updateQuantity(quantity - 1);
    });


    /*
     * =========================================================
     * Увеличить количество
     * =========================================================
     */

    quantityPlus?.addEventListener('click', () => {
        if (!selectedVariant.id) {
            return;
        }

        if (quantity >= selectedVariant.stock) {
            return;
        }

        updateQuantity(quantity + 1);
    });


    /*
     * =========================================================
     * Фильтрация размеров по цвету
     * =========================================================
     */

    const updateSizesByColor = (colorId) => {
        sizeButtons.forEach((sizeButton) => {
            sizeButton.hidden = sizeButton.dataset.colorId !== colorId;
        });
    };


    /*
     * =========================================================
     * Выбор цвета
     * =========================================================
     */

    colorButtons.forEach((colorButton) => {
        colorButton.addEventListener('click', () => {
            const colorId = colorButton.dataset.colorId;

            colorButtons.forEach((button) => {
                button.classList.remove('is-active');
            });

            colorButton.classList.add('is-active');

            sizeButtons.forEach((button) => {
                button.classList.remove('is-active');
            });

            selectedVariant.id = null;
            selectedVariant.stock = 0;

            updateQuantity(1);
            updateSizesByColor(colorId);
        });
    });


    /*
     * =========================================================
     * Выбор размера
     * =========================================================
     */

    sizeButtons.forEach((sizeButton) => {
        sizeButton.addEventListener('click', () => {
            if (sizeButton.hidden) {
                return;
            }

            sizeButtons.forEach((button) => {
                button.classList.remove('is-active');
            });

            sizeButton.classList.add('is-active');

            selectedVariant.id = Number(sizeButton.dataset.variantId);
            selectedVariant.stock = Number(sizeButton.dataset.stock);

            const savedQuantity =
                quantities.get(selectedVariant.id) ?? 1;

            updateQuantity(
                Math.min(
                    savedQuantity,
                    selectedVariant.stock
                )
            );

            console.log('Выбранный variant:', selectedVariant);
        });
    });


    /*
     * =========================================================
     * Первый цвет активен при загрузке
     * =========================================================
     */

    const activeColor = document.querySelector('.product-color.is-active');

    if (activeColor) {
        updateSizesByColor(activeColor.dataset.colorId);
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

    const detailTabs = document.querySelectorAll('.product-details__tab');
    const detailPanels = document.querySelectorAll('.product-details__panel');

    detailTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const target = tab.dataset.tab;

            if (!target) {
                return;
            }

            const activePanel = document.querySelector(
                `.product-details__panel[data-panel="${target}"]`
            );

            if (!activePanel) {
                return;
            }

            detailTabs.forEach((item) => {
                item.classList.remove('is-active');
            });

            detailPanels.forEach((panel) => {
                panel.hidden = true;
                panel.classList.remove('is-active');
            });

            tab.classList.add('is-active');
            activePanel.hidden = false;
            activePanel.classList.add('is-active');
        });
    });

});