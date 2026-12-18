<?php
require_once __DIR__ . '/Model.php';
class Stay extends Model
{
    const STATUSES = array('pending', 'approved', 'rejected', 'unavailable');
    public function validate($data)
    {
        $errors = array();
        $required = array('title', 'description', 'country', 'city', 'language', 'conditions', 'tasks_required', 'max_guests');

        foreach ($required as $field) if (!isset($data[$field]) || trim($data[$field]) == '') $errors[$field] = 'This field is required.';
        if (strlen($data['title'] ?? '') > 150) $errors['title'] = 'Title must not exceed 150 characters.';

        foreach (array('country','city','language') as $field) if (strlen($data[$field] ?? '') > 100) $errors[$field] = 'Maximum 100 characters.';
        if (isset($data['max_guests']) && (!is_numeric($data['max_guests']) || $data['max_guests'] < 1 || $data['max_guests'] > 10 || (int)$data['max_guests'] != $data['max_guests'])) $errors['max_guests'] = 'Choose a number from 1 to 10.';

        return $errors;
    }
    public function create($hostProfileId, $data)
    {
        $sql = "INSERT INTO stays (host_profile_id, title, description, country, city, language, conditions, tasks_required, max_guests, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')";
        if ($this->db->execute($sql, 'isssssssi', array($hostProfileId,$data['title'],$data['description'],$data['country'],$data['city'],$data['language'],$data['conditions'],$data['tasks_required'],(int)$data['max_guests']))) return $this->db->lastInsertId();
        return 0;
    }
    public function update($id, $hostProfileId, $data)
    {
        $sql = "UPDATE stays SET title=?, description=?, country=?, city=?, language=?, conditions=?, tasks_required=?, max_guests=?, status='pending' WHERE id=? AND host_profile_id=?";
        return $this->db->execute($sql, 'sssssssiii', array($data['title'],$data['description'],$data['country'],$data['city'],$data['language'],$data['conditions'],$data['tasks_required'],(int)$data['max_guests'],$id,$hostProfileId));
    }
    public function setMainImage($id, $path)
    {
        return $this->db->execute("UPDATE stays SET main_image=? WHERE id=?", 'si', array($path,$id));
    }
    public function findById($id)
    {
        $sql = "SELECT s.*, hp.user_id AS host_user_id, hp.bio AS host_bio, hp.languages AS host_languages, hp.country AS host_country, hp.city AS host_city, u.full_name AS host_name, u.profile_image AS host_avatar FROM stays s JOIN host_profiles hp ON s.host_profile_id=hp.id JOIN users u ON hp.user_id=u.id WHERE s.id=?";
        return $this->db->fetchOne($sql, 'i', array($id));
    }
    public function search($country = '', $language = '', $page = 1)
    {
        $perPage = defined('PER_PAGE') ? PER_PAGE : 9; $offset = (max(1,(int)$page)-1)*$perPage;
        $sql = "SELECT s.*, u.full_name AS host_name FROM stays s JOIN host_profiles hp ON s.host_profile_id=hp.id JOIN users u ON hp.user_id=u.id WHERE s.status='approved'"; $types=''; $values=array();
        if ($country != '') { $sql .= " AND s.country=?"; $types.='s'; $values[]=$country; }
        if ($language != '') { $sql .= " AND FIND_IN_SET(?, REPLACE(s.language, ', ', ','))"; $types.='s'; $values[]=$language; }
        $sql .= " ORDER BY s.created_at DESC LIMIT $perPage OFFSET $offset";

        return $this->db->fetchAll($sql, $types, $values);
    }
    public function countSearch($country = '', $language = '')
    {
        $sql="SELECT COUNT(*) AS total FROM stays WHERE status='approved'"; $types=''; $values=array();
        if ($country != '') { $sql.=" AND country=?"; $types.='s'; $values[]=$country; }
        if ($language != '') { $sql.=" AND FIND_IN_SET(?, REPLACE(language, ', ', ','))"; $types.='s'; $values[]=$language; }
        $row=$this->db->fetchOne($sql,$types,$values);

        return (int)$row['total'];
    }
    public function getLatest($limit = 6)
    {
        $limit=(int)$limit; if ($limit<1) $limit=6;
        return $this->db->fetchAll("SELECT * FROM stays WHERE status='approved' ORDER BY created_at DESC LIMIT $limit");
    }
    public function getDistinctCountries()
    {
        return $this->db->fetchAll("SELECT DISTINCT country FROM stays WHERE status='approved' ORDER BY country");
    }
    public function getDistinctLanguages()
    {
        // "Arabic, English" is stored as one text, so split it into single languages
        $rows = $this->db->fetchAll("SELECT language FROM stays WHERE status='approved'");
        $languages = array();
        foreach ($rows as $row) {
            foreach (explode(',', $row['language']) as $item) {
                $item = trim($item);
                if ($item != '') $languages[strtolower($item)] = $item;
            }
        }
        ksort($languages);
        $result = array();
        foreach ($languages as $item) $result[] = array('language' => $item);
        return $result;
    }
    public function getByHost($hostProfileId, $onlyApproved = false)
    {
        $sql="SELECT s.*, (SELECT COUNT(*) FROM requests sr WHERE sr.stay_id=s.id AND sr.status='pending') AS pending_requests FROM stays s WHERE s.host_profile_id=?";
        if ($onlyApproved) $sql .= " AND s.status='approved'";
        $sql .= " ORDER BY s.created_at DESC";
        return $this->db->fetchAll($sql,'i',array($hostProfileId));
    }
    public function getPending()
    {
        $sql="SELECT s.*, u.full_name AS host_name FROM stays s JOIN host_profiles hp ON s.host_profile_id=hp.id JOIN users u ON hp.user_id=u.id WHERE s.status='pending' ORDER BY s.created_at ASC";
        return $this->db->fetchAll($sql);
    }
    public function setStatus($id, $status)
    {
        if (!in_array($status,self::STATUSES)) return false;
        return $this->db->execute("UPDATE stays SET status=? WHERE id=?",'si',array($status,$id));
    }
    // DELETE: a host removes their own listing, only if nobody has requested it yet
    public function deleteOwned($id, $hostProfileId)
    {
        $row = $this->db->fetchOne("SELECT COUNT(*) AS total FROM requests WHERE stay_id=?", 'i', array($id));
        if ($row && $row['total'] > 0) return false;
        $this->db->execute("DELETE FROM stays WHERE id=? AND host_profile_id=?", 'ii', array($id, $hostProfileId));
        return $this->db->affectedRows() > 0;
    }
    public function isOwnedBy($id, $hostProfileId)
    {
        $row=$this->db->fetchOne("SELECT id FROM stays WHERE id=? AND host_profile_id=?",'ii',array($id,$hostProfileId));
        return $row != null;
    }
    public function countByStatus()
    {
        $rows=$this->db->fetchAll("SELECT status, COUNT(*) AS total FROM stays GROUP BY status");
        $counts=array('pending'=>0,'approved'=>0,'rejected'=>0,'unavailable'=>0);
        foreach ($rows as $row) $counts[$row['status']] = (int)$row['total'];
        return $counts;
    }
}
