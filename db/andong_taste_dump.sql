-- 안동맛지도 프로젝트 데이터베이스 전체 덤프 파일
-- 버전: 1.0
-- 생성일: 2025-11-19
-- --------------------------------------------------------

-- 데이터베이스 문자셋 설정
SET NAMES utf8mb4;
SET time_zone = '+09:00';

-- 기존 테이블이 존재할 경우 삭제 (순서 중요: 외래키 제약조건)
DROP TABLE IF EXISTS `reviews`;
DROP TABLE IF EXISTS `restaurants`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `categories`;

--
-- 테이블 구조 `categories`
--
CREATE TABLE `categories` (
  `category_id` INT(11) NOT NULL AUTO_INCREMENT,
  `category_name` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='음식 카테고리';

--
-- 테이블 구조 `users`
--
CREATE TABLE `users` (
  `user_id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL COMMENT '로그인용 아이디',
  `password` VARCHAR(255) NOT NULL COMMENT '해시된 비밀번호',
  `email` VARCHAR(100) NOT NULL,
  `nickname` VARCHAR(50) NOT NULL COMMENT '화면 표시용 닉네임',
  `is_admin` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '관리자 여부 (0: 일반, 1: 관리자)',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `nickname` (`nickname`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='사용자 정보';

--
-- 테이블 구조 `restaurants`
--
CREATE TABLE `restaurants` (
  `restaurant_id` INT(11) NOT NULL AUTO_INCREMENT,
  `category_id` INT(11) NOT NULL,
  `name` VARCHAR(100) NOT NULL COMMENT '음식점명',
  `address` VARCHAR(255) NOT NULL COMMENT '안동시 주소',
  `latitude` DECIMAL(10, 8) NOT NULL COMMENT '위도',
  `longitude` DECIMAL(11, 8) NOT NULL COMMENT '경도',
  `phone` VARCHAR(20) DEFAULT NULL,
  `description` TEXT COMMENT '간단 소개',
  `average_rating` DECIMAL(3, 2) NOT NULL DEFAULT 0.00,
  `review_count` INT(11) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`restaurant_id`),
  KEY `fk_restaurants_category_id` (`category_id`),
  CONSTRAINT `fk_restaurants_category_id` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='음식점 정보';

--
-- 테이블 구조 `reviews`
--
CREATE TABLE `reviews` (
  `review_id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `restaurant_id` INT(11) NOT NULL,
  `rating` TINYINT(1) NOT NULL COMMENT '1~5 별점',
  `title` VARCHAR(255) NOT NULL,
  `content` TEXT NOT NULL,
  `visit_date` DATE DEFAULT NULL,
  `image_path` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`review_id`),
  KEY `fk_reviews_user_id` (`user_id`),
  KEY `fk_reviews_restaurant_id` (`restaurant_id`),
  CONSTRAINT `fk_reviews_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_reviews_restaurant_id` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants` (`restaurant_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='리뷰 정보';


-- --------------------------------------------------------
--  더미 데이터 삽입
-- --------------------------------------------------------

-- `categories` 데이터
INSERT INTO `categories` (`category_id`, `category_name`) VALUES
(1, '찜닭'),
(2, '한정식'),
(3, '한우'),
(4, '국시/국밥'),
(5, '고등어'),
(6, '베이커리/카페'),
(7, '기타');

-- `users` 데이터 (비밀번호는 'admin123', 'user123'을 해시한 값)
INSERT INTO `users` (`user_id`, `username`, `password`, `email`, `nickname`, `is_admin`) VALUES
(1, 'admin', '$2y$10$t/p.mJdJ1rD5PzLzFjxUf.qdD0Ph6s6rq/L5c12O3414nzPZA1FmC', 'admin@example.com', '관리자', 1),
(2, 'user1', '$2y$10$wTqK3yB7.L2dE8v.F2s9d.VsZ/d2b.E4n.G9h/O3d3sC.f4gH5iJ6', 'user1@example.com', '안동미식가', 0),
(3, 'user2', '$2y$10$wTqK3yB7.L2dE8v.F2s9d.VsZ/d2b.E4n.G9h/O3d3sC.f4gH5iJ6', 'user2@example.com', '하회탈', 0),
(4, 'user3', '$2y$10$wTqK3yB7.L2dE8v.F2s9d.VsZ/d2b.E4n.G9h/O3d3sC.f4gH5iJ6', 'user3@example.com', '월영교사랑', 0),
(5, 'user4', '$2y$10$wTqK3yB7.L2dE8v.F2s9d.VsZ/d2b.E4n.G9h/O3d3sC.f4gH5iJ6', 'user4@example.com', '찜닭매니아', 0);

-- `restaurants` 데이터
INSERT INTO `restaurants` (`restaurant_id`, `category_id`, `name`, `address`, `latitude`, `longitude`, `phone`, `description`) VALUES
(1, 1, '유진찜닭', '경북 안동시 번영길 11', 36.56562300, 128.73307500, '054-854-6019', '안동 구시장 찜닭골목의 터줏대감. 짭쪼름하고 매콤한 맛이 일품.'),
(2, 2, '까치구멍집', '경북 안동시 석주로 205', 36.57143100, 128.74971000, '054-855-1056', '안동 헛제삿밥의 원조. 담백하고 정갈한 상차림이 특징.'),
(3, 3, '안동식당', '경북 안동시 음식의길 39', 36.56637300, 128.72917900, '054-857-9691', '갈비골목에 위치한 50년 전통의 생갈비 전문점.'),
(4, 6, '맘모스제과', '경북 안동시 문화광장길 34', 36.56589300, 128.72828300, '054-857-6000', '전국 3대 빵집으로 유명한 크림치즈빵의 성지.'),
(5, 4, '신선식당', '경북 안동시 중앙시장길 43', 36.56700000, 128.72800000, '054-853-7790', '여름철 별미인 냉우동과 비빔우동이 유명한 곳.'),
(6, 5, '일직식당', '경북 안동시 경동로 676', 36.56667500, 128.73033500, '054-859-6012', '참숯불에 구워내는 안동 간고등어 구이 전문.'),
(7, 4, '옥동손국수', '경북 안동시 옥서1길 45', 36.56012300, 128.70889000, '054-855-2308', '따뜻한 국물이 일품인 안동식 건진국수(손국수) 맛집.'),
(8, 1, '현대찜닭', '경북 안동시 번영1길 47', 36.56531900, 128.73244800, '054-854-0137', '마늘향 가득한 찜닭으로 관광객과 현지인 모두에게 인기.'),
(9, 6, '월영교달빵', '경북 안동시 석주로 203', 36.57140000, 128.75050000, '054-852-0711', '월영교 앞에 위치한 기념품으로 좋은 달 모양의 빵.'),
(10, 2, '예미정', '경북 안동시 관광단지로 346-95', 36.58896100, 128.78440800, '054-852-1111', '안동 양반의 풍류를 느낄 수 있는 고급 한정식집.');

-- `reviews` 데이터
INSERT INTO `reviews` (`user_id`, `restaurant_id`, `rating`, `title`, `content`, `visit_date`) VALUES
(2, 1, 5, '역시 안동찜닭은 유진찜닭!', '주말에 방문해서 30분 정도 기다렸지만 기다린 보람이 있었어요. 닭고기도 부드럽고 양념이 정말 맛있네요.', '2025-10-20'),
(5, 1, 4, '양이 정말 푸짐해요', '성인 남자 둘이서 중자 시켰는데 배 터지는 줄 알았어요. 당면 추가는 필수입니다.', '2025-10-15'),
(3, 2, 4, '어른들 모시고 가기 좋은 곳', '부모님이 헛제삿밥을 드셔보고 싶다 하셔서 방문했습니다. 자극적이지 않고 건강한 맛이라 좋아하셨어요.', '2025-11-01'),
(4, 2, 5, '정갈하고 깔끔한 맛', '헛제삿밥은 처음인데 정말 신기한 경험이었어요. 비빔밥과는 또 다른 매력이 있네요.', '2025-09-30'),
(2, 3, 5, '입에서 녹는다는 말이 이런거군요', '가격은 좀 있지만 정말 후회없는 맛입니다. 안동 한우 최고!', '2025-11-05'),
(3, 4, 5, '크림치즈빵은 꼭 드세요', '안동 올 때마다 들르는 곳. 크림치즈빵은 여전히 맛있고, 다른 빵들도 다 수준급이에요.', '2025-11-10'),
(5, 4, 4, '사람이 너무 많아요 ㅠㅠ', '빵은 맛있지만 주말에는 계산 줄이 너무 길어서 힘들어요. 평일 방문 추천합니다.', '2025-11-09'),
(4, 5, 3, '제 입맛에는 조금 심심했어요', '유명해서 기대했는데 생각보다는 평범한 우동 맛이었어요. 시원한 맛에 먹는 것 같습니다.', '2025-08-15'),
(2, 6, 5, '간고등어의 재발견', '집에서 구워먹는 거랑은 차원이 다르네요. 비린내 하나도 없고 정말 고소해요. 밥도둑 인정!', '2025-10-28'),
(3, 6, 4, '든든한 한끼 식사', '고등어 구이 정식 시켰는데 반찬도 잘 나오고 든든하게 잘 먹었습니다.', '2025-10-25'),
(4, 7, 5, '추운날 생각나는 맛', '뜨끈한 국물이 정말 끝내줍니다. 면도 부드럽고 어르신들이 좋아할 맛이에요.', '2025-11-12'),
(5, 8, 4, '마늘향이 정말 좋아요', '다른 찜닭집과는 다른 매력이 있네요. 마늘 좋아하시는 분들께 강력 추천!', '2025-10-18'),
(2, 9, 3, '기념품으로 한번쯤은', '월영교 구경하고 한번 사먹기 좋은 것 같아요. 맛은 평범한 찰보리빵 느낌?', '2025-11-01'),
(3, 10, 5, '상견례 장소로도 좋을 듯', '분위기도 좋고 음식도 코스로 깔끔하게 잘 나와서 중요한 모임에 좋은 장소 같아요.', '2025-09-20');

-- restaurants 테이블의 review_count, average_rating 업데이트
-- 이 쿼리는 실제 운영 환경에서는 트리거 등으로 자동화하는 것이 좋습니다.
UPDATE restaurants r SET 
r.review_count = (SELECT COUNT(*) FROM reviews WHERE restaurant_id = r.restaurant_id),
r.average_rating = (SELECT AVG(rating) FROM reviews WHERE restaurant_id = r.restaurant_id)
WHERE r.restaurant_id IN (SELECT DISTINCT restaurant_id FROM reviews);

COMMIT;
