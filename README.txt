WASTE COLLECTION - versi PHP + MySQL (XAMPP)

1. Salin folder ini ke  C:\xampp\htdocs\waste-collection
2. Buka XAMPP Control Panel, Start "Apache" dan "MySQL"
3. Buka http://localhost/phpmyadmin > tab Import > pilih database.sql > Go
4. Buka http://localhost/waste-collection/index.php

Akun demo:  admin / admin123   |   john / john123
Jika password MySQL kamu bukan kosong, ubah DB_PASS di config.php

(Hanya untuk developer: halaman daftar akun ada di register.php. Akun admin/customer bawaan ada di database.sql.)

UPDATE v2 (estimasi berat/dimensi + penjelasan jenis sampah)
- Instalasi baru: import database.sql seperti biasa (sudah termasuk perubahan).
- Sudah punya database dengan data: JANGAN import ulang. Di phpMyAdmin pilih database waste_collection > tab SQL >
  tempel isi upgrade.sql > Go. Data lama tetap aman (kolom estimasi untuk permintaan lama akan kosong).
