-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Хост: MySQL-8.0:3306
-- Время создания: Фев 28 2026 г., 17:01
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
-- Структура таблицы `Application`
--

CREATE TABLE `Application` (
  `id` int NOT NULL,
  `Start_date` date NOT NULL COMMENT 'Дата начала',
  `time` time NOT NULL COMMENT 'Дата конца',
  `user_id` int NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `Application`
--

INSERT INTO `Application` (`id`, `Start_date`, `time`, `user_id`, `total_amount`, `status_id`) VALUES
(3, '2026-02-24', '00:00:00', 4, 2800.00, 3),
(4, '2026-02-24', '00:00:00', 5, 4325.00, 1),
(5, '2026-02-24', '00:00:00', 3, 8300.00, 2),
(6, '2026-02-24', '00:00:00', 6, 5500.00, 1),
(7, '2026-02-24', '00:00:00', 8, 2000.00, 1),
(8, '2026-02-25', '03:45:00', 3, 9600.00, 1),
(9, '2026-02-25', '05:36:00', 3, 12800.00, 1),
(10, '2026-02-25', '23:43:00', 3, 24000.00, 1),
(11, '2026-02-25', '23:43:00', 3, 24000.00, 1),
(12, '2026-02-25', '23:43:00', 3, 24000.00, 1),
(13, '2026-02-25', '23:43:00', 3, 24000.00, 1),
(14, '2026-02-25', '23:43:00', 3, 24000.00, 1),
(15, '2026-02-25', '23:43:00', 3, 24000.00, 1),
(16, '2026-02-25', '23:43:00', 3, 24000.00, 1),
(17, '2026-02-25', '23:43:00', 3, 24000.00, 1),
(18, '2026-02-25', '23:43:00', 3, 24000.00, 2),
(19, '2026-02-25', '23:43:00', 3, 24000.00, 1),
(20, '2026-02-25', '05:56:00', 3, 25800.00, 1),
(21, '2026-02-25', '05:56:00', 3, 25800.00, 1),
(22, '2026-02-25', '05:56:00', 3, 25800.00, 1),
(23, '2026-02-25', '05:56:00', 3, 25800.00, 1),
(24, '2026-02-25', '05:56:00', 3, 25800.00, 1),
(25, '2026-02-25', '05:56:00', 3, 25800.00, 1),
(26, '2026-02-25', '05:56:00', 3, 25800.00, 1),
(27, '2026-02-25', '11:11:00', 3, 7125.00, 1),
(28, '2026-02-25', '03:34:00', 3, 20275.00, 1),
(29, '2026-02-25', '11:11:00', 3, 26400.00, 1),
(30, '2026-02-25', '11:11:00', 3, 42750.00, 1),
(31, '2026-02-25', '11:11:00', 3, 14250.00, 1),
(32, '2026-02-25', '11:11:00', 3, 14250.00, 1),
(33, '2026-02-25', '03:24:00', 3, 27900.00, 1),
(34, '2026-02-25', '12:12:00', 3, 14400.00, 1),
(35, '2026-02-25', '03:33:00', 3, 14400.00, 1),
(36, '2026-02-25', '22:22:00', 3, 39300.00, 1),
(37, '2026-02-26', '12:03:00', 3, 9000.00, 1),
(38, '2026-02-26', '03:43:00', 3, 25500.00, 1),
(39, '2026-02-26', '03:43:00', 3, 25500.00, 1),
(40, '2026-02-26', '22:22:00', 3, 4500.00, 1),
(41, '2026-02-27', '05:55:00', 13, 82200.00, 2),
(42, '2026-02-28', '11:11:00', 13, 46350.00, 1),
(43, '2026-02-28', '22:22:00', 13, 19650.00, 1);

-- --------------------------------------------------------

--
-- Структура таблицы `Application_position`
--

CREATE TABLE `Application_position` (
  `id` int NOT NULL,
  `service_id` int NOT NULL COMMENT 'Услуга',
  `application_id` int NOT NULL COMMENT 'Заявка',
  `car_id` int DEFAULT NULL,
  `highway_id` int DEFAULT NULL,
  `quantity` int NOT NULL,
  `the_amount` decimal(10,2) NOT NULL,
  `type_object` enum('car','highway') COLLATE utf8mb4_general_ci NOT NULL
) ;

--
-- Дамп данных таблицы `Application_position`
--

INSERT INTO `Application_position` (`id`, `service_id`, `application_id`, `car_id`, `highway_id`, `quantity`, `the_amount`, `type_object`) VALUES
(4, 1, 3, 2, NULL, 1, 2800.00, 'car'),
(5, 1, 4, NULL, 2, 1, 4325.00, 'highway'),
(6, 1, 5, 5, NULL, 2, 11000.00, 'car'),
(7, 1, 5, 3, NULL, 1, 2500.00, 'car'),
(8, 1, 6, 5, NULL, 1, 5500.00, 'car'),
(9, 1, 7, NULL, 1, 1, 2000.00, 'highway'),
(11, 1, 8, NULL, 1, 2, 4000.00, 'highway'),
(12, 1, 8, 2, NULL, 2, 5600.00, 'car'),
(13, 1, 9, NULL, 1, 3, 6000.00, 'highway'),
(14, 1, 9, 2, NULL, 1, 2800.00, 'car'),
(15, 1, 9, 1, NULL, 2, 4000.00, 'car'),
(16, 1, 10, NULL, 1, 5, 10000.00, 'highway'),
(17, 1, 10, 4, NULL, 2, 5600.00, 'car'),
(18, 1, 10, 2, NULL, 3, 8400.00, 'car'),
(19, 1, 11, NULL, 1, 5, 10000.00, 'highway'),
(20, 1, 11, 4, NULL, 2, 5600.00, 'car'),
(21, 1, 11, 2, NULL, 3, 8400.00, 'car'),
(22, 1, 12, NULL, 1, 5, 10000.00, 'highway'),
(23, 1, 12, 4, NULL, 2, 5600.00, 'car'),
(24, 1, 12, 2, NULL, 3, 8400.00, 'car'),
(25, 1, 13, NULL, 1, 5, 10000.00, 'highway'),
(26, 1, 13, 4, NULL, 2, 5600.00, 'car'),
(27, 1, 13, 2, NULL, 3, 8400.00, 'car'),
(28, 1, 14, NULL, 1, 5, 10000.00, 'highway'),
(29, 1, 14, 4, NULL, 2, 5600.00, 'car'),
(30, 1, 14, 2, NULL, 3, 8400.00, 'car'),
(31, 1, 15, NULL, 1, 5, 10000.00, 'highway'),
(32, 1, 15, 4, NULL, 2, 5600.00, 'car'),
(33, 1, 15, 2, NULL, 3, 8400.00, 'car'),
(34, 1, 16, NULL, 1, 5, 10000.00, 'highway'),
(35, 1, 16, 4, NULL, 2, 5600.00, 'car'),
(36, 1, 16, 2, NULL, 3, 8400.00, 'car'),
(37, 1, 17, NULL, 1, 5, 10000.00, 'highway'),
(38, 1, 17, 4, NULL, 2, 5600.00, 'car'),
(39, 1, 17, 2, NULL, 3, 8400.00, 'car'),
(40, 1, 18, NULL, 1, 5, 10000.00, 'highway'),
(41, 1, 18, 4, NULL, 2, 5600.00, 'car'),
(42, 1, 18, 2, NULL, 3, 8400.00, 'car'),
(43, 1, 19, NULL, 1, 5, 10000.00, 'highway'),
(44, 1, 19, 4, NULL, 2, 5600.00, 'car'),
(45, 1, 19, 2, NULL, 3, 8400.00, 'car'),
(46, 1, 20, NULL, 2, 4, 17300.00, 'highway'),
(47, 1, 20, 3, NULL, 1, 2500.00, 'car'),
(48, 1, 20, 1, NULL, 3, 6000.00, 'car'),
(49, 1, 21, NULL, 2, 4, 17300.00, 'highway'),
(50, 1, 21, 3, NULL, 1, 2500.00, 'car'),
(51, 1, 21, 1, NULL, 3, 6000.00, 'car'),
(52, 1, 22, NULL, 2, 4, 17300.00, 'highway'),
(53, 1, 22, 3, NULL, 1, 2500.00, 'car'),
(54, 1, 22, 1, NULL, 3, 6000.00, 'car'),
(55, 1, 23, NULL, 2, 4, 17300.00, 'highway'),
(56, 1, 23, 3, NULL, 1, 2500.00, 'car'),
(57, 1, 23, 1, NULL, 3, 6000.00, 'car'),
(58, 1, 24, NULL, 2, 4, 17300.00, 'highway'),
(59, 1, 24, 3, NULL, 1, 2500.00, 'car'),
(60, 1, 24, 1, NULL, 3, 6000.00, 'car'),
(61, 1, 25, NULL, 2, 4, 17300.00, 'highway'),
(62, 1, 25, 3, NULL, 1, 2500.00, 'car'),
(63, 1, 25, 1, NULL, 3, 6000.00, 'car'),
(64, 1, 26, NULL, 2, 4, 17300.00, 'highway'),
(65, 1, 26, 3, NULL, 1, 2500.00, 'car'),
(66, 1, 26, 1, NULL, 3, 6000.00, 'car'),
(67, 1, 27, NULL, 3, 1, 4325.00, 'highway'),
(68, 1, 27, 4, NULL, 1, 2800.00, 'car'),
(69, 1, 28, NULL, 3, 3, 12975.00, 'highway'),
(70, 1, 28, 4, NULL, 1, 2800.00, 'car'),
(71, 1, 28, 1, NULL, 1, 2000.00, 'car'),
(72, 1, 28, 3, NULL, 1, 2500.00, 'car'),
(73, 1, 29, NULL, 1, 6, 12000.00, 'highway'),
(74, 1, 29, 1, NULL, 3, 6000.00, 'car'),
(75, 1, 29, 2, NULL, 3, 8400.00, 'car'),
(76, 1, 30, NULL, 2, 6, 25950.00, 'highway'),
(77, 1, 30, 4, NULL, 3, 8400.00, 'car'),
(78, 1, 30, 4, NULL, 3, 8400.00, 'car'),
(79, 1, 31, NULL, 3, 2, 8650.00, 'highway'),
(80, 1, 31, 2, NULL, 1, 2800.00, 'car'),
(81, 1, 31, 2, NULL, 1, 2800.00, 'car'),
(82, 1, 32, NULL, 3, 2, 8650.00, 'highway'),
(83, 1, 32, 2, NULL, 1, 2800.00, 'car'),
(84, 1, 32, 2, NULL, 1, 2800.00, 'car'),
(85, 1, 33, NULL, 3, 4, 17300.00, 'highway'),
(86, 1, 33, 4, NULL, 2, 5600.00, 'car'),
(87, 1, 33, 3, NULL, 2, 5000.00, 'car'),
(88, 1, 34, NULL, 1, 3, 6000.00, 'highway'),
(89, 1, 34, 2, NULL, 3, 8400.00, 'car'),
(90, 1, 35, NULL, 1, 3, 6000.00, 'highway'),
(91, 1, 35, 2, NULL, 3, 8400.00, 'car'),
(92, 1, 36, NULL, 3, 4, 17300.00, 'highway'),
(93, 1, 36, 5, NULL, 2, 11000.00, 'car'),
(94, 1, 36, 5, NULL, 2, 11000.00, 'car'),
(95, 1, 37, NULL, 1, 2, 4000.00, 'highway'),
(96, 1, 37, 3, NULL, 2, 5000.00, 'car'),
(97, 1, 38, NULL, 1, 6, 12000.00, 'highway'),
(98, 1, 38, 1, NULL, 3, 6000.00, 'car'),
(99, 1, 38, 3, NULL, 3, 7500.00, 'car'),
(100, 1, 39, NULL, 1, 6, 12000.00, 'highway'),
(101, 1, 39, 1, NULL, 3, 6000.00, 'car'),
(102, 1, 39, 3, NULL, 3, 7500.00, 'car'),
(103, 1, 40, NULL, 1, 1, 2000.00, 'highway'),
(104, 1, 40, 3, NULL, 1, 2500.00, 'car'),
(105, 1, 41, NULL, 3, 12, 51900.00, 'highway'),
(106, 1, 41, 1, NULL, 3, 6000.00, 'car'),
(107, 1, 41, 3, NULL, 3, 7500.00, 'car'),
(108, 1, 41, 2, NULL, 3, 8400.00, 'car'),
(109, 1, 41, 4, NULL, 3, 8400.00, 'car'),
(110, 1, 42, NULL, 2, 6, 25950.00, 'highway'),
(111, 1, 42, 2, NULL, 3, 8400.00, 'car'),
(112, 1, 42, 6, NULL, 3, 12000.00, 'car'),
(113, 1, 43, NULL, 2, 2, 8650.00, 'highway'),
(114, 1, 43, 5, NULL, 2, 11000.00, 'car');

-- --------------------------------------------------------

--
-- Структура таблицы `Application_status`
--

CREATE TABLE `Application_status` (
  `id` int NOT NULL,
  ` Name_status` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Наименование статуса'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `Application_status`
--

INSERT INTO `Application_status` (`id`, ` Name_status`) VALUES
(1, 'В обработке'),
(2, 'Выполнено'),
(3, 'Отменён');

-- --------------------------------------------------------

--
-- Структура таблицы `car`
--

CREATE TABLE `car` (
  `id` int NOT NULL,
  `model` int NOT NULL COMMENT 'марка',
  `Power` int NOT NULL COMMENT 'мощность',
  `Number` varchar(40) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'номер',
  `price` decimal(10,2) NOT NULL COMMENT 'Цена',
  `Description` text COLLATE utf8mb4_general_ci NOT NULL COMMENT 'описание',
  `Overclocking` varchar(30) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'разгон',
  `Drive` varchar(30) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Привод',
  `Box` varchar(20) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Коробка'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `car`
--

INSERT INTO `car` (`id`, `model`, `Power`, `Number`, `price`, `Description`, `Overclocking`, `Drive`, `Box`) VALUES
(1, 1, 351, 'AB450ASF', 2000.00, 'Toyota Supra A80 — легенда дрифта с культовым мотором 2JZ-GTE. Чугунный блок обеспечивает огромный запас прочности для тюнинга. Длинная колесная база гарантирует невероятную стабильность в заносе. Идеальный фундамент для мощной и предсказуемой дрифт-машины.', '5', 'Задний', 'Механика'),
(2, 2, 342, 'LO213IOD', 2800.00, 'Описание BMWОписание BMWОписание BMWОписание BMWОписание BMWОписание BMWОписание BMWОписание BMWОписание BMWОписание BMWОписание BMWОписание BMWОписание BMWОписание BMWОписание BMWОписание BMWОписание BMWОписание BMWОписание BMWОписание BMWОписание ', '6', 'Задний', 'Механическая'),
(3, 4, 250, '180SX-KS', 2500.00, 'Классический японский дрифтер с поп-ап фарами. Легкий и отлично управляется в заносе.', '7', 'Задний', 'Механика'),
(4, 5, 250, 'Р001ТТ77', 2800.00, 'Легенда дрифта, лёгкий кузов, идеальная развесовка', '5.5', 'Задний', 'Механика'),
(5, 6, 34000, 'О777ОО77', 5500.00, 'Мощный турбированный спорткар с отличным потенциалом для заноса', '4.3', 'Задний', 'Автомат'),
(6, 3, 440, 'hh342lod', 4000.00, 'Новая тест авто создание машины в админкиНовая тест авто создание машины в админкиНовая тест авто создание машины в админки', '2', 'Задний', 'Механическая');

-- --------------------------------------------------------

--
-- Структура таблицы `car_photos`
--

CREATE TABLE `car_photos` (
  `id` int NOT NULL,
  `car_id` int NOT NULL,
  `photo_url` varchar(255) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'ссылка на фото',
  `is_main` tinyint(1) NOT NULL COMMENT 'Основное ли фото'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `car_photos`
--

INSERT INTO `car_photos` (`id`, `car_id`, `photo_url`, `is_main`) VALUES
(1, 2, 'uploads/image 46.png', 1),
(2, 1, 'uploads/image 51caes.png', 1),
(3, 1, 'uploads/image1.png', 0),
(4, 3, 'uploads/image2.png', 1),
(5, 4, 'uploads/image111.png', 1),
(11, 5, 'uploads/69a2a3766f7e6.jpg', 0),
(12, 5, 'uploads/69a2a390b1aa7.jpg', 0),
(15, 5, 'uploads/69a2a3dc23d7d.jpg', 1),
(17, 6, 'uploads/69a2b29ff1523.jpg', 1);

-- --------------------------------------------------------

--
-- Структура таблицы `events`
--

CREATE TABLE `events` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `description_mini` text COLLATE utf8mb4_general_ci NOT NULL,
  `place` varchar(40) COLLATE utf8mb4_general_ci NOT NULL,
  `date` date NOT NULL,
  `price` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci NOT NULL,
  `image` varchar(80) COLLATE utf8mb4_general_ci NOT NULL,
  `time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `events`
--

INSERT INTO `events` (`id`, `name`, `description_mini`, `place`, `date`, `price`, `description`, `image`, `time`) VALUES
(1, 'EЖЕГОДНЫЙ ФЕСТИВАЛЬ АВТОМОБИЛЬНОЙ КУЛЬТУРЫ', 'Приготовьтесь к адреналину, который бьет через край!C гордостью представляем ежегодный, уже ставший легендарным, фестиваль автомобильной культуры OVERSTREET FEST.', 'Ломоносово 80/1', '2026-02-18', '1000', 'Приготовьтесь к адреналину, который бьет через край!C гордостью представляем ежегодный, уже ставший легендарным, фестиваль автомобильной культуры OVERSTREET FEST.Приготовьтесь к адреналину, который бьет через край!C гордостью представляем ежегодный, уже ставший легендарным, фестиваль автомобильной культуры OVERSTREET FEST.Приготовьтесь к адреналину, который бьет через край!C гордостью представляем ежегодный, уже ставший легендарным, фестиваль автомобильной культуры OVERSTREET FEST.', 'Rectangle 270.png', '13:00:00'),
(2, 'ДРИФТИМ ЕЕЕ', 'МНОГО ДРИФТИММНОГО ДРИФТИММНОГО ДРИФТИММНОГО ДРИФТИМ', 'Оболдуева 80/1', '2026-02-20', '4325', 'МНОГО ДРИФТИММНОГО ДРИФТИММНОГО ДРИФТИММНОГО ДРИФТИММНОГО ДРИФТИММНОГО ДРИФТИММНОГО ДРИФТИММНОГО ДРИФТИММНОГО ДРИФТИММНОГО ДРИФТИММНОГО ДРИФТИММНОГО ДРИФТИММНОГО ДРИФТИММНОГО ДРИФТИММНОГО ДРИФТИММНОГО ДРИФТИМ', 'Rectangle 62.png', '14:00:00'),
(3, 'Третий дрфит затычкус', 'Третий дрфит затычкусТретий дрфит затычкусТретий дрфит затычкусТретий дрфит затычкусТретий дрфит затычкусТретий дрфит затычкусТретий дрфит затычкус', 'Покрышкина 78/2', '2026-02-19', '2142', 'Третий дрфит затычкусТретий дрфит затычкусТретий дрфит затычкусТретий дрфит затычкусТретий дрфит затычкусТретий дрфит затычкусТретий дрфит затычкусТретий дрфит затычкусТретий дрфит затычкусТретий дрфит затычкусТретий дрфит затычкусТретий дрфит затычкусТретий дрфит затычкусТретий дрфит затычкусТретий дрфит затычкусТретий дрфит затычкусТретий дрфит затычкусТретий дрфит затычкусТретий дрфит затычкусТретий дрфит затычкусТретий дрфит затычкус', 'Rectangle 62.png', '20:00:00');

-- --------------------------------------------------------

--
-- Структура таблицы `highways`
--

CREATE TABLE `highways` (
  `id` int NOT NULL,
  `name` varchar(40) COLLATE utf8mb4_general_ci NOT NULL,
  `Location` varchar(40) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Место нахождения',
  `Width` varchar(30) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Ширина',
  `length` varchar(30) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Длина',
  `Coverage` varchar(30) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Покрытие',
  `price` decimal(10,2) NOT NULL COMMENT 'Цена',
  `Description` text COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Описание',
  `image` varchar(70) COLLATE utf8mb4_general_ci NOT NULL,
  `turns` int NOT NULL COMMENT 'повороты'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Трассы';

--
-- Дамп данных таблицы `highways`
--

INSERT INTO `highways` (`id`, `name`, `Location`, `Width`, `length`, `Coverage`, `price`, `Description`, `image`, `turns`) VALUES
(1, 'Северное сияние', 'Ломоносова 58', '6 м.', '2 км.', 'Грунт', 2000.00, 'ОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписаниеОписание', 'image 35.png', 32),
(2, 'Красная звезда', 'Высоцкого 23', '8 м.', '23км.', 'Грунт', 4325.00, 'Чет там вот даЧет там вот даЧет там вот даЧет там вот даЧет там вот даЧет там вот даЧет там вот даЧет там вот даЧет там вот даЧет там вот даЧет там вот даЧет там вот даЧет там вот даЧет там вот даЧет там вот даЧет там вот да', 'image 32.png', 12),
(3, 'Анкард', 'Селезнева 88', '6', '32', 'Грунт', 4325.00, 'ОПИСАНИЕКОПИСАНИЕКОПИСАНИЕКОПИСАНИЕКОПИСАНИЕКОПИСАНИЕКОПИСАНИЕКОПИСАНИЕКОПИСАНИЕКОПИСАНИЕКОПИСАНИЕКОПИСАНИЕКОПИСАНИЕК', 'image 39.png', 43);

-- --------------------------------------------------------

--
-- Структура таблицы `highway_photos`
--

CREATE TABLE `highway_photos` (
  `id` int NOT NULL,
  `highway_id` int NOT NULL,
  `photo_url` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `highway_photos`
--

INSERT INTO `highway_photos` (`id`, `highway_id`, `photo_url`) VALUES
(1, 1, 'edfdsgaaaaa');

-- --------------------------------------------------------

--
-- Структура таблицы `history`
--

CREATE TABLE `history` (
  `id` int NOT NULL,
  `user_id` int NOT NULL COMMENT 'Пользователь',
  `Application_id` int NOT NULL COMMENT 'Позиция заявки',
  `date` date NOT NULL,
  `rental_hours` int NOT NULL COMMENT 'Время аренды'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `history`
--

INSERT INTO `history` (`id`, `user_id`, `Application_id`, `date`, `rental_hours`) VALUES
(4, 4, 3, '2026-02-01', 4),
(5, 3, 5, '2026-02-10', 3),
(6, 3, 5, '2026-02-10', 2),
(7, 3, 5, '2026-02-11', 4),
(8, 3, 8, '2026-02-25', 2),
(9, 3, 9, '2026-02-25', 3),
(10, 3, 10, '2026-02-25', 5),
(11, 3, 11, '2026-02-25', 5),
(12, 3, 12, '2026-02-25', 5),
(13, 3, 13, '2026-02-25', 5),
(14, 3, 14, '2026-02-25', 5),
(15, 3, 15, '2026-02-25', 5),
(16, 3, 16, '2026-02-25', 5),
(17, 3, 17, '2026-02-25', 5),
(18, 3, 18, '2026-02-25', 5),
(19, 3, 19, '2026-02-25', 5),
(20, 3, 20, '2026-02-25', 4),
(21, 3, 21, '2026-02-25', 4),
(22, 3, 22, '2026-02-25', 4),
(23, 3, 23, '2026-02-25', 4),
(24, 3, 24, '2026-02-25', 4),
(25, 3, 25, '2026-02-25', 4),
(26, 3, 26, '2026-02-25', 4),
(27, 3, 27, '2026-02-25', 1),
(28, 3, 28, '2026-02-25', 3),
(29, 3, 29, '2026-02-25', 6),
(30, 3, 30, '2026-02-25', 6),
(31, 3, 31, '2026-02-25', 2),
(32, 3, 32, '2026-02-25', 2),
(33, 3, 33, '2026-02-25', 4),
(34, 3, 34, '2026-02-25', 3),
(35, 3, 35, '2026-02-25', 3),
(36, 3, 36, '2026-02-25', 4),
(37, 3, 37, '2026-02-26', 2),
(38, 3, 38, '2026-02-26', 6),
(39, 3, 39, '2026-02-26', 6),
(40, 3, 40, '2026-02-26', 1),
(41, 13, 41, '2026-02-27', 12),
(42, 13, 42, '2026-02-28', 6),
(43, 13, 43, '2026-02-28', 2);

-- --------------------------------------------------------

--
-- Структура таблицы `masters`
--

CREATE TABLE `masters` (
  `id` int NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `achievements` varchar(50) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'достижения',
  `experience` varchar(200) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'опыт',
  `learning_style` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Стиль обучения',
  `famile` varchar(30) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'фамилия',
  `patronymic` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'отчество',
  `image` varchar(100) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `masters`
--

INSERT INTO `masters` (`id`, `name`, `achievements`, `experience`, `learning_style`, `famile`, `patronymic`, `image`) VALUES
(1, 'Иван', 'Главный инструктор, Чемпион DRIFT BATTLE 2022', '9 лет в профессиональном дрифте. Участник и призер российских чемпионатов. Провел более 500 индивидуальных тренировок.', 'Акцент на точность траектории и плавность управления. Глубокое погружение в физику заноса и работу с ритмом.', 'Шимко', 'Петрович', 'Group 19.png'),
(2, 'Алексей', 'Старший инструктор, инженер-механик', '7 лет в дрифте. Уникальное сочетание опыта пилота и глубоких технических знаний. Специалист по настройке подвески.', 'Техничный подход. Учит «чувствовать» машину через понимание ее работы. Идеален для тех, кто хочет не просто ездить, а полностью контролировать авто.', ' Покрышкин', 'Сергеевич', 'Group 21.png'),
(3, 'Владимир', 'Инструктор по экстремальному вождению', '6 лет в дрифте. Специализируется на обучении новичков.', 'Энергичный и практичный. Ставит базовую технику до автоматизма, затем добавляет сложные элементы. Развивает уверенность за рулем.', ' Козлов', 'Павлочич', 'Group 20.png');

-- --------------------------------------------------------

--
-- Структура таблицы `model`
--

CREATE TABLE `model` (
  `id` int NOT NULL,
  `model_name` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `stamp_car_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `model`
--

INSERT INTO `model` (`id`, `model_name`, `stamp_car_id`) VALUES
(1, 'Toyota', 1),
(2, 'BMW', 2),
(3, 'BMW', 3),
(4, 'Toyota', 4),
(5, 'Nissan', 5),
(6, 'Toyota', 6);

-- --------------------------------------------------------

--
-- Структура таблицы `News`
--

CREATE TABLE `News` (
  `id` int NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description_mini` text COLLATE utf8mb4_general_ci NOT NULL,
  `image` varchar(70) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci NOT NULL,
  `date` date DEFAULT NULL,
  `time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `News`
--

INSERT INTO `News` (`id`, `name`, `description_mini`, `image`, `description`, `date`, `time`) VALUES
(1, 'Квалификация «Суперфинала РДС', 'Победителем в подгруппе «А», состоящей из участников RDS GP, становится пилот команды FRESH RACING Дамир Идиятулин. 100 баллов!', 'Rectangle 65.png', 'Не следует, однако, забывать о том, что дальнейшее развитие различных форм деятельности представляет собой интересный эксперимент проверки системы обучения кадров, соответствующей насущным потребностям. Не следует, однако, забывать о том, что социально-экономическое развитие требует от нас системного анализа направлений прогрессивного развития. Значимость этих проблем настолько очевидна, что постоянное информационно-техническое обеспечение нашей деятельности обеспечивает широкому кругу специалистов участие в формировании дальнейших направлений развитая системы массового участия?', '2026-02-17', '00:00:00'),
(2, 'СЕТКА ТОП-16 «TEBOIL СУПЕРФИНАЛА РДС', 'Первая стадия парных заездов завершена!  Сейчас на площадке «Ростов Арены» объявлен перерыв, продолжение заездов — в 13:30 (МСК).', 'Rectangle 66.png', 'Не следует, однако, забывать о том, что дальнейшее развитие различных форм деятельности представляет собой интересный эксперимент проверки системы обучения кадров, соответствующей насущным потребностям. Не следует, однако, забывать о том, что социально-экономическое развитие требует от нас системного анализа направлений прогрессивного развития. Значимость этих проблем настолько очевидна, что постоянное информационно-техническое обеспечение нашей деятельности обеспечивает широкому кругу специалистов участие в формировании дальнейших направлений развитая системы массового у', '2026-02-11', '00:00:00'),
(3, 'Чемпионы RDS GP 2025!', 'На Moscow Raceway вчера завершился ВТБ Финал Гран-При Российской Дрифт Серии\r\n                        2025, определив положение пилотов в турнирной таблице по итогам сезона', 'Rectangle 67.png', 'На Moscow Raceway вчера завершился ВТБ Финал Гран-При Российской Дрифт Серии\r\n                        2025, определив положение пилотов в турнирной таблице по итогам сезонаНа Moscow Raceway вчера завершился ВТБ Финал Гран-При Российской Дрифт Серии\r\n                        2025, определив положение пилотов в турнирной таблице по итогам сезона', '2026-02-17', '00:00:00');

-- --------------------------------------------------------

--
-- Структура таблицы `role`
--

CREATE TABLE `role` (
  `id` int NOT NULL,
  `name_role` varchar(40) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `role`
--

INSERT INTO `role` (`id`, `name_role`) VALUES
(1, 'Пользователь'),
(2, 'Админ');

-- --------------------------------------------------------

--
-- Структура таблицы `service`
--

CREATE TABLE `service` (
  `id` int NOT NULL,
  `name_service` varchar(40) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Название услуги',
  `type_service` int NOT NULL COMMENT 'Тип услуги',
  `amount` decimal(10,2) NOT NULL COMMENT 'Стоимость'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `service`
--

INSERT INTO `service` (`id`, `name_service`, `type_service`, `amount`) VALUES
(1, 'Аренда авто', 2, 3000.00);

-- --------------------------------------------------------

--
-- Структура таблицы `stamp_car`
--

CREATE TABLE `stamp_car` (
  `id` int NOT NULL,
  `name` varchar(40) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `stamp_car`
--

INSERT INTO `stamp_car` (`id`, `name`) VALUES
(1, 'supra A80'),
(2, '3-й серии E30'),
(3, '180SX'),
(4, 'Chaser JZX100'),
(5, 'Silvia S15'),
(6, 'Supra A90'),
(7, 'M3 E46');

-- --------------------------------------------------------

--
-- Структура таблицы `type_service`
--

CREATE TABLE `type_service` (
  `id` int NOT NULL,
  `name` varchar(40) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `type_service`
--

INSERT INTO `type_service` (`id`, `name`) VALUES
(1, 'Аренда трассы'),
(2, 'Аренда машины');

-- --------------------------------------------------------

--
-- Структура таблицы `User`
--

CREATE TABLE `User` (
  `id` int NOT NULL,
  `role` int NOT NULL COMMENT 'Роль',
  `Driving_license` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Водительские права',
  `surname` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Фамилия',
  `name` varchar(40) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Имя',
  `patronymic` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Отчество',
  `Phone_number` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Номер телефона',
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `is_verified` tinyint NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `User`
--

INSERT INTO `User` (`id`, `role`, `Driving_license`, `surname`, `name`, `patronymic`, `Phone_number`, `password`, `is_verified`, `email`) VALUES
(3, 2, NULL, NULL, 'Кирилл', NULL, NULL, '$2y$10$7BxMFk6OzWp9dB4aqJnlIuCnKYLzwavrcWqpFCPOAJumDugOyHpHq', 0, 'kirillbarui@gmail.com'),
(4, 2, NULL, NULL, 'Кирил', NULL, NULL, '$2y$10$Y8LE53FNENNKKGuSf7aA3OAdULIjYoOZWv59ShLdCLCt534JMl2Ne', 0, 'kirillbaruo@gmail.com'),
(5, 2, NULL, NULL, 'Кирилл', NULL, NULL, '$2y$10$neLOlCmKVoIZW48B4m97ve9zmyYhouiR68C4VMApARASXAL4FpbMO', 0, 'kirillbaruj@gmail.com'),
(6, 2, NULL, NULL, 'yjhjh', NULL, NULL, '$2y$10$vpF4AYTeWqy9ap/3O.a2jucDriXAC0i13MSB15IeSKYeRSxYpPD5e', 0, 'kirillbjhjghuj@gmail.com'),
(7, 2, NULL, NULL, 'yjhjh', NULL, NULL, '$2y$10$2f1OZDLjJk0zD/X8TBodJOXXeYC4vtJABeirWbTpTYcJJFvBWa602', 0, 'kirillbfsafasj@gmail.com'),
(8, 2, NULL, NULL, 'Кирилл', NULL, NULL, '$2y$10$Fm.SRUQs0gH1.syxpygyj.6jWvIhieeI2bzkBjSP1dF6WTEnj1Oea', 0, 'kirisdbfsafasj@gmail.com'),
(9, 2, NULL, NULL, 'Кирилл', NULL, NULL, '$2y$10$uDQdOQJ.qNYLEvRBE/024O8pyKdp7/7D4i71f6vcyc7NLnZig58im', 0, 'kirillbarui@gmail.com'),
(10, 2, NULL, NULL, 'Кирилл', NULL, NULL, '$2y$10$baGYRV026Moz7WCDKC//sucODzBRiOMgxdSBQJY2rB2mYns2C/MH6', 0, 'kirillbarui@gmail.com'),
(11, 2, NULL, NULL, 'Кирилл', NULL, NULL, '$2y$10$8F4ETH6SoOpsDXlmZLW/ZOhlW0N68AzbU1n.oJIU8YzIve5.BLI4e', 0, 'kirillbarui@gmail.com'),
(12, 2, NULL, NULL, 'Кирилл', NULL, NULL, '$2y$10$3fspFhL8qyQ7CvXFMF/9.ehM3l./3WnxrfUVXIQ3Nk6OGMFuF86kq', 0, 'kirillbarui@gmail.com'),
(13, 2, NULL, NULL, 'admin01', NULL, NULL, '$2y$10$X/ULUh1dg8IW55jzsZqpj.JHNkRRZtaknnueuBTDdxLp4Sw6Ajj9i', 0, 'tutu05846@gmail.com'),
(14, 1, NULL, NULL, 'Тест', NULL, NULL, '$2y$10$oCjNkKF6iN2xSoqdm7UWSOtC6KWiXGS0/WPtUwUsoi7bTtRBkpZ0G', 0, 'u05846@gmail.com');

-- --------------------------------------------------------

--
-- Структура таблицы `verification_codes`
--

CREATE TABLE `verification_codes` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `code_hash` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `expires_at` datetime NOT NULL,
  `attempts` tinyint NOT NULL DEFAULT '0' COMMENT 'попытки',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `verification_codes`
--

INSERT INTO `verification_codes` (`id`, `user_id`, `code_hash`, `expires_at`, `attempts`, `created_at`) VALUES
(1, 5, '$2y$10$8.czX5aMj19YVEap8MJkK.xmRay62J7d2UeAbWAJDEm36V4Xh24Fu', '2026-02-22 20:44:36', 0, '2026-02-22 20:34:36'),
(2, 6, '$2y$10$UVEaNtCCfKOvuL3wHsSuLuhB/R4rl/eCI41ac6lsdcj026YlWEoRC', '2026-02-22 20:44:53', 0, '2026-02-22 20:34:53'),
(3, 7, '$2y$10$tfdpZZrVGW8C5L/WWo2Td.c4zOrVbFBXPYMKrcS.tes6M.cCrT3Ym', '2026-02-22 20:45:32', 0, '2026-02-22 20:35:32');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `Application`
--
ALTER TABLE `Application`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `status_id` (`status_id`);

--
-- Индексы таблицы `Application_position`
--
ALTER TABLE `Application_position`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_id` (`service_id`),
  ADD KEY `highway_id` (`highway_id`),
  ADD KEY `car_id` (`car_id`),
  ADD KEY `fk_application_position` (`application_id`);

--
-- Индексы таблицы `Application_status`
--
ALTER TABLE `Application_status`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `car`
--
ALTER TABLE `car`
  ADD PRIMARY KEY (`id`),
  ADD KEY `number` (`Number`) USING BTREE,
  ADD KEY `car_ibfk_1` (`model`);

--
-- Индексы таблицы `car_photos`
--
ALTER TABLE `car_photos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `car_id` (`car_id`);

--
-- Индексы таблицы `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `highways`
--
ALTER TABLE `highways`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `highway_photos`
--
ALTER TABLE `highway_photos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `highway_id` (`highway_id`);

--
-- Индексы таблицы `history`
--
ALTER TABLE `history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user` (`user_id`),
  ADD KEY `Service_Position` (`Application_id`);

--
-- Индексы таблицы `masters`
--
ALTER TABLE `masters`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `model`
--
ALTER TABLE `model`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stamp_car_id` (`stamp_car_id`);

--
-- Индексы таблицы `News`
--
ALTER TABLE `News`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `service`
--
ALTER TABLE `service`
  ADD PRIMARY KEY (`id`),
  ADD KEY `type_service` (`type_service`),
  ADD KEY `name_service` (`name_service`);

--
-- Индексы таблицы `stamp_car`
--
ALTER TABLE `stamp_car`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `type_service`
--
ALTER TABLE `type_service`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `User`
--
ALTER TABLE `User`
  ADD PRIMARY KEY (`id`),
  ADD KEY `role` (`role`);
ALTER TABLE `User` ADD FULLTEXT KEY `gsda` (`name`);

--
-- Индексы таблицы `verification_codes`
--
ALTER TABLE `verification_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `Application`
--
ALTER TABLE `Application`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT для таблицы `Application_position`
--
ALTER TABLE `Application_position`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `Application_status`
--
ALTER TABLE `Application_status`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `car`
--
ALTER TABLE `car`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `car_photos`
--
ALTER TABLE `car_photos`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT для таблицы `events`
--
ALTER TABLE `events`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `highways`
--
ALTER TABLE `highways`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `highway_photos`
--
ALTER TABLE `highway_photos`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `history`
--
ALTER TABLE `history`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT для таблицы `masters`
--
ALTER TABLE `masters`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `model`
--
ALTER TABLE `model`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `News`
--
ALTER TABLE `News`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `role`
--
ALTER TABLE `role`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `service`
--
ALTER TABLE `service`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `stamp_car`
--
ALTER TABLE `stamp_car`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `type_service`
--
ALTER TABLE `type_service`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `User`
--
ALTER TABLE `User`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT для таблицы `verification_codes`
--
ALTER TABLE `verification_codes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `Application`
--
ALTER TABLE `Application`
  ADD CONSTRAINT `application_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `User` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `application_ibfk_2` FOREIGN KEY (`status_id`) REFERENCES `Application_status` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Ограничения внешнего ключа таблицы `Application_position`
--
ALTER TABLE `Application_position`
  ADD CONSTRAINT `application_position_ibfk_5` FOREIGN KEY (`service_id`) REFERENCES `service` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `application_position_ibfk_6` FOREIGN KEY (`highway_id`) REFERENCES `highways` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `application_position_ibfk_7` FOREIGN KEY (`car_id`) REFERENCES `car` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `fk_application_position` FOREIGN KEY (`application_id`) REFERENCES `Application` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `car`
--
ALTER TABLE `car`
  ADD CONSTRAINT `car_ibfk_1` FOREIGN KEY (`model`) REFERENCES `model` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Ограничения внешнего ключа таблицы `car_photos`
--
ALTER TABLE `car_photos`
  ADD CONSTRAINT `car_photos_ibfk_1` FOREIGN KEY (`car_id`) REFERENCES `car` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Ограничения внешнего ключа таблицы `highway_photos`
--
ALTER TABLE `highway_photos`
  ADD CONSTRAINT `highway_photos_ibfk_1` FOREIGN KEY (`highway_id`) REFERENCES `highways` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Ограничения внешнего ключа таблицы `history`
--
ALTER TABLE `history`
  ADD CONSTRAINT `fk_history_application` FOREIGN KEY (`Application_id`) REFERENCES `Application` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `history_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `User` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Ограничения внешнего ключа таблицы `model`
--
ALTER TABLE `model`
  ADD CONSTRAINT `model_ibfk_1` FOREIGN KEY (`stamp_car_id`) REFERENCES `stamp_car` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Ограничения внешнего ключа таблицы `service`
--
ALTER TABLE `service`
  ADD CONSTRAINT `service_ibfk_1` FOREIGN KEY (`type_service`) REFERENCES `type_service` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Ограничения внешнего ключа таблицы `User`
--
ALTER TABLE `User`
  ADD CONSTRAINT `user_ibfk_1` FOREIGN KEY (`role`) REFERENCES `role` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Ограничения внешнего ключа таблицы `verification_codes`
--
ALTER TABLE `verification_codes`
  ADD CONSTRAINT `verification_codes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `User` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
