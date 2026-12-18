<?php
require_once __DIR__ . '/Model.php';

class User extends Model {

    private $id;
    private $fullName;
    private $email;
    private $role;
    private $isActive;
    private $lastError;

    const REGISTER_ROLES = array('traveler', 'host');

    public function __construct(){
        parent::__construct();
        $this->id = null;
        $this->fullName = '';
        $this->email = '';
        $this->role = '';
        $this->isActive = false;
        $this->lastError = '';
    }

    public function validate($data){
        $errors = $this->requireFields($data, array('full_name', 'email', 'password', 'password_confirm', 'role'));

        $name = trim($data['full_name'] ?? '');
        $email = trim($data['email'] ?? '');
        $phone = trim($data['phone'] ?? '');
        $password = trim($data['password'] ?? '');
        $confirm = trim($data['password_confirm'] ?? '');
        $role = trim($data['role'] ?? '');

        if ($name != '' && strlen($name) > 100) {
            $errors['full_name'] = 'Name must not exceed 100 characters.';
        }

        if ($email != '' && (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150)) {
            $errors['email'] = 'Enter a valid email address.';
        }

        if ($password != '' && strlen($password) < 8) {
            $errors['password'] = 'Password must be at least 8 characters.';
        }

        if ($confirm != '' && $password != $confirm) {
            $errors['password_confirm'] = 'Passwords do not match.';
        }

        if ($role != '' && !in_array($role, self::REGISTER_ROLES)) {
            $errors['role'] = 'Choose a valid account type.';
        }

        if (strlen($phone) > 30) {
            $errors['phone'] = 'Phone must not exceed 30 characters.';
        }

        return $errors;
    }

    public function emailExists($email){
        $sql = "SELECT id FROM users WHERE email = ?";
        $row = $this->db->fetchOne($sql, 's', array($email));
        return $row != null;
    }

    public function register($data){

        $passwordHash = password_hash($data['password'], PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (full_name, email, phone, password_hash, role, is_active)
                VALUES (?, ?, ?, ?, ?, 1)";
        $result = $this->db->execute($sql, 'sssss', array(
            trim($data['full_name']),
            trim($data['email']),
            trim($data['phone'] ?? ''),
            $passwordHash,
            $data['role']
        ));

        if ($result) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    public function login($email, $password){

        $this->lastError = '';
        $sql = "SELECT id, full_name, email, password_hash, role, is_active FROM users WHERE email = ?";
        $user = $this->db->fetchOne($sql, 's', array($email));

        if ($user == null || !password_verify($password, $user['password_hash'])) {
            $this->lastError = 'invalid';
            return false;
        }

        if ($user['is_active'] != 1) {
            $this->lastError = 'inactive';
            return false;
        }

        $this->id = $user['id'];
        $this->fullName = $user['full_name'];
        $this->email = $user['email'];
        $this->role = $user['role'];
        $this->isActive = true;

        return true;
    }

    public function getLastError(){
        return $this->lastError;
    }

    public function findById($id){
        $sql = "SELECT id, full_name, email, phone, role, is_active, profile_image, created_at
                FROM users WHERE id = ?";
        return $this->db->fetchOne($sql, 'i', array($id));
    }

    public function updateProfile($id,$data){
        if (isset($data['profile_image']) && $data['profile_image'] != '') {
            $sql = "UPDATE users SET full_name = ?, phone = ?, profile_image = ? WHERE id = ?";
            return $this->db->execute($sql, 'sssi', array($data['full_name'], $data['phone'], $data['profile_image'], $id));
        }

        $sql = "UPDATE users SET full_name = ?, phone = ? WHERE id = ?";
        return $this->db->execute($sql, 'ssi', array($data['full_name'], $data['phone'], $id));
    }

    public function setActive($id, $active)
    {
        $user = $this->findById($id);
        if ($user == null || $user['role'] == 'admin') {
            return false;
        }

        $sql = "UPDATE users SET is_active = ? WHERE id = ?";
        return $this->db->execute($sql, 'ii', array($active ? 1 : 0, $id));
    }

    public function getAll($role = null, $search = null)
    {
        $sql = "SELECT id, full_name, email, role, is_active, created_at FROM users WHERE 1=1";
        $types = '';
        $values = array();

        if ($role != null && $role != '') {
            $sql .= " AND role = ?";
            $types .= 's';
            $values[] = $role;
        }

        if ($search != null && $search != '') {
            $sql .= " AND (full_name LIKE ? OR email LIKE ?)";
            $types .= 'ss';
            $values[] = '%' . $search . '%';
            $values[] = '%' . $search . '%';
        }

        $sql .= " ORDER BY created_at DESC";
        return $this->db->fetchAll($sql, $types, $values);
    }

    public function countByRole()
    {
        $sql = "SELECT role, COUNT(*) AS total FROM users GROUP BY role";
        $rows = $this->db->fetchAll($sql);
        $counts = array('traveler' => 0, 'host' => 0, 'admin' => 0);

        foreach ($rows as $row) {
            $counts[$row['role']] = $row['total'];
        }
        return $counts;
    }

    public function getId(){
        return $this->id;
    }
    public function getFullName(){
        return $this->fullName;
    }
    public function getEmail(){
        return $this->email;
    }
    public function getRole(){
        return $this->role;
    }
    public function getIsActive(){
        return $this->isActive;
    }

    public function toSessionArray(){
        return array(
            'user_id' => $this->id,
            'full_name' => $this->fullName,
            'role' => $this->role
        );
    }
}
?>