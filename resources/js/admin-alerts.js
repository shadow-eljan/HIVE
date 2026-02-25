/**
 * Admin Alerts Management
 * Handles fetching and displaying urgent alerts on the admin dashboard
 */

export function createAlertsManager(apiUrl) {
    return {
        alerts: [],
        loading: true,

        async fetchAlerts() {
            try {
                const response = await fetch(apiUrl);
                this.alerts = await response.json();
            } catch (e) {
                console.error('Failed to fetch alerts:', e);
            } finally {
                this.loading = false;
            }
        },

        startAutoRefresh(intervalMs = 60000) {
            this.fetchAlerts();
            setInterval(() => this.fetchAlerts(), intervalMs);
        }
    };
}
