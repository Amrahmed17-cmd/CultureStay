<?php
require_once __DIR__ . '/Model.php';

class StayRequest extends Model
{
    const STATUSES = array('pending', 'accepted', 'refused', 'completed');
    const ACTIVE_STATUSES = array('pending', 'accepted');
    private $lastError = '';

    public function validate($data)
    {
        $errors = array();
        $start = $data['start_date'] ?? '';
        $end = $data['end_date'] ?? '';
        $message = trim($data['message'] ?? '');

        if ($start == '') {
            $errors['start_date'] = 'Start date is required.';
        } elseif (!$this->validDate($start)) {
            $errors['start_date'] = 'Enter a valid date.';
        } elseif ($start < date('Y-m-d')) {
            $errors['start_date'] = 'Start date must be today or later.';
        }

        if ($end == '') {
            $errors['end_date'] = 'End date is required.';
        } elseif (!$this->validDate($end)) {
            $errors['end_date'] = 'Enter a valid date.';
        } elseif ($start != '' && $this->validDate($start) && $end <= $start) {
            $errors['end_date'] = 'End date must be after start date.';
        }

        if ($message == '') {
            $errors['message'] = 'Message is required.';
        } elseif (strlen($message) > 1000) {
            $errors['message'] = 'Message must not exceed 1000 characters.';
        }
        return $errors;
    }

    private function validDate($date)
    {
        $parts = explode('-', $date);
        return count($parts) == 3 && checkdate((int)$parts[1], (int)$parts[2], (int)$parts[0]) && date('Y-m-d', strtotime($date)) == $date;
    }

    public function hasOverlap($stayId, $start, $end, $excludeId = null)
    {
        $sql = "SELECT COUNT(*) AS total FROM requests
                WHERE stay_id = ? AND status IN ('pending', 'accepted')
                AND start_date < ? AND end_date > ?";
        $types = 'iss';
        $values = array($stayId, $end, $start);
        if ($excludeId != null) {
            $sql .= ' AND id != ?';
            $types .= 'i';
            $values[] = $excludeId;
        }
        $row = $this->db->fetchOne($sql, $types, $values);
        return $row && $row['total'] > 0;
    }

    public function create($stayId, $travelerId, $start, $end, $message)
    {
        $sql = "INSERT INTO requests (stay_id, traveler_id, start_date, end_date, message, status)
                VALUES (?, ?, ?, ?, ?, 'pending')";
        if ($this->db->execute($sql, 'iisss', array($stayId, $travelerId, $start, $end, $message))) {
            return (int)$this->db->lastInsertId();
        }
        return 0;
    }

    public function findWithParties($id)
    {
        $sql = "SELECT r.*, s.title AS stay_title, s.city, s.main_image, s.host_profile_id,
                       hp.user_id AS host_user_id, traveler.full_name AS traveler_name,
                       host.full_name AS host_name
                FROM requests r
                JOIN stays s ON r.stay_id = s.id
                JOIN host_profiles hp ON s.host_profile_id = hp.id
                JOIN users traveler ON r.traveler_id = traveler.id
                JOIN users host ON hp.user_id = host.id
                WHERE r.id = ? LIMIT 1";
        return $this->db->fetchOne($sql, 'i', array($id));
    }

    public function isParticipant($id, $userId)
    {
        $request = $this->findWithParties($id);
        return $request && ((int)$request['traveler_id'] == (int)$userId || (int)$request['host_user_id'] == (int)$userId);
    }

