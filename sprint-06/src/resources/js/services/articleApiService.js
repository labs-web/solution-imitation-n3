/**
 * Service reseau dedie aux appels API publics des articles.
 */
export async function fetchArticles(endpoint, { q = '', category = '', tag = '', page = 1 } = {}) {
    const params = new URLSearchParams();

    if (typeof q === 'string' && q.trim() !== '') {
        params.set('q', q.trim());
    }
    if (category) {
        params.set('category', category);
    }
    if (tag) {
        params.set('tag', tag);
    }
    if (page > 1) {
        params.set('page', String(page));
    }

    const url = params.toString() ? `${endpoint}?${params.toString()}` : endpoint;
    const response = await fetch(url, {
        headers: {
            Accept: 'application/json',
        },
    });

    if (!response.ok) {
        throw new Error(`Erreur API (${response.status})`);
    }

    return response.json();
}
