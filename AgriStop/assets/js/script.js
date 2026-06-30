// Price format utility - Updated for Indian Rupees
function formatPrice(price) {
    return new Intl.NumberFormat('en-IN', {
        style: 'currency',
        currency: 'INR'
    }).format(price);
}

// Date format utility for Indian format
function formatDate(dateString) {
    const date = new Date(dateString);
    return new Intl.DateTimeFormat('en-IN', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    }).format(date);
}

// Update all price displays on page load
document.addEventListener('DOMContentLoaded', function() {
    updatePriceDisplays();
});

function updatePriceDisplays() {
    // Update product prices
    const priceElements = document.querySelectorAll('.product-price');
    priceElements.forEach(element => {
        const price = parseFloat(element.textContent.replace(/[^\d.]/g, ''));
        if (!isNaN(price)) {
            element.textContent = formatPrice(price);
        }
    });
    
    // Update cart totals
    const totalElements = document.querySelectorAll('.order-total, .cart-total');
    totalElements.forEach(element => {
        const total = parseFloat(element.textContent.replace(/[^\d.]/g, ''));
        if (!isNaN(total)) {
            element.textContent = formatPrice(total);
        }
    });
    
    // Update order amounts
    const amountElements = document.querySelectorAll('.order-amount');
    amountElements.forEach(element => {
        const amount = parseFloat(element.textContent.replace(/[^\d.]/g, ''));
        if (!isNaN(amount)) {
            element.textContent = formatPrice(amount);
        }
    });
}

// Export updated utilities
window.AgriStop = {
    formatPrice,
    formatDate,
    updatePriceDisplays
};