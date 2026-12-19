CREATE DATABASE projectPBD;
USE projectPBD;

-- DDL

CREATE TABLE satuan (
	idsatuan INT AUTO_INCREMENT PRIMARY KEY,
    nama_satuan VARCHAR(45) NOT NULL,
    status TINYINT NOT NULL DEFAULT 1
    );
SELECT * FROM satuan;

CREATE TABLE barang (
	idbarang INT AUTO_INCREMENT PRIMARY KEY,
    jenis CHAR(1) NOT NULL,
    nama VARCHAR(45) NOT NULL,
    status TINYINT NOT NULL DEFAULT 1,
    harga INT NOT NULL
    );
SELECT * FROM barang;

CREATE TABLE vendor (
	idvendor INT AUTO_INCREMENT PRIMARY KEY,
    nama_vendor VARCHAR(100) NOT NULL,
    badan_hukum CHAR(1) NOT NULL,
    status CHAR(1) NOT NULL
    );
SELECT * FROM vendor;

CREATE TABLE `user` (
	iduser INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(45) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL
    );
SELECT * FROM `user`;

CREATE TABLE role (
	idrole INT AUTO_INCREMENT PRIMARY KEY,
    nama_role VARCHAR(100) NOT NULL
    );
SELECT * FROM role;

CREATE TABLE margin_penjualan (
	idmargin_penjualan INT AUTO_INCREMENT PRIMARY KEY,
    created_at TIMESTAMP NOT NULL DEFAULT NOW(),
    persen DOUBLE NOT NULL,
    status TINYINT NOT NULL DEFAULT 1,
    updated_at TIMESTAMP NOT NULL DEFAULT NOW()
    );
SELECT * FROM margin_penjualan;

CREATE TABLE kartu_stok (
	idkartu_stok BIGINT AUTO_INCREMENT PRIMARY KEY,
    jenis_transaksi CHAR(1) NOT NULL,
    masuk INT NOT NULL DEFAULT 0,
    keluar INT NOT NULL DEFAULT 0,
    stock INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT NOW(),
    idtransaksi INT NOT NULL
    );
SELECT * FROM kartu_stok;

CREATE TABLE penerimaan (
	idpenerimaan BIGINT AUTO_INCREMENT PRIMARY KEY,
    created_at TIMESTAMP NOT NULL DEFAULT NOW(),
    status CHAR(1) NOT NULL
    );
SELECT * FROM penerimaan;

CREATE TABLE detail_penerimaan (
	iddetail_penerimaan BIGINT AUTO_INCREMENT PRIMARY KEY,
    jumlah_terima INT NOT NULL,
    harga_satuan_terima INT NOT NULL,
    sub_total_terima INT NOT NULL
    );
SELECT * FROM detail_penerimaan;

CREATE TABLE pengadaan (
	idpengadaan BIGINT AUTO_INCREMENT PRIMARY KEY,
    timestamp TIMESTAMP NOT NULL DEFAULT NOW(),
    status CHAR(1) NOT NULL,
    subtotal_nilai INT NOT NULL,
    ppn INT NOT NULL,
    total_nilai INT NOT NULL
    );
SELECT * FROM pengadaan;

CREATE TABLE detail_pengadaan (
	iddetail_pengadaan BIGINT AUTO_INCREMENT PRIMARY KEY,
    harga_satuan INT NOT NULL,
    jumlah INT NOT NULL,
    sub_total INT NOT NULL
    );
SELECT * FROM detail_pengadaan;

CREATE TABLE penjualan (
	idpenjualan INT AUTO_INCREMENT PRIMARY KEY,
    created_at TIMESTAMP NOT NULL DEFAULT NOW(),
    subtotal_nilai INT NOT NULL,
    ppn INT NOT NULL,
    total_nilai INT NOT NULL
	);
SELECT * FROM penjualan;

CREATE TABLE detail_penjualan (
	iddetail_penjualan BIGINT AUTO_INCREMENT PRIMARY KEY,
    harga_satuan INT NOT NULL,
    jumlah INT NOT NULL,
    subtotal INT NOT NULL
    );
SELECT * FROM detail_penjualan;

CREATE TABLE `retur` (
	idretur BIGINT AUTO_INCREMENT PRIMARY KEY,
    created_at TIMESTAMP NOT NULL DEFAULT NOW()
    );
SELECT * FROM `retur`;

CREATE TABLE detail_retur (
	iddetail_retur INT AUTO_INCREMENT PRIMARY KEY,
    jumlah INT NOT NULL,
    alasan VARCHAR(200) NOT NULL
    );
SELECT * FROM detail_retur;

