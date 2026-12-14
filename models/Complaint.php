<?php
require_once __DIR__ . '/Model.php';

class Complaint extends Model{

    const STATUSES = array('open', 'resolved', 'dismissed');

    public function validate($data)
    {
        $errors = array();
        $subject = trim($data['subject'] ?? '');
        $details = trim($data['details'] ?? '');

        if ($subject == '') $errors['subject'] = 'Subject is required.';
        elseif (strlen($subject) > 150) $errors['subject'] = 'Subject must not exceed 150 characters.';
        if ($details == '') $errors['details'] = 'Details are required.';
        return $errors;
    }

    public function create($reporterId, $data)
    {
        $reportedUserId = !empty($data['reported_user_id']) ? (int)$data['reported_user_id'] : null;
        $stayId = !empty($data['stay_id']) ? (int)$data['stay_id'] : null;
        $sql = "INSERT INTO complaints (reporter_id, reported_user_id, stay_id, subject, details, status)
                VALUES (?, ?, ?, ?, ?, 'open')";
        $saved = $this->db->execute($sql, 'iiiss', array(
            $reporterId, $reportedUserId, $stayId, trim($data['subject']), trim($data['details'])
        ));
        return $saved ? $this->db->lastInsertId() : 0;
    }

    public function getAll($status = null)
    {
        $sql = "SELECT c.*, reporter.full_name AS reporter_name,
                       reported.full_name AS reported_user_name, s.title AS stay_title
                FROM complaints c
                LEFT JOIN users reporter ON c.reporter_id = reporter.id
                LEFT JOIN users reported ON c.reported_user_id = reported.id
                LEFT JOIN stays s ON c.stay_id = s.id";
        if ($status != null && in_array($status, self::STATUSES)) {
            $sql .= " WHERE c.status = ? ORDER BY c.created_at DESC";
            return $this->db->fetchAll($sql, 's', array($status));
        }
        return $this->db->fetchAll($sql . " ORDER BY c.created_at DESC");
    }

    public function setStatus($id, $status, $note)
    {
        if (!in_array($status, array('resolved', 'dismissed'))) return false;
        $sql = "UPDATE complaints SET status = ?, admin_note = ?, resolved_at = NOW() WHERE id = ?";
        return $this->db->execute($sql, 'ssi', array($status, $note, $id));
    }

    public function countOpen()
    {
        $row = $this->db->fetchOne("SELECT COUNT(*) AS total FROM complaints WHERE status = 'open'");
        return (int)$row['total'];
    }
}
?>