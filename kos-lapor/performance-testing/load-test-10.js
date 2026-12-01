import http from 'k6/http';
import { check, sleep } from 'k6';

// Konfigurasi Load Testing
export const options = {
    stages: [
        { duration: '30s', target: 10 },
        { duration: '1m', target: 10 },
        { duration: '30s', target: 0 },
    ],

    thresholds: {
        http_req_failed: ['rate<0.01'],
        http_req_duration: ['p(95)<2000'],
    },
};

// Alamat website Laravel
const BASE_URL = 'http://127.0.0.1:8000';

export default function () {

    // Mengakses halaman beranda
    const home = http.get(`${BASE_URL}/`);

    check(home, {
        'Beranda berhasil diakses': (r) => r.status === 200,
    });

    // Mengakses halaman login
    const login = http.get(`${BASE_URL}/login`);

    check(login, {
        'Halaman login berhasil diakses': (r) => r.status === 200,
    });

    sleep(1);
}