ALTER TABLE barang
	ADD idsatuan INT NOT NULL,
	ADD CONSTRAINT FOREIGN KEY (idsatuan) REFERENCES satuan(idsatuan)
	ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `user`
	ADD idrole INT NOT NULL,
	ADD CONSTRAINT FOREIGN KEY (idrole) REFERENCES role(idrole)
	ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE margin_penjualan
	ADD iduser INT NOT NULL,
	ADD CONSTRAINT FOREIGN KEY (iduser) REFERENCES `user`(iduser)
	ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE kartu_stok
	ADD idbarang INT NOT NULL,
	ADD CONSTRAINT FOREIGN KEY (idbarang) REFERENCES barang(idbarang)
	ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE penerimaan
	ADD idpengadaan BIGINT NOT NULL,
	ADD CONSTRAINT FOREIGN KEY (idpengadaan) REFERENCES pengadaan(idpengadaan)
	ON DELETE CASCADE ON UPDATE CASCADE,
	ADD iduser INT NOT NULL,
	ADD CONSTRAINT FOREIGN KEY (iduser) REFERENCES `user`(iduser)
	ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE detail_penerimaan
	ADD idpenerimaan BIGINT NOT NULL,
	ADD CONSTRAINT FOREIGN KEY (idpenerimaan) REFERENCES penerimaan(idpenerimaan)
	ON DELETE CASCADE ON UPDATE CASCADE,
	ADD barang_idbarang INT NOT NULL,
	ADD CONSTRAINT FOREIGN KEY (barang_idbarang) REFERENCES barang(idbarang)
	ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE pengadaan
	ADD user_iduser INT NOT NULL,
	ADD CONSTRAINT FOREIGN KEY (user_iduser) REFERENCES `user`(iduser)
	ON DELETE CASCADE ON UPDATE CASCADE,
	ADD vendor_idvendor INT NOT NULL,
	ADD CONSTRAINT FOREIGN KEY (vendor_idvendor) REFERENCES vendor(idvendor)
	ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE detail_pengadaan
	ADD idbarang INT NOT NULL,
	ADD CONSTRAINT FOREIGN KEY (idbarang) REFERENCES barang(idbarang)
	ON DELETE CASCADE ON UPDATE CASCADE,
	ADD idpengadaan BIGINT NOT NULL,
	ADD CONSTRAINT FOREIGN KEY (idpengadaan) REFERENCES pengadaan(idpengadaan)
	ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE penjualan
	ADD iduser INT NOT NULL,
	ADD CONSTRAINT FOREIGN KEY (iduser) REFERENCES `user`(iduser)
	ON DELETE CASCADE ON UPDATE CASCADE,
	ADD idmargin_penjualan INT NOT NULL,
	ADD CONSTRAINT FOREIGN KEY (idmargin_penjualan) REFERENCES margin_penjualan(idmargin_penjualan)
	ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE detail_penjualan
	ADD penjualan_idpenjualan INT NOT NULL,
	ADD CONSTRAINT FOREIGN KEY (penjualan_idpenjualan) REFERENCES penjualan(idpenjualan)
	ON DELETE CASCADE ON UPDATE CASCADE,
	ADD idbarang INT NOT NULL,
	ADD CONSTRAINT FOREIGN KEY (idbarang) REFERENCES barang(idbarang)
	ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `retur`
	ADD idpenerimaan BIGINT NOT NULL,
	ADD CONSTRAINT FOREIGN KEY (idpenerimaan) REFERENCES penerimaan(idpenerimaan)
	ON DELETE CASCADE ON UPDATE CASCADE,
	ADD iduser INT NOT NULL,
	ADD CONSTRAINT FOREIGN KEY (iduser) REFERENCES `user`(iduser)
	ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE detail_retur
	ADD idretur BIGINT NOT NULL,
	ADD CONSTRAINT FOREIGN KEY (idretur) REFERENCES `retur`(idretur)
	ON DELETE CASCADE ON UPDATE CASCADE,
	ADD iddetail_penerimaan BIGINT NOT NULL,
	ADD CONSTRAINT FOREIGN KEY (iddetail_penerimaan) REFERENCES detail_penerimaan(iddetail_penerimaan)
	ON DELETE CASCADE ON UPDATE CASCADE;

-- DML

INSERT INTO satuan(nama_satuan, status) VALUES
("Pcs", 1), ("Box", 1), ("Pack", 1), ("Set", 1), ("Unit", 1);

INSERT INTO barang(jenis, nama, status, harga, idsatuan) VALUES
("N", "Nuigurumi Koarais", 1, 500000, 1), ("S", "Acrylic Stand Kitsurii", 1, 250000, 1),
("K", "Acrylic Keychain Usashine", 1, 150000, 1), ("B", "Can Badges Kitsurii", 1, 60000, 1), ("C", "Cheki Koarais", 1, 60000, 3);

