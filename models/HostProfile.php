<?php
require_once __DIR__ . '/Model.php';
class HostProfile extends Model
{
    public function validate($data)
    {
        $errors = array();
        if (empty($data['languages'])) $errors['languages'] = 'Languages are required.';
        if (strlen($data['languages'] ?? '') > 255) $errors['languages'] = 'Languages must not exceed 255 characters.';
        if (strlen($data['country'] ?? '') > 100) $errors['country'] = 'Country must not exceed 100 characters.';
        if (strlen($data['city'] ?? '') > 100) $errors['city'] = 'City must not exceed 100 characters.';

        return $errors;
    }
    public function findByUser($userId)
    {
        return $this->db->fetchOne("SELECT * FROM host_profiles WHERE user_id = ?", 'i', array($userId));
    }
    public function getIdForUser($userId)
    {
        $profile = $this->db->fetchOne("SELECT id FROM host_profiles WHERE user_id = ?", 'i', array($userId));
        if ($profile) return (int)$profile['id'];
        return null;
    }
    public function save($userId, $data)
    {
        $profile = $this->findByUser($userId);
        if ($profile) {
            $sql = "UPDATE host_profiles SET bio = ?, languages = ?, country = ?, city = ? WHERE user_id = ?";
            return $this->db->execute($sql, 'ssssi', array($data['bio'], $data['languages'], $data['country'], $data['city'], $userId));
        }
        $sql = "INSERT INTO host_profiles (user_id, bio, languages, country, city) VALUES (?, ?, ?, ?, ?)";
        return $this->db->execute($sql, 'issss', array($userId, $data['bio'], $data['languages'], $data['country'], $data['city']));
    }
}
