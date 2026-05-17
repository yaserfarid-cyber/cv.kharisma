USE rental_mobil;

CREATE TABLE IF NOT EXISTS servis_kendaraans (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    mobil_id BIGINT UNSIGNED NULL,
    tanggal_servis DATE NOT NULL,
    jenis_servis VARCHAR(100) NOT NULL,
    bengkel VARCHAR(150) NULL,
    biaya_servis DECIMAL(15,2) NOT NULL DEFAULT 0,
    status_servis ENUM('proses', 'selesai', 'dibatalkan') NOT NULL DEFAULT 'proses',
    catatan TEXT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_servis_mobil_id (mobil_id),

    CONSTRAINT fk_servis_mobil_id
        FOREIGN KEY (mobil_id) REFERENCES mobils(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
);rental_mobilinformation_schemainformation_schemarental_mobil