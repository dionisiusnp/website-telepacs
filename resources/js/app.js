import './bootstrap';

import $ from 'jquery';
import 'datatables.net';
import 'datatables.net-bs5';
import Alpine from 'alpinejs';

window.$ = window.jQuery = $;
window.Alpine = Alpine;
Alpine.start();

const modules = import.meta.glob('./**/*.js', { eager: true });