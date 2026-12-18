<?php
require_once __DIR__ . '/Model.php';
require_once __DIR__ . '/StayRequest.php';

class Review extends Model
{
    public function validate($data)
    {
        $errors = array();
        $rating = $data['rating'] ?? '';
        $comment = trim($data['comment'] ?? '');
        if ($rating == '' || !is_numeric($rating) || (int)$rating < 1 || (int)$rating > 5 || (string)(int)$rating != (string)$rating) {
            $errors['rating'] = 'Choose a rating from 1 to 5.';
        }
        if (strlen($comment) > 1000) $errors['comment'] = 'Comment must not exceed 1000 characters.';
        return $errors;
    }

    public function canReview($requestId, $userId)
    {
        $requestModel = new StayRequest();
        $request = $requestModel->findWithParties($requestId);
        if (!$request || $request['status'] != 'completed' || !$requestModel->isParticipant($requestId, $userId)) return false;
        return !$this->hasReviewed($requestId, $userId);
    }

    public function hasReviewed($requestId, $userId)
    {
        $row = $this->db->fetchOne('SELECT id FROM reviews WHERE request_id = ? AND reviewer_id = ? LIMIT 1', 'ii', array($requestId, $userId));
        return $row != null;
    }

    public function create($requestId, $reviewerId, $rating, $comment)
    {
        if (!$this->canReview($requestId, $reviewerId)) return false;
        $requestModel = new StayRequest();
        $request = $requestModel->findWithParties($requestId);
        $revieweeId = (int)$request['traveler_id'] == (int)$reviewerId ? $request['host_user_id'] : $request['traveler_id'];
        $sql = 'INSERT INTO reviews (request_id, reviewer_id, reviewee_id, rating, comment) VALUES (?, ?, ?, ?, ?)';
        return $this->db->execute($sql, 'iiiis', array($requestId, $reviewerId, $revieweeId, $rating, $comment));
    }

    public function getForUser($userId)
    {
        $sql = "SELECT rv.*, u.full_name AS reviewer_name, s.title AS stay_title
                FROM reviews rv JOIN users u ON rv.reviewer_id = u.id
                JOIN requests r ON rv.request_id = r.id JOIN stays s ON r.stay_id = s.id
                WHERE rv.reviewee_id = ? ORDER BY rv.created_at DESC";
        return $this->db->fetchAll($sql, 'i', array($userId));
    }

    public function getForStay($stayId)
    {
        $sql = "SELECT rv.*, u.full_name AS reviewer_name
                FROM reviews rv JOIN users u ON rv.reviewer_id = u.id
                JOIN requests r ON rv.request_id = r.id
                JOIN stays s ON r.stay_id = s.id
                JOIN host_profiles hp ON s.host_profile_id = hp.id
                WHERE r.stay_id = ? AND rv.reviewee_id = hp.user_id ORDER BY rv.created_at DESC";
        return $this->db->fetchAll($sql, 'i', array($stayId));
    }

    public function averageFor($userId)
    {
        $row = $this->db->fetchOne('SELECT AVG(rating) AS average_rating FROM reviews WHERE reviewee_id = ?', 'i', array($userId));
        return $row && $row['average_rating'] != null ? round($row['average_rating'], 1) : 0;
    }

    public function countFor($userId)
    {
        $row = $this->db->fetchOne('SELECT COUNT(*) AS total FROM reviews WHERE reviewee_id = ?', 'i', array($userId));
        return $row ? (int)$row['total'] : 0;
    }
}
?>
