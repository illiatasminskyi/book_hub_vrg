import $ from 'jquery';
window.$ = window.jQuery = $;

import 'bootstrap';
import Select2 from 'select2';
import axios from 'axios';

$.fn.select2 = Select2;

window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