    public function accept($id, $hostProfileId)
    {
        $this->lastError = '';
        $request = $this->findWithParties($id);
        if (!$request || (int)$request['host_profile_id'] != (int)$hostProfileId) {
            $this->lastError = 'not_owner'; return false;
        }
        if ($request['status'] != 'pending') {
            $this->lastError = 'wrong_status'; return false;
        }
        $this->db->begin();
        if ($this->hasOverlap($request['stay_id'], $request['start_date'], $request['end_date'], $id)) {
            $this->db->rollback();
            $this->lastError = 'overlap'; return false;
        }
        $ok = $this->db->execute("UPDATE requests SET status = 'accepted', responded_at = NOW() WHERE id = ? AND status = 'pending'", 'i', array($id));
        if ($ok) { $this->db->commit(); return true; }
        $this->db->rollback();
        $this->lastError = 'wrong_status';
        return false;
    }

    public function refuse($id, $hostProfileId)
    {
        $this->lastError = '';
        $request = $this->findWithParties($id);
        if (!$request || (int)$request['host_profile_id'] != (int)$hostProfileId) {
            $this->lastError = 'not_owner'; return false;
        }
        if ($request['status'] != 'pending') {
            $this->lastError = 'wrong_status'; return false;
        }
        return $this->db->execute("UPDATE requests SET status = 'refused', responded_at = NOW() WHERE id = ? AND status = 'pending'", 'i', array($id));
    }

    public function complete($id, $hostProfileId)
    {
        $this->lastError = '';
        $request = $this->findWithParties($id);
        if (!$request || (int)$request['host_profile_id'] != (int)$hostProfileId) {
            $this->lastError = 'not_owner'; return false;
        }
        if ($request['status'] != 'accepted') {
            $this->lastError = 'wrong_status'; return false;
        }
        if ($request['end_date'] > date('Y-m-d')) {
            $this->lastError = 'not_finished'; return false;
        }
        return $this->db->execute("UPDATE requests SET status = 'completed', completed_at = NOW() WHERE id = ? AND status = 'accepted'", 'i', array($id));
    }

    // DELETE: a traveler cancels (deletes) their own request while it is still pending
    public function cancel($id, $travelerId)
    {
        $this->db->execute("DELETE FROM requests WHERE id = ? AND traveler_id = ? AND status = 'pending'", 'ii', array($id, $travelerId));
        return $this->db->affectedRows() > 0;
    }

    public function getByTraveler($travelerId)
    {
        $sql = "SELECT r.*, s.title AS stay_title, s.city, s.main_image, u.full_name AS host_name
                FROM requests r JOIN stays s ON r.stay_id = s.id
                JOIN host_profiles hp ON s.host_profile_id = hp.id
                JOIN users u ON hp.user_id = u.id
                WHERE r.traveler_id = ? ORDER BY r.created_at DESC";
        return $this->db->fetchAll($sql, 'i', array($travelerId));
    }

    public function getForHost($hostProfileId, $status = null)
    {
        $sql = "SELECT r.*, s.title AS stay_title, s.city, u.full_name AS traveler_name
                FROM requests r JOIN stays s ON r.stay_id = s.id
                JOIN users u ON r.traveler_id = u.id
                WHERE s.host_profile_id = ?";
        $types = 'i';
        $values = array($hostProfileId);
        if ($status != null && $status != 'all') { $sql .= ' AND r.status = ?'; $types .= 's'; $values[] = $status; }
        $sql .= ' ORDER BY r.created_at DESC';
        return $this->db->fetchAll($sql, $types, $values);
    }

    public function countPendingForHost($hostProfileId)
    {
        $row = $this->db->fetchOne("SELECT COUNT(*) AS total FROM requests r JOIN stays s ON r.stay_id = s.id WHERE s.host_profile_id = ? AND r.status = 'pending'", 'i', array($hostProfileId));
        return $row ? (int)$row['total'] : 0;
    }

    public function countByStatus()
    {
        $rows = $this->db->fetchAll('SELECT status, COUNT(*) AS total FROM requests GROUP BY status');
        $counts = array('pending' => 0, 'accepted' => 0, 'refused' => 0, 'completed' => 0);
        foreach ($rows as $row) { $counts[$row['status']] = (int)$row['total']; }
        return $counts;
    }

    public function getLastError() { return $this->lastError; }
}
?>
