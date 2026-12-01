# Pembagian migration FINDIT-KAMPUS

Migration Laravel tetap ditempatkan langsung di direktori ini agar otomatis
ditemukan oleh `php artisan migrate`. Gunakan nama file berawalan modul untuk
menandai pembagian kerja:

- `*_create_items_table.php` — HASYA
- `*_create_reports_table.php` — DHEA
- `*_create_claims_table.php` — KISI
- `*_create_handover_records_table.php` — SEVA

Tambahkan migration bersama sesuai kebutuhan integrasi tim.
