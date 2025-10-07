<?php
class Dokter {
    private $conn;
    private $table_name = "dokter";

    public $id;
    public $sip;
    public $nama_dokter;
    public $jenis_kelamin;
    public $nomor_hp;
    public $alamat;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . "
                  SET sip=:sip, nama_dokter=:nama_dokter, jenis_kelamin=:jenis_kelamin,
                      nomor_hp=:nomor_hp,  
                      alamat=:alamat";

        $stmt = $this->conn->prepare($query);

        $this->sip = htmlspecialchars(strip_tags($this->sip));
        $this->nama_dokter = htmlspecialchars(strip_tags($this->nama_dokter));
        $this->jenis_kelamin = htmlspecialchars(strip_tags($this->jenis_kelamin));
        $this->nomor_hp = htmlspecialchars(strip_tags($this->nomor_hp));
        $this->alamat = htmlspecialchars(strip_tags($this->alamat));

        $stmt->bindParam(':sip', $this->sip);
        $stmt->bindParam(':nama_dokter', $this->nama_dokter);
        $stmt->bindParam(':jenis_kelamin', $this->jenis_kelamin);
        $stmt->bindParam(':nomor_hp', $this->nomor_hp);
        $stmt->bindParam(':alamat', $this->alamat);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY nama_dokter";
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
            $this->sip = $row['sip'];
            $this->nama_dokter = $row['nama_dokter'];
            $this->jenis_kelamin = $row['jenis_kelamin'];
            $this->nomor_hp = $row['nomor_hp'];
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
        $query = "UPDATE dokter SET 
                sip = :sip,
                nama_dokter = :nama_dokter,
                jenis_kelamin = :jenis_kelamin,
                nomor_hp = :nomor_hp,
                alamat = :alamat
                WHERE id = :id";
    $stmt = $this->conn->prepare($query);

    $stmt->bindParam(':sip', $this->sip);
    $stmt->bindParam(':nama_dokter', $this->nama_dokter);
    $stmt->bindParam(':jenis_kelamin', $this->jenis_kelamin);
    $stmt->bindParam(':nomor_hp', $this->nomor_hp);
    $stmt->bindParam(':alamat', $this->alamat);
    $stmt->bindParam(':id', $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function getTotaldokter() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    public function search($keyword) {
        $query = "SELECT * FROM " . $this->table_name . "
        WHERE nama_dokter LIKE :keyword OR sip LIKE :keyword
        ORDER BY nama_dokter";

        $stmt = $this->conn->prepare($query);
        $keyword = "%{$keyword}%";
        $stmt->bindParam(':keyword', $keyword);
        $stmt->execute();

        return $stmt;
    }
}
?>
