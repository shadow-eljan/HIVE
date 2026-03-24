/**
 * Admin Table Management
 * Handles workspace/table management including CRUD operations
 */

export function createTableManager(tables, selectedTableId = null) {
    return {
        selectedTable: selectedTableId,
        tables: tables,
        tableModal: false,
        deleteTableModal: false,
        editMode: false,
        tableData: { id: null, table_number: '' },

        get currentTable() {
            return this.tables.find(t => t.id === this.selectedTable) || this.tables[0];
        },

        openTableCreate() {
            this.editMode = false;
            this.tableData = { id: null, table_number: '' };
            this.tableModal = true;
        },

        openTableEdit() {
            if (!this.currentTable) return;
            this.editMode = true;
            this.tableData = {
                id: this.currentTable.id,
                table_number: this.currentTable.table_number
            };
            this.tableModal = true;
        },

        triggerTableDelete() {
            if (!this.currentTable) return;
            this.tableData = {
                id: this.currentTable.id,
                table_number: this.currentTable.table_number
            };
            this.deleteTableModal = true;
        },

        scrollToActiveTable() {
            const activeBtn = document.getElementById('table-btn-' + this.selectedTable);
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
