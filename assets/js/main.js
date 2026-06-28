/**
 * @param {string} message 
 * @returns {boolean}
 */
function confirmAction(message) {
    return confirm(message || 'Are you sure you want to proceed with this action?');
}

setInterval(() => {
    const badge = document.querySelector('#liveStatus');
    if (badge) {
        
        badge.innerHTML = ' Live notification system active';
    }
}, 1000);