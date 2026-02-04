{{-- @props(['postId'])
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

<script>
document.addEventListener('alpine:init', () => {
    // Global listener for scrolling to a post when clicking a card
    Alpine.directive('scroll-to-post', (el) => {
        el.addEventListener('scroll-to-post', (event) => {
            const postId = event.detail;
            const newUrl = `${window.location.pathname}#post-${postId}`;
            history.pushState(null, '', newUrl);

            const target = document.getElementById(`post-${postId}`);
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
                // Optional: temporary highlight
                target.classList.add('ring-4', 'ring-blue-400');
                setTimeout(() => target.classList.remove('ring-4', 'ring-blue-400'), 2000);
            }
        });
    });

    // Share functionality
    Alpine.data('shareComponent', () => ({
        copied: false,

        init() {
            // Listen for share-post events from any post
            this.$el.addEventListener('share-post', (event) => {
                this.handleShare(event.detail);
            });

            // On page load, check if there's a hash and scroll to it
            this.checkHashAndScroll();
        },

        async handleShare(postId) {
            const shareUrl = `${window.location.origin}${window.location.pathname}#post-${postId}`;

            const shareData = {
                title: document.title,
                text: 'Check out this post:',
                url: shareUrl
            };

            if (navigator.share) {
                try {
                    await navigator.share(shareData);
                    return;
                } catch (err) {
                    console.log('Native share dismissed or failed', err);
                }
            }

            // Fallback: copy to clipboard
            try {
                await navigator.clipboard.writeText(shareUrl);
                this.copied = true;
                setTimeout(() => this.copied = false, 2000);
            } catch (err) {
                alert('Could not copy automatically. Please copy the URL manually:\n' + shareUrl);
            }
        },

        checkHashAndScroll() {
            if (window.location.hash) {
                const hash = window.location.hash.substring(1); // e.g. "post-5"
                if (hash.startsWith('post-')) {
                    const postId = hash.replace('post-', '');
                    const target = document.getElementById(hash);
                    if (target) {
                        setTimeout(() => {
                            target.scrollIntoView({ behavior: 'smooth' });
                            target.classList.add('ring-4', 'ring-blue-400');
                            setTimeout(() => target.classList.remove('ring-4', 'ring-blue-400'), 2000);
                        }, 300); // small delay to ensure DOM is ready
                    }
                }
            }
        }
    }));
});
</script> --}}