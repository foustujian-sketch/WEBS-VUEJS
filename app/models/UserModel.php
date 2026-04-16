<?php

require_once __DIR__ . '/../core/Database.php';

class UserModel
{
    private $koneksi;

    public function __construct()
    {
        $this->koneksi = Database::connect();
    }

    /**
     * Get user by username
     */
    public function getUserByUsername($username)
    {
        $username = mysqli_real_escape_string($this->koneksi, $username);
        $result = mysqli_query($this->koneksi, "SELECT * FROM users WHERE username = '$username'");
        return mysqli_fetch_assoc($result);
    }

    /**
     * Get user by id
     */
    public function getUserById($id)
    {
        $id = mysqli_real_escape_string($this->koneksi, $id);
        $query = mysqli_query($this->koneksi, "SELECT * FROM users WHERE id = '$id'");
        return mysqli_fetch_assoc($query);
    }

    /**
     * Get first user
     */
    public function getFirstUser()
    {
        $query = mysqli_query($this->koneksi, "SELECT id FROM users LIMIT 1");
        return mysqli_fetch_assoc($query);
    }

    /**
     * Check if user exists
     */
    public function userExists($username)
    {
        $username = mysqli_real_escape_string($this->koneksi, $username);
        $cek = mysqli_query($this->koneksi, "SELECT username FROM users WHERE username = '$username'");
        return mysqli_num_rows($cek) > 0;
    }

    /**
     * Get user password
     */
    public function getUserPassword($user_id)
    {
        $user_id = mysqli_real_escape_string($this->koneksi, $user_id);
        $query = mysqli_query($this->koneksi, "SELECT password FROM users WHERE id = '$user_id'");
        return mysqli_fetch_assoc($query);
    }

    /**
     * Update password
     */
    public function updatePassword($user_id, $hashed_password)
    {
        $user_id = mysqli_real_escape_string($this->koneksi, $user_id);
        $hashed_password = mysqli_real_escape_string($this->koneksi, $hashed_password);
        
        $sql = "UPDATE users SET password = '$hashed_password' WHERE id = '$user_id'";
        return mysqli_query($this->koneksi, $sql);
    }

    /**
     * Update username
     */
    public function updateUsername($user_id, $new_username)
    {
        $user_id = mysqli_real_escape_string($this->koneksi, $user_id);
        $new_username = mysqli_real_escape_string($this->koneksi, $new_username);
        
        $query = "UPDATE users SET username = '$new_username' WHERE id = '$user_id'";
        return mysqli_query($this->koneksi, $query);
    }

    /**
     * Verify password
     */
    public function verifyPassword($plain_password, $hashed_password)
    {
        return password_verify($plain_password, $hashed_password);
    }

    /**
     * Hash password
     */
    public function hashPassword($password)
    {
        return password_hash($password, PASSWORD_BCRYPT);
    }
}
