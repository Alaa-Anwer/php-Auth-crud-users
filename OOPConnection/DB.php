<?php
// ========== SINGLETON DESIGN PATTERN ==========

class DB
{
    private static $instance = null;
    private $connection;

    // Private constructor
    private function __construct(
        $dbType = "mysql",
        $dbName = "iti_os_46_2026",
        $host = "localhost",
        $userName = "root",
        $password = ""
    ) {

        $this->connection = new PDO(
            "$dbType:host=$host;dbname=$dbName",
            $userName,
            $password
        );

        // Important settings
        $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }

    // Get Single Instance
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new DB();
        }
        return self::$instance;
    }

    // Prevent clone
    private function __clone() {}

    // ================= CRUD =================

    // INDEX
    public function index($table)
    {
        $stmt = $this->connection->prepare("SELECT * FROM $table");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // SHOW
    public function show($table, $id)
    {
        $stmt = $this->connection->prepare("SELECT * FROM $table WHERE id=:id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    public function create($table, $data)
    {
   
        unset($data['create']);

        $columns = implode(",", array_keys($data));
        $placeholders = ":" . implode(", :", array_keys($data));

        $query = "INSERT INTO $table ($columns) VALUES ($placeholders)";
        $stmt = $this->connection->prepare($query);

        return $stmt->execute($data);
    }
    // UPDATE
    public function update($table, $data, $id)
    {
        $set = "";
        foreach ($data as $key => $value) {
            $set .= "$key=:$key,";
        }
        $set = rtrim($set, ",");

        $query = "UPDATE $table SET $set WHERE id=:id";
        $stmt = $this->connection->prepare($query);

        $data['id'] = $id;

        return $stmt->execute($data);
    }

    // DELETE
    public function delete($table, $id)
    {
        $stmt = $this->connection->prepare("DELETE FROM $table WHERE id=:id");
        return $stmt->execute([':id' => $id]);
    }
}
