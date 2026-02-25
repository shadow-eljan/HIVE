/**
 * Admin Table Management
 * Handles workspace/hub management including CRUD operations
 */

export function createTableManager(tables, selectedTableId = null) {
    return {
        selectedTable: selectedTableId,
        tables: tables,
        hubModal: false,
        deleteHubModal: false,
        editMode: false,
        hubData: { id: null, table_number: '' },

        get currentTable() {
            return this.tables.find(t => t.id === this.selectedTable) || this.tables[0];
        },

        openHubCreate() {
            this.editMode = false;
            this.hubData = { id: null, table_number: '' };
            this.hubModal = true;
        },

        openHubEdit() {
            if (!this.currentTable) return;
            this.editMode = true;
            this.hubData = {
                id: this.currentTable.id,
                table_number: this.currentTable.table_number
            };
            this.hubModal = true;
        },

        triggerHubDelete() {
            if (!this.currentTable) return;
            this.hubData = {
                id: this.currentTable.id,
                table_number: this.currentTable.table_number
            };
            this.deleteHubModal = true;
        },

        scrollToActiveHub() {
            const activeBtn = document.getElementById('hub-btn-' + this.selectedTable);
            if (activeBtn) {
                activeBtn.scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest',
                    inline: 'center'
                });
            }
        }
    };
}
