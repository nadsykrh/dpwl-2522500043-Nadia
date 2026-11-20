<?php

class Pembayaran_model
{
    private mysqli $db;

    public function __construct()
    {
        global $db;
        $this->db = $db;
    }


    /**
     * Mengambil daftar pembayaran DP milik penyewa yang sedang login.
     */
    public function getDaftarPembayaranPenyewa(string $userPlg): array
    {
        $sql = "SELECT
                    b.kode_bayar, b.tgl_wkt_byr, b.ft_byr, b.nominal,
                    b.sttus_byr, b.kode_sewa,
                    s.tgl_mulai, s.tgl_selesai, s.wkt_ambil, s.status_sewa
                FROM t_bayar b
                INNER JOIN t_sewa s ON s.kode_sewa = b.kode_sewa
                WHERE s.user_plg = ? AND b.jns_byr = 'dp'
                ORDER BY b.tgl_wkt_byr DESC, b.kode_bayar DESC";

        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            throw new RuntimeException('Daftar pembayaran gagal disiapkan.');
        }
        $stmt->bind_param('s', $userPlg);
        if (!$stmt->execute()) {
            $stmt->close();
            throw new RuntimeException('Daftar pembayaran gagal diambil.');
        }
        $hasil = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $hasil;
    }

    /**
     * Mengambil pembayaran DP milik penyewa yang sedang login.
     */
    public function getPembayaranPenyewa(
        string $kodeBayar,
        string $userPlg
    ): ?array {
        $sql = "SELECT
                    b.kode_bayar,
                    b.tgl_wkt_byr,
                    b.ft_byr,
                    b.mtode_byr,
                    b.jns_byr,
                    b.nominal,
                    b.sttus_byr,
                    b.tgl_wkt_ver,
                    b.kode_sewa,
                    s.tgl_mulai,
                    s.tgl_selesai,
                    s.wkt_ambil,
                    s.status_sewa
                FROM t_bayar b
                INNER JOIN t_sewa s ON s.kode_sewa = b.kode_sewa
                WHERE b.kode_bayar = ?
                  AND s.user_plg = ?
                  AND b.jns_byr = 'dp'
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            throw new RuntimeException('Data pembayaran gagal disiapkan.');
        }

        $stmt->bind_param('ss', $kodeBayar, $userPlg);
        if (!$stmt->execute()) {
            $stmt->close();
            throw new RuntimeException('Data pembayaran gagal diambil.');
        }

        $data = $stmt->get_result()->fetch_assoc() ?: null;
        $stmt->close();

        return $data;
    }

    /**
     * Menyimpan nama file bukti pada record DP yang sudah dibuat saat checkout.
     * Tidak membuat record pembayaran baru dan tidak mengubah status pending.
     */
    public function simpanBuktiPembayaran(
        string $kodeBayar,
        string $userPlg,
        string $namaFile
    ): bool {
        $sql = "UPDATE t_bayar b
                INNER JOIN t_sewa s ON s.kode_sewa = b.kode_sewa
                SET b.ft_byr = ?,
                    b.tgl_wkt_byr = NOW()
                WHERE b.kode_bayar = ?
                  AND s.user_plg = ?
                  AND b.jns_byr = 'dp'
                  AND b.sttus_byr = 'pending'
                  AND b.ft_byr IS NULL";

        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            throw new RuntimeException('Penyimpanan bukti pembayaran gagal disiapkan.');
        }

        $stmt->bind_param('sss', $namaFile, $kodeBayar, $userPlg);
        $berhasil = $stmt->execute();
        $jumlahBerubah = $stmt->affected_rows;
        $stmt->close();

        if (!$berhasil) {
            throw new RuntimeException('Bukti pembayaran gagal disimpan ke database.');
        }

        return $jumlahBerubah === 1;
    }

    /**
     * Daftar pembayaran DP berstatus pending untuk halaman verifikasi admin.
     */
    public function getDaftarMenungguVerifikasi(): array
    {
        $sql = "SELECT
                    b.kode_bayar,
                    b.tgl_wkt_byr,
                    b.ft_byr,
                    b.nominal,
                    b.sttus_byr,
                    b.kode_sewa,
                    s.tgl_mulai,
                    s.tgl_selesai,
                    s.status_sewa,
                    p.user_plg,
                    p.nm_lngkp,
                    p.no_hp
                FROM t_bayar b
                INNER JOIN t_sewa s ON s.kode_sewa = b.kode_sewa
                INNER JOIN t_penyewa p ON p.user_plg = s.user_plg
                WHERE b.jns_byr = 'dp'
                  AND b.sttus_byr = 'pending'
                ORDER BY b.tgl_wkt_byr ASC, b.kode_bayar ASC";

        $hasil = $this->db->query($sql);
        if (!$hasil) {
            throw new RuntimeException('Daftar pembayaran gagal diambil.');
        }

        return $hasil->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Detail pembayaran untuk pemeriksaan admin.
     */
    public function getDetailPembayaranAdmin(string $kodeBayar): ?array
    {
        $sql = "SELECT
                    b.kode_bayar,
                    b.tgl_wkt_byr,
                    b.ft_byr,
                    b.mtode_byr,
                    b.jns_byr,
                    b.nominal,
                    b.sttus_byr,
                    b.tgl_wkt_ver,
                    b.kode_sewa,
                    s.tgl_mulai,
                    s.tgl_selesai,
                    s.wkt_ambil,
                    s.status_sewa,
                    p.user_plg,
                    p.nm_lngkp,
                    p.no_hp
                FROM t_bayar b
                INNER JOIN t_sewa s ON s.kode_sewa = b.kode_sewa
                INNER JOIN t_penyewa p ON p.user_plg = s.user_plg
                WHERE b.kode_bayar = ?
                  AND b.jns_byr = 'dp'
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            throw new RuntimeException('Detail pembayaran gagal disiapkan.');
        }

        $stmt->bind_param('s', $kodeBayar);
        if (!$stmt->execute()) {
            $stmt->close();
            throw new RuntimeException('Detail pembayaran gagal diambil.');
        }

        $data = $stmt->get_result()->fetch_assoc() ?: null;
        $stmt->close();

        return $data;
    }

    /**
     * Memverifikasi pembayaran dan transaksi dalam satu transaksi database.
     * $keputusan hanya boleh bernilai valid atau invalid.
     */
    public function verifikasiPembayaran(
        string $kodeBayar,
        string $keputusan
    ): bool {
        if (!in_array($keputusan, ['valid', 'invalid'], true)) {
            throw new InvalidArgumentException('Keputusan verifikasi tidak valid.');
        }

        $statusSewa = $keputusan === 'valid' ? 'disetujui' : 'ditolak';

        $this->db->begin_transaction();

        try {
            $sql = "SELECT b.kode_sewa, b.ft_byr, b.sttus_byr
                    FROM t_bayar b
                    WHERE b.kode_bayar = ?
                      AND b.jns_byr = 'dp'
                    FOR UPDATE";

            $stmt = $this->db->prepare($sql);
            if (!$stmt) {
                throw new RuntimeException('Pemeriksaan pembayaran gagal disiapkan.');
            }

            $stmt->bind_param('s', $kodeBayar);
            if (!$stmt->execute()) {
                $stmt->close();
                throw new RuntimeException('Pemeriksaan pembayaran gagal dijalankan.');
            }

            $pembayaran = $stmt->get_result()->fetch_assoc() ?: null;
            $stmt->close();

            if ($pembayaran === null) {
                throw new RuntimeException('Data pembayaran tidak ditemukan.');
            }

            if (($pembayaran['sttus_byr'] ?? '') !== 'pending') {
                throw new RuntimeException('Pembayaran sudah diverifikasi dan tidak dapat diproses kembali.');
            }

            if (empty($pembayaran['ft_byr'])) {
                throw new RuntimeException('Pembayaran belum memiliki bukti transfer.');
            }

            $kodeSewa = (string) $pembayaran['kode_sewa'];

            $stmt = $this->db->prepare(
                "UPDATE t_bayar
                 SET sttus_byr = ?, tgl_wkt_ver = NOW()
                 WHERE kode_bayar = ?
                   AND sttus_byr = 'pending'
                   AND ft_byr IS NOT NULL"
            );
            if (!$stmt) {
                throw new RuntimeException('Pembaruan status pembayaran gagal disiapkan.');
            }

            $stmt->bind_param('ss', $keputusan, $kodeBayar);
            if (!$stmt->execute() || $stmt->affected_rows !== 1) {
                $stmt->close();
                throw new RuntimeException('Status pembayaran gagal diperbarui.');
            }
            $stmt->close();

            $stmt = $this->db->prepare(
                "UPDATE t_sewa
                 SET status_sewa = ?
                 WHERE kode_sewa = ?
                   AND status_sewa = 'diajukan'"
            );
            if (!$stmt) {
                throw new RuntimeException('Pembaruan status transaksi gagal disiapkan.');
            }

            $stmt->bind_param('ss', $statusSewa, $kodeSewa);
            if (!$stmt->execute() || $stmt->affected_rows !== 1) {
                $stmt->close();
                throw new RuntimeException('Status transaksi tidak dapat diperbarui. Verifikasi dibatalkan.');
            }
            $stmt->close();

            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }
}