INSERT INTO vendor(nama_vendor, badan_hukum, status) VALUES
("Pekalongan", "Y", "A"), ("CetakPacar", "N", "A"), ("GADOGADO", "Y", "A"), ("Dollpro", "Y", "A"), ("SurgaVNYL", "Y", "N");

INSERT INTO role(nama_role) VALUES
("Admin"), ("Manager"), ("Kasir"), ("Staf Pengadaan"), ("Staf Gudang");

INSERT INTO `user`(username, password, idrole) VALUES
("SabitKuasa", "sabit123", 1), ("Mitya123", "MityaVodya", 2), ("NagaPerak", "momongarules", 3),
("kulisawit", "antekantekamerika", 4), ("IkeJoshi","dirgahayu1", 5);
-- admin, manager sekaligus penghitung

INSERT INTO margin_penjualan(persen, status, iduser) VALUES
(10.0, 1, 1), (15.0, 1, 1), (20.0, 1, 2), (25.0, 1, 1), (30.0, 0, 2);

-- VIEW

-- VIEW

CREATE OR REPLACE VIEW V_SATUAN AS
SELECT idsatuan AS NO, nama_satuan AS 'Tipe Satuan', status AS Status
FROM satuan;

SELECT * FROM V_SATUAN;

CREATE OR REPLACE VIEW V_BARANG AS
SELECT b.idbarang AS NO, b.nama AS 'Nama Merchandise', b.jenis AS Kategori, b.status AS Status, b.harga AS Harga, s.nama_satuan AS 'Tipe Satuan'
FROM barang b JOIN satuan s
ON b.idsatuan = s.idsatuan;

SELECT * FROM V_BARANG;

CREATE OR REPLACE VIEW V_VENDOR AS
SELECT idvendor AS NO, nama_vendor AS Vendor, badan_hukum AS "Badan Hukum", status AS Status
FROM vendor;

SELECT * FROM V_VENDOR;

CREATE OR REPLACE VIEW V_ROLE AS
SELECT idrole AS NO, nama_role AS Role
FROM role;

SELECT * FROM V_ROLE;

CREATE OR REPLACE VIEW V_USER AS
SELECT u.iduser AS NO, u.username AS Username, r.nama_role AS Role
FROM `user` u JOIN role r
ON u.idrole = r.idrole;

SELECT * FROM V_USER;

CREATE OR REPLACE VIEW V_MARJUL AS
SELECT m.idmargin_penjualan AS NO, m.persen AS Persentase, m.created_at AS Dibuat, m.updated_at AS Diupdate, m.status AS Status, u.username AS PJ
FROM margin_penjualan m JOIN `user`u
ON m.iduser = u.iduser;

SELECT * FROM V_MARJUL;

CREATE OR REPLACE VIEW V_PENGADAAN AS
SELECT p.idpengadaan AS NO,
p.timestamp AS Tanggal,
CASE p.status
	WHEN "P" THEN "Proses"
    WHEN "S" THEN "Sebagian"
    WHEN "D" THEN "Selesai"
    ELSE p.status
END AS Status,
p.subtotal_nilai AS Subtotal,
p.ppn AS PPN,
p.total_nilai AS Total,
u.username AS PJ,
v.idvendor AS Vendor
FROM pengadaan p JOIN `user` u
ON p.user_iduser = u.iduser
JOIN vendor v
ON p.vendor_idvendor = v.idvendor;

SELECT * FROM V_PENGADAAN;

CREATE OR REPLACE VIEW V_DETAIL_PENGADAAN AS
SELECT dp.iddetail_pengadaan AS NO,
dp.harga_satuan AS Harga,
dp.jumlah AS Jumlah,
dp.sub_total AS Subtotal,
b.idbarang AS "Nama Merchandise",
p.idpengadaan AS "NO PENGADAAN"
FROM detail_pengadaan dp JOIN barang b
ON b.idbarang = dp.idbarang
JOIN pengadaan p
ON p.idpengadaan = dp.idpengadaan;

SELECT * FROM V_DETAIL_PENGADAAN;


CREATE OR REPLACE VIEW V_PENERIMAAN AS
SELECT pn.idpenerimaan AS NO,
       pn.created_at   AS Tanggal,
       pn.idpengadaan  AS Pengadaan,
       u.username      AS PJ,
       CASE pn.status
            WHEN 'D' THEN 'Diterima'
            ELSE pn.status
       END             AS Status
