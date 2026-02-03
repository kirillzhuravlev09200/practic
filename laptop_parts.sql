-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Фев 03 2026 г., 10:07
-- Версия сервера: 8.0.24
-- Версия PHP: 8.1.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `laptop_parts`
--

-- --------------------------------------------------------

--
-- Структура таблицы `parts`
--

CREATE TABLE `parts` (
  `id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `category` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `stock` int DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `parts`
--

INSERT INTO `parts` (`id`, `name`, `price`, `category`, `stock`, `image`) VALUES
(1, '16GB DDR4 3200MHz RAM', '10000.00', 'ram', 50, 'operat.WEBP'),
(2, '1TB NVMe SSD Samsung 970', '7999.00', 'ssd', 30, 'ssd.jpg'),
(3, 'BoxIt 650W Original', '3999.00', 'battery', 20, 'bp.WEBP'),
(4, 'CPU Intel i7-12700H', '28999.00', 'cpu', 10, 'cp.WEBP'),
(5, 'Keyboard Lenovo black', '2499.00', 'keyboard', 40, 'klava.WEBP'),
(6, 'HyperX 32gb 3200 MHz RAM ', '20000.00', 'ram', 20, 'op2.WEBP'),
(8, '64GB Corsair 3200MHz RAM', '35000.00', 'ram', 10, 'op3.JPG'),
(9, '16GB KingMax DDR4 3200MHz RAM', '8000.00', 'ram', 40, 'op4.WEBP'),
(10, '32GB Trident 3200Mhz RAM', '25000.00', 'ram', 15, 'op5.WEBP'),
(11, '512GB NVMe SSD Gygabyte solid state', '4000.00', 'ssd', 25, 'nvme.WEBP'),
(12, '1TB NVMe SSD Kingstone gray', '7500.00', 'ssd', 26, 'nvme3.JPG'),
(13, '256GB SATA SSD WD BLUE Solid state', '3500.00', 'ssd', 40, 'nvme.WEBP'),
(14, '256GB SATA SSD Solidigm fast', '3000.00', 'ssd', 33, 'nvme.WEBP'),
(15, 'KCAS 750W power supply', '5500.00', 'battery', 24, 'bp2.WEBP'),
(16, 'KCAS PLUS 800W bronze', '6500.00', 'battery', 12, 'bp3.WEBMP'),
(17, 'Thermaltake 550W litepower', '3500.00', 'battery', 33, 'bp4.WEBP'),
(18, 'Exagate 600W Gold', '4500.00', 'battery', 22, 'bp5.WEBP'),
(19, 'CPU Intel core i9-11200H', '30000.00', 'cpu', 20, 'cpu2.JPG'),
(20, 'CPU Intel core i5-13100H', '25000.00', 'cpu', 23, 'cpu3.WEBP'),
(21, 'CPU Ryzen5 7600', '30000.00', 'cpu', 22, 'cpu4.JPG'),
(22, 'CPU Ryzen5 2600', '10000.00', 'cpu', 21, 'cpu5.WEBP'),
(23, 'Keyboard Oklick black', '500.00', 'keyboard', 30, 'klava2.WEBM'),
(24, 'keyboard Dialog black ', '700.00', 'keyboard', 24, 'klava3.WEBM'),
(25, 'Keyboard SVEN black', '750.00', 'keyboard', 31, 'klava4.WEBM'),
(26, 'Keyboard Harkoon RGB', '2000.00', 'keyboard', 21, 'klava5.WEBM');

-- --------------------------------------------------------

--
-- Структура таблицы `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int NOT NULL,
  `email` varchar(100) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `password_resets`
--

INSERT INTO `password_resets` (`id`, `email`, `token`, `expires`) VALUES
(1, 'lektordark2017@gmail.com', '911f57ae99178f72f41c', '2026-02-02 13:14:52');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `reset_token` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `name`, `created_at`, `reset_token`, `reset_expires`) VALUES
(1, 'admin@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Админ', '2026-01-22 18:48:14', NULL, NULL),
(2, 'lektordark@yandex.ru', '$2y$10$CJ./FARACuPSg1gMReSoKum8D9hgZTfk9gdXYKGenHB6aEVgrmD.2', 'eyelow12', '2026-02-03 06:32:51', NULL, NULL);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `parts`
--
ALTER TABLE `parts`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `parts`
--
ALTER TABLE `parts`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT для таблицы `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
