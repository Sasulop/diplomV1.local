-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Хост: MySQL-8.0:3306
-- Время создания: Мар 17 2026 г., 14:49
-- Версия сервера: 8.0.43
-- Версия PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `diplom_bd`
--

-- --------------------------------------------------------

--
-- Структура таблицы `stamp_car`
--

CREATE TABLE `stamp_car` (
  `id` int NOT NULL,
  `name` varchar(40) COLLATE utf8mb4_general_ci NOT NULL,
  `Model` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `stamp_car`
--

INSERT INTO `stamp_car` (`id`, `name`, `Model`) VALUES
(1, 'supra A80', 0),
(2, '3-й серии E30', 0),
(3, '180SX', 0),
(4, 'Chaser JZX100', 0),
(5, 'Silvia S15', 0),
(6, 'Supra A90', 0),
(7, 'M3 E46', 0);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `stamp_car`
--
ALTER TABLE `stamp_car`
  ADD PRIMARY KEY (`id`),
  ADD KEY `model` (`Model`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `stamp_car`
--
ALTER TABLE `stamp_car`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
