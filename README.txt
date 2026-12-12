CultureStay - Member 3 PHP files

13 PHP files from the Member 3 Work Pack:
W2: models/StayRequest.php
W3: controllers/RequestController.php, views/partial_request_form.php, views/traveler_requests.php
W4: views/host_requests.php, models/Message.php, controllers/MessageController.php, views/message_inbox.php, views/message_thread.php
W5: models/Review.php, controllers/ReviewController.php, views/review_form.php, views/complaint_form.php (proposed)

Database package:
- include/DatabaseClass.php is a small adapter for the PDO connection in include/db.php.
- include/connect.php defines the shared constants and starts the session expected by Member 1 helpers.php.
- Copy database package db.php into include/db.php.
- Import culturestay_database.sql using phpMyAdmin first.
- The adapter shares one PDO connection so request transactions and Models use the same connection.

Integration with Member 1:
- Uses include/auth.php, helpers, Model.php, and session keys user_id, role, full_name, host_profile_id.
- Uses the exact helper names from the shared work pack.
- Uses Database methods fetchOne, fetchAll, execute, affectedRows, lastInsertId, begin, commit, rollback.

Integration with Member 2:
- RequestController and complaint_form use models/Stay.php and Stay::findById().
- Uses stay_details.php, stay_list.php, header.php, footer.php and shared CSS classes from the team.

Database schema checked against the uploaded SQL:
users, host_profiles, stays, requests, messages, reviews.
The uploaded SQL has no complaints table. complaint_form.php is marked proposed in the work pack and needs Member 1's ComplaintController/model plus an approved complaints table before it can submit successfully.

No try/catch or throw statements are used in these PHP files. Syntax checking does not replace integration testing in XAMPP.
