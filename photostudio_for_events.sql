-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Июн 23 2026 г., 17:26
-- Версия сервера: 5.7.39
-- Версия PHP: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `photostudio_for_events`
--

-- --------------------------------------------------------

--
-- Структура таблицы `Addition_services`
--

CREATE TABLE `Addition_services` (
  `ID_Addition_services` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Price` int(11) NOT NULL,
  `Description` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Дамп данных таблицы `Addition_services`
--

INSERT INTO `Addition_services` (`ID_Addition_services`, `Name`, `Price`, `Description`) VALUES
(1, 'Дополнительное освещение', 1000, 'Вспышка, софтбокс или октобокс, стойка, синхронизатор'),
(2, 'Ассистент', 1500, 'Помощь в организации съемки, работа с оборудованием, помощь с реквизитом'),
(3, 'Визажист/Стилист', 3500, 'Профессиональная косметика, creation образа, коррекция в процессе съемки, консультация'),
(4, 'Дополнительный реквизит', 1200, 'Предметы интерьера, текстиль и ткани, цветы и растения, винтажные аксессуары');

-- --------------------------------------------------------

--
-- Структура таблицы `Booking`
--

CREATE TABLE `Booking` (
  `ID_Booking` int(11) NOT NULL,
  `Event_type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Date` date NOT NULL,
  `Time` time NOT NULL,
  `Total_cost` int(11) DEFAULT '0',
  `Status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ID_Users` int(11) NOT NULL,
  `ID_Hall` int(11) NOT NULL,
  `ID_Photographer` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `Booking`
--

INSERT INTO `Booking` (`ID_Booking`, `Event_type`, `Date`, `Time`, `Total_cost`, `Status`, `ID_Users`, `ID_Hall`, `ID_Photographer`) VALUES
(3, 'Мастер-класс', '2026-06-20', '15:00:00', 18000, 'В ожидании', 3, 6, 3),
(4, 'Видеосъемка', '2026-07-31', '18:00:00', 3000, 'Подтверждено', 5, 5, NULL),
(5, 'Лекция', '2026-08-22', '16:00:00', 2300, 'Подтверждено', 3, 2, NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `Hall`
--

CREATE TABLE `Hall` (
  `ID_Hall` int(11) NOT NULL,
  `Name` varchar(50) NOT NULL,
  `Category` varchar(50) NOT NULL,
  `Description` text,
  `Price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Дамп данных таблицы `Hall`
--

INSERT INTO `Hall` (`ID_Hall`, `Name`, `Category`, `Description`, `Price`) VALUES
(2, 'Лофт', 'Индустриальный', 'Атмосферный лофт с кирпичными стенами, темными фактурами и винтажной мебелью. Панорамные окна, высокие потолки', 2300),
(3, 'Классика', 'Классический', 'Интерьер в классическом стиле с элегантной мебелью, нейтральной цветовой гаммой и большим количеством естественного света', 2400),
(4, 'Цветной свет', 'Творческий', 'Темный зал с профессиональным цветным освещением и RGB-оборудованием. Создание драматичных эффектов и креативных образов', 2200),
(5, 'Event-зал', 'События', 'Просторное помещение с открытой планировкой. Возможность различной конфигурации пространства делают зал идеальным для мастер-классов', 3000),
(6, 'Лекционный', 'Образование', 'Функциональное пространство с рассадкой, проектором и презентационным оборудованием. Организация лекций и образовательных мероприятий', 2000);

-- --------------------------------------------------------

--
-- Дублирующая структура для представления `halls_by_event`
-- (См. Ниже фактическое представление)
--
CREATE TABLE `halls_by_event` (
`Название_Зала` varchar(50)
,`Категория` varchar(50)
,`Тип_Мероприятия` varchar(100)
);

-- --------------------------------------------------------

--
-- Структура таблицы `Photographer`
--

CREATE TABLE `Photographer` (
  `ID_Photographer` int(11) NOT NULL,
  `FIO` varchar(100) NOT NULL,
  `Price_per_hour` int(11) NOT NULL,
  `ID_Specialization` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Дамп данных таблицы `Photographer`
--

INSERT INTO `Photographer` (`ID_Photographer`, `FIO`, `Price_per_hour`, `ID_Specialization`) VALUES
(1, 'Романов Ян Алексеевич', 5000, 1),
(2, 'Харитонов Александр Эдуардович', 4000, 2),
(3, 'Функнер Диана Игоревна', 4500, 3);

-- --------------------------------------------------------

--
-- Дублирующая структура для представления `photographers_by_specialization`
-- (См. Ниже фактическое представление)
--
CREATE TABLE `photographers_by_specialization` (
`Фотограф` varchar(100)
,`Специализация` varchar(100)
);

-- --------------------------------------------------------

--
-- Структура таблицы `Review`
--

CREATE TABLE `Review` (
  `ID_Review` int(11) NOT NULL,
  `Text` varchar(300) NOT NULL,
  `Date` date NOT NULL,
  `ID_Users` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Дамп данных таблицы `Review`
--

INSERT INTO `Review` (`ID_Review`, `Text`, `Date`, `ID_Users`) VALUES
(1, 'Циклорама в безупречном состоянии, а свет просто топовый!', '2026-05-28', 1),
(2, 'Проводили здесь закрытую презентацию бренда и лекцию. Площадка показала себя идеально — безупречный минимализм, отсутствие лишнего визуального шума. ', '2026-06-23', 5),
(3, 'все гуд', '2026-06-23', 5);

-- --------------------------------------------------------

--
-- Структура таблицы `Selected_services`
--

CREATE TABLE `Selected_services` (
  `ID_Selected_services` int(11) NOT NULL,
  `ID_Booking` int(11) NOT NULL,
  `ID_Addition_services` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Дамп данных таблицы `Selected_services`
--

INSERT INTO `Selected_services` (`ID_Selected_services`, `ID_Booking`, `ID_Addition_services`) VALUES
(5, 3, 4);

-- --------------------------------------------------------

--
-- Структура таблицы `Specialization`
--

CREATE TABLE `Specialization` (
  `ID_Specialization` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Дамп данных таблицы `Specialization`
--

INSERT INTO `Specialization` (`ID_Specialization`, `Name`) VALUES
(1, 'Fashion & Предметная'),
(2, 'Арт & Портретная'),
(3, 'Мероприятия & Лекции');

-- --------------------------------------------------------

--
-- Структура таблицы `Users`
--

CREATE TABLE `Users` (
  `ID_Users` int(11) NOT NULL,
  `FIO` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Phone` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Password` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `Users`
--

INSERT INTO `Users` (`ID_Users`, `FIO`, `Phone`, `Email`, `Password`) VALUES
(1, 'Логинова Дарья Александровна', '89112345678', 'd.loginova@mail.ru', 'focus123'),
(3, 'Громова Елена Викторовна', '89215554433', 'admin@focushall.ru', 'elena95'),
(4, 'Сидорова Алина', '+7 (900) 456-78-90', 'user@mail.ru', '123Sv'),
(5, 'Миронова Мария', '+7 (111) 111-11-11', 'test@gmail.com', '123Asd');

-- --------------------------------------------------------

--
-- Дублирующая структура для представления `weekly_bookings`
-- (См. Ниже фактическое представление)
--
CREATE TABLE `weekly_bookings` (
`Номер_Брони` int(11)
,`Зал` varchar(50)
,`Дата_Съемки` date
,`Время` time
,`Статус` varchar(30)
);

-- --------------------------------------------------------

--
-- Структура таблицы `Zone`
--

CREATE TABLE `Zone` (
  `ID_Zone` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Description` varchar(300) DEFAULT NULL,
  `Characteristics` varchar(300) DEFAULT NULL,
  `ID_Hall` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Дамп данных таблицы `Zone`
--

INSERT INTO `Zone` (`ID_Zone`, `Name`, `Description`, `Characteristics`, `ID_Hall`) VALUES
(2, 'Зона Кирпичная стена', 'Темные брутальные фактуры', 'Винтажная мебель и окна', 2),
(3, 'Зона Классический диван', 'Элегантный светлый интерьер', 'Естественный свет из окон', 3),
(4, 'Зона RGB-панелей', 'Цветные драматичные эффекты', 'Музыкальные клипы и арт-портреты', 4);

-- --------------------------------------------------------

--
-- Структура для представления `halls_by_event`
--
DROP TABLE IF EXISTS `halls_by_event`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`%` SQL SECURITY DEFINER VIEW `halls_by_event`  AS SELECT `h`.`Name` AS `Название_Зала`, `h`.`Category` AS `Категория`, `b`.`Event_type` AS `Тип_Мероприятия` FROM (`hall` `h` join `booking` `b` on((`h`.`ID_Hall` = `b`.`ID_Hall`)))  ;

-- --------------------------------------------------------

--
-- Структура для представления `photographers_by_specialization`
--
DROP TABLE IF EXISTS `photographers_by_specialization`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`%` SQL SECURITY DEFINER VIEW `photographers_by_specialization`  AS SELECT `p`.`FIO` AS `Фотограф`, `s`.`Name` AS `Специализация` FROM (`photographer` `p` join `specialization` `s` on((`p`.`ID_Specialization` = `s`.`ID_Specialization`)))  ;

-- --------------------------------------------------------

--
-- Структура для представления `weekly_bookings`
--
DROP TABLE IF EXISTS `weekly_bookings`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`%` SQL SECURITY DEFINER VIEW `weekly_bookings`  AS SELECT `b`.`ID_Booking` AS `Номер_Брони`, `h`.`Name` AS `Зал`, `b`.`Date` AS `Дата_Съемки`, `b`.`Time` AS `Время`, `b`.`Status` AS `Статус` FROM (`booking` `b` join `hall` `h` on((`b`.`ID_Hall` = `h`.`ID_Hall`))) WHERE (yearweek(`b`.`Date`,1) = yearweek(curdate(),1))  ;

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `Addition_services`
--
ALTER TABLE `Addition_services`
  ADD PRIMARY KEY (`ID_Addition_services`);

--
-- Индексы таблицы `Booking`
--
ALTER TABLE `Booking`
  ADD PRIMARY KEY (`ID_Booking`),
  ADD KEY `FK_Booking_Users` (`ID_Users`),
  ADD KEY `FK_Booking_Hall` (`ID_Hall`),
  ADD KEY `FK_Booking_Photographer` (`ID_Photographer`);

--
-- Индексы таблицы `Hall`
--
ALTER TABLE `Hall`
  ADD PRIMARY KEY (`ID_Hall`);

--
-- Индексы таблицы `Photographer`
--
ALTER TABLE `Photographer`
  ADD PRIMARY KEY (`ID_Photographer`),
  ADD KEY `FK_Photographer_Specialization` (`ID_Specialization`);

--
-- Индексы таблицы `Review`
--
ALTER TABLE `Review`
  ADD PRIMARY KEY (`ID_Review`),
  ADD KEY `FK_Review_Users` (`ID_Users`);

--
-- Индексы таблицы `Selected_services`
--
ALTER TABLE `Selected_services`
  ADD PRIMARY KEY (`ID_Selected_services`),
  ADD KEY `FK_Selected_Booking` (`ID_Booking`),
  ADD KEY `FK_Selected_Services` (`ID_Addition_services`);

--
-- Индексы таблицы `Specialization`
--
ALTER TABLE `Specialization`
  ADD PRIMARY KEY (`ID_Specialization`);

--
-- Индексы таблицы `Users`
--
ALTER TABLE `Users`
  ADD PRIMARY KEY (`ID_Users`);

--
-- Индексы таблицы `Zone`
--
ALTER TABLE `Zone`
  ADD PRIMARY KEY (`ID_Zone`),
  ADD KEY `FK_Zone_Hall` (`ID_Hall`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `Addition_services`
--
ALTER TABLE `Addition_services`
  MODIFY `ID_Addition_services` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `Booking`
--
ALTER TABLE `Booking`
  MODIFY `ID_Booking` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `Hall`
--
ALTER TABLE `Hall`
  MODIFY `ID_Hall` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `Photographer`
--
ALTER TABLE `Photographer`
  MODIFY `ID_Photographer` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `Review`
--
ALTER TABLE `Review`
  MODIFY `ID_Review` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `Selected_services`
--
ALTER TABLE `Selected_services`
  MODIFY `ID_Selected_services` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `Specialization`
--
ALTER TABLE `Specialization`
  MODIFY `ID_Specialization` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `Users`
--
ALTER TABLE `Users`
  MODIFY `ID_Users` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `Zone`
--
ALTER TABLE `Zone`
  MODIFY `ID_Zone` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
