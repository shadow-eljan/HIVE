/**
 * Admin Book Management
 * Handles library inventory CRUD operations and search functionality
 */

export function createBookManager() {
    return {
        bookModal: false,
        deleteModal: false,
        editMode: false,
        search: '',
        selectedBook: { id: null, title: '', author: '', cover_image: '', stock: 1 },

        openCreate() {
            this.editMode = false;
            this.selectedBook = { id: null, title: '', author: '', cover_image: '', stock: 1 };
            this.bookModal = true;
        },

        openEdit(book) {
            this.editMode = true;
            this.selectedBook = { ...book };
            this.bookModal = true;
        },

        triggerDelete(book) {
            this.selectedBook = { ...book };
            this.deleteModal = true;
        },

        matchesSearch(title, author) {
            if (!this.search) return true;
            const q = this.search.toLowerCase();
            return title.toLowerCase().includes(q) || author.toLowerCase().includes(q);
        }
    };
}
