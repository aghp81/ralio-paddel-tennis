<?php

declare(strict_types=1);

use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\ProfileController;
use App\Http\Controllers\Web\AdminController;

$homeController = new HomeController();
$authController = new AuthController();
$dashboardController = new DashboardController();
$profileController = new ProfileController();
$adminController = new AdminController();

$router->get('/', [$homeController, 'index']);
$router->get('/login', [$authController, 'showLogin']);
$router->post('/login', [$authController, 'login']);
$router->get('/register', [$authController, 'showRegister']);
$router->post('/register', [$authController, 'register']);
$router->post('/logout', [$authController, 'logout']);
$router->get('/dashboard', [$dashboardController, 'index']);
$router->get('/profile', [$profileController, 'show']);
$router->post('/profile', [$profileController, 'update']);
$router->get('/admin', [$adminController, 'index']);
$router->get('/admin/users', [$adminController, 'users']);
$router->post('/admin/users/roles', [$adminController, 'updateRoles']);