FROM penerimaan pn
JOIN `user` u ON pn.iduser = u.iduser;

CREATE OR REPLACE VIEW V_DETAIL_PENERIMAAN AS
SELECT d.iddetail_penerimaan AS NO,
       d.idpenerimaan        AS Penerimaan,
       b.nama                AS 'Nama Merchandise',
       d.jumlah_terima       AS 'Jumlah Terima',
       d.harga_satuan_terima AS 'Harga Satuan',
       d.sub_total_terima    AS Subtotal
FROM detail_penerimaan d
JOIN barang b ON d.barang_idbarang = b.idbarang;

CREATE OR REPLACE VIEW V_KARTU_STOK AS
SELECT k.idkartu_stok AS NO,
       k.created_at   AS Tanggal,
       b.nama         AS 'Nama Merchandise',
       CASE k.jenis_transaksi
            WHEN 'P' THEN 'Penerimaan'
            WHEN 'J' THEN 'Penjualan'
            ELSE k.jenis_transaksi
       END            AS Transaksi,
       k.masuk        AS Masuk,
       k.keluar       AS Keluar,
       k.stock        AS Stok,
       k.idbarang     AS Barang
FROM kartu_stok k
JOIN barang b ON k.idbarang = b.idbarang;

CREATE OR REPLACE VIEW V_PENJUALAN AS
SELECT j.idpenjualan    AS NO,
       j.created_at     AS Tanggal,
       u.username       AS Kasir,
       m.persen         AS 'Margin (%)',
       j.subtotal_nilai AS Subtotal,
       j.ppn            AS PPN,
       j.total_nilai    AS Total
FROM penjualan j
JOIN `user` u           ON j.iduser = u.iduser
JOIN margin_penjualan m ON j.idmargin_penjualan = m.idmargin_penjualan;

CREATE OR REPLACE VIEW V_DETAIL_PENJUALAN AS
SELECT d.iddetail_penjualan    AS NO,
       d.penjualan_idpenjualan AS Penjualan,
       b.nama                  AS 'Nama Merchandise',
       d.jumlah                AS Jumlah,
       d.harga_satuan          AS 'Harga Satuan',
       d.subtotal              AS Subtotal
FROM detail_penjualan d
JOIN barang b ON d.idbarang = b.idbarang;


-- VIEW BARANG AKTIF


CREATE OR REPLACE VIEW V_AKTIF_SATUAN AS
SELECT idsatuan AS NO, nama_satuan AS 'Tipe Satuan'
FROM satuan
WHERE status = 1;

SELECT * FROM V_AKTIF_SATUAN;

CREATE OR REPLACE VIEW V_AKTIF_BARANG AS
SELECT b.idbarang AS NO, b.nama AS 'Nama Merchandise', b.jenis AS Kategori, b.harga AS Harga, s.nama_satuan AS 'Tipe Satuan'
FROM barang b JOIN satuan s
ON b.idsatuan = s.idsatuan
WHERE b.status = 1;

SELECT * FROM V_AKTIF_BARANG;

CREATE OR REPLACE VIEW V_AKTIF_VENDOR AS
SELECT idvendor AS NO, nama_vendor AS Vendor
FROM vendor
WHERE status = 'A';

SELECT * FROM V_AKTIF_VENDOR;

CREATE OR REPLACE VIEW V_AKTIF_MARJUL AS
SELECT m.idmargin_penjualan AS NO, m.persen AS Persentase, m.created_at AS Dibuat, m.updated_at AS Diupdate, u.username AS PJ
FROM margin_penjualan m JOIN `user`u
ON m.iduser = u.iduser
WHERE m.status = 1;

SELECT * FROM V_AKTIF_MARJUL;

-- stok barang
CREATE OR REPLACE VIEW V_STOK_BARANG AS
SELECT b.idbarang   AS NO,
	   b.jenis AS Kategori,
       b.nama       AS 'Nama Merchandise',
       s.nama_satuan AS 'Tipe Satuan',
       COALESCE((SELECT k.stock
                 FROM kartu_stok k
                 WHERE k.idbarang = b.idbarang
                 ORDER BY k.idkartu_stok DESC
                 LIMIT 1), 0) AS Stok
FROM barang b
JOIN satuan s ON b.idsatuan = s.idsatuan
WHERE b.status = 1;

CREATE OR REPLACE VIEW V_STOK_BARANG AS
SELECT b.idbarang AS NO,
b.nama AS 'Nama Merchandise',
b.jenis AS Kategori, b.status AS Status,
b.harga AS Harga, s.nama_satuan AS 'Tipe Satuan',
COALESCE((SELECT k.stock
                 FROM kartu_stok k
                 WHERE k.idbarang = b.idbarang
                 ORDER BY k.idkartu_stok DESC
                 LIMIT 1), 0) AS Stok
