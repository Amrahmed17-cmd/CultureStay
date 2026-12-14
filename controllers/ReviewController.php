<?php
require_once __DIR__ . '/../include/auth.php';
require_once __DIR__ . '/../models/Review.php';
require_once __DIR__ . '/../models/StayRequest.php';

requireLogin();
if (!isPost() || postValue('action') != 'create') redirect('views/traveler_requests.php');
$requestId = (int)postValue('request_id');
$review = new Review();
if (!$review->canReview($requestId, currentUserId())) {
    setFlash('danger', 'You cannot review this request.');
    redirect('views/traveler_requests.php');
}
$data = array('rating' => postValue('rating'), 'comment' => postValue('comment'));
$errors = $review->validate($data);
if (!empty($errors)) {
    setErrors($errors); setOld($data);
    redirect('views/review_form.php?request_id=' . $requestId);
}
if ($review->create($requestId, currentUserId(), (int)$data['rating'], $data['comment'])) {
    clearFormState();
    setFlash('success', 'Thank you — your review is published.');
} else {
    setFlash('danger', 'Your review could not be published.');
}
if (currentRole() == 'host') redirect('views/host_requests.php');
redirect('views/traveler_requests.php');
?>
