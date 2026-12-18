<?php
require_once __DIR__ . '/Model.php';
require_once __DIR__ . '/StayRequest.php';

class Message extends Model
{
    public function send($requestId, $senderId, $text)
    {
        $text = trim($text);
        if ($text == '' || strlen($text) > 2000) return false;
        $requestModel = new StayRequest();
        $request = $requestModel->findWithParties($requestId);
        if (!$request || !$requestModel->isParticipant($requestId, $senderId) || $request['status'] == 'refused') return false;

        if ((int)$request['traveler_id'] == (int)$senderId) $receiverId = $request['host_user_id'];
        else $receiverId = $request['traveler_id'];

        $sql = 'INSERT INTO messages (request_id, sender_id, receiver_id, message_text) VALUES (?, ?, ?, ?)';
        return $this->db->execute($sql, 'iiis', array($requestId, $senderId, $receiverId, $text));
    }

    public function getThread($requestId)
    {
        $sql = "SELECT m.*, u.full_name AS sender_name, u.profile_image AS sender_avatar
                FROM messages m JOIN users u ON m.sender_id = u.id
                WHERE m.request_id = ? ORDER BY m.created_at ASC, m.id ASC";
        return $this->db->fetchAll($sql, 'i', array($requestId));
    }

    public function markRead($requestId, $userId)
    {
        $sql = 'UPDATE messages SET is_read = 1 WHERE request_id = ? AND receiver_id = ? AND is_read = 0';
        $this->db->execute($sql, 'ii', array($requestId, $userId));
        return $this->db->affectedRows();
    }

    public function countUnread($userId)
    {
        $row = $this->db->fetchOne('SELECT COUNT(*) AS total FROM messages WHERE receiver_id = ? AND is_read = 0', 'i', array($userId));
        return $row ? (int)$row['total'] : 0;
    }

    public function getConversations($userId)
    {
        $sql = "SELECT r.id AS request_id, s.title AS stay_title, s.main_image,
                       CASE WHEN r.traveler_id = ? THEN host.full_name ELSE traveler.full_name END AS other_name,
                       (SELECT m2.message_text FROM messages m2 WHERE m2.request_id = r.id ORDER BY m2.created_at DESC, m2.id DESC LIMIT 1) AS last_message,
                       (SELECT m3.created_at FROM messages m3 WHERE m3.request_id = r.id ORDER BY m3.created_at DESC, m3.id DESC LIMIT 1) AS last_time,
                       (SELECT COUNT(*) FROM messages unread WHERE unread.request_id = r.id AND unread.receiver_id = ? AND unread.is_read = 0) AS unread_count
                FROM requests r JOIN stays s ON r.stay_id = s.id
                JOIN host_profiles hp ON s.host_profile_id = hp.id
                JOIN users host ON hp.user_id = host.id
                JOIN users traveler ON r.traveler_id = traveler.id
                WHERE r.traveler_id = ? OR host.id = ?
                ORDER BY last_time DESC";
        return $this->db->fetchAll($sql, 'iiii', array($userId, $userId, $userId, $userId));
    }
}
?>