FROM barang b
JOIN satuan s ON b.idsatuan = s.idsatuan;





CREATE OR REPLACE VIEW V_PENGADAAN AS
SELECT p.idpengadaan AS NO,
       p.timestamp   AS Tanggal,
       CASE p.status
            WHEN 'P' THEN 'Proses'
            WHEN 'S' THEN 'Sebagian'
            WHEN 'D' THEN 'Selesai'
            ELSE p.status
       END           AS Status,
       p.status      AS KodeStatus,
       p.subtotal_nilai AS Subtotal,
       p.ppn         AS PPN,
       p.total_nilai AS Total,
       u.username    AS PJ,
       v.nama_vendor AS Vendor
FROM pengadaan p
JOIN `user` u ON p.user_iduser = u.iduser
JOIN vendor v ON p.vendor_idvendor = v.idvendor;

CREATE OR REPLACE VIEW V_DETAIL_PENGADAAN AS
SELECT dp.iddetail_pengadaan AS NO,
       dp.harga_satuan       AS Harga,
       dp.jumlah             AS Jumlah,
       dp.sub_total          AS Subtotal,
       b.nama                AS 'Nama Merchandise',
       dp.idbarang           AS IdBarang,
       dp.idpengadaan        AS 'NO PENGADAAN'
FROM detail_pengadaan dp
JOIN barang b ON b.idbarang = dp.idbarang;

CREATE OR REPLACE VIEW V_KARTU_STOK AS
SELECT k.idkartu_stok AS NO,
       k.created_at   AS Tanggal,
       b.nama         AS 'Nama Merchandise',
       CASE k.jenis_transaksi
            WHEN 'P' THEN 'Penerimaan'
            WHEN 'J' THEN 'Penjualan'
            WHEN 'R' THEN 'Retur'
            WHEN 'K' THEN 'Koreksi'
            ELSE k.jenis_transaksi
       END            AS Transaksi,
       k.jenis_transaksi AS KodeTransaksi,
       k.masuk        AS Masuk,
       k.keluar       AS Keluar,
       k.stock        AS Stok,
       k.idbarang     AS Barang
FROM kartu_stok k
JOIN barang b ON k.idbarang = b.idbarang;


-- fucntion
SHOW FUNCTION STATUS  WHERE Db = 'test2';

DROP FUNCTION IF EXISTS hitungSubtotal;
DROP FUNCTION IF EXISTS hitungPPN;
DROP FUNCTION IF EXISTS hargaJual;
DROP FUNCTION IF EXISTS stokBarangSaatIni;

DELIMITER $$
CREATE FUNCTION hitungSubtotal (p_jumlahbeli INT, p_harga INT)
RETURNS INT
DETERMINISTIC
BEGIN
	RETURN (p_jumlahbeli * p_harga);
END $$
DELIMITER ;

-- ppn 11%
DELIMITER $$
CREATE FUNCTION hitungPPN (p_subtotal INT)
RETURNS INT
DETERMINISTIC
BEGIN
	RETURN ROUND(p_subtotal * 0.11);
END $$
DELIMITER ;

-- stok barang saat ini
DELIMITER $$
CREATE FUNCTION stokBarangSaatIni(p_idbarang INT)
RETURNS INT
READS SQL DATA
BEGIN
	DECLARE STOK INT;

	SELECT stock INTO STOK
	FROM kartu_stok
	WHERE idbarang = p_idbarang
	ORDER BY idkartu_stok DESC LIMIT 1;

    RETURN COALESCE(STOK, 0);
END $$
DELIMITER ;

-- harga jual tanpa variabel global
DELIMITER $$
CREATE FUNCTION hargaJual(p_idbarang INT)
RETURNS INT
READS SQL DATA
BEGIN
	DECLARE HARGAMARJUL DOUBLE;
    DECLARE HARGABARANG DOUBLE;
    DECLARE MARJUL DOUBLE;

	SELECT harga INTO HARGABARANG FROM barang
    WHERE idbarang = p_idbarang;

	SELECT persentase INTO MARJUL FROM V_AKTIF_MARJUL;

    SET HARGAMARJUL = HARGABARANG * (MARJUL/100);

    RETURN (HARGABARANG + HARGAMARJUL);
END $$
DELIMITER ;

-- sp

SHOW PROCEDURE STATUS WHERE Db = 'test2';

