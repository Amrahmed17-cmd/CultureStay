<?php
require_once __DIR__ . '/Model.php';

class TravelerProfile extends Model {

    public function validate($data)
    {
        $errors = array();

        $skills = trim($data['skills'] ?? '');
        $interests = trim($data['interests'] ?? '');
        $languages = trim($data['languages'] ?? '');
        $country = trim($data['country'] ?? '');

        if ($skills == '') {
            $errors['skills'] = 'Skills are required.';
        } elseif (strlen($skills) > 255) {
            $errors['skills'] = 'Skills must not exceed 255 characters.';
        }

        if (strlen($interests) > 255) {
            $errors['interests'] = 'Interests must not exceed 255 characters.';
        }

        if (strlen($languages) > 255) {
            $errors['languages'] = 'Languages must not exceed 255 characters.';
        }

        if (strlen($country) > 100) {
            $errors['country'] = 'Country must not exceed 100 characters.';
        }

        return $errors;
    }

    public function findByUser($userId){

        $sql = "SELECT * FROM traveler_profiles WHERE user_id = ?";
        return $this->db->fetchOne($sql, 'i', array($userId));
    }

    public function save($userId, $data)
    {
        $profile = $this->findByUser($userId);

        $bio = trim($data['bio'] ?? '');
        $skills = trim($data['skills'] ?? '');
        $interests = trim($data['interests'] ?? '');
        $languages = trim($data['languages'] ?? '');
        $country = trim($data['country'] ?? '');

        if ($profile == null) {
            $sql = "INSERT INTO traveler_profiles (user_id, bio, skills, interests, languages, country)
                    VALUES (?, ?, ?, ?, ?, ?)";
            return $this->db->execute($sql, 'isssss', array(
                $userId, $bio, $skills, $interests, $languages, $country
            ));
        }

        $sql = "UPDATE traveler_profiles
                SET bio = ?, skills = ?, interests = ?, languages = ?, country = ?
                WHERE user_id = ?";
        return $this->db->execute($sql, 'sssssi', array(
            $bio, $skills, $interests, $languages, $country, $userId
        ));
    }
}
?>