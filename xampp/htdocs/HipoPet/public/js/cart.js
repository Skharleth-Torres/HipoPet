class ShoppingCart {
    constructor() {
        this.cart = [];
        this.isDropdownOpen = false;
        this.loadCart();
        this.initEventListeners();
        this.updateCartUI();
    }

    loadCart() {
        const savedCart = localStorage.getItem('hipopet-cart');
        if (savedCart) {
            this.cart = JSON.parse(savedCart);
        }
    }

    saveCart() {
        localStorage.setItem('hipopet-cart', JSON.stringify(this.cart));
        this.updateCartUI();
    }

    initEventListeners() {
        document.getElementById('cart-icon').addEventListener('click', (e) => {
            e.preventDefault();
            this.toggleDropdown();
        });

        document.addEventListener('click', (e) => {
            if (!e.target.closest('.cart-container')) {
                this.closeDropdown();
            }
        });

        document.querySelectorAll('.btn-add-cart').forEach(button => {
            button.addEventListener('click', (e) => {
                const id = e.target.dataset.id;
                const product = e.target.dataset.product;
                const price = parseFloat(e.target.dataset.price);
                this.addToCart(id, product, price);
            });
        });

        document.getElementById('dropdown-checkout-btn').addEventListener('click', () => {
            this.checkout();
        });
    }

    toggleDropdown() {
        const dropdown = document.getElementById('cart-dropdown');
        this.isDropdownOpen = !this.isDropdownOpen;
        
        if (this.isDropdownOpen) {
            dropdown.classList.add('active');
        } else {
            dropdown.classList.remove('active');
        }
    }

    closeDropdown() {
        const dropdown = document.getElementById('cart-dropdown');
        dropdown.classList.remove('active');
        this.isDropdownOpen = false;
    }
    addToCart(id, product, price) {
        const existingItem = this.cart.find(item => item.id === id);
        
        if (existingItem) {
            existingItem.quantity++;
        } else {
            this.cart.push({
                id: id,
                name: product,
                price: price,
                quantity: 1
            });
        }
        
        this.saveCart();
        this.showNotification(`${product} añadido al carrito`);
        
        this.animateCartIcon();
    }

    removeFromCart(productName) {
        this.cart = this.cart.filter(item => item.name !== productName);
        this.saveCart();
        this.showNotification('Producto eliminado del carrito');
    }

    updateQuantity(productName, change) {
        const item = this.cart.find(item => item.name === productName);
        if (item) {
            item.quantity += change;
            if (item.quantity <= 0) {
                this.removeFromCart(productName);
            } else {
                this.saveCart();
            }
        }
    }

    getTotal() {
        return this.cart.reduce((total, item) => total + (item.price * item.quantity), 0);
    }

    getItemCount() {
        return this.cart.reduce((count, item) => count + item.quantity, 0);
    }

    updateCartUI() {
        const itemCount = this.getItemCount();
        const total = this.getTotal();

        document.getElementById('cart-count').textContent = itemCount;
        document.getElementById('dropdown-cart-count').textContent = `${itemCount} ${itemCount === 1 ? 'producto' : 'productos'}`;
        document.getElementById('dropdown-cart-total').textContent = total.toFixed(2);

        const cartItems = document.getElementById('cart-dropdown-items');
        
        if (this.cart.length === 0) {
            cartItems.innerHTML = `
                <div class="empty-dropdown-cart">
                    <div class="empty-dropdown-cart-icon">Shopping Cart</div>
                    <p>Tu carrito está vacío</p>
                    <p>Añade productos para continuar</p>
                </div>
            `;
        } else {
            cartItems.innerHTML = this.cart.map(item => `
                <div class="dropdown-cart-item">
                    <div class="dropdown-cart-item-info">
                        <div class="dropdown-cart-item-name">${item.name}</div>
                        <div class="dropdown-cart-item-price">Total: ${(item.price * item.quantity).toFixed(2)}</div>
                    </div>
                    <div class="dropdown-cart-item-quantity">
                        <button class="dropdown-quantity-btn" onclick="cart.updateQuantity('${item.name}', -1)">-</button>
                        <span class="dropdown-quantity">${item.quantity}</span>
                        <button class="dropdown-quantity-btn" onclick="cart.updateQuantity('${item.name}', 1)">+</button>
                    </div>
                </div>
            `).join('');
        }
    }

    animateCartIcon() {
        const cartIcon = document.getElementById('cart-icon');
        cartIcon.style.transform = 'scale(1.2)';
        setTimeout(() => {
            cartIcon.style.transform = 'scale(1)';
        }, 200);
    }

    showNotification(message) {
        const existingNotification = document.querySelector('.cart-notification');
        if (existingNotification) {
            existingNotification.remove();
        }

        const notification = document.createElement('div');
        notification.className = 'cart-notification';
        notification.textContent = message;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.classList.add('show');
        }, 100);
        
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 300);
        }, 3000);
    }

