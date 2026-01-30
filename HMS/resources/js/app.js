import './bootstrap';

// Import utility modules
import { createAlertsManager } from './admin-alerts';
import { createTableManager } from './admin-tables';
import { createBookManager } from './admin-books';
import './tailwind-config';

// Make utilities available globally for Alpine.js
window.createAlertsManager = createAlertsManager;
window.createTableManager = createTableManager;
window.createBookManager = createBookManager;
