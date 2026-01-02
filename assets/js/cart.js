$(function(){

    // refresh the cart popup content
    function refreshCart() {
        $.post('/crud/backend/fetch_cart.php', {}, function(res){
            if (typeof res === 'string') res = JSON.parse(res);
            $('#cartItems').html(res.html);
            $('#cartTotal').text(Math.round(res.total));
            // update badge — adjust selector for your icon
            $('.fa-shopping-basket').attr('data-count', res.count);
        });
    }

    // Add to cart (button must have data-product-id and optional data-qty)
    $(document).on('click', '.add-to-cart', function(e){
        e.preventDefault();
        const pid = $(this).data('id') || $(this).data('product-id');
        const qty = $(this).data('qty') || 1;
        $.post('/crud/backend/add_to_cart.php', { product_id: pid, qty: qty }, function(resp){
            try { resp = JSON.parse(resp); } catch(e){}
            refreshCart();
            // open the popup or show mini-toast
            $('#cartPopup').addClass('open');
        });
    });

    // Increase / decrease
    $(document).on('click', '.qty-increase, .qty-decrease', function(e){
        e.preventDefault();
        const $btn = $(this);
        const pid = $btn.data('product-id');
        const $row = $btn.closest('.cart-item');
        let qty = parseInt($row.find('.qty').text());
        if ($btn.hasClass('qty-increase')) qty++;
        else qty = Math.max(1, qty-1);
        $.post('/crud/backend/update_cart.php', { product_id: pid, qty: qty }, function(){
            refreshCart();
        });
    });

    // Remove
    $(document).on('click', '.remove-item', function(e){
        e.preventDefault();
        const pid = $(this).data('product-id');
        $.post('/crud/backend/remove_cart.php', { product_id: pid }, function(){
            refreshCart();
        });
    });

    // open / close handlers (header uses #openCart / #closeCart)
    $('#openCart').on('click', function(e){ e.preventDefault(); $('#cartPopup').addClass('open'); });
    $('#closeCart').on('click', function(){ $('#cartPopup').removeClass('open'); });

    // initial load
    refreshCart();
});
