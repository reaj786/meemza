$(document).ready(function() {
    var csrfToken = $('meta[name="csrf-token"]').attr('content');
    
    $('.menu-toggle').click(function() {
        $('.mobile-menu').addClass('active');
        $('.overlay').addClass('active');
    });

    $('.close-menu, .overlay').click(function() {
        $('.mobile-menu').removeClass('active');
        $('.overlay').removeClass('active');
    });

    $(document).on('click', '.order-now-btn', function(e) {
        e.preventDefault();
        var productId = $(this).data('product-id');
        var quantity = 1;

        if ($(this).closest('.product-detail-page').length) {
            quantity = parseInt($('#quantity').val()) || 1;
        }

        orderNow(productId, quantity);
    });

    $(document).on('click', '.add-to-cart, .add-to-cart-btn', function(e) {
        e.preventDefault();
        var productId = $(this).data('product-id');
        var quantity = 1;

        if ($(this).closest('.product-detail-page').length) {
            quantity = parseInt($('#quantity').val()) || 1;
        }

        addToCart(productId, quantity);
    });

    function addToCart(productId, quantity) {
        $.ajax({
            url: '/cart/add',
            method: 'POST',
            data: {
                _token: csrfToken,
                product_id: productId,
                quantity: quantity
            },
            success: function(response) {
                if (response.success) {
                    $('.cart-count').text(response.cart_count);
                    showToast('Product added to cart!');
                }
            },
            error: function(xhr) {
                alert('Error adding product to cart: ' + xhr.statusText);
            }
        });
    }

    function orderNow(productId, quantity) {
        $.ajax({
            url: '/cart/add',
            method: 'POST',
            data: {
                _token: csrfToken,
                product_id: productId,
                quantity: quantity
            },
            success: function(response) {
                if (response.success) {
                    window.location.href = '/checkout';
                }
            },
            error: function(xhr) {
                alert('Error: ' + xhr.statusText);
            }
        });
    }

    function showToast(message) {
        var toast = $('<div class="toast-notification">' + message + '</div>');
        $('body').append(toast);
        setTimeout(function() {
            toast.fadeOut(function() {
                $(this).remove();
            });
        }, 3000);
    }

    $('.quantity-input').change(function() {
        var productId = $(this).data('product-id');
        var quantity = parseInt($(this).val());

        if (quantity < 1) {
            quantity = 1;
            $(this).val(1);
        }

        updateCart(productId, quantity);
    });

    $('.remove-item').click(function() {
        var productId = $(this).data('product-id');
        removeFromCart(productId);
    });

    function updateCart(productId, quantity) {
        $.ajax({
            url: '/cart/update',
            method: 'POST',
            data: {
                _token: csrfToken,
                product_id: productId,
                quantity: quantity
            },
            success: function(response) {
                if (response.success) {
                    location.reload();
                }
            }
        });
    }

    function removeFromCart(productId) {
        if (confirm('Remove this item from cart?')) {
            $.ajax({
                url: '/cart/remove',
                method: 'POST',
                data: {
                    _token: csrfToken,
                    product_id: productId
                },
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    }
                }
            });
        }
    }

    $('#mainSlider').carousel({
        interval: 3000,
        pause: false
    });
});