# Kapalyuk — Ferry Ticketing Web App

Sistem pemesanan tiket feri lokal dengan panel admin dan customer, QR e-ticket, serta laporan PDF & Excel.

## Tech Stack
- PHP (native, PDO)
- MySQL (`utf8mb4`)
- Bootstrap 5 + jQuery
- QR Code E-Ticket
- PDF & Excel Reporting

## Fitur

### Customer
- Register & login via modal AJAX (`ajax_login.php`, `ajax_register.php`)
- Cari jadwal feri (`customer/index.php`)
- Booking tiket & kendaraan (`customer/booking.php`)
- Pembayaran (`customer/payment.php`)
- E-ticket dengan QR code (`customer/ticket.php`)
- Riwayat booking (`customer/history.php`)

### Admin
- Dashboard admin (`admin/index.php`)
- Manajemen pelabuhan (`admin/ports.php`)
- Manajemen kapal (`admin/ships.php`)
- Manajemen rute (`admin/routes.php`)
- Manajemen jadwal (`admin/schedules.php`)
- Manajemen golongan kendaraan (`admin/vehicle_groups.php`)
- Laporan PDF & Excel (`admin/reports.php`)

## Struktur Folder

```text
kapalyuk/
├── ajax_login.php
├── ajax_register.php
├── index.php
├── logout.php
├── README.md
├── .gitignore
├── admin/
│   ├── index.php
│   ├── ports.php
│   ├── reports.php
│   ├── routes.php
│   ├── schedules.php
│   ├── ships.php
│   └── vehicle_groups.php
├── assets/
│   ├── css/
│   ├── images/
│   └── js/
├── config/
│   ├── database.php          (tidak di-commit)
│   └── database.example.php
├── customer/
│   ├── booking.php
│   ├── history.php
│   ├── index.php
│   ├── payment.php
│   └── ticket.php
├── database/
│   └── kapalyuk.sql
├── docs/
│   ├── ERD.png
│   └── screenshots/
└── includes/
    ├── auth.php
    ├── footer.php
    ├── functions.php
    ├── header.php
    └── vehicle_groups.php