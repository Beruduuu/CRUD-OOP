<?php
include("DB.php");

class User extends DB {

    public function getAll() {
        return $this->connect()->query("SELECT * FROM auth_1")->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id) {
        return $this->connect()->query("SELECT * FROM auth_1 WHERE id='$id'")->fetch_assoc();
    }

    public function create($name, $username, $password) {
        return $this->connect()->query("INSERT INTO auth_1 (name, username, password) VALUES ('$name', '$username', '$password')");
    }

    public function update($id, $name, $username, $password) {
        return $this->connect()->query("UPDATE auth_1 SET name = '$name', username = '$username', password = '$password' WHERE id='$id'");
    }

    public function delete($id) {
        return $this->connect()->query("DELETE FROM auth_1 WHERE id='$id'");
    }

}
?>
