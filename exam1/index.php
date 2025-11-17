<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>E-commerce</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Product Catalog</h1>

    <div id="product-list"></div>

    <h2>Your Cart</h2>
    <div id="cart-list"></div>

    <button class="order-btn" onclick="placeOrder()">Place Order</button>
</div>

<script>
function loadProducts() {
    fetch("products.php")
        .then(res => res.json())
        .then(data => {
            const list = document.getElementById("product-list");
            list.innerHTML = "";

            data.forEach(p => {
                list.innerHTML += `
                    <div class="product">
                        <h3>${p.name}</h3>
                        <p>$${p.price}</p>
                        <button onclick="addToCart(${p.id})">Add</button>
                    </div>
                `;
            });
        });
}

function addToCart(id) {
    const qty = prompt("Quantity:");

    fetch("cart.php", {
        method: "POST",
        body: JSON.stringify({ product_id: id, quantity: parseInt(qty) })
    })
    .then(res => res.json())
    .then(() => loadCart());
}

function loadCart() {
    fetch('cart_items.php')
        .then(response => response.json())
        .then(cartItems => {
            const cartList = document.getElementById('cart-list');
            cartList.innerHTML = '';

            if (cartItems.length === 0) {
                cartList.innerHTML = '<p>Your cart is empty.</p>';
                return;
            }

            cartItems.forEach(item => {
                cartList.innerHTML += `
                    <div class="cart-item">
                        <p>${item.name} - $${item.price}</p>

                        <div class="qty-section">
                            <input type="number" min="1" id="qty-${item.id}" value="${item.quantity}">
                            <button class="save-btn" onclick="updateQuantity(${item.id})">Save</button>
                        </div>

                        <button class="delete-btn" onclick="removeFromCart(${item.id})">Remove</button>
                    </div>
                `;
            });
        });
}


function removeFromCart(id) {
    fetch('delete_cart.php?id=' + id, {
        method: 'DELETE'
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message);
        loadCart();  // refresh cart
    });
}


function placeOrder() {
    fetch("orders.php", { method: "POST" })
        .then(res => res.json())
        .then(data => { alert(data.message); loadCart(); });
}
function updateQuantity(cartId) {
    const newQty = document.getElementById('qty-' + cartId).value;

    fetch('patch_cart.php', {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ id: cartId, quantity: parseInt(newQty) })
    })
    .then(response => response.json())
    .then(data => {
        alert(data.message);
        loadCart();
    });
}


loadProducts();
loadCart();
</script>

</body>
</html>
