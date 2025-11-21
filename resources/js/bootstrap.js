import _ from 'lodash';
import axios from 'axios';

// --- SETELAH ITU, DEFINISIKAN DI 'WINDOW' ---
window._ = _;
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';