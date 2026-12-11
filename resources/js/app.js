import Alpine from 'alpinejs';
import { takeWhile } from 'lodash';
window.Alpine = Alpine;

import axios from 'axios';
window.axios = axios;

import moment from 'moment/min/moment-with-locales';
const lang = document.getElementsByTagName('html')[0].getAttribute('lang');
import(`moment/locale/${lang}`);
moment.locale(lang);
window.moment = moment;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
window.axios.defaults.headers.common['X-Upload-Auth'] = localStorage.getItem('owner_token');

window.axios.interceptors.response.use(
	function (response) {
		return response;
	},
	function (error) {
		// Unauthenticated user
		if (error.response.status == 401) {
			window.location.href = BASE_URL + '/'
		}
		else {
			return Promise.reject(error);
		}
	}
);

import Dropzone from "dropzone";
window.Dropzone = Dropzone;
import "dropzone/dist/dropzone.css";


import.meta.glob([
  '../images/**',
]);


Alpine.start()