DROP PROCEDURE IF EXISTS aktifinMarjul;
DROP PROCEDURE IF EXISTS tambahPengadaan;
DROP PROCEDURE IF EXISTS tambahDetailPengadaan;
DROP PROCEDURE IF EXISTS tambahPenerimaan;
DROP PROCEDURE IF EXISTS tambahDetailPenerimaan;
DROP PROCEDURE IF EXISTS tambahPenjualan;
DROP PROCEDURE IF EXISTS tambahDetailPenjualan;

-- aktifin margin penjualan
DELIMITER $$
CREATE PROCEDURE aktifinMarjul(p_idmargin INT)
READS SQL DATA
BEGIN
	UPDATE margin_penjualan
    SET status = 0
    WHERE status = 1;

    UPDATE margin_penjualan
    SET status = 1
    WHERE idmargin_penjualan = p_idmargin;

    UPDATE margin_penjualan
    SET updated_at = NOW()
    WHERE idmargin_penjualan = p_idmargin;
END $$
DELIMITER ;

DELIMITER $$
CREATE PROCEDURE tambahPengadaan (
IN p_iduser INT,
IN p_idvendor INT,
IN p_harga INT,
IN p_jumlah INT,
IN p_idbarang INT,
OUT p_idpengadaan BIGINT
)
BEGIN
	DECLARE v_ppn INT;
    DECLARE v_subtotal INT;
    DECLARE v_total INT;

    SET v_subtotal = hitungSubtotal(p_jumlah, p_harga);
    SET v_ppn = hitungPPN(v_subtotal);

    -- headernya
    INSERT INTO pengadaan
    (status, subtotal_nilai, ppn, total_nilai, user_iduser, vendor_idvendor)
    VALUES
    ("P", v_subtotal, v_ppn, (v_subtotal + v_ppn), p_iduser, p_idvendor);

    SET p_idpengadaan = LAST_INSERT_ID();

    INSERT INTO detail_pengadaan
    (harga_satuan, jumlah, sub_total, idbarang, idpengadaan)
    VALUES
    (p_harga, p_jumlah, v_subtotal, p_idbarang, p_idpengadaan);
END $$

CREATE PROCEDURE tambahDetailPengadaan (
IN p_harga INT,
IN p_jumlah INT,
IN p_idbarang INT,
IN p_idpengadaan INT
)
READS SQL DATA
BEGIN
	DECLARE v_subtotal INT;
    DECLARE v_subtotalheader INT;
    DECLARE v_ppn INT;

    SET v_subtotal = hitungSubtotal(p_jumlah, p_harga);

    INSERT INTO detail_pengadaan
    (harga_satuan, jumlah, sub_total, idbarang, idpengadaan)
    VALUES
    (p_harga, p_jumlah, v_subtotal, p_idbarang, p_idpengadaan);

    -- hitung ulang total dari SEMUA detail pengadaan ini
    SET v_subtotalheader = (SELECT SUM(sub_total)
                         FROM detail_pengadaan
                         WHERE idpengadaan = p_idpengadaan);
    SET v_ppn = hitungPPN(v_subtotalhdr);

	-- update header
    UPDATE pengadaan
    SET subtotal_nilai = v_subtotalhdr,
        ppn            = v_ppn,
        total_nilai    = v_subtotalhdr + v_ppn
    WHERE idpengadaan = p_idpengadaan;

END $$
DELIMITER ;



DELIMITER $$
CREATE PROCEDURE tambahPenerimaan(
    IN p_iduser        INT,
    IN p_idpengadaan   BIGINT,
    IN p_hargasatuan   INT,
    IN p_jumlahterima  INT,
    IN p_idbarang      INT)
BEGIN
    DECLARE v_subtotal INT;
    DECLARE v_idpenerimaan BIGINT;

    SET v_subtotal = hitungSubtotal(p_jumlahterima, p_hargasatuan);

    -- 1. header
    INSERT INTO penerimaan (status, idpengadaan, iduser)
    VALUES ('D', p_idpengadaan, p_iduser);

    -- 2. simpan id header yang baru jadi
    SET v_idpenerimaan = LAST_INSERT_ID();

    -- 3. detail (trigger di bawah otomatis mengisi kartu_stok & status pengadaan)
    INSERT INTO detail_penerimaan
        (jumlah_terima, harga_satuan_terima, sub_total_terima, idpenerimaan, barang_idbarang)
    VALUES
        (p_jumlahterima, p_hargasatuan, v_subtotal, v_idpenerimaan, p_idbarang);
END$$


CREATE PROCEDURE tambahDetailPenerimaan(
    IN p_hargasatuan   INT,
    IN p_jumlahterima  INT,
    IN p_idbarang      INT,
    IN p_idpenerimaan  BIGINT)
