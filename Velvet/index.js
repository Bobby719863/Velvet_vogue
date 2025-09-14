// Quick Add Popup Functions - New Design
function selectSize(button, productId) {
    // Remove active class from all size buttons in the same popup
    const popup = button.closest('.quick-add-popup');
    popup.querySelectorAll('.size-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    
    // Add active class to clicked button
    button.classList.add('active');
    
    // Enable the add to cart button
    const addBtn = popup.querySelector('.popup-add-btn');
    addBtn.disabled = false;
    
    // Store selected size for later use
    addBtn.setAttribute('data-selected-size', button.getAttribute('data-size'));
}

function quickAddToCart(productId) {
    const popup = document.querySelector(`[data-product-id="${productId}"] .quick-add-popup`);
    const addBtn = popup.querySelector('.popup-add-btn');
    const selectedSize = addBtn.getAttribute('data-selected-size');
    
    if (!selectedSize) {
        showCartNotification('Please select a size first!');
        return;
    }
    
    // Get color from product card
    const productCard = document.querySelector(`[data-product-id="${productId}"]`);
    const selectedColor = productCard?.querySelector('.single-color')?.textContent?.trim() || 'Default';
    
    // Show loading state
    addBtn.innerHTML = '<span class="plus-icon">⏳</span> Adding...';
    addBtn.disabled = true;
    
    fetch('cart-handler.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=add&product_id=${productId}&size=${selectedSize}&color=${encodeURIComponent(selectedColor)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateCartCount(data.cart_count);
            showCartNotification('Item added to cart!');
            
            // Show success state briefly
            addBtn.innerHTML = '<span class="plus-icon">✓</span> Added!';
            addBtn.style.background = '#4CAF50';
            
            setTimeout(() => {
                // Reset the popup
                popup.querySelectorAll('.size-btn').forEach(btn => {
                    btn.classList.remove('active');
                });
                addBtn.disabled = true;
                addBtn.innerHTML = '<span class="plus-icon">+</span>';
                addBtn.style.background = '#333';
                addBtn.removeAttribute('data-selected-size');
            }, 1000);
        } else {
            showCartNotification('Error adding item to cart!');
            addBtn.innerHTML = '<span class="plus-icon">+</span>';
            addBtn.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showCartNotification('Error adding item to cart!');
        addBtn.innerHTML = '<span class="plus-icon">+</span>';
        addBtn.disabled = false;
    });
}

// Enhanced wishlist toggle for new popup design
function toggleWishlist(productId) {
    fetch('wishlist-handler.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=toggle&product_id=${productId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const wishlistBtn = document.querySelector(`[data-product-id="${productId}"] .wishlist-btn`);
            const icon = wishlistBtn?.querySelector('i');
            
            if (data.action === 'added') {
                icon?.classList.remove('bx-heart');
                icon?.classList.add('bxs-heart');
                wishlistBtn.style.color = '#f44336';
                showCartNotification('Added to wishlist!');
            } else {
                icon?.classList.remove('bxs-heart');
                icon?.classList.add('bx-heart');
                wishlistBtn.style.color = '';
                showCartNotification('Removed from wishlist!');
            }
            
            updateWishlistCount(data.wishlist_count);
        }
    })
    .catch(error => console.error('Error:', error));
}