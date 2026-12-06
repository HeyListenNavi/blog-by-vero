import { PageFlip } from "page-flip";

export default (pages = []) => ({
    pageFlip: null,
    currentPage: 0,
    totalPages: 2,
    show: false,
    pages,
    resizeObserver: null,

    init() {
        const bookElement = this.$refs.book;
        if (!bookElement) {
            return;
        }

        Alpine.nextTick(() => {
            requestAnimationFrame(() => {
                this.pageFlip = new PageFlip(bookElement, {
                    width: 400,
                    height: 550,
                    size: "stretch",
                    minWidth: 100,
                    maxWidth: 600,
                    minHeight: 130,
                    maxHeight: 750,
                    maxShadowOpacity: 0.1,
                    mobileScrollSupport: false,
                });

                const pageElements = bookElement.querySelectorAll(".page");
                this.pageFlip.loadFromHTML(pageElements);
                this.totalPages = this.pageFlip.getPageCount();

                this.pageFlip.on("flip", (e) => {
                    this.currentPage = e.data;
                });

                if (bookElement.parentElement) {
                    this.resizeObserver = new ResizeObserver(() => {
                        this.pageFlip?.update();
                    });
                    this.resizeObserver.observe(bookElement.parentElement);
                }
            });
        });
    },

    destroy() {
        this.resizeObserver?.disconnect();
        this.pageFlip?.destroy();
    },
});