BEGIN
    DECLARE v_subtotal INT;

    SET v_subtotal = hitungSubtotal(p_jumlahterima, p_hargasatuan);

    INSERT INTO detail_penerimaan
        (jumlah_terima, harga_satuan_terima, sub_total_terima, idpenerimaan, barang_idbarang)
    VALUES
        (p_jumlahterima, p_hargasatuan, v_subtotal, p_idpenerimaan, p_idbarang);
END$$

DELIMITER ;







DELIMITER $$

CREATE PROCEDURE tambahPenjualan(
    IN p_iduser    INT,
    IN p_jumlah    INT,
    IN p_idbarang  INT)
BEGIN
    DECLARE v_idmargin    INT;
    DECLARE v_idpenjualan INT;

    -- margin yang sedang aktif (kolom NO di view = idmargin_penjualan)
    SET v_idmargin = (SELECT `NO` FROM V_AKTIF_MARJUL);

    -- 1. header (3 kolom total diisi 0 dulu, nanti ditimpa trigger)
    INSERT INTO penjualan
        (subtotal_nilai, ppn, total_nilai, iduser, idmargin_penjualan)
    VALUES
        (0, 0, 0, p_iduser, v_idmargin);

    -- 2. simpan id header yang baru jadi
    SET v_idpenjualan = LAST_INSERT_ID();

    -- 3. detail. harga_satuan & subtotal diisi 0 sebagai placeholder,
    --    trigger BEFORE INSERT yang mengisi nilai sebenarnya
    INSERT INTO detail_penjualan
        (harga_satuan, jumlah, subtotal, penjualan_idpenjualan, idbarang)
    VALUES
        (0, p_jumlah, 0, v_idpenjualan, p_idbarang);

    -- id ini dipakai kalau mau menambah barang berikutnya
    SELECT v_idpenjualan AS idpenjualan;
END$$


CREATE PROCEDURE tambahDetailPenjualan(
    IN p_jumlah       INT,
    IN p_idbarang     INT,
    IN p_idpenjualan  INT)
BEGIN
    INSERT INTO detail_penjualan
        (harga_satuan, jumlah, subtotal, penjualan_idpenjualan, idbarang)
    VALUES
        (0, p_jumlah, 0, p_idpenjualan, p_idbarang);
END$$
DELIMITER ;

DELIMITER $$
CREATE PROCEDURE tambahDetailPengadaan (
    IN p_harga INT,
    IN p_jumlah INT,
    IN p_idbarang INT,
    IN p_idpengadaan BIGINT
)
MODIFIES SQL DATA
BEGIN
    DECLARE v_subtotal INT;
    DECLARE v_subtotalhdr INT;
    DECLARE v_ppn INT;

    SET v_subtotal = hitungSubtotal(p_jumlah, p_harga);

    INSERT INTO detail_pengadaan
        (harga_satuan, jumlah, sub_total, idbarang, idpengadaan)
    VALUES
        (p_harga, p_jumlah, v_subtotal, p_idbarang, p_idpengadaan);

    -- hitung ulang total dari SEMUA detail pengadaan ini
    SET v_subtotalhdr = (SELECT SUM(sub_total)
                         FROM detail_pengadaan
                         WHERE idpengadaan = p_idpengadaan);
    SET v_ppn = hitungPPN(v_subtotalhdr);

    UPDATE pengadaan
    SET subtotal_nilai = v_subtotalhdr,
        ppn            = v_ppn,
        total_nilai    = v_subtotalhdr + v_ppn
    WHERE idpengadaan = p_idpengadaan;
END $$
DELIMITER ;

-- trigger
SHOW TRIGGERS FROM test2;
DROP TRIGGER IF EXISTS triggerTambahStok;
DROP TRIGGER IF EXISTS triggerKurangStok;
DROP TRIGGER IF EXISTS trg_detail_penjualan_ai;


