import axios from 'axios';
import Toastify from 'toastify-js';

window.Toastify = Toastify;
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
