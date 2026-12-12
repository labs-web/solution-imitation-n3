import {
    createCategory,
    updateCategory,
    deleteCategory,
} from '../services/categoryApiService';

/**
 * Composant Alpine.js pour le CRUD SPA des categories dans /admin/categories.
 */
export default function categoryManager({ endpoint, initialCategories = [], colors = {} }) {
    return {
        endpoint,
        categories: initialCategories,
        colors,
        ready: false,
        editingId: null,
        submitting: false,
        flash: null,
        flashType: 'success',
        errors: {},
        form: {
            name: '',
            color: 'indigo',
            description: '',
        },

        init() {
            this.ready = true;
        },

        startEdit(category) {
            this.editingId = category.id;
            this.errors = {};
            this.form = {
                name: category.name || '',
                color: category.color || 'indigo',
                description: category.description || '',
            };
        },

        cancelEdit() {
            this.editingId = null;
            this.errors = {};
            this.form = {
                name: '',
                color: 'indigo',
                description: '',
            };
        },

        async saveCategory() {
            this.submitting = true;
            this.errors = {};
            this.flash = null;

            try {
                if (this.editingId) {
                    const payload = await updateCategory(this.endpoint, this.editingId, this.form);
                    const updated = payload.data;
                    this.categories = this.categories
                        .map((item) => (item.id === updated.id ? updated : item))
                        .sort((a, b) => a.name.localeCompare(b.name));
                    this.showFlash('Catégorie mise à jour avec succès.', 'success');
                } else {
                    const payload = await createCategory(this.endpoint, this.form);
                    this.categories = [...this.categories, payload.data]
                        .sort((a, b) => a.name.localeCompare(b.name));
                    this.showFlash('Catégorie créée avec succès.', 'success');
                }
                this.cancelEdit();
            } catch (error) {
                this.errors = error.validationErrors || {};
                this.showFlash(error.message || 'Erreur lors de l\'enregistrement.', 'error');
            } finally {
                this.submitting = false;
            }
        },

        async removeCategory(category) {
            if (!window.confirm(`Supprimer la catégorie "${category.name}" ?`)) {
                return;
            }

            this.flash = null;

            try {
                const payload = await deleteCategory(this.endpoint, category.id);
                this.categories = this.categories.filter((item) => item.id !== category.id);
                if (this.editingId === category.id) {
                    this.cancelEdit();
                }
                this.showFlash(payload.message || 'Catégorie supprimée avec succès.', 'success');
            } catch (error) {
                this.showFlash(error.message || 'Suppression impossible.', 'error');
            }
        },

        showFlash(message, type = 'success') {
            this.flash = message;
            this.flashType = type;
        },
    };
}
