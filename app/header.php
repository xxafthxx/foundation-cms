<?php
$page_title = $page_title ?? 'Northwind Foundation';
$page_description = $page_description ?? 'Northwind Foundation подкрепя деца, семейства и културни инициативи чрез образование, изкуство и обществени проекти.';
$email = site_setting('email', 'info@example.org');
$phone = site_setting('phone', '+1 555 0100');
?>
<!DOCTYPE html><html lang="bg"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($page_title) ?></title><meta name="description" content="<?= e($page_description) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>"></head><body>
<div class="topbar"><div class="container topbar-inner"><span><?= e(site_setting('topbar_text', 'Подкрепяме деца, семейства и културни инициативи (демо сайт)')) ?></span><div class="topbar-links"><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a><a href="tel:<?= e(preg_replace('/\s+/', '', $phone)) ?>"><?= e($phone) ?></a></div></div></div>
<header class="site-header"><div class="container nav"><a href="<?= url('index.php') ?>" class="logo" aria-label="Northwind Foundation"><span class="logo-mark"></span><span class="logo-text"><strong><?= e(site_setting('site_name','Northwind')) ?></strong><span>Фондация</span></span></a>
<nav class="nav-links" id="mainNav" aria-label="Основна навигация"><a href="<?= url('about.php') ?>">Фондацията</a><a href="<?= url('initiatives.php') ?>">Инициативи</a><a href="<?= url('news.php') ?>">Новини</a><a href="<?= url('events.php') ?>">Събития</a><a href="<?= url('partners.php') ?>">Партньори</a><a href="<?= url('contact.php') ?>">Контакти</a></nav>
<div class="nav-actions"><a class="btn btn-primary" href="<?= url('donate.php') ?>">Направи дарение</a><button class="menu-btn" id="menuBtn" aria-label="Отвори меню" aria-expanded="false">☰</button></div></div></header>
