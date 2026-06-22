const observerOptions = {
    threshold: 0.1,
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        if (entry.isIntersecting) {
            entry.target.classList.add('active');
        }
    });
}, observerOptions);

document.querySelectorAll('.reveal').forEach((el) => observer.observe(el));

window.addEventListener('scroll', () => {
    const header = document.querySelector('header');

    if (! header) {
        return;
    }

    if (window.scrollY > 50) {
        header.classList.add('py-2', 'shadow-lg');
        header.classList.remove('h-20');
    } else {
        header.classList.remove('py-2', 'shadow-lg');
        header.classList.add('h-20');
    }
});

document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener('click', function (event) {
        const target = document.querySelector(this.getAttribute('href'));

        if (! target) {
            return;
        }

        event.preventDefault();
        target.scrollIntoView({ behavior: 'smooth' });
    });
});

const cartKey = 'warung_makan_cart';
const cartToggle = document.querySelector('#cart-toggle');
const cartDrawer = document.querySelector('#cart-drawer');
const cartClose = document.querySelector('#cart-close');
const cartCount = document.querySelector('#cart-count');
const cartItemsList = document.querySelector('#cart-items');
const cartTotal = document.querySelector('#cart-total');
const cartMessage = document.querySelector('#cart-message');
const checkoutButtons = document.querySelectorAll('.checkout-button, #cart-checkout');
const checkoutModal = document.querySelector('#checkout-modal');
const checkoutCancel = document.querySelector('#checkout-cancel');
const checkoutClose = document.querySelector('#checkout-close');
const checkoutConfirm = document.querySelector('#checkout-confirm');
const checkoutSummary = document.querySelector('#checkout-summary');
const checkoutTotal = document.querySelector('#checkout-total');
const orderConfirmationModal = document.querySelector('#order-confirmation-modal');
const orderConfirmationId = document.querySelector('#order-confirmation-id');
const orderConfirmationItems = document.querySelector('#order-confirmation-items');
const orderConfirmationTotal = document.querySelector('#order-confirmation-total');
const orderRefCode = document.querySelector('#order-ref-code');
const orderBarcodeContainer = document.querySelector('#order-barcode-container');
const orderBarcodeImg = document.querySelector('#order-barcode-img');
const orderConfirmationClose = document.querySelectorAll('#order-confirmation-close, #order-confirmation-close-2');
const orderConfirmationCopy = document.querySelector('#order-confirmation-copy');
const removeConfirmModal = document.querySelector('#remove-confirm-modal');
const confirmRemoveButton = document.querySelector('#confirm-remove');
const cancelRemoveButton = document.querySelector('#cancel-remove');
let cart = loadCart();
let removeTargetId = null;

function loadCart() {
    try {
        const stored = localStorage.getItem(cartKey);
        return stored ? JSON.parse(stored) : [];
    } catch (error) {
        console.warn('Failed to load cart from storage.', error);
        return [];
    }
}

async function removeUnavailableItems() {
    try {
        const resp = await fetch('/menu/available/ids');
        const availableIds = await resp.json();
        const before = cart.length;
        cart = cart.filter(item => availableIds.includes(item.id));
        if (cart.length !== before) {
            saveCart();
            updateCartUI();
        }
    } catch {}
}

function saveCart() {
    try {
        localStorage.setItem(cartKey, JSON.stringify(cart));
    } catch (error) {
        console.warn('Failed to save cart.', error);
    }
}

function getCartCount() {
    return cart.reduce((sum, item) => sum + item.quantity, 0);
}

function getCartTotal() {
    return cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
}

function formatRupiah(amount) {
    return `Rp ${amount.toLocaleString('id-ID')}`;
}

