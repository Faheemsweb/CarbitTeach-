
document.addEventListener('DOMContentLoaded', function() {

    loadCart(cartItems)
});

$(document).ready(function() {
    $('.add-to-cart-btn').click(function(e) {
        e.preventDefault();

        var productId = $(this).data('product-id');

        $.ajax({
            url: cartAddUrl, // variable from Blade
            type: "POST",
            data: {
                _token: csrfToken,
                product_id: productId
            },
            success: function(response) {
                // Render cart items in mini-cart
                loadCart(response.message);

                // Open the mini-cart
                const cart = document.querySelector(".rc-cart");
                const overlay = document.querySelector(".rc-cart-overlay");

                cart.style.transform = "translateX(0)";
                overlay.classList.add("active");
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                alert('Something went wrong!');
            }
        });
    });

});

  function loadCart(cartItems) {
    const cartBody = $(".rc-cart-body");
    cartBody.empty(); // clear previous items
    let totalProducts = Object.keys(cartItems).length;



    // Loop through cart items
    $.each(cartItems, function(key, item) {
        subtotal += item.price * item.quantity;


        const cartItem = `
            <div class="rc-cart-item">
                 <img src="${PRODUCT_IMAGE_BASE}${item.image}" alt="${item.name}">

                <div class="rc-cart-info">
                    <p class="rc-cart-title">${item.name}</p>
                    <span class="rc-cart-price">Rs. ${item.price.toLocaleString()}</span>

                    <div class="rc-cart-row">
                        <div class="rc-qty">
                            <button class="qty-decrease" data-id="${item.product_id}">-</button>
                            <span>${item.quantity}</span>
                            <button class="qty-increase" data-id="${item.product_id}">+</button>
                        </div>
                        <i class="fas fa-trash rc-remove" data-id="${item.product_id}"></i>
                    </div>
                </div>
            </div>
        `;

        cartBody.append(cartItem);
        updateSubtotalFromDOM();

    });

}
function updateSubtotalFromDOM() {
    let subtotal = 0;

    $('.rc-cart-item').each(function () {
        const priceText = $(this).find('.rc-cart-price').text();
        const price = parseFloat(priceText.replace(/[^\d]/g, ''));

        const qty = parseInt($(this).find('.rc-qty span').text());

        subtotal += price * qty;
    });

    const totalProducts = $('.rc-cart-item').length; // ✅ unique products count

    $('#subtotal').text('Rs. ' + subtotal.toLocaleString());
    $('#cart-count').text(totalProducts);
}

// Increase quantity
$(document).on('click', '.qty-increase', function () {
    const id = $(this).data('id');
    const qtySpan = $(this).siblings('span');
    let qty = parseInt(qtySpan.text());

    qty++;
    $.ajax({
        url: '/cart/update',
        type: 'POST',
        data: {
            _token: csrfToken,
            id: id,
            quantity: qty
        },
        success: function (res) {
        updateSubtotalFromDOM();
        }
    });

});

// Decrease quantity (minimum = 1)
$(document).on('click', '.qty-decrease', function () {
    const id = $(this).data('id');
    const qtySpan = $(this).siblings('span');
    let qty = parseInt(qtySpan.text());

    if (qty > 1) {
        qty--;
        $.ajax({
        url: '/cart/update',
        type: 'POST',
        data: {
            _token: csrfToken,
            id: id,
            quantity: qty
        },
        success: function (res) {
        qtySpan.text(qty);
        updateSubtotalFromDOM();
        }
    });

    }
});



// Remove item
$(document).on('click', '.rc-remove', function () {
    const id = $(this).data('id');
    const $cartItem = $(this).closest('.rc-cart-item');

    // slide to right animation
    $cartItem.animate(
        { marginLeft: '100%', opacity: 0 },
        300,
        function () {
            $(this).remove();

           $.ajax({
        url: '/cart/remove',
        type: 'POST',
        data: {
            _token: csrfToken,
            id: id
        },
        success: function (res) {
            // console.log(res.message);
        qtySpan.text(qty);
        updateSubtotalFromDOM();
        }
    });
            updateSubtotalFromDOM();
        }
    );
});



document.addEventListener("DOMContentLoaded", function () {


    const cartBtn = document.querySelector(".mini-cart-shop-link");
    const cart = document.querySelector(".rc-cart");
    const overlay = document.querySelector(".rc-cart-overlay");
    const closeBtn = document.querySelector(".rc-cart-close");
    const cartBody = document.querySelector(".rc-cart-body");
    const subtotalEl = document.querySelector(".rc-subtotal strong");

    /* OPEN / CLOSE CART */
    function openCart() {
        cart.style.transform = "translateX(0)";
        overlay.classList.add("active");

    }

    function closeCart() {
        cart.style.transform = "translateX(100%)";
        overlay.classList.remove("active");
    }

    cartBtn.addEventListener("click", openCart);
    closeBtn.addEventListener("click", closeCart);
    overlay.addEventListener("click", closeCart);




    /* CART EVENTS */
    cartBody.addEventListener("click", function (e) {
        const itemEl = e.target.closest(".rc-cart-item");
        if (!itemEl) return;
        const id = itemEl.dataset.id;


        /* REMOVE ITEM */

    });

    /* UPDATE CART AJAX */

});
