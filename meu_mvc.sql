-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 08/12/2026 às 16:33
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `meu_mvc`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `alternativa`
--

CREATE TABLE `alternativa` (
  `id_alternativa` int(11) NOT NULL,
  `texto` text NOT NULL,
  `letra` char(1) DEFAULT NULL,
  `correta` tinyint(1) DEFAULT 0,
  `id_pergunta` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `alternativa`
--

INSERT INTO `alternativa` (`id_alternativa`, `texto`, `letra`, `correta`, `id_pergunta`) VALUES
(1, 'Forró', 'A', 1, 2),
(2, 'Ballet', 'B', 0, 2),
(3, 'Tango', 'C', 0, 2),
(4, 'Samba-rock', 'D', 0, 2),
(5, 'Carimbó', 'A', 0, 3),
(6, 'Frevo', 'B', 1, 3),
(7, 'Chula', 'C', 0, 3),
(8, 'Siriri', 'D', 0, 3),
(9, 'Polenta italiana', 'A', 0, 4),
(10, 'Pinhão cozido', 'B', 0, 4),
(11, 'Cuscuz', 'C', 1, 4),
(12, 'Barreado', 'D', 0, 4),
(13, 'Festa junina', 'A', 1, 5),
(14, 'Oktoberfest', 'B', 0, 5),
(15, 'Festa da Uva', 'C', 0, 5),
(16, 'Festival de Parintins', 'D', 0, 5),
(17, 'Violino', 'A', 0, 6),
(18, 'Harpa', 'B', 0, 6),
(19, 'Flauta transversal', 'C', 0, 6),
(20, 'Sanfona', 'D', 1, 6),
(21, 'Maracatu', 'A', 1, 7),
(22, 'Vanerão', 'B', 0, 7),
(23, 'Fandango gaúcho', 'C', 0, 7),
(24, 'Congada mineira', 'D', 0, 7),
(25, 'Esculturas de pedra', 'A', 0, 8),
(26, 'Folhetos com versos e histórias', 'B', 1, 8),
(27, 'Partituras de ópera', 'C', 0, 8),
(28, 'Pinturas em porcelana', 'D', 0, 8),
(29, 'Sergipe', 'A', 0, 9),
(30, 'Alagoas', 'B', 0, 9),
(31, 'Maranhão', 'C', 1, 9),
(32, 'Paraíba', 'D', 0, 9),
(33, 'Pandeiro', 'A', 1, 10),
(34, 'Oboé', 'B', 0, 10),
(35, 'Trompa', 'C', 0, 10),
(36, 'Clarinete', 'D', 0, 10),
(37, 'Ceará', 'A', 0, 11),
(38, 'Bahia', 'B', 1, 11),
(39, 'Piauí', 'C', 0, 11),
(40, 'Rio Grande do Norte', 'D', 0, 11),
(41, 'ONU Mulheres', 'A', 0, 12),
(42, 'Organização Mundial do Turismo', 'B', 0, 12),
(43, 'UNESCO', 'C', 1, 12),
(44, 'Banco Mundial', 'D', 0, 12),
(45, 'Improvisação de versos, muitas vezes acompanhada por viola', 'A', 1, 13),
(46, 'Apresentação exclusiva de música eletrônica', 'B', 0, 13),
(47, 'Dança realizada somente em silêncio', 'C', 0, 13),
(48, 'Uso obrigatório de instrumentos de sopro sinfônicos', 'D', 0, 13),
(49, 'Bahia', 'A', 0, 14),
(50, 'Pernambuco', 'B', 1, 14),
(51, 'Maranhão', 'C', 0, 14),
(52, 'Sergipe', 'D', 0, 14),
(53, 'Fandango caiçara', 'A', 0, 15),
(54, 'Boi de mamão', 'B', 0, 15),
(55, 'Cavalhada de Pirenópolis', 'C', 0, 15),
(56, 'Guerreiro', 'D', 1, 15),
(57, 'Preservam e compartilham histórias, saberes e expressões poéticas', 'A', 1, 16),
(58, 'São manifestações exclusivamente estrangeiras', 'B', 0, 16),
(59, 'Substituem todas as festas populares da região', 'C', 0, 16),
(60, 'Não possuem relação com a tradição oral', 'D', 0, 16),
(61, 'Festival de Inverno', 'A', 0, 17),
(62, 'Festival de Parintins', 'B', 1, 17),
(63, 'Festa do Divino', 'C', 0, 17),
(64, 'Oktoberfest', 'D', 0, 17),
(65, 'Carimbó', 'A', 1, 18),
(66, 'Chula', 'B', 0, 18),
(67, 'Catira', 'C', 0, 18),
(68, 'Fandango gaúcho', 'D', 0, 18),
(69, 'Rio Paraná', 'A', 0, 19),
(70, 'Rio São Francisco', 'B', 0, 19),
(71, 'Rio Amazonas', 'C', 1, 19),
(72, 'Rio Tietê', 'D', 0, 19),
(73, 'Pinhão', 'A', 0, 20),
(74, 'Mandioca', 'B', 1, 20),
(75, 'Trigo para quibe', 'C', 0, 20),
(76, 'Batata inglesa como ingrediente principal de todos os pratos', 'D', 0, 20),
(77, 'Círio de Nazaré', 'A', 1, 21),
(78, 'Festa da Uva', 'B', 0, 21),
(79, 'Festa do Peão', 'C', 0, 21),
(80, 'Lavagem do Bonfim', 'D', 0, 21),
(81, 'Boi Dourado e Boi Prateado', 'A', 0, 22),
(82, 'Boi Garantido e Boi Caprichoso', 'B', 1, 22),
(83, 'Boi do Norte e Boi do Sul', 'C', 0, 22),
(84, 'Boi Branco e Boi Preto', 'D', 0, 22),
(85, 'Barreado', 'A', 0, 23),
(86, 'Arroz carreteiro', 'B', 0, 23),
(87, 'Tacacá', 'C', 1, 23),
(88, 'Feijoada', 'D', 0, 23),
(89, 'Cerâmicas com desenhos e padrões característicos', 'A', 1, 24),
(90, 'Tecidos industriais produzidos em massa', 'B', 0, 24),
(91, 'Esculturas exclusivamente de mármore', 'C', 0, 24),
(92, 'Objetos feitos apenas de vidro', 'D', 0, 24),
(93, 'Rondônia', 'A', 0, 25),
(94, 'Amapá', 'B', 0, 25),
(95, 'Roraima', 'C', 0, 25),
(96, 'Acre', 'D', 1, 25),
(97, 'Indígenas, africanas e europeias', 'A', 1, 26),
(98, 'Somente asiáticas', 'B', 0, 26),
(99, 'Exclusivamente norte-americanas', 'C', 0, 26),
(100, 'Apenas da cultura clássica europeia', 'D', 0, 26),
(101, 'Sensação de frio intenso', 'A', 0, 27),
(102, 'Leve dormência ou formigamento na boca', 'B', 1, 27),
(103, 'Sabor exclusivamente doce', 'C', 0, 27),
(104, 'Aumento da salinidade dos alimentos', 'D', 0, 27),
(105, 'Rio Paraná', 'A', 0, 28),
(106, 'Rio Doce', 'B', 0, 28),
(107, 'Rio Amazonas', 'C', 1, 28),
(108, 'Rio Paraíba do Sul', 'D', 0, 28),
(109, 'Encenações que valorizam lendas, histórias e elementos da cultura amazônica', 'A', 1, 29),
(110, 'Competições de música exclusivamente clássica', 'B', 0, 29),
(111, 'Apresentações sem música ou dança', 'C', 0, 29),
(112, 'Desfiles que representam apenas culturas europeias', 'D', 0, 29),
(113, 'Plástico industrial como único material', 'A', 0, 30),
(114, 'Fibras, sementes e materiais vegetais', 'B', 1, 30),
(115, 'Somente aço inoxidável', 'C', 0, 30),
(116, 'Concreto e cimento', 'D', 0, 30),
(117, 'Porque eliminam a diversidade cultural', 'A', 0, 31),
(118, 'Porque são iguais em todas as comunidades', 'B', 0, 31),
(119, 'Porque substituem todas as práticas atuais', 'C', 0, 31),
(120, 'Porque preservam saberes, práticas e relações com o território', 'D', 1, 31),
(121, 'Goiânia', 'A', 0, 32),
(122, 'Brasília', 'B', 1, 32),
(123, 'Campo Grande', 'C', 0, 32),
(124, 'Cuiabá', 'D', 0, 32),
(125, 'Caatinga', 'A', 0, 33),
(126, 'Pampa', 'B', 0, 33),
(127, 'Cerrado', 'C', 1, 33),
(128, 'Mata de Araucárias', 'D', 0, 33),
(129, 'Mato Grosso', 'A', 1, 34),
(130, 'Pernambuco', 'B', 0, 34),
(131, 'Paraná', 'C', 0, 34),
(132, 'Espírito Santo', 'D', 0, 34),
(133, 'Arroz carreteiro', 'A', 0, 35),
(134, 'Arroz de cuxá', 'B', 0, 35),
(135, 'Baião de dois', 'C', 0, 35),
(136, 'Arroz com pequi', 'D', 1, 35),
(137, 'Círio de Nazaré', 'A', 0, 36),
(138, 'Festa do Divino Espírito Santo', 'B', 1, 36),
(139, 'Lavagem do Bonfim', 'C', 0, 36),
(140, 'Festa de Iemanjá', 'D', 0, 36),
(141, 'Congada de Catalão', 'A', 0, 37),
(142, 'Festival de Parintins', 'B', 0, 37),
(143, 'Cavalhadas de Pirenópolis', 'C', 1, 37),
(144, 'Festa do Boi-Bumbá', 'D', 0, 37),
(145, 'Planície com períodos de inundação e grande biodiversidade', 'A', 1, 38),
(146, 'Deserto com pouca chuva', 'B', 0, 38),
(147, 'Floresta de clima polar', 'C', 0, 38),
(148, 'Região formada apenas por montanhas', 'D', 0, 38),
(149, 'Berimbau', 'A', 0, 39),
(150, 'Atabaque', 'B', 0, 39),
(151, 'Marimba', 'C', 0, 39),
(152, 'Viola caipira', 'D', 1, 39),
(153, 'Olinda', 'A', 0, 40),
(154, 'Corumbá', 'B', 1, 40),
(155, 'Belém', 'C', 0, 40),
(156, 'Vitória', 'D', 0, 40),
(157, 'Amazonas', 'A', 0, 41),
(158, 'Santa Catarina', 'B', 0, 41),
(159, 'Goiás', 'C', 1, 41),
(160, 'Rio Grande do Sul', 'D', 0, 41),
(161, 'Mato Grosso e Mato Grosso do Sul', 'A', 1, 42),
(162, 'Apenas ao litoral do Nordeste', 'B', 0, 42),
(163, 'Somente à região Sul', 'C', 0, 42),
(164, 'Apenas ao interior de São Paulo', 'D', 0, 42),
(165, 'Maracatu rural', 'A', 0, 43),
(166, 'Carimbó', 'B', 0, 43),
(167, 'Fandango caiçara', 'C', 0, 43),
(168, 'Folia de Reis', 'D', 1, 43),
(169, 'Somente povos europeus', 'A', 0, 44),
(170, 'Povos indígenas, comunidades locais e influências de áreas vizinhas', 'B', 1, 44),
(171, 'Apenas comunidades do litoral', 'C', 0, 44),
(172, 'Exclusivamente imigrantes asiáticos', 'D', 0, 44),
(173, 'Uso exclusivo de frutos do mar oceânicos', 'A', 0, 45),
(174, 'Ausência de pratos com pescado', 'B', 0, 45),
(175, 'Presença de peixes de água doce em pratos regionais', 'C', 1, 45),
(176, 'Predomínio de alimentos típicos de regiões polares', 'D', 0, 45),
(177, 'Porque não possui recursos naturais utilizados pelas comunidades', 'A', 0, 46),
(178, 'Porque sua vegetação é igual em todo o território brasileiro', 'B', 0, 46),
(179, 'Porque suas paisagens impedem atividades tradicionais', 'C', 0, 46),
(180, 'Porque fornece alimentos, plantas e recursos ligados a práticas e saberes locais', 'D', 1, 46),
(181, 'Desfile das escolas de samba', 'A', 1, 47),
(182, 'Cavalhadas', 'B', 0, 47),
(183, 'Boi de mamão', 'C', 0, 47),
(184, 'Festa do Divino', 'D', 0, 47),
(185, 'Bahia', 'A', 0, 48),
(186, 'Minas Gerais', 'B', 1, 48),
(187, 'Pará', 'C', 0, 48),
(188, 'Mato Grosso', 'D', 0, 48),
(189, 'Tacacá', 'A', 0, 49),
(190, 'Acarajé', 'B', 0, 49),
(191, 'Pão de queijo', 'C', 1, 49),
(192, 'Cuca alemã', 'D', 0, 49),
(193, 'Brasília', 'A', 0, 50),
(194, 'Manaus', 'B', 0, 50),
(195, 'Goiânia', 'C', 0, 50),
(196, 'Rio de Janeiro', 'D', 1, 50),
(197, 'Rio de Janeiro', 'A', 1, 51),
(198, 'Acre', 'B', 0, 51),
(199, 'Tocantins', 'C', 0, 51),
(200, 'Rondônia', 'D', 0, 51),
(201, 'Carimbó', 'A', 0, 52),
(202, 'Congado', 'B', 1, 52),
(203, 'Boi-bumbá', 'C', 0, 52),
(204, 'Fandango caiçara', 'D', 0, 52),
(205, 'Lambada', 'A', 0, 53),
(206, 'Choro', 'B', 0, 53),
(207, 'Música caipira', 'C', 0, 53),
(208, 'Música popular urbana, como a tradição da canção paulistana', 'D', 1, 53),
(209, 'Festa Literária Internacional de Paraty (FLIP)', 'A', 1, 54),
(210, 'Festival de Parintins', 'B', 0, 54),
(211, 'Festa do Peão de Barretos', 'C', 0, 54),
(212, 'Círio de Nazaré', 'D', 0, 54),
(213, 'Cerâmica marajoara', 'A', 0, 55),
(214, 'Artesanato de renda renascença', 'B', 0, 55),
(215, 'Panelas de barro de Goiabeiras', 'C', 1, 55),
(216, 'Produção de viola de cocho', 'D', 0, 55),
(217, 'Somente o boi-bumbá', 'A', 0, 56),
(218, 'Congado e outras celebrações de matriz africana', 'B', 1, 56),
(219, 'Apenas o fandango gaúcho', 'C', 0, 56),
(220, 'Somente o carimbó', 'D', 0, 56),
(221, 'A presença de apenas uma origem cultural', 'A', 0, 57),
(222, 'A ausência de influências migratórias', 'B', 0, 57),
(223, 'A diversidade de influências indígenas, africanas, europeias e de migrações internas', 'C', 1, 57),
(224, 'A inexistência de tradições regionais', 'D', 0, 57),
(225, 'Produção de café', 'A', 1, 58),
(226, 'Extração de borracha amazônica', 'B', 0, 58),
(227, 'Cultivo de erva-mate em larga escala', 'C', 0, 58),
(228, 'Pesca de bacalhau', 'D', 0, 58),
(229, 'Somente o frevo', 'A', 0, 59),
(230, 'Apenas o maracatu rural', 'B', 0, 59),
(231, 'Somente o carimbó', 'C', 0, 59),
(232, 'Jongo', 'D', 1, 59),
(233, 'Arquitetura modernista de Brasília', 'A', 0, 60),
(234, 'Conjunto arquitetônico e artístico do período colonial', 'B', 1, 60),
(235, 'Tradições de pesca amazônica', 'C', 0, 60),
(236, 'Construções típicas de comunidades pantaneiras', 'D', 0, 60),
(237, 'Porque substituem todas as culturas tradicionais', 'A', 0, 61),
(238, 'Porque existem apenas nas grandes capitais', 'B', 0, 61),
(239, 'Porque expressam experiências, histórias e identidades de diferentes grupos sociais', 'C', 1, 61),
(240, 'Porque não sofrem influência de outras regiões', 'D', 0, 61),
(241, 'Maranhão', 'A', 0, 62),
(242, 'Paraná', 'B', 1, 62),
(243, 'Bahia', 'C', 0, 62),
(244, 'Amazonas', 'D', 0, 62),
(245, 'Tacacá', 'A', 0, 63),
(246, 'Caldo de cana', 'B', 0, 63),
(247, 'Chimarrão', 'C', 1, 63),
(248, 'Açaí', 'D', 0, 63),
(249, 'Chula', 'A', 1, 64),
(250, 'Frevo', 'B', 0, 64),
(251, 'Carimbó', 'C', 0, 64),
(252, 'Samba de roda', 'D', 0, 64),
(253, 'Círio de Nazaré', 'A', 0, 65),
(254, 'Festa do Divino de Pirenópolis', 'B', 0, 65),
(255, 'Festival de Parintins', 'C', 0, 65),
(256, 'Oktoberfest', 'D', 1, 65),
(257, 'Acarajé', 'A', 0, 66),
(258, 'Churrasco', 'B', 1, 66),
(259, 'Tacacá', 'C', 0, 66),
(260, 'Arroz de cuxá', 'D', 0, 66),
(261, 'Desértico', 'A', 0, 67),
(262, 'Pantaneiro', 'B', 0, 67),
(263, 'Litorâneo', 'C', 1, 67),
(264, 'Polar', 'D', 0, 67),
(265, 'Influências de comunidades de imigração alemã e italiana', 'A', 1, 68),
(266, 'Somente influências amazônicas', 'B', 0, 68),
(267, 'Exclusivamente influências do Caribe', 'C', 0, 68),
(268, 'Apenas tradições do sertão nordestino', 'D', 0, 68),
(269, 'Berimbau', 'A', 0, 69),
(270, 'Atabaque', 'B', 0, 69),
(271, 'Maracas', 'C', 0, 69),
(272, 'Gaita (acordeão)', 'D', 1, 69),
(273, 'Bumba meu boi', 'A', 0, 70),
(274, 'Fandango caiçara', 'B', 1, 70),
(275, 'Congado mineiro', 'C', 0, 70),
(276, 'Cavalhadas goianas', 'D', 0, 70),
(277, 'Valorizar exclusivamente culturas estrangeiras', 'A', 0, 71),
(278, 'Eliminar todas as tradições rurais', 'B', 0, 71),
(279, 'Preservar e celebrar costumes, vestimentas, música e danças regionais', 'C', 1, 71),
(280, 'Não possuir relação com a história local', 'D', 0, 71),
(281, 'Patrimônio cultural imaterial', 'A', 1, 72),
(282, 'Patrimônio natural exclusivamente', 'B', 0, 72),
(283, 'Patrimônio industrial moderno', 'C', 0, 72),
(284, 'Patrimônio arqueológico de origem romana', 'D', 0, 72),
(285, 'A ausência de povos indígenas', 'A', 0, 73),
(286, 'A inexistência de migrações', 'B', 0, 73),
(287, 'A presença de apenas uma comunidade cultural', 'C', 0, 73),
(288, 'A combinação de povos indígenas, africanos, europeus e migrações internas', 'D', 1, 73),
(289, 'Somente em áreas urbanas do litoral paulista', 'A', 0, 74),
(290, 'Em diferentes territórios do Paraná, Santa Catarina e Rio Grande do Sul', 'B', 1, 74),
(291, 'Apenas no estado do Amazonas', 'C', 0, 74),
(292, 'Somente no sertão de Pernambuco', 'D', 0, 74),
(293, 'Porque todas as comunidades utilizam exatamente os mesmos ingredientes', 'A', 0, 75),
(294, 'Porque a culinária não possui relação com o ambiente', 'B', 0, 75),
(295, 'Porque os ingredientes, os modos de vida e as influências culturais variam entre as comunidades', 'C', 1, 75),
(296, 'Porque as tradições alimentares não mudam ao longo do tempo', 'D', 0, 75),
(297, 'Elas preservam memórias e conhecimentos, mas também podem se transformar com o tempo', 'A', 1, 76),
(298, 'Elas permanecem sempre iguais e não recebem novas influências', 'B', 0, 76),
(299, 'Elas representam todas as pessoas da região da mesma maneira', 'C', 0, 76),
(300, 'Elas não possuem relação com a história das comunidades', 'D', 0, 76),
(301, 'Menos de 10', 'A', 0, 77),
(302, 'Cerca de 50', 'B', 0, 77),
(303, 'Mais de 300', 'C', 1, 77),
(304, 'Exatamente 2', 'D', 0, 77),
(305, 'Guarani', 'A', 1, 78),
(306, 'Latim clássico', 'B', 0, 78),
(307, 'Russo', 'C', 0, 78),
(308, 'Alemão', 'D', 0, 78),
(309, 'Trigo para pão francês', 'A', 0, 79),
(310, 'Mandioca', 'B', 1, 79),
(311, 'Azeitona', 'C', 0, 79),
(312, 'Uva europeia', 'D', 0, 79),
(313, 'Somente por livros impressos', 'A', 0, 80),
(314, 'Apenas por redes sociais', 'B', 0, 80),
(315, 'Exclusivamente por documentos oficiais', 'C', 0, 80),
(316, 'Por meio da oralidade, da prática e da convivência entre gerações', 'D', 1, 80),
(317, 'Todos possuem a mesma língua e os mesmos costumes', 'A', 0, 81),
(318, 'Todos vivem apenas em florestas', 'B', 0, 81),
(319, 'Existem muitos povos, com línguas, histórias e culturas diversas', 'C', 1, 81),
(320, 'Nenhum povo indígena vive em cidades', 'D', 0, 81),
(321, 'Porque reconhece a identidade e a diversidade de cada povo', 'A', 1, 82),
(322, 'Porque todos os povos possuem o mesmo nome', 'B', 0, 82),
(323, 'Porque elimina as diferenças culturais', 'C', 0, 82),
(324, 'Porque os nomes dos povos não têm importância', 'D', 0, 82),
(325, 'Que ele desaparece após ser aprendido', 'A', 0, 83),
(326, 'Que ele é compartilhado e ensinado ao longo do tempo dentro das comunidades', 'B', 1, 83),
(327, 'Que ele só pode ser aprendido em universidades', 'C', 0, 83),
(328, 'Que ele não pode ser praticado atualmente', 'D', 0, 83),
(329, 'A ideia de que todos os ambientes devem ser destruídos', 'A', 0, 84),
(330, 'A proibição de conhecer plantas e animais', 'B', 0, 84),
(331, 'Conhecimentos sobre plantas, manejo ambiental e uso de recursos locais', 'C', 1, 84),
(332, 'A ausência de práticas relacionadas ao ambiente', 'D', 0, 84),
(333, 'Apenas registros em livros antigos', 'A', 0, 85),
(334, 'Somente objetos expostos em museus', 'B', 0, 85),
(335, 'A inexistência de indígenas nas cidades', 'C', 0, 85),
(336, 'Povos indígenas atuando na educação, arte, política e diferentes profissões', 'D', 1, 85),
(337, 'Porque ajudam a garantir direitos, modos de vida e a continuidade cultural dos povos', 'A', 1, 86),
(338, 'Porque impedem qualquer manifestação cultural', 'B', 0, 86),
(339, 'Porque todos os povos precisam viver da mesma maneira', 'C', 0, 86),
(340, 'Porque os territórios não possuem relação com a cultura', 'D', 0, 86),
(341, 'Porque todos vivem em países diferentes', 'A', 0, 87),
(342, 'Porque existem muitos povos com línguas, histórias, organizações e tradições próprias', 'B', 1, 87),
(343, 'Porque nenhum povo possui cultura', 'C', 0, 87),
(344, 'Porque as culturas indígenas não existem atualmente', 'D', 0, 87),
(345, 'A existência de uma única língua indígena', 'A', 0, 88),
(346, 'O uso exclusivo do português por todos os povos', 'B', 0, 88),
(347, 'A presença de diferentes línguas e famílias linguísticas', 'C', 1, 88),
(348, 'A ausência de línguas indígenas faladas atualmente', 'D', 0, 88),
(349, 'Respeitar o contexto, a comunidade e os significados da manifestação', 'A', 1, 89),
(350, 'Retirar a manifestação de seu contexto e tratá-la como fantasia', 'B', 0, 89),
(351, 'Afirmar que todos os povos praticam a mesma tradição', 'C', 0, 89),
(352, 'Ignorar a participação dos próprios povos na explicação de sua cultura', 'D', 0, 89),
(353, 'Somente repetindo formas antigas sem nenhuma mudança', 'A', 0, 90),
(354, 'Impedindo que artistas indígenas expressem suas experiências atuais', 'B', 0, 90),
(355, 'Eliminando as diferenças entre os povos', 'C', 0, 90),
(356, 'Expressando memórias, identidades, conhecimentos e também questões contemporâneas', 'D', 1, 90),
(357, 'Sua influência ocorreu apenas no passado e não existe atualmente', 'A', 0, 91),
(358, 'Seus conhecimentos, línguas e práticas contribuíram e continuam contribuindo para a sociedade brasileira', 'B', 1, 91),
(359, 'Sua contribuição se limita a uma única região', 'C', 0, 91),
(360, 'Suas culturas não influenciaram a alimentação ou os conhecimentos brasileiros', 'D', 0, 91);

-- --------------------------------------------------------

--
-- Estrutura para tabela `categoria`
--

CREATE TABLE `categoria` (
  `id_categoria` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL,
  `tema` varchar(100) DEFAULT NULL,
  `nivel` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `categoria`
--

INSERT INTO `categoria` (`id_categoria`, `nome`, `descricao`, `tema`, `nivel`) VALUES
(2, 'Nordeste', 'Diversidade cultural da Região Nordeste', 'Cultura regional', 'Todos'),
(3, 'Norte', 'Diversidade cultural da Região Norte', 'Cultura regional', 'Todos'),
(4, 'Centro-Oeste', 'Diversidade cultural da Região Centro-Oeste', 'Cultura regional', 'Todos'),
(5, 'Sudeste', 'Diversidade cultural da Região Sudeste', 'Cultura regional', 'Todos'),
(6, 'Sul', 'Diversidade cultural da Região Sul', 'Cultura regional', 'Todos'),
(7, 'Indígenas', 'Diversidade dos povos indígenas brasileiros', 'Cultura indígena', 'Todos');

-- --------------------------------------------------------

--
-- Estrutura para tabela `pergunta`
--

CREATE TABLE `pergunta` (
  `id_pergunta` int(11) NOT NULL,
  `enunciado` text NOT NULL,
  `dificuldade` varchar(50) DEFAULT NULL,
  `resposta_correta` varchar(255) DEFAULT NULL,
  `id_categoria` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `pergunta`
--

INSERT INTO `pergunta` (`id_pergunta`, `enunciado`, `dificuldade`, `resposta_correta`, `id_categoria`) VALUES
(2, 'Qual dança tradicional é muito conhecida nas festas juninas do Nordeste?', 'facil', 'A', 2),
(3, 'Qual manifestação cultural pernambucana é conhecida por seus passos rápidos e sombrinhas coloridas?', 'facil', 'B', 2),
(4, 'Qual alimento é feito principalmente de milho e bastante consumido no Nordeste?', 'facil', 'C', 2),
(5, 'Qual festa popular é muito celebrada em junho no Nordeste?', 'facil', 'A', 2),
(6, 'Qual instrumento musical é muito utilizado no forró tradicional?', 'facil', 'D', 2),
(7, 'Qual manifestação cultural reúne música, dança e elementos de origem afro-brasileira, sendo tradicional em Pernambuco?', 'medio', 'A', 2),
(8, 'A literatura de cordel é tradicionalmente divulgada por meio de:', 'medio', 'B', 2),
(9, 'Qual estado nordestino é especialmente associado à tradição do bumba meu boi no Maranhão?', 'medio', 'C', 2),
(10, 'Qual instrumento de percussão é muito utilizado no samba de roda e em diversas manifestações afro-brasileiras?', 'medio', 'A', 2),
(11, 'O acarajé é um alimento tradicional associado principalmente à cultura de qual estado?', 'medio', 'B', 2),
(12, 'O samba de roda do Recôncavo Baiano foi reconhecido internacionalmente como patrimônio cultural imaterial por qual instituição?', 'dificil', 'C', 2),
(13, 'Qual característica é marcante no repente nordestino?', 'dificil', 'A', 2),
(14, 'O Teatro de Mamulengo é uma tradição popular especialmente conhecida em qual estado nordestino?', 'dificil', 'B', 2),
(15, 'Qual manifestação cultural alagoana é conhecida por seus grupos de dançadores e personagens que celebram tradições populares?', 'dificil', 'D', 2),
(16, 'O repente, o cordel e as cantorias de viola são importantes para a cultura nordestina porque:', 'dificil', 'A', 2),
(17, 'Qual festival realizado em Parintins, no Amazonas, é conhecido pela disputa entre dois bois?', 'facil', 'B', 3),
(18, 'Qual dança tradicional é bastante conhecida no Pará?', 'facil', 'A', 3),
(19, 'Qual rio é um dos mais importantes da Região Norte e atravessa a Floresta Amazônica?', 'facil', 'C', 3),
(20, 'Qual alimento é muito utilizado na culinária amazônica?', 'facil', 'B', 3),
(21, 'Qual celebração religiosa tradicional acontece em Belém do Pará?', 'facil', 'A', 3),
(22, 'No Festival de Parintins, quais são os dois bois que disputam a apresentação?', 'medio', 'B', 3),
(23, 'Qual prato típico da culinária paraense é preparado com tucupi, jambu e camarão?', 'medio', 'C', 3),
(24, 'O artesanato marajoara é conhecido principalmente por:', 'medio', 'A', 3),
(25, 'Qual estado brasileiro tem como capital a cidade de Rio Branco?', 'medio', 'D', 3),
(26, 'A música e a dança do carimbó apresentam influências culturais principalmente:', 'medio', 'A', 3),
(27, 'O jambu, ingrediente usado em pratos amazônicos, é conhecido por provocar qual sensação?', 'dificil', 'B', 3),
(28, 'A Ilha de Marajó está localizada principalmente na foz de qual rio?', 'dificil', 'C', 3),
(29, 'Qual característica cultural é marcante nas apresentações do Festival de Parintins?', 'dificil', 'A', 3),
(30, 'Qual material natural é tradicionalmente utilizado na produção de muitos objetos do artesanato amazônico?', 'dificil', 'B', 3),
(31, 'Por que os conhecimentos tradicionais de comunidades amazônicas são importantes para a cultura regional?', 'dificil', 'D', 3),
(32, 'Qual é a capital do Brasil, localizada na região Centro-Oeste?', 'facil', 'B', 4),
(33, 'Qual bioma ocupa grande parte da região Centro-Oeste?', 'facil', 'C', 4),
(34, 'Qual estado faz parte da região Centro-Oeste?', 'facil', 'A', 4),
(35, 'Qual prato típico de Goiás é feito com arroz e pequi?', 'facil', 'D', 4),
(36, 'Qual festa religiosa é muito conhecida em Pirenópolis, Goiás?', 'facil', 'B', 4),
(37, 'Qual manifestação cultural de Goiás é conhecida por suas cavalhadas?', 'medio', 'C', 4),
(38, 'O Pantanal é conhecido principalmente por qual característica?', 'medio', 'A', 4),
(39, 'Qual instrumento é tradicionalmente associado à música sertaneja?', 'medio', 'D', 4),
(40, 'Qual cidade é conhecida como uma importante referência da cultura pantaneira em Mato Grosso do Sul?', 'medio', 'B', 4),
(41, 'O pequi é um fruto bastante associado à culinária de qual estado?', 'medio', 'C', 4),
(42, 'A viola de cocho é um instrumento tradicional associado principalmente a quais áreas culturais?', 'dificil', 'A', 4),
(43, 'Qual manifestação cultural do Centro-Oeste envolve cantos, danças e devoção a santos, sendo muito presente em comunidades de Goiás?', 'dificil', 'D', 4),
(44, 'A cultura pantaneira foi formada por influências de diferentes grupos. Qual alternativa apresenta uma combinação importante dessas influências?', 'dificil', 'B', 4),
(45, 'Qual característica da culinária tradicional de Mato Grosso está relacionada à presença de rios na região?', 'dificil', 'C', 4),
(46, 'Por que o Cerrado é importante para a identidade cultural de comunidades do Centro-Oeste?', 'dificil', 'D', 4),
(47, 'Qual manifestação cultural é muito conhecida no Carnaval do Rio de Janeiro?', 'facil', 'A', 5),
(48, 'Qual estado pertence à região Sudeste?', 'facil', 'B', 5),
(49, 'Qual alimento é tradicionalmente associado à culinária mineira?', 'facil', 'C', 5),
(50, 'Qual cidade é conhecida por suas praias e pelo Carnaval?', 'facil', 'D', 5),
(51, 'O samba é uma manifestação cultural muito presente em qual estado?', 'facil', 'A', 5),
(52, 'Qual manifestação cultural de Minas Gerais reúne música, dança e devoção religiosa?', 'medio', 'B', 5),
(53, 'Qual estilo musical brasileiro tem forte relação histórica com a cidade de São Paulo e com a imigração italiana?', 'medio', 'D', 5),
(54, 'Qual festa tradicional de Paraty, no Rio de Janeiro, é conhecida por sua relação com a literatura?', 'medio', 'A', 5),
(55, 'Qual tradição cultural do Espírito Santo é conhecida pela confecção de panelas de barro?', 'medio', 'C', 5),
(56, 'Qual manifestação cultural afro-brasileira está presente em comunidades de diferentes estados do Sudeste?', 'medio', 'B', 5),
(57, 'Qual é uma característica importante da formação cultural da região Sudeste?', 'dificil', 'C', 5),
(58, 'O Vale do Paraíba possui importância histórica para qual atividade econômica que influenciou a cultura regional?', 'dificil', 'A', 5),
(59, 'Qual manifestação cultural de origem afro-brasileira é reconhecida como patrimônio cultural e praticada em comunidades do Sudeste?', 'dificil', 'D', 5),
(60, 'A cidade de Ouro Preto é especialmente reconhecida por qual aspecto de seu patrimônio cultural?', 'dificil', 'B', 5),
(61, 'Por que as manifestações culturais urbanas são importantes para a identidade do Sudeste?', 'dificil', 'C', 5),
(62, 'Qual estado faz parte da região Sul?', 'facil', 'B', 6),
(63, 'Qual bebida é tradicionalmente associada à cultura gaúcha?', 'facil', 'C', 6),
(64, 'Qual dança tradicional é muito conhecida no Rio Grande do Sul?', 'facil', 'A', 6),
(65, 'Qual festa é tradicionalmente celebrada em Blumenau, Santa Catarina?', 'facil', 'D', 6),
(66, 'Qual alimento é muito associado à culinária do Sul do Brasil?', 'facil', 'B', 6),
(67, 'O fandango caiçara é uma manifestação cultural tradicional de comunidades de qual ambiente?', 'medio', 'C', 6),
(68, 'Qual influência cultural é marcante em algumas festas e tradições de Santa Catarina e do Rio Grande do Sul?', 'medio', 'A', 6),
(69, 'Qual instrumento é bastante associado à música tradicional gaúcha?', 'medio', 'D', 6),
(70, 'Qual manifestação cultural do Paraná reúne música, dança e tradições de comunidades caiçaras?', 'medio', 'B', 6),
(71, 'Qual é uma característica do tradicionalismo gaúcho?', 'medio', 'C', 6),
(72, 'O fandango caiçara foi reconhecido como patrimônio cultural brasileiro. A que tipo de patrimônio ele está relacionado?', 'dificil', 'A', 6),
(73, 'Qual fator contribuiu para a diversidade cultural da região Sul?', 'dificil', 'D', 6),
(74, 'A cultura dos povos Guarani está presente historicamente em quais áreas do Sul do Brasil?', 'dificil', 'B', 6),
(75, 'Por que a culinária do Sul apresenta diferenças entre áreas rurais, urbanas e litorâneas?', 'dificil', 'C', 6),
(76, 'Qual alternativa explica melhor a importância das tradições regionais para a identidade cultural do Sul?', 'dificil', 'A', 6),
(77, 'Quantos povos indígenas diferentes existem no Brasil, aproximadamente, segundo dados do Censo 2022?', 'facil', 'C', 7),
(78, 'Qual alternativa representa uma língua indígena falada no Brasil?', 'facil', 'A', 7),
(79, 'Qual alimento tem origem indígena e é muito importante na alimentação brasileira?', 'facil', 'B', 7),
(80, 'Qual é uma forma importante de transmissão de conhecimentos em muitos povos indígenas?', 'facil', 'D', 7),
(81, 'Qual afirmação sobre os povos indígenas do Brasil está correta?', 'facil', 'C', 7),
(82, 'Por que é importante utilizar o nome específico de cada povo indígena quando ele é conhecido?', 'medio', 'A', 7),
(83, 'O que significa dizer que um conhecimento indígena é transmitido entre gerações?', 'medio', 'B', 7),
(84, 'Qual é uma contribuição de conhecimentos indígenas para a relação entre sociedade e natureza?', 'medio', 'C', 7),
(85, 'Qual alternativa apresenta um exemplo de presença indígena na sociedade brasileira atual?', 'medio', 'D', 7),
(86, 'Por que a demarcação e a proteção dos territórios indígenas são importantes?', 'medio', 'A', 7),
(87, 'Por que não é correto tratar todos os povos indígenas como se formassem uma única cultura?', 'dificil', 'B', 7),
(88, 'O que caracteriza a diversidade linguística indígena no Brasil?', 'dificil', 'C', 7),
(89, 'Qual é uma atitude adequada ao estudar ou apresentar uma manifestação cultural indígena?', 'dificil', 'A', 7),
(90, 'Como a arte indígena pode contribuir para a preservação e renovação cultural?', 'dificil', 'D', 7),
(91, 'Qual afirmação melhor reconhece o papel dos povos indígenas na formação cultural do Brasil?', 'dificil', 'B', 7);

-- --------------------------------------------------------

--
-- Estrutura para tabela `resposta`
--

CREATE TABLE `resposta` (
  `id_resposta` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_pergunta` int(11) NOT NULL,
  `data_resposta` date DEFAULT NULL,
  `id_alternativa` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `resposta`
--

INSERT INTO `resposta` (`id_resposta`, `id_user`, `id_pergunta`, `data_resposta`, `id_alternativa`) VALUES
(1, 7, 7, '2026-12-08', 24),
(2, 7, 8, '2026-12-08', 28),
(3, 7, 9, '2026-12-08', 32),
(4, 7, 10, '2026-12-08', 36),
(5, 7, 11, '2026-12-08', 40),
(6, 7, 2, '2026-12-08', 4),
(7, 7, 3, '2026-12-08', 8),
(8, 7, 4, '2026-12-08', 12),
(9, 7, 5, '2026-12-08', 16),
(10, 7, 6, '2026-12-08', 20),
(11, 7, 2, '2026-12-08', 1),
(12, 7, 3, '2026-12-08', 5),
(13, 7, 4, '2026-12-08', 11),
(14, 7, 5, '2026-12-08', 15),
(15, 7, 6, '2026-12-08', 20),
(16, 7, 57, '2026-12-08', 223),
(17, 7, 58, '2026-12-08', 226),
(18, 7, 59, '2026-12-08', 232),
(19, 7, 60, '2026-12-08', 234),
(20, 7, 61, '2026-12-08', 237);

-- --------------------------------------------------------

--
-- Estrutura para tabela `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `cpf` char(11) NOT NULL,
  `birth_date` date NOT NULL,
  `senha` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `users`
--

INSERT INTO `users` (`id`, `name`, `last_name`, `email`, `cpf`, `birth_date`, `senha`, `role`) VALUES
(2, 'Maria', 'Santos', 'maria@teste.com', '22222222222', '2006-08-15', '', 'user'),
(3, 'Pedro', 'Oliveira', 'pedro@teste.com', '33333333333', '2005-12-20', '', 'user'),
(6, 'samilla mello', 'mello', 'samilla82@gmail.com', '14973416630', '2009-04-07', '$2y$10$bqv5Er8Zb43yzBztag.8kOrYw.B6.dBRtNJlufBoj.9L/1m/Gngd6', 'admin'),
(7, 'eduarda', 'teixeira', 'duda82@gmail.com', '04509211660', '1981-03-19', '$2y$10$wZLO.Xwj7KJNr7cV07iaDOdCSwRToCGkfp/yN6SCR26C1tKMqqjzO', 'user');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `alternativa`
--
ALTER TABLE `alternativa`
  ADD PRIMARY KEY (`id_alternativa`),
  ADD KEY `id_pergunta` (`id_pergunta`);

--
-- Índices de tabela `categoria`
--
ALTER TABLE `categoria`
  ADD PRIMARY KEY (`id_categoria`);

--
-- Índices de tabela `pergunta`
--
ALTER TABLE `pergunta`
  ADD PRIMARY KEY (`id_pergunta`),
  ADD KEY `id_categoria` (`id_categoria`);

--
-- Índices de tabela `resposta`
--
ALTER TABLE `resposta`
  ADD PRIMARY KEY (`id_resposta`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_pergunta` (`id_pergunta`),
  ADD KEY `id_alternativa` (`id_alternativa`);

--
-- Índices de tabela `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `cpf` (`cpf`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `alternativa`
--
ALTER TABLE `alternativa`
  MODIFY `id_alternativa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=361;

--
-- AUTO_INCREMENT de tabela `categoria`
--
ALTER TABLE `categoria`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `pergunta`
--
ALTER TABLE `pergunta`
  MODIFY `id_pergunta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

--
-- AUTO_INCREMENT de tabela `resposta`
--
ALTER TABLE `resposta`
  MODIFY `id_resposta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de tabela `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `alternativa`
--
ALTER TABLE `alternativa`
  ADD CONSTRAINT `alternativa_ibfk_1` FOREIGN KEY (`id_pergunta`) REFERENCES `pergunta` (`id_pergunta`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Restrições para tabelas `pergunta`
--
ALTER TABLE `pergunta`
  ADD CONSTRAINT `pergunta_ibfk_1` FOREIGN KEY (`id_categoria`) REFERENCES `categoria` (`id_categoria`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Restrições para tabelas `resposta`
--
ALTER TABLE `resposta`
  ADD CONSTRAINT `resposta_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `resposta_ibfk_2` FOREIGN KEY (`id_pergunta`) REFERENCES `pergunta` (`id_pergunta`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `resposta_ibfk_3` FOREIGN KEY (`id_alternativa`) REFERENCES `alternativa` (`id_alternativa`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