checkout() {
    if (this.cart.length === 0) {
        this.showNotification('Tu carrito está vacío');
        return;
    }

    const total = this.getTotal();
    const summary = document.getElementById('checkout-summary');

   summary.innerHTML = `
        <div class="summary-box">
            <h3>Resumen del pedido</h3>

            <div class="summary-items">
                ${this.cart.map(item => `
                    <div class="summary-item">
                        <div>
                            <strong>${item.name}</strong>
                            <span>Cantidad: ${item.quantity}</span>
                        </div>
                        <p>€${(item.price * item.quantity).toFixed(2)}</p>
                    </div>
                `).join('')}
            </div>

            <div class="summary-total">
                <span>Total</span>
                <strong>€${total.toFixed(2)}</strong>
            </div>
        </div>
    `;
    document.getElementById('checkout-modal').style.display = 'block';
}




    clearCart() {
        this.cart = [];
        this.saveCart();
        this.showNotification('Carrito vaciado');
    }
}
    

document.addEventListener('DOMContentLoaded', () => {
    window.cart = new ShoppingCart();

    const successMsg = document.querySelector(".success-msg");

    if (successMsg) {
        setTimeout(() => {
            successMsg.style.opacity = "0";

            setTimeout(() => {
                successMsg.style.display = "none";
            }, 500);
        }, 3000);
    }

    document.querySelectorAll("a, button").forEach(el => {
        el.addEventListener("click", () => {
            const msg = document.querySelector(".success-msg");
            if (msg) {
                msg.style.display = "none";
            }
        });
    });
});

document.getElementById('cart-dropdown').addEventListener('click', (e) => {
    e.stopPropagation();
});

const modal = document.getElementById("product-modal");
const closeBtn = document.querySelector(".close-btn");

document.querySelectorAll(".btn-details").forEach(btn => {
    btn.addEventListener("click", (e) => {
        e.preventDefault();

        document.getElementById("modal-title").textContent = btn.dataset.name;
        document.getElementById("modal-desc").textContent = btn.dataset.desc;
        document.getElementById("modal-price").textContent = btn.dataset.price;
        document.getElementById("modal-category").textContent = btn.dataset.category;
        document.getElementById("modal-ideal").textContent = btn.dataset.ideal;

        const modalCartBtn = document.querySelector(".modal-cart-btn");
        modalCartBtn.dataset.product = btn.dataset.name;
        modalCartBtn.dataset.price = btn.dataset.price;
        /* añandir*/
        modalCartBtn.dataset.id = btn.dataset.id;

        modal.style.display = "block";
    });
});

document.querySelector(".modal-cart-btn").addEventListener("click", () => {
    const modalCartBtn = document.querySelector(".modal-cart-btn");

    const product = modalCartBtn.dataset.product;
    const price = parseFloat(modalCartBtn.dataset.price);

    if (product && price) {
        const id = modalCartBtn.dataset.id;
        cart.addToCart(id, product, price);
        modal.style.display = "none";
    }
});


closeBtn.onclick = () => {
    modal.style.display = "none";
};

window.onclick = (e) => {
    if (e.target === modal) {
        modal.style.display = "none";
    }
};

/*  prueba  */

const checkoutModal = document.getElementById('checkout-modal');
const checkoutClose = document.querySelector('.checkout-close');

if (checkoutClose && checkoutModal) {
    checkoutClose.addEventListener('click', () => {
        checkoutModal.style.display = 'none';
    });

    window.addEventListener('click', (e) => {
        if (e.target === checkoutModal) {
            checkoutModal.style.display = 'none';
        }
    });
}

document.getElementById('confirm-checkout-btn').addEventListener('click', () => {
    const payment = document.querySelector('input[name="payment"]:checked').value;

    fetch('controllers/guardar_pedido.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            productos: cart.cart,
            total: cart.getTotal(),
            metodo_pago: payment
        })
    })
    .then(res => res.text())
    .then(text => {
        console.log("Respuesta PHP:", text);

        const data = JSON.parse(text);

        if (data.status === "ok") {
            cart.showNotification('Pedido guardado correctamente');
            cart.cart = [];
            cart.saveCart();
            cart.closeDropdown();
            document.getElementById('checkout-modal').style.display = 'none';
        } else {
            cart.showNotification('Error: ' + data.message);
        }
    })
    .catch(err => {
        console.error("Error fetch:", err);
        cart.showNotification('Error al guardar el pedido');
    });
});