CultureStay — Member 2 files (15 PHP files)

Files follow CultureStay_Member2_Listings_Search_UI.pdf, pages 5–11.
Code style is intentionally simple: functions, classes, arrays, if/else, foreach and basic SQL calls.

Integration with Member 1:
- Uses include/auth.php functions: isLoggedIn, currentUserId, currentRole, currentHostProfileId, requireLogin, requireRole, roleHome.
- Uses helpers: e, url, redirect, isPost, postValue, setFlash, showFlash, setErrors, getError, setOld, old, clearFormState, statusBadge, excerpt, formatDate, starRating, uploadImage.
- Models extend Member 1's Model class and use its Database object methods fetchOne, fetchAll, execute, lastInsertId.
- Uses the shared session keys user_id, role, full_name, host_profile_id.

Integration dependencies from Member 3:
- Message::countUnread(), StayRequest::countPendingForHost(), Review methods and partial_request_form.php.
- stays table references stay_requests for pending request counts.

Important assumptions to confirm with the final SQL/database files:
- host_profiles fields: id, user_id, bio, languages, country, city.
- stays fields: id, host_profile_id, title, description, country, city, language, conditions, tasks_required, max_guests, main_image, status, created_at.
- stay_images fields: id, stay_id, image_path, caption, sort_order.
- Member 1's uploadImage() saves to the supplied directory but currently returns an uploads/profiles path. StayController stores uploads/stays plus the returned filename so the stay image path is correct.
- Bootstrap, jQuery, CSS, JS and image assets are referenced but are not included as PHP files. Add local Bootstrap 4.6.1 and jQuery 3.6.0 assets as specified in the work pack.
- StayImage is proposed and should only be enabled if the TA approves the stay_images table. Set STAY_IMAGE_GALLERY_ENABLED = true in the shared configuration only after approval; until then the gallery is disabled.

Syntax checks do not replace database/browser integration tests.
