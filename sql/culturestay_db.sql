-- CultureStay - Homestay & Skills Exchange Network
-- MySQL / MariaDB (XAMPP + phpMyAdmin)
-- Import this file in phpMyAdmin. It creates the database with the sample listings.
-- WARNING: importing drops and recreates every CultureStay table.
-- The sample accounts share one starting password: Test@12345
-- Change the admin password before putting the site online.

CREATE DATABASE IF NOT EXISTS culturestay_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE culturestay_db;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS complaints;
DROP TABLE IF EXISTS stay_images;
DROP TABLE IF EXISTS traveler_profiles;
DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS messages;
DROP TABLE IF EXISTS requests;
DROP TABLE IF EXISTS stays;
DROP TABLE IF EXISTS host_profiles;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. USERS: hosts, travelers, and the administrator.
CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('host', 'traveler', 'admin') NOT NULL DEFAULT 'traveler',
    phone VARCHAR(30) NULL,
    profile_image VARCHAR(255) NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_users_role (role),
    INDEX idx_users_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. HOST_PROFILES: extra public information for users with the host role.
CREATE TABLE host_profiles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL UNIQUE,
    bio TEXT NULL,
    languages VARCHAR(255) NOT NULL,
    country VARCHAR(100) NULL,
    city VARCHAR(100) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_host_profiles_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. STAYS: places offered by hosts. Only approved stays should appear in public search.