function updateCartUI() {
    if (!cartCount || !cartItemsList || !cartTotal) {
        return;
    }

    cartCount.textContent = getCartCount();
    cartItemsList.innerHTML = '';

    if (cart.length === 0) {
        cartItemsList.innerHTML = '<li class="text-on-surface-variant">Keranjang kosong.</li>';
    } else {
        cart.forEach((item) => {
            const li = document.createElement('li');
            li.className = 'cart-item-card rounded-3xl p-4 bg-surface-container-lowest border border-outline-variant/20';
            li.innerHTML = `
                <div class="flex items-center justify-between gap-3 mb-4">
                    <div class="min-w-0">
                        <div class="font-label-bold text-sm text-on-surface">${item.name}</div>
                        <div class="text-sm text-on-surface-variant mt-1">${formatRupiah(item.price)}</div>
                    </div>
                    <button class="remove-item text-on-surface-variant hover:text-error" data-id="${item.id}" aria-label="Remove">🗑️</button>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <button class="qty-decrease rounded-full border px-3 py-2" data-id="${item.id}">−</button>
                        <div class="qty-value px-4 py-2 rounded-full bg-surface-container text-on-surface">${item.quantity}</div>
                        <button class="qty-increase rounded-full border px-3 py-2" data-id="${item.id}">+</button>
                    </div>
                    <div class="font-label-bold text-on-surface">${formatRupiah(item.price * item.quantity)}</div>
                </div>
            `;

            cartItemsList.appendChild(li);
        });

        // attach qty and remove handlers
        cartItemsList.querySelectorAll('.qty-increase').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                const id = e.currentTarget.dataset.id;
                changeQuantity(id, 1);
            });
        });

        cartItemsList.querySelectorAll('.qty-decrease').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                const id = e.currentTarget.dataset.id;
                changeQuantity(id, -1);
            });
        });

        cartItemsList.querySelectorAll('.remove-item').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                const id = e.currentTarget.dataset.id;
                showRemoveConfirm(id);
            });
        });
    }

    cartTotal.textContent = formatRupiah(getCartTotal());

    // Update WhatsApp link with order summary
    const wa = document.querySelector('#cart-whatsapp');
    if (wa) {
        if (cart.length === 0) {
            wa.setAttribute('href', '#');
            wa.classList.add('opacity-60', 'pointer-events-none');
        } else {
            const lines = cart.map(i => `${i.quantity}x ${i.name} - ${formatRupiah(i.price * i.quantity)}`);
            const total = formatRupiah(getCartTotal());
            const msg = `Pesanan:%0A${lines.join('%0A')}%0ATotal: ${total}`;
            const PHONE = wa.dataset.whatsappPhone || '6285798032270';
            wa.setAttribute('href', `https://wa.me/${PHONE}?text=${encodeURIComponent(msg)}`);
            wa.classList.remove('opacity-60', 'pointer-events-none');
        }
    }
}

function addToCart(item) {
    const existing = cart.find((cartItem) => cartItem.id === item.id);

    if (existing) {
        existing.quantity += 1;
    } else {
        cart.push({ ...item, quantity: 1 });
    }

    saveCart();
    updateCartUI();
}

function showCartMessage(text) {
    if (!cartMessage) {
        return;
    }

    cartMessage.textContent = text;
    cartMessage.classList.remove('hidden');
    cartMessage.classList.add('opacity-100');

    clearTimeout(showCartMessage.timeout);
    showCartMessage.timeout = setTimeout(() => {
        cartMessage.classList.add('hidden');
    }, 1800);
}

// Toast utility with optional action button
const siteToast = document.querySelector('#site-toast');
const siteToastText = document.querySelector('#site-toast-text');
const siteToastAction = document.querySelector('#site-toast-action');
const siteToastClose = document.querySelector('#site-toast-close');

function hideSiteToast() {
    if (!siteToast) return;
    siteToast.classList.add('hidden');
    siteToastAction.classList.add('hidden');
}

function showSiteToast(text, actionLabel = null, action = null, timeout = 3000, actionParam = null) {
    if (!siteToast) return;
    siteToastText.textContent = text;

    if (actionLabel && action) {
        siteToastAction.textContent = actionLabel;
        siteToastAction.classList.remove('hidden');
        siteToastAction.onclick = (e) => {
            e.preventDefault();
            if (action === 'view-cart') {
                openCartDrawer();
            } else if (action === 'checkout') {
                openCheckoutModal();
            } else if (action === 'copy-order') {
                if (actionParam) {
                    navigator.clipboard?.writeText(String(actionParam)).then(() => {
                        siteToastText.textContent = 'ID pesanan disalin ke clipboard';
                        setTimeout(() => hideSiteToast(), 1500);
                    }).catch(() => {
                        siteToastText.textContent = 'Gagal menyalin ID';
                    });
                }
            }
            hideSiteToast();
        };
    } else {
        siteToastAction.classList.add('hidden');
        siteToastAction.onclick = null;
    }

    siteToast.classList.remove('hidden');

    clearTimeout(showSiteToast._timeout);
    showSiteToast._timeout = setTimeout(() => hideSiteToast(), timeout);
}

