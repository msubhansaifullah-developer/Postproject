function postComponent(postId, postTitle) {
    return {
        feedback: "",

        share() {
            const shareUrl = `${window.location.origin}${window.location.pathname}#post-${postId}`;
            history.replaceState(null, "", shareUrl);

            const shareData = {
                title: postTitle,
                text: `Check out this post: "${postTitle}"`,
                url: shareUrl,
            };

            if (navigator.share && /Mobi|Android/i.test(navigator.userAgent)) {
                navigator.share(shareData)
                    .then(() => this.showFeedback("Shared successfully!"))
                    .catch(err => err.name !== "AbortError" && this.fallbackCopy(shareUrl));
            } else {
                this.fallbackCopy(shareUrl);
            }
        },

        fallbackCopy(url) {
            navigator.clipboard.writeText(url)
                .then(() => this.showFeedback("Link copied to clipboard!"))
                .catch(() => {
                    this.showFeedback("Copy failed");
                    prompt("Copy this link:", url);
                });
        },

        showFeedback(message) {
            this.feedback = message;
            setTimeout(() => this.feedback = "", 3000);
        },
    };
}

// Auto-scroll to post if URL has #post-X
document.addEventListener("DOMContentLoaded", () => {
    if (window.location.hash.startsWith("#post-")) {
        const el = document.querySelector(window.location.hash);
        if (el) {
            setTimeout(() => {
                el.scrollIntoView({ behavior: "smooth", block: "center" });
                el.classList.add("ring-4", "ring-indigo-400", "ring-opacity-60");
                setTimeout(() => el.classList.remove("ring-4", "ring-indigo-400", "ring-opacity-60"), 2500);
            }, 300);
        }
    }
});