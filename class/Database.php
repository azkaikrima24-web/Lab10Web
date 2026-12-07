
<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        $this->conn = new mysqli(
            $config["host"], $config["username"],
            $config["password"], $config["db_name"]
        );

        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email FROM users");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $nama, $email);
        return $stmt->execute();
    }

    public function updateUser($id, $nama, $email)
{
        $stmt = $this->conn->prepare(
            "UPDATE users SET nama = ?, email = ? WHERE id = ?"
    );

    $stmt->bind_param("ssi", $nama, $email, $id);
    return $stmt->execute();
}

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
// Mengambil semua data artikel
    public function getAllArtikel()
    {
        $result = $this->conn->query("SELECT * FROM artikel ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

// Menambahkan artikel
    public function insertArtikel($judul, $kategori, $status, $tag, $isi)
    {
        $stmt = $this->conn->prepare("INSERT INTO artikel (judul, kategori, status, tag, isi)VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $judul, $kategori, $status, $tag, $isi);

        return $stmt->execute();
    }

// Mengubah artikel
    public function updateArtikel($id, $judul, $kategori, $status, $tag, $isi)
    {
        $stmt = $this->conn->prepare(
        "UPDATE artikel SET judul = ?, kategori = ?, status = ?, tag = ?, isi = ? WHERE id = ?"
        );

        $stmt->bind_param(
            "sssssi",
            $judul,
            $kategori,
            $status,
            $tag,
            $isi,
            $id
        );
        return $stmt->execute();
    }

// Menghapus artikel
    public function deleteArtikel($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

// Menambahkan kategori
    public function insertKategori($nama, $deskripsi)
    {
        $stmt = $this->conn->prepare("INSERT INTO kategori (nama, deskripsi) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama, $deskripsi);
        return $stmt->execute();
    }

    // Mengambil semua data kategori
    public function getAllKategori()
    {
        $result = $this->conn->query("SELECT * FROM kategori ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    
    }

    // Mengubah data kategori
    public function updateKategori($id, $nama, $deskripsi)
    {
        $stmt = $this->conn->prepare("UPDATE kategori SET nama = ?, deskripsi = ? WHERE id = ?");
        $stmt->bind_param("ssi", $nama, $deskripsi, $id);
        return $stmt->execute();
    }

    // Menghapus data kategori
    public function deleteKategori($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM kategori WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    
// Mengambil satu artikel berdasarkan ID
    public function getArtikelById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function getAllBarang()
    {
        $result = $this->conn->query("SELECT * FROM data_barang");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    public function insertBarang($nama, $kategori, $harga_jual, $harga_beli, $stok, $gambar)
    {
        $stmt = $this->conn->prepare("INSERT INTO data_barang(nama, kategori, harga_jual, harga_beli, stok, gambar)VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param(
            "ssssss",
            $nama,
            $kategori,
            $harga_jual,
            $harga_beli,
            $stok,
            $gambar
        );

        return $stmt->execute();
    }

    public function updateBarang($id, $nama, $kategori, $harga_jual, $harga_beli, $stok, $gambar)
    {
        $stmt = $this->conn->prepare("UPDATE data_barang SET nama = ?, kategori = ?, harga_jual = ?, harga_beli = ?, stok = ?, gambar = COALESCE(?, gambar) WHERE id_barang = ?");
        $stmt->bind_param(
            "ssssssi",
            $nama,
            $kategori,
            $harga_jual,
            $harga_beli,
            $stok,
            $gambar,
            $id
        );
        return $stmt->execute();
    }

    public function getBarangById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM data_barang WHERE id_barang = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_assoc();
    }

    public function close()
    {
        $this->conn->close();
    }
    public function deleteBarang($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM data_barang WHERE id_barang = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }


    // Mencari pengguna berdasarkan email
    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_assoc() ?: null;
    }

    // Mendaftarkan pengguna baru
    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";

        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);

        return $stmt->execute();
    }

}
?>