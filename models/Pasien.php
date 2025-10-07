<?php
class Pasien {
    private $conn;
    private $table_name = "pasien";

    public $id;
    public $nomor_medrec;
    public $nama_pasien;
    public $jenis_kelamin;
    public $nomor_hp;
    public $tanggal_lahir;
    public $alamat;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . "
                  SET nomor_medrec=:nomor_medrec, nama_pasien=:nama_pasien, jenis_kelamin=:jenis_kelamin,
                      nomor_hp=:nomor_hp, tanggal_lahir=:tanggal_lahir, 
                      alamat=:alamat";

        $stmt = $this->conn->prepare($query);

        $this->nomor_medrec = htmlspecialchars(strip_tags($this->nomor_medrec));
        $this->nama_pasien = htmlspecialchars(strip_tags($this->nama_pasien));
        $this->jenis_kelamin = htmlspecialchars(strip_tags($this->jenis_kelamin));
        $this->nomor_hp = htmlspecialchars(strip_tags($this->nomor_hp));
        $this->tanggal_lahir = htmlspecialchars(strip_tags($this->tanggal_lahir));
        $this->alamat = htmlspecialchars(strip_tags($this->alamat));

        $stmt->bindParam(':nomor_medrec', $this->nomor_medrec);
        $stmt->bindParam(':nama_pasien', $this->nama_pasien);
        $stmt->bindParam(':jenis_kelamin', $this->jenis_kelamin);
        $stmt->bindParam(':nomor_hp', $this->nomor_hp);
        $stmt->bindParam(':tanggal_lahir', $this->tanggal_lahir);
        $stmt->bindParam(':alamat', $this->alamat);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY nama_pasien";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . "WHERE id =:id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->nomor_medrec = $row['nomor_medrec'];
            $this->nama_pasien = $row['nama_pasien'];
            $this->jenis_kelamin = $row['jenis_kelamin'];
            $this->nomor_hp = $row['nomor_hp'];
            $this->tanggal_lahir = $row['tanggal_lahir'];
            $this->alamat = $row['alamat'];
            return true;
        }
        return false;
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(':id', $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE pasien SET 
                nomor_medrec = :nomor_medrec,
                nama_pasien = :nama_pasien,
                jenis_kelamin = :jenis_kelamin,
                nomor_hp = :nomor_hp,
                tanggal_lahir = :tanggal_lahir,
                alamat = :alamat
                WHERE id = :id";
    $stmt = $this->conn->prepare($query);

    $stmt->bindParam(':nomor_medrec', $this->nomor_medrec);
    $stmt->bindParam(':nama_pasien', $this->nama_pasien);
    $stmt->bindParam(':jenis_kelamin', $this->jenis_kelamin);
    $stmt->bindParam(':nomor_hp', $this->nomor_hp);
    $stmt->bindParam(':tanggal_lahir', $this->tanggal_lahir);
    $stmt->bindParam(':alamat', $this->alamat);
    $stmt->bindParam(':id', $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function getTotalpasien() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    public function search($keyword) {
        $query = "SELECT * FROM " . $this->table_name . "
        WHERE nama_pasien LIKE :keyword OR nomor_medrec LIKE :keyword
        ORDER BY nama_pasien";

        $stmt = $this->conn->prepare($query);
        $keyword = "%{$keyword}%";
        $stmt->bindParam(':keyword', $keyword);
        $stmt->execute();

        return $stmt;
    }
}
?>
