<?php
session_start();

$nombre = htmlspecialchars($_SESSION['usuario']['nombre'] ?? '', ENT_QUOTES, 'UTF-8');
$loginOk = $_GET['login'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HipoPet - Productos Hipoalergénicos para Mascotas</title>
    <link rel="stylesheet" href="public/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="main-page">
    <nav class="nav-bar">
        <div class="nav-content">
            <div class="logo">HipoPet</div>
            <div class="nav-links">
                <a href="#productos">Productos</a>
                <a href="#nosotros">Quiénes somos</a>
                <a href="#contacto">Contacto</a>
            </div>
            <div class="user-menu">
                <div class="cart-container">
                    <a href="#" class="cart-icon" id="cart-icon">
                        Carrito <span id="cart-count">0</span>
                    </a>
                    <div class="cart-dropdown" id="cart-dropdown">
                        <div class="cart-dropdown-header">
                            Tu Carrito
                            <span id="dropdown-cart-count">0 productos</span>
                        </div>
                        <div class="cart-dropdown-items" id="cart-dropdown-items">
                            <div class="empty-dropdown-cart">
                                <div class="empty-dropdown-cart-icon">Carrito</div>
                                <p>Tu carrito está vacío</p>
                                <p>Añade productos para continuar</p>
                            </div>
                        </div>
                        <div class="cart-dropdown-footer">
                            <div class="dropdown-cart-total">
                                <span>Total:</span>
                                <span class="dropdown-total-price">Total: <span id="dropdown-cart-total">0.00</span></span>
                            </div>
                            <button class="dropdown-checkout-btn" id="dropdown-checkout-btn">Proceder al pago</button>
                        </div>
                    </div>
                </div>
                <?php if (isset($_SESSION['usuario'])): ?>
                    <span class="user-greeting">Hola, <?= $nombre ?></span>
                    <a href="controllers/logout.php" class="btn-logout">Cerrar sesión</a>
                <?php else: ?>
                    <a href="views/login.php" class="btn-login">Iniciar sesión</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <?php if ($loginOk === 'ok'): ?>
        <div class="success-msg">Has iniciado sesión correctamente.</div>
    <?php endif; ?>

    <section class="hero">
        <h1>Bienvenido a HipoPet</h1>
        <p>Productos hipoalergénicos premium para el bienestar de tus mascotas</p>
        <?php if (!isset($_SESSION['usuario'])): ?>
            <a href="views/login.php" class="btn-hero">Comprar ahora</a>
        <?php else: ?>
            <a href="#productos" class="btn-hero">Ver productos</a>
        <?php endif; ?>
    </section>

    <section id="productos" class="products-section">
        <div class="main-container">
            <h2 class="section-title">Productos Hipoalergénicos</h2>
            
            <div class="products-grid">
                <div class="product-card">
                    <!-- <div class="product-image">Cachorros</div> -->
                     <div class="product-image">
                        <img src="public/css/img/productos/comida-cachorros.png" alt="Comida hipoalergénica para cachorros">
                     </div> 
                    <div class="product-content">
                        <span class="product-badge">Para Perros</span>
                        <h3 class="product-title">Comida Hipoalergénica Premium</h3>
                        <div class="product-price">€42.99</div>
                        <p class="product-description">
                            Fórmula especial con proteína de venado y patata dulce, libre de granos comunes que causan alergias. Ideal para perros con piel sensible.
                        </p>
                        <div class="product-buttons">
                            <button class="btn-add-cart"data-id="1" data-product="Comida Hipoalergénica Premium" data-price="42.99">Añadir al carrito</button>
                            <button class="btn-details"
                                data-id="1"
                                data-name="Comida Hipoalergénica Premium"
                                data-desc="Fórmula especial..."
                                data-price="42.99"
                                data-category="Para Perros"
                                data-ideal="Perros con piel sensible">
                                Ver detalles
                            </button>
                        </div>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <img src="public/css/img/productos/snacks-gatos.png" alt="Comida hipoalergénica para cachorros">
                     </div>
                    <div class="product-content">
                        <span class="product-badge">Para Gatos</span>
                        <h3 class="product-title">Snacks Hipoalergénicos</h3>
                        <div class="product-price">€11.99</div>
                        <p class="product-description">
                            Premios hechos con salmón salvaje y calabaza, sin aditivos artificiales. Perfectos para gatos con estómagos sensibles.
                        </p>
                        <div class="product-buttons">
                            <button class="btn-add-cart"data-id="2" data-product="Snacks Hipoalergénicos" data-price="11.99">Añadir al carrito</button>
                            <button class="btn-details"
                                    data-id="2"
                                    data-name="Snacks Hipoalergénicos"
                                    data-desc="Perfectos para gatos con estómagos sensibles"
                                    data-price="11.99"
                                    data-category="Para Gatos"
                                    data-ideal="Gatos con estómagos sensibles">
                                    Ver detalles
                            </button>
                        </div>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <img src="public/css/img/productos/shampoo.png" alt="Comida hipoalergénica para cachorros">
                     </div>
                    <div class="product-content">
                        <span class="product-badge">Unisex</span>
                        <h3 class="product-title">Shampoo Hipoalergénico</h3>
                        <div class="product-price">€17.99</div>
                        <p class="product-description">
                            Limpieza suave con avena y aloe vera, libre de sulfatos y fragancias. Ideal para bañar mascotas con piel irritada.
                        </p>
                        <div class="product-buttons">
                            <button class="btn-add-cart" data-id="3" data-product="Shampoo Hipoalergénico" data-price="17.99">Añadir al carrito</button>
                            <button class="btn-details"
                                data-id="3" 
                                data-name="Shampoo Hipoalergénico"
                                data-desc="Ideal para pieles irritadas "
                                data-price="17.99"
                                data-category="Unisex"
                                data-ideal="Mascotas con piel irritada">
                                Ver detalles
                            </button>
                        </div>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <img src="public/css/img/productos/juguetes.png" alt="Comida hipoalergénica para cachorros">
                     </div>
                    <div class="product-content">
                        <span class="product-badge">Para Perros</span>
                        <h3 class="product-title">Juguetes Masticables Hipoalergénicos</h3>
                        <div class="product-price">€8.99</div>
                        <p class="product-description">
                            Juguetes de goma natural sin látex, seguros para perros con alergias. Ayudan con la higiene dental sin causar irritaciones.
                        </p>
                        <div class="product-buttons">
                            <button class="btn-add-cart" data-id="4" data-product="Juguetes Masticables Hipoalergénicos" data-price="8.99">Añadir al carrito</button>
                            <button class="btn-details"
                                    data-id="4"
                                    data-name="Juguetes Masticables Hipoalergénicos"
                                    data-desc="Ayudan con la higiene dental..."
                                    data-price="8.99"
                                    data-category="Para Perros"
                                    data-ideal="Perros con alergias y cuidado dental">
                                    Ver detalles
                            </button>
                        </div>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <img src="public/css/img/productos/comida-humeda.png" alt="Comida hipoalergénica para cachorros">
                     </div>
                    <div class="product-content">
                        <span class="product-badge">Para Gatos</span>
                        <h3 class="product-title">Comida Húmeda Hipoalergénica</h3>
                        <div class="product-price">€3.99</div>
                        <p class="product-description">
                            Lata de atún y arroz integral, sin conservantes artificiales. Alta palatabilidad para gatos exigentes con alergias alimentarias.
                        </p>
                        <div class="product-buttons">
                            <button class="btn-add-cart" data-id="5" data-product="Comida Húmeda Hipoalergénica" data-price="3.99">Añadir al carrito</button>
                            <button class="btn-details"
                                data-id="5"
                                data-name="Comida Húmeda Hipoalergénica"
                                data-desc="Alta palatabilidad para los más exigentes..."
                                data-price="3.99"
                                data-category="Para Gatos"
                                data-ideal="Gatos con estómagos sensibles">
                                Ver detalles
                            </button>   
                        </div>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <img src="public/css/img/productos/aceite-omega3.png" alt="Comida hipoalergénica para cachorros">
                    </div>
                    <div class="product-content">
                        <span class="product-badge">Unisex</span>
                        <h3 class="product-title">Suplemento Omega-3 Hipoalergénico</h3>
                        <div class="product-price">€22.99</div>
                        <p class="product-description">
                            Aceite de salmón puro para piel y pelaje saludables. Refuerza el sistema inmunológico sin ingredientes alergénicos.
                        </p>
                        <div class="product-buttons">
                            <button class="btn-add-cart"data-id="6" data-product="Suplemento Omega-3 Hipoalergénico" data-price="22.99">Añadir al carrito</button>
                            <button class="btn-details"
                                data-id="6" 
                                data-name="Suplemento Omega-3 Hipoalergénico"
                                data-desc="Refuerza el sistema inmunológico..."
                                data-price="22.99"
                                data-category="Unisex"
                                data-ideal="Mascotas con piel irritada">
                                Ver detalles
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section id="nosotros" class="info-section">
        <div class="info-container">
            <h2>Sobre nosotros</h2>
            <p>
                En <strong>HipoPet</strong> nos especializamos en ofrecer productos hipoalergénicos diseñados para mejorar la calidad de vida de las mascotas con sensibilidad, alergias o necesidades especiales.
            </p>
            <p>
                Sabemos que cada mascota es única, por eso seleccionamos cuidadosamente alimentos, cuidados e higiene que evitan ingredientes agresivos y priorizan la salud, el bienestar y la seguridad.
            </p>
            <p>
                Nuestro compromiso es ayudarte a cuidar de tu mascota con productos de calidad, confianza y pensados para su bienestar diario.
            </p>
            <div class="info-highlights">
                <div>✔ Productos seguros y certificados</div>
                <div>✔ Ingredientes de alta calidad</div>
                <div>✔ Especialistas en mascotas con alergias</div>
            </div>
        </div>
    </section>

    <section id="contacto" class="info-section">
    <div class="info-container">
        <h2>Contacto</h2>
            <div class="contact-icons">
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <span>contacto@hipopet.com</span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <span>+34 600 000 000</span>
                </div>
            </div>
        </div>
    </section>



    <!--  Actualizacion prueba -->
    <div id="product-modal" class="modal">
        <div class="modal-content">
            <button class="close-btn">&times;</button>
            <span class="modal-badge" id="modal-category">Producto</span>
            <h2 id="modal-title"></h2>
            <p class="modal-desc" id="modal-desc"></p>
            <div class="modal-info">
                <p><strong>Precio:</strong> €<span id="modal-price"></span></p>
                <p><strong>Disponibilidad:</strong> En stock</p>
                <p><strong>Ideal para:</strong> <span id="modal-ideal"></span></p>
            </div>
            <button class="modal-cart-btn">Añadir al carrito</button>
        </div>
    </div>
    <!--  Actualizacion prueba -->
      <div id="checkout-modal" class="modal">
    <div class="checkout-content">
        <button class="checkout-close">&times;</button>

        <h2>Finalizar pedido</h2>

        <div id="checkout-summary"></div>

        <h3>Método de pago</h3>

        <label class="payment-option">
            <input type="radio" name="payment" value="Tarjeta" checked>
            Tarjeta bancaria
        </label>

        <label class="payment-option">
            <input type="radio" name="payment" value="PayPal">
            PayPal
        </label>

        <label class="payment-option">
            <input type="radio" name="payment" value="Efectivo">
            Pago contra entrega
        </label>

        <button id="confirm-checkout-btn" class="confirm-checkout-btn">
            Confirmar pedido
        </button>
    </div>
</div>

      <script src="public/js/cart.js"></script>

</body>
<footer class="footer">
    <p>&copy; 2026 HipoPet. Todos los derechos reservados.</p>
</footer>
</html>