if (siteToastClose) {
    siteToastClose.addEventListener('click', hideSiteToast);
}

function toggleCartDrawer() {
    if (!cartDrawer) {
        return;
    }

    cartDrawer.classList.toggle('hidden');
}

function openCartDrawer() {
    if (!cartDrawer) return;
    removeUnavailableItems();
    updateCartUI();
    cartDrawer.classList.remove('hidden');
}

function clearCart() {
    cart = [];
    saveCart();
    updateCartUI();
}

function changeQuantity(id, delta) {
    const item = cart.find((i) => i.id === id);
    if (!item) return;
    item.quantity = Math.max(0, item.quantity + delta);
    if (item.quantity === 0) {
        cart = cart.filter((i) => i.id !== id);
    }
    saveCart();
    updateCartUI();
}

function removeItem(id) {
    cart = cart.filter((i) => i.id !== id);
    saveCart();
    updateCartUI();
}

function showRemoveConfirm(id) {
    removeTargetId = id;
    if (!removeConfirmModal) {
        removeItem(id);
        return;
    }
    removeConfirmModal.classList.remove('hidden');
}

function hideRemoveConfirm() {
    if (!removeConfirmModal) {
        return;
    }
    removeTargetId = null;
    removeConfirmModal.classList.add('hidden');
}

function confirmRemove() {
    if (!removeTargetId) {
        hideRemoveConfirm();
        return;
    }
    removeItem(removeTargetId);
    hideRemoveConfirm();
    showSiteToast('Item dihapus dari keranjang.');
}

if (confirmRemoveButton) {
    confirmRemoveButton.addEventListener('click', confirmRemove);
}

if (cancelRemoveButton) {
    cancelRemoveButton.addEventListener('click', hideRemoveConfirm);
}

function renderCheckoutSummary() {
    if (!checkoutSummary || !checkoutTotal) {
        return;
    }

    checkoutSummary.innerHTML = '';
    if (cart.length === 0) {
        checkoutSummary.innerHTML = '<p class="text-on-surface-variant">Tidak ada item di keranjang.</p>';
        checkoutTotal.textContent = formatRupiah(0);
        return;
    }

    cart.forEach((item) => {
        const line = document.createElement('div');
        line.className = 'flex items-center justify-between gap-4';
        line.innerHTML = `
            <div>
                <div class="font-label-bold">${item.name}</div>
                <div class="text-sm text-on-surface-variant">${item.quantity} × ${formatRupiah(item.price)}</div>
            </div>
            <div class="font-label-bold">${formatRupiah(item.price * item.quantity)}</div>
        `;
        checkoutSummary.appendChild(line);
    });

    checkoutTotal.textContent = formatRupiah(getCartTotal());
}

function openCheckoutModal() {
    if (!checkoutModal) {
        return;
    }

    renderCheckoutSummary();
    checkoutModal.classList.remove('hidden');
}

function closeCheckoutModal() {
    if (!checkoutModal) {
        return;
    }

    checkoutModal.classList.add('hidden');
}

if (cartToggle) {
    cartToggle.addEventListener('click', () => {
        updateCartUI();
        toggleCartDrawer();
    });
}

if (cartClose) {
    cartClose.addEventListener('click', () => {
        if (cartDrawer) {
            cartDrawer.classList.add('hidden');
        }
    });
}

checkoutButtons.forEach((button) => {
    button.addEventListener('click', () => {
        if (cart.length === 0) {
            showCartMessage('Keranjang kosong. Tambahkan item terlebih dahulu.');
            return;
        }

        openCheckoutModal();
    });
});

if (checkoutCancel) {
    checkoutCancel.addEventListener('click', () => closeCheckoutModal());
}

if (checkoutClose) {
    checkoutClose.addEventListener('click', () => closeCheckoutModal());
}

