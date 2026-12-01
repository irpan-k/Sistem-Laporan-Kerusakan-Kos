import http from 'k6/http';
import { check, sleep } from 'k6';

// Konfigurasi pengujian
export const options = {
    vus: 1,
    duration: '10s',

    thresholds: {
        http_req_failed: ['rate<0.01'],
        http_req_duration: ['p(95)<2000'],
    },
};

// Alamat website Laravel
const BASE_URL = 'http://127.0.0.1:8000';

export default function () {

    // Menguji halaman beranda
    const home = http.get(`${BASE_URL}/`);

    check(home, {
        'Beranda berhasil diakses': (r) => r.status === 200,
    });

    // Menguji halaman login
    const login = http.get(`${BASE_URL}/login`);

    check(login, {
        'Halaman login berhasil diakses': (r) => r.status === 200,
    });

    sleep(1);
}