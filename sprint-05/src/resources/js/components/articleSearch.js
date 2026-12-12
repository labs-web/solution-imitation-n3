import { fetchArticles } from '../services/articleApiService';

/**
 * Composant Alpine.js de recherche et filtrage SPA sans rechargement.
 */
export default function articleSearch({
    endpoint,
    initialCategory = '',
    initialTag = '',
    initialQuery = '',
    initialTotal = 0,
}) {
    return {
        endpoint,
        q: initialQuery || '',
        category: initialCategory || '',
        tag: initialTag || '',
        articles: [],
        meta: {
            current_page: 1,
            last_page: 1,
            total: initialTotal,
        },
        loading: false,
        error: null,
        hasLoadedSpa: false,

        async loadArticles(page = 1) {
            this.loading = true;
            this.error = null;

            try {
                const payload = await fetchArticles(this.endpoint, {
                    q: this.q,
                    category: this.category,
                    tag: this.tag,
                    page,
                });

                this.articles = Array.isArray(payload.data) ? payload.data : [];
                this.meta = payload.meta ?? {
                    current_page: 1,
                    last_page: 1,
                    total: this.articles.length,
                };
                this.hasLoadedSpa = true;
            } catch (err) {
                this.error = 'Impossible de charger les articles pour le moment.';
            } finally {
                this.loading = false;
            }
        },

        selectCategory(slug = '') {
            this.category = slug;
            this.loadArticles(1);
        },

        selectTag(slug = '') {
            this.tag = this.tag === slug ? '' : slug;
            this.loadArticles(1);
        },

        resetFilters() {
            this.q = '';
            this.category = '';
            this.tag = '';
            this.loadArticles(1);
        },

        goToPage(page) {
            if (page < 1 || page > (this.meta.last_page || 1)) {
                return;
            }
            this.loadArticles(page);
        },
    };
}
