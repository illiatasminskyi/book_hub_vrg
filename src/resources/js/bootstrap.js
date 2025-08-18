import $ from 'jquery';
window.$ = window.jQuery = $;

import 'bootstrap';
import select2 from 'select2';
import axios from 'axios';

// Initialize Select2
$().select2 = select2();

window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