DELIMITER $$
CREATE TRIGGER triggerTambahStok
AFTER INSERT ON detail_penerimaan
FOR EACH ROW
BEGIN
    DECLARE v_stok        INT;
    DECLARE v_idpengadaan BIGINT;

    -- (1) kartu stok: barang masuk
    SET v_stok = stokBarangSaatIni(NEW.barang_idbarang);

    INSERT INTO kartu_stok
        (jenis_transaksi, masuk, keluar, stock, idtransaksi, idbarang)
    VALUES
        ('P', NEW.jumlah_terima, 0, v_stok + NEW.jumlah_terima,
         NEW.iddetail_penerimaan, NEW.barang_idbarang);

    -- (2) status pengadaan
    --     'S' kalau masih ada barang yang jumlah terimanya kurang dari jumlah pesanan,
    --     'D' kalau semua barang sudah lengkap
    SET v_idpengadaan = (SELECT idpengadaan
                         FROM penerimaan
                         WHERE idpenerimaan = NEW.idpenerimaan);

    UPDATE pengadaan
    SET status = IF(NOT EXISTS (SELECT 1
                                FROM detail_pengadaan dp
                                WHERE dp.idpengadaan = v_idpengadaan
                                  AND dp.jumlah > (SELECT COALESCE(SUM(dt.jumlah_terima), 0)
                                                   FROM detail_penerimaan dt
                                                   JOIN penerimaan pn ON pn.idpenerimaan = dt.idpenerimaan
                                                   WHERE pn.idpengadaan = v_idpengadaan
                                                     AND dt.barang_idbarang = dp.idbarang)),
                    'D', 'S')
    WHERE idpengadaan = v_idpengadaan;
END$$
DELIMITER ;


SHOW TRIGGERS FROM test2;
DROP TRIGGER IF EXISTS triggerTambahStok;
DROP TRIGGER IF EXISTS triggerHargaJual;
DROP TRIGGER IF EXISTS triggerKurangStok;


DELIMITER $$
CREATE TRIGGER triggerTambahStok
AFTER INSERT ON detail_penerimaan
FOR EACH ROW
BEGIN
    DECLARE v_stok        INT;
    DECLARE v_idpengadaan BIGINT;

    -- (1) kartu stok: barang masuk
    SET v_stok = stokBarangSaatIni(NEW.barang_idbarang);

    INSERT INTO kartu_stok
        (jenis_transaksi, masuk, keluar, stock, idtransaksi, idbarang)
    VALUES
        ('P', NEW.jumlah_terima, 0, v_stok + NEW.jumlah_terima,
         NEW.iddetail_penerimaan, NEW.barang_idbarang);

    -- (2) status pengadaan
    --     'S' kalau masih ada barang yang jumlah terimanya kurang dari jumlah pesanan,
    --     'D' kalau semua barang sudah lengkap
    SET v_idpengadaan = (SELECT idpengadaan
                         FROM penerimaan
                         WHERE idpenerimaan = NEW.idpenerimaan);

    UPDATE pengadaan
    SET status = IF(NOT EXISTS (SELECT 1
                                FROM detail_pengadaan dp
                                WHERE dp.idpengadaan = v_idpengadaan
                                  AND dp.jumlah > (SELECT COALESCE(SUM(dt.jumlah_terima), 0)
                                                   FROM detail_penerimaan dt
                                                   JOIN penerimaan pn ON pn.idpenerimaan = dt.idpenerimaan
                                                   WHERE pn.idpengadaan = v_idpengadaan
                                                     AND dt.barang_idbarang = dp.idbarang)),
                    'D', 'S')
    WHERE idpengadaan = v_idpengadaan;
END$$
DELIMITER ;


DELIMITER $$
CREATE TRIGGER triggerHargaJual
BEFORE INSERT ON detail_penjualan
FOR EACH ROW
BEGIN
    SET NEW.harga_satuan = hargaJual(NEW.idbarang);
    SET NEW.subtotal     = hitungSubtotal(NEW.jumlah, NEW.harga_satuan);
END$$

-- AFTER INSERT: baris sudah tersimpan, sekarang ubah tabel lain

CREATE TRIGGER triggerKurangStok
AFTER INSERT ON detail_penjualan
FOR EACH ROW
BEGIN
    DECLARE v_stok        INT;
    DECLARE v_subtotalhdr INT;
    DECLARE v_ppn         INT;

    -- (1) kartu stok: barang keluar
    SET v_stok = stokBarangSaatIni(NEW.idbarang);

    INSERT INTO kartu_stok
        (jenis_transaksi, masuk, keluar, stock, idtransaksi, idbarang)
    VALUES
        ('J', 0, NEW.jumlah, v_stok - NEW.jumlah,
         NEW.iddetail_penjualan, NEW.idbarang);

    -- (2) header: hitung ulang dari SEMUA detail penjualan ini
    SET v_subtotalhdr = (SELECT SUM(subtotal)
                         FROM detail_penjualan
                         WHERE penjualan_idpenjualan = NEW.penjualan_idpenjualan);
    SET v_ppn = hitungPPN(v_subtotalhdr);

    UPDATE penjualan
    SET subtotal_nilai = v_subtotalhdr,
        ppn            = v_ppn,
        total_nilai    = v_subtotalhdr + v_ppn
    WHERE idpenjualan = NEW.penjualan_idpenjualan;
END$$

DELIMITER ;
