# ERD

Salin blok di bawah ke https://mermaid.live lalu ekspor sebagai PNG/PDF menjadi `docs/erd.png`.

```mermaid
erDiagram
    PERANGKAT_DAERAH ||--o{ USERS : "memiliki (operator)"
    PERANGKAT_DAERAH ||--o{ PERMINTAAN : "mengajukan"
    USERS ||--o{ PERMINTAAN : "pemohon_id"
    USERS |o--o{ PERMINTAAN : "developer_id"
    PERMINTAAN ||--o{ RIWAYAT_STATUS : "dicatat"
    USERS ||--o{ RIWAYAT_STATUS : "pelaku"
    PERMINTAAN ||--o{ LAMPIRAN : "memiliki"

    PERANGKAT_DAERAH {
        bigint id PK
        varchar nama
        varchar kode UK
        enum jenis "dinas|badan|kecamatan"
    }
    USERS {
        bigint id PK
        varchar nama
        varchar username UK
        varchar email UK
        varchar password "bcrypt"
        enum peran "admin|developer|operator"
        bigint perangkat_daerah_id FK "nullable"
    }
    PERMINTAAN {
        bigint id PK
        varchar nomor UK
        varchar judul
        enum jenis
        text deskripsi
        date target_tanggal
        enum prioritas "nullable"
        enum status
        bigint perangkat_daerah_id FK
        bigint pemohon_id FK
        bigint developer_id FK "nullable"
    }
    RIWAYAT_STATUS {
        bigint id PK
        bigint permintaan_id FK
        varchar status_dari "nullable"
        varchar status_ke
        bigint user_id FK
        text catatan
        timestamp waktu
    }
    LAMPIRAN {
        bigint id PK
        bigint permintaan_id FK
        varchar nama_file
        varchar path
        int ukuran
        varchar tipe
    }
```