if (checkoutConfirm) {
    checkoutConfirm.addEventListener('click', async () => {
        // send order to server
        try {
            const tokenEl = document.querySelector('meta[name="csrf-token"]');
            const csrf = tokenEl ? tokenEl.getAttribute('content') : '';

            const resp = await fetch('/checkout', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ items: cart, total: getCartTotal() })
            });

            const json = await resp.json();

            if (resp.ok && json.success) {
                clearCart();
                closeCheckoutModal();
                if (cartDrawer) cartDrawer.classList.add('hidden');
                        showSiteToast('Pesanan berhasil #' + (json.order_id || ''), 'Salin ID', 'copy-order', 6000, json.order_id);
                        // Show confirmation modal with order details
                        const order = json.order || { id: json.order_id, items: cart, total: getCartTotal() };
                        showOrderConfirmation(order, json.reference_code, json.barcode_url);
            } else if (resp.status === 409 && json.unavailable_items) {
                showSiteToast(json.message || 'Item tidak tersedia');
                removeUnavailableItems();
            } else {
                showCartMessage(json.message || 'Gagal memproses pesanan.');
            }
        } catch (err) {
            console.error(err);
            showCartMessage('Gagal menghubungi server.');
        }
    });
}

function showOrderConfirmation(order, refCode, barcodeUrl) {
    if (!orderConfirmationModal) return;
    orderConfirmationId.textContent = '#' + (order.id || order.order_id || '');
    if (orderRefCode) {
        orderRefCode.textContent = refCode || '-';
    }
    if (orderBarcodeContainer && orderBarcodeImg) {
        if (barcodeUrl) {
            orderBarcodeImg.src = barcodeUrl;
            orderBarcodeImg.alt = refCode || 'Barcode';
            orderBarcodeContainer.classList.remove('hidden');
        } else {
            orderBarcodeContainer.classList.add('hidden');
        }
    }
    orderConfirmationItems.innerHTML = '';
    const items = order.items || order.order_items || [];
    if (items.length === 0) {
        // fallback: if items aren't provided, show empty message
        orderConfirmationItems.innerHTML = '<p class="text-on-surface-variant">Tidak ada item.</p>';
    } else {
        items.forEach((it) => {
            const div = document.createElement('div');
            div.className = 'flex items-center justify-between gap-4';
            const name = it.name || it.title || '';
            const qty = it.quantity || it.qty || 1;
            const price = it.price || 0;
            div.innerHTML = `
                <div>
                    <div class="font-label-bold">${name}</div>
                    <div class="text-sm text-on-surface-variant">${qty} × ${formatRupiah(price)}</div>
                </div>
                <div class="font-label-bold">${formatRupiah(price * qty)}</div>
            `;
            orderConfirmationItems.appendChild(div);
        });
    }
    orderConfirmationTotal.textContent = formatRupiah(order.total || getCartTotal());
    orderConfirmationModal.classList.remove('hidden');
}

if (orderConfirmationClose && orderConfirmationClose.length) {
    orderConfirmationClose.forEach((btn) => btn.addEventListener('click', () => orderConfirmationModal.classList.add('hidden')));
}

if (orderConfirmationCopy) {
    orderConfirmationCopy.addEventListener('click', () => {
        const id = orderConfirmationId.textContent.replace('#','');
        navigator.clipboard?.writeText(id).then(() => {
            showSiteToast('ID pesanan disalin ke clipboard');
        }).catch(() => showSiteToast('Gagal menyalin ID'));
    });
}

document.querySelectorAll('.add-to-cart').forEach((button) => {
    button.addEventListener('click', (event) => {
        const target = event.currentTarget;
        const itemId = target.dataset.id;
        const itemName = target.dataset.name;
        const price = Number(target.dataset.price || 0);

        if (!itemId || !itemName || !price) {
            return;
        }

        addToCart({ id: itemId, name: itemName, price });
        showSiteToast(`${itemName} ditambahkan ke keranjang.`, 'Lihat Keranjang', 'view-cart', 4000);
    });
});

function initDescToggles() {
    document.querySelectorAll('.desc-container').forEach((container) => {
        const text = container.querySelector('.desc-text');
        const toggle = container.querySelector('.desc-toggle');
        if (!text || !toggle) return;
        if (text.scrollHeight > text.clientHeight) {
            toggle.classList.remove('hidden');
        }
        toggle.addEventListener('click', () => {
            const expanded = text.classList.toggle('expanded');
            toggle.textContent = expanded ? 'less' : 'more';
        });
    });
}
initDescToggles();
updateCartUI();
removeUnavailableItems();

// Order Now buttons: if cart has items open drawer, otherwise scroll to menu
document.querySelectorAll('.order-now').forEach((btn) => {
    btn.addEventListener('click', (e) => {
        e.preventDefault();

        if (getCartCount() > 0) {
            openCartDrawer();
        } else {
            const menu = document.querySelector('#menu');
            if (menu) menu.scrollIntoView({ behavior: 'smooth' });
        }
    });
});
