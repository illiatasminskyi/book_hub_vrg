import $ from 'jquery';
window.$ = window.jQuery = $;

import 'bootstrap';
import 'select2';
import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
