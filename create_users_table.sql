CREATE TABLE `users` (
    `id`        INT          NOT NULL AUTO_INCREMENT,
    `name`      VARCHAR(100) NOT NULL,
    `mail`      VARCHAR(150) NOT NULL,
    `password`  VARCHAR(255) NOT NULL,
    `privilege` VARCHAR(50)  NOT NULL DEFAULT 'user',
    `token`     VARCHAR(64)           DEFAULT NULL,
    `verified`  TINYINT(1)  NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    UNIQUE KEY `mail` (`mail`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
