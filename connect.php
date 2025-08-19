<?php
class Connect {
    private const HOST = "localhost"; 
    private const USERNAME = "root";  
    private const PASSWORD = "";     
    private const DB = "students";    

    private $conn;

    public function __construct() {
        $this->conn = mysqli_connect(
            self::HOST,
            self::USERNAME,
            self::PASSWORD,
            self::DB
        );

        if (!$this->conn) {
            die("Connection failed: " . mysqli_connect_error());
        }
    }

    public function query($sql) {
        return mysqli_query($this->conn, $sql);
    }

    // SELECT 
    public function select($sql) {
        $result = mysqli_query($this->conn, $sql);
        if ($result) {
            return mysqli_fetch_all($result, MYSQLI_ASSOC);
        }
        return [];
    }

    // (INSERT)
    public function insert($table, $data) {
        $columns = implode(", ", array_keys($data));
        $values = implode("', '", array_map([$this->conn, 'real_escape_string'], array_values($data)));
        $sql = "INSERT INTO $table ($columns) VALUES ('$values')";
        return $this->query($sql);
    }

    // (UPDATE)
    public function update($table, $data, $where) {
        $set = [];
        foreach ($data as $key => $value) {
            $set[] = "$key = '" . $this->conn->real_escape_string($value) . "'";
        }
        $set = implode(", ", $set);
        $sql = "UPDATE $table SET $set WHERE $where";
        return $this->query($sql);
    }

    // (DELETE)
    public function delete($table, $where) {
        $sql = "DELETE FROM $table WHERE $where";
        return $this->query($sql);
    }
    
    public function find($table, $id) {
        $id = intval($id);
        $sql = "SELECT * FROM $table WHERE id = $id LIMIT 1";
        $result = mysqli_query($this->conn, $sql);
        return $result ? mysqli_fetch_assoc($result) : null;
    }

    // login
    public function login($email, $password) {
        $email = $this->conn->real_escape_string($email);
        $sql = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
        $result = mysqli_query($this->conn, $sql);
        if ($result && mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            if (password_verify($password, $user['password'])) {
                return $user;
            }
        }
        return false;
    }

    // getUsers
    public function getUsers() {
        $sql = "SELECT id, username, email, type FROM users";
        return $this->select($sql);
    }
}
