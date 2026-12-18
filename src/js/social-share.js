/**
 * Social Share Buttons for WordPress Templates
 * 
 * @package Simpel
 * 
 * This script adds social sharing buttons to posts and list items.
 * 
 * @returns {void}
 */
export function initSocialShare() {
    document.addEventListener('DOMContentLoaded', function() {
        // Add social share buttons to post items
        document.querySelectorAll('.post-list-item, .post-item').forEach(function(item) {
            var shareBtn = document.createElement('button');
            shareBtn.type = 'button';
            shareBtn.className = 'share-btn';
            shareBtn.textContent = 'Bagi';
            shareBtn.title = 'Bagikan di media sosial';
            shareBtn.setAttribute('role', 'button');
            shareBtn.setAttribute('aria-label', 'Bagikan ke media sosial');
            
            // Add share functionality
            shareBtn.addEventListener('click', function() {
                var url = window.location.href;
                var title = document.title;
                var text = document.querySelector('.entry-title')?.textContent || '';
                
                // Open share dialog based on platform
                var platform = prompt('Pilih platform untuk berbagi (fb, x, whatsapp):', 'fb');
                if (platform) {
                    if (platform.toLowerCase() === 'fb') {
                        window.open('https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(url), '_blank');
                    } else if (platform.toLowerCase() === 'x') {
                        window.open('https://twitter.com/intent/tweet?url=' + encodeURIComponent(url) + '&text=' + encodeURIComponent(text), '_blank');
                    } else if (platform.toLowerCase() === 'whatsapp') {
                        window.open('https://wa.me/?text=' + encodeURIComponent(text + '\n' + url), '_blank');
                    }
                }
            });
            
            // Insert share button after the excerpt
            var excerpt = item.querySelector('.post-list-excerpt');
            if (excerpt) {
                var parent = excerpt.parentNode;
                parent.insertBefore(shareBtn, excerpt.nextSibling);
            }
        });
    });
}

// Initialize when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initSocialShare);
} else {
    initSocialShare();
}