-- main_image stores the path to the primary/cover image uploaded by the host.
CREATE TABLE stays (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    host_profile_id INT UNSIGNED NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    country VARCHAR(100) NOT NULL,
    city VARCHAR(100) NOT NULL,
    language VARCHAR(100) NOT NULL,
    conditions TEXT NOT NULL,
    tasks_required TEXT NOT NULL,
    max_guests TINYINT UNSIGNED NOT NULL DEFAULT 1,
    main_image VARCHAR(255) NULL,
    status ENUM('pending', 'approved', 'rejected', 'unavailable') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_stays_host_profile
        FOREIGN KEY (host_profile_id) REFERENCES host_profiles(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_stays_country_city (country, city),
    INDEX idx_stays_language (language),
    INDEX idx_stays_status (status),
    INDEX idx_stays_host (host_profile_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. REQUESTS: a traveler's request to stay at a particular place.
CREATE TABLE requests (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    stay_id INT UNSIGNED NOT NULL,
    traveler_id INT UNSIGNED NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    message TEXT NOT NULL,
    status ENUM('pending', 'accepted', 'refused', 'completed') NOT NULL DEFAULT 'pending',
    responded_at DATETIME NULL,
    completed_at DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_requests_stay
        FOREIGN KEY (stay_id) REFERENCES stays(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_requests_traveler
        FOREIGN KEY (traveler_id) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_request_dates CHECK (end_date > start_date),
    INDEX idx_requests_stay_dates (stay_id, start_date, end_date),
    INDEX idx_requests_traveler (traveler_id),
    INDEX idx_requests_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. MESSAGES: messages connected to a stay request.
CREATE TABLE messages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    request_id INT UNSIGNED NOT NULL,
    sender_id INT UNSIGNED NOT NULL,
    receiver_id INT UNSIGNED NOT NULL,
    message_text TEXT NOT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_messages_request
        FOREIGN KEY (request_id) REFERENCES requests(id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_messages_sender
        FOREIGN KEY (sender_id) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_messages_receiver
        FOREIGN KEY (receiver_id) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_messages_request_date (request_id, created_at),
    INDEX idx_messages_receiver_read (receiver_id, is_read)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. REVIEWS: a user reviews the other participant after a completed stay.
CREATE TABLE reviews (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    request_id INT UNSIGNED NOT NULL,
    reviewer_id INT UNSIGNED NOT NULL,
    reviewee_id INT UNSIGNED NOT NULL,
    rating TINYINT UNSIGNED NOT NULL,
    comment TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_reviews_request
        FOREIGN KEY (request_id) REFERENCES requests(id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_reviews_reviewer
        FOREIGN KEY (reviewer_id) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_reviews_reviewee
        FOREIGN KEY (reviewee_id) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_reviews_rating CHECK (rating BETWEEN 1 AND 5),
    UNIQUE KEY uq_review_per_user_per_request (request_id, reviewer_id),
    INDEX idx_reviews_reviewee (reviewee_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. TRAVELER_PROFILES: extra public information for users with the traveler role.
CREATE TABLE traveler_profiles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL UNIQUE,
    bio TEXT NULL,
    skills VARCHAR(255) NOT NULL,
    interests VARCHAR(255) NULL,
    languages VARCHAR(255) NULL,
    country VARCHAR(100) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_traveler_profiles_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. STAY_IMAGES: extra gallery photos for a stay (the cover stays in stays.main_image).
CREATE TABLE stay_images (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    stay_id INT UNSIGNED NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    caption VARCHAR(255) NULL,
    sort_order INT UNSIGNED NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_stay_images_stay
        FOREIGN KEY (stay_id) REFERENCES stays(id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    INDEX idx_stay_images_order (stay_id, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. COMPLAINTS: a user's report about another user or a stay, handled by the admin.
CREATE TABLE complaints (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reporter_id INT UNSIGNED NOT NULL,
    reported_user_id INT UNSIGNED NULL,
    stay_id INT UNSIGNED NULL,
    subject VARCHAR(150) NOT NULL,
    details TEXT NOT NULL,
    status ENUM('open', 'resolved', 'dismissed') NOT NULL DEFAULT 'open',
    admin_note TEXT NULL,
    resolved_at DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_complaints_reporter
        FOREIGN KEY (reporter_id) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_complaints_reported_user
        FOREIGN KEY (reported_user_id) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT fk_complaints_stay
        FOREIGN KEY (stay_id) REFERENCES stays(id)
        ON UPDATE CASCADE ON DELETE SET NULL,
    INDEX idx_complaints_status_date (status, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------
-- SAMPLE DATA
-- The password value below is a PHP password_hash() hash, not plain text.
-- ------------------------------------------------------------------

INSERT INTO users (id, full_name, email, password_hash, role, phone, created_at) VALUES
(1, 'CultureStay Admin', 'admin@culturestay.test', '$2y$12$evbm/HG0CJl0bjaffRAGaesXj0PQHpLwsAkfEG0NZtxzFJpvdHw8y', 'admin', NULL, '2026-01-05 10:00:00'),
(2, 'Maya Hassan', 'maya.host@culturestay.test', '$2y$12$evbm/HG0CJl0bjaffRAGaesXj0PQHpLwsAkfEG0NZtxzFJpvdHw8y', 'host', '+201000000002', '2026-01-18 14:20:00'),
(3, 'Omar Adel', 'omar.host@culturestay.test', '$2y$12$evbm/HG0CJl0bjaffRAGaesXj0PQHpLwsAkfEG0NZtxzFJpvdHw8y', 'host', '+201000000003', '2026-01-29 09:45:00'),
(4, 'Lina Samir', 'lina.host@culturestay.test', '$2y$12$evbm/HG0CJl0bjaffRAGaesXj0PQHpLwsAkfEG0NZtxzFJpvdHw8y', 'host', '+201000000004', '2026-02-08 17:10:00'),
(5, 'Adam Nabil', 'adam.host@culturestay.test', '$2y$12$evbm/HG0CJl0bjaffRAGaesXj0PQHpLwsAkfEG0NZtxzFJpvdHw8y', 'host', '+201000000005', '2026-02-26 11:30:00'),
(6, 'Nour Youssef', 'nour.host@culturestay.test', '$2y$12$evbm/HG0CJl0bjaffRAGaesXj0PQHpLwsAkfEG0NZtxzFJpvdHw8y', 'host', '+201000000006', '2026-03-12 08:05:00'),
(7, 'Sara Ali', 'sara.traveler@culturestay.test', '$2y$12$evbm/HG0CJl0bjaffRAGaesXj0PQHpLwsAkfEG0NZtxzFJpvdHw8y', 'traveler', '+201000000007', '2026-02-14 19:40:00'),
(8, 'Youssef Karim', 'youssef.traveler@culturestay.test', '$2y$12$evbm/HG0CJl0bjaffRAGaesXj0PQHpLwsAkfEG0NZtxzFJpvdHw8y', 'traveler', '+201000000008', '2026-03-03 13:15:00');

INSERT INTO host_profiles (id, user_id, bio, languages, country, city) VALUES
(1, 2, 'I enjoy introducing visitors to local food and everyday life.', 'Arabic, English', 'Egypt', 'Cairo'),
(2, 3, 'I like cultural exchange, photography, and helping visitors explore my city.', 'Arabic, English, French', 'Egypt', 'Alexandria'),
(3, 4, 'I enjoy sharing local traditions and practicing languages.', 'Turkish, English', 'Turkey', 'Istanbul'),
(4, 5, 'I can help travelers discover local markets and community activities.', 'Portuguese, English', 'Portugal', 'Lisbon'),
(5, 6, 'I love cooking and showing guests traditional Japanese activities.', 'Japanese, English', 'Japan', 'Kyoto');

INSERT INTO stays (id, host_profile_id, title, description, country, city, language, conditions, tasks_required, max_guests, main_image, status, created_at) VALUES
(1, 1, 'A welcoming Cairo home', 'A comfortable room in a family apartment near central Cairo.', 'Egypt', 'Cairo', 'Arabic, English', 'Keep shared areas tidy. No smoking indoors.', 'Help with English conversation and sharing a simple cultural activity.', 1, 'uploads/stays/cairo-home.jpg', 'approved', '2026-01-20 15:00:00'),
(2, 2, 'Alexandria by the sea', 'A small guest room close to the old city and the sea.', 'Egypt', 'Alexandria', 'Arabic, English, French', 'Respect quiet hours and shared spaces.', 'Help organize photos and practice conversational English.', 1, 'uploads/stays/alexandria-room.jpg', 'approved', '2026-02-01 10:30:00'),
(3, 3, 'Traditional Istanbul stay', 'A room in a home in Istanbul with access to public transport.', 'Turkey', 'Istanbul', 'Turkish, English', 'No parties. Coordinate meal times with the host.', 'Share a language lesson or help with simple household tasks.', 2, 'uploads/stays/istanbul-room.jpg', 'approved', '2026-02-10 12:00:00'),
(4, 4, 'Lisbon neighborhood room', 'A private room in a friendly neighborhood in Lisbon.', 'Portugal', 'Lisbon', 'Portuguese, English', 'Keep the room clean and communicate arrival time.', 'Help with basic digital skills and cultural exchange.', 1, 'uploads/stays/lisbon-room.jpg', 'approved', '2026-03-01 09:15:00'),
(5, 5, 'Kyoto culture exchange', 'A guest room for visitors interested in Japanese culture.', 'Japan', 'Kyoto', 'Japanese, English', 'Remove shoes indoors and follow house rules.', 'Practice English and share a cooking or cultural activity.', 1, 'uploads/stays/kyoto-room.jpg', 'approved', '2026-03-15 16:45:00');

INSERT INTO requests (id, stay_id, traveler_id, start_date, end_date, message, status, created_at, responded_at, completed_at) VALUES
(1, 1, 7, '2026-03-10', '2026-03-15', 'I would love to learn about daily life in Cairo and share English practice.', 'completed', '2026-02-20 10:00:00', '2026-02-22 12:00:00', '2026-03-15 18:00:00'),
(2, 2, 8, '2026-04-20', '2026-04-25', 'I am interested in exploring Alexandria and sharing photography skills.', 'completed', '2026-04-01 09:00:00', '2026-04-03 14:30:00', '2026-04-25 17:00:00'),
(3, 3, 7, '2026-06-03', '2026-06-07', 'I would like to learn a little Turkish and experience local traditions.', 'completed', '2026-05-15 20:00:00', '2026-05-18 10:15:00', '2026-06-07 16:00:00'),
(4, 4, 8, '2026-08-10', '2026-08-14', 'I can help with digital skills during my visit to Lisbon.', 'completed', '2026-07-20 11:00:00', '2026-07-25 09:00:00', '2026-08-14 15:00:00'),
(5, 5, 7, '2026-10-01', '2026-10-05', 'I am excited to learn about Japanese cooking and culture.', 'completed', '2026-09-05 18:00:00', '2026-09-10 11:00:00', '2026-10-05 18:00:00'),
(6, 1, 8, '2027-04-10', '2027-04-13', 'I would like to visit Cairo and exchange language practice.', 'pending', '2026-12-10 09:30:00', NULL, NULL),
(7, 2, 7, '2027-04-20', '2027-04-24', 'I would love to return and explore more of Alexandria.', 'accepted', '2026-12-05 16:00:00', '2026-12-06 10:00:00', NULL),
(8, 3, 8, '2027-05-03', '2027-05-06', 'I am interested in staying and learning about Istanbul.', 'refused', '2026-12-08 12:00:00', '2026-12-09 16:00:00', NULL);

INSERT INTO messages (id, request_id, sender_id, receiver_id, message_text, is_read, created_at) VALUES
(1, 1, 7, 2, 'Thank you for considering my request. I can help with English practice.', 1, '2026-02-20 10:05:00'),
(2, 2, 8, 3, 'Would you recommend any local cultural activities?', 1, '2026-04-01 09:10:00'),
(3, 6, 8, 2, 'I have sent a stay request for April. Thank you!', 0, '2026-12-10 09:35:00'),
(4, 7, 3, 7, 'Your request has been accepted. Let us coordinate the arrival time.', 1, '2026-12-06 10:05:00'),
(5, 8, 4, 8, 'Sorry, the dates are not available. Thank you for your interest.', 1, '2026-12-09 16:05:00');

INSERT INTO reviews (id, request_id, reviewer_id, reviewee_id, rating, comment, created_at) VALUES
(1, 1, 7, 2, 5, 'A warm welcome and a great cultural exchange.', '2026-03-17 12:00:00'),
(2, 2, 8, 3, 5, 'Helpful host and an enjoyable experience.', '2026-04-27 12:00:00'),
(3, 3, 7, 4, 4, 'I learned a lot about local traditions.', '2026-06-09 12:00:00'),
(4, 4, 8, 5, 5, 'A friendly stay with useful skills exchange.', '2026-08-16 12:00:00'),
(5, 5, 7, 6, 5, 'A wonderful opportunity to learn about Japanese culture.', '2026-10-07 12:00:00');

INSERT INTO traveler_profiles (id, user_id, bio, skills, interests, languages, country) VALUES
(1, 7, 'I love learning about daily life and traditions in new places.', 'English conversation, Photography', 'Cooking, History', 'Arabic, English', 'Egypt'),
(2, 8, 'I enjoy helping hosts with digital tasks while I travel.', 'Web design, Basic IT support', 'Music, Markets', 'Arabic, English', 'Egypt');

INSERT INTO complaints (id, reporter_id, reported_user_id, stay_id, subject, details, status, created_at) VALUES
(1, 8, NULL, 3, 'Listing dates look wrong', 'My request for the Istanbul stay was refused because the dates were not available. Please check the listing.', 'open', '2026-12-10 08:00:00');

-- End of CultureStay database setup.
