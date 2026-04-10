<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

//Routes Auth Login dan dashboard user
$routes->get('/', 'Landing::index');
$routes->get('auth/login', 'Auth::login');
$routes->post('auth/doLogin', 'Auth::doLogin');
$routes->get('auth/register', 'Auth::register');
$routes->post('auth/doRegister', 'Auth::doRegister');
$routes->get('auth/logout', 'Auth::logout');
$routes->get('dashboard-index', 'Dashboard::index');

// API Routes untuk Dashboard Real-time
$routes->get('dashboard/stats', 'Dashboard::getStatsApi');
$routes->get('dashboard/chart-data', 'Dashboard::getChartData');

//Routes Task
$routes->get('task', 'Task::index');
$routes->get('task/create', 'Task::create');
$routes->post('task/store', 'Task::store');
$routes->get('task/edit/(:any)', 'Task::edit/$1');
$routes->post('task/update/(:any)', 'Task::update/$1');
$routes->get('task/delete/(:any)', 'Task::delete/$1');
$routes->get('task/complete/(:any)', 'Task::complete/$1');
$routes->get('task/uncomplete/(:any)', 'Task::uncomplete/$1');

//Routes Pomodoro
$routes->get('pomodoro', 'Pomodoro::index');
$routes->get('pomodoro/create', 'Pomodoro::create');
$routes->post('pomodoro/store', 'Pomodoro::store');
$routes->get('pomodoro/edit/(:any)', 'Pomodoro::edit/$1');
$routes->post('pomodoro/update/(:any)', 'Pomodoro::update/$1');
$routes->get('pomodoro/delete/(:any)', 'Pomodoro::delete/$1');
$routes->get('pomodoro/start/(:any)', 'Pomodoro::start/$1');
$routes->get('pomodoro/pause/(:any)', 'Pomodoro::pause/$1');
$routes->get('pomodoro/resume/(:any)', 'Pomodoro::resume/$1');
$routes->get('pomodoro/complete/(:any)', 'Pomodoro::complete/$1');
$routes->get('pomodoro/timer/(:any)', 'Pomodoro::timer/$1');
$routes->post('pomodoro/update-timer', 'Pomodoro::updateTimer');
$routes->post('pomodoro/complete-ajax/(:any)', 'Pomodoro::completeAjax/$1');

//Routes PomodoroGuest
$routes->get('pomodoro-guest', 'PomodoroGuest::index');
$routes->get('pomodoro-guest/create', 'PomodoroGuest::create');
$routes->post('pomodoro-guest/store', 'PomodoroGuest::store');
$routes->get('pomodoro-guest/edit/(:any)', 'PomodoroGuest::edit/$1');
$routes->post('pomodoro-guest/update/(:any)', 'PomodoroGuest::update/$1');
$routes->get('pomodoro-guest/delete/(:any)', 'PomodoroGuest::delete/$1');
$routes->get('pomodoro-guest/start/(:any)', 'PomodoroGuest::start/$1');
$routes->get('pomodoro-guest/pause/(:any)', 'PomodoroGuest::pause/$1');
$routes->get('pomodoro-guest/resume/(:any)', 'PomodoroGuest::resume/$1');
$routes->get('pomodoro-guest/complete/(:any)', 'PomodoroGuest::complete/$1');
$routes->get('pomodoro-guest/timer/(:any)', 'PomodoroGuest::timer/$1');

//Routes reminder
$routes->get('reminder', 'Reminder::index');
$routes->get('reminder/create', 'Reminder::create');
$routes->post('reminder/store', 'Reminder::store');
$routes->get('reminder/edit/(:any)', 'Reminder::edit/$1');
$routes->post('reminder/update/(:any)', 'Reminder::update/$1');
$routes->get('reminder/delete/(:any)', 'Reminder::delete/$1');

//Routes report
$routes->get('report', 'Report::index');
$routes->get('report/create', 'Report::create');
$routes->post('report/store', 'Report::store');
$routes->get('report/edit/(:any)', 'Report::edit/$1');
$routes->post('report/update/(:any)', 'Report::update/$1');
$routes->get('report/delete/(:any)', 'Report::delete/$1');
$routes->get('report/task-history', 'Report::taskHistory');
$routes->get('report/download-pdf/(:any)', 'Report::downloadPdf/$1');
$routes->get('report/view/(:any)', 'Report::view/$1');

//Routes timer
$routes->get('timer', 'Timer::index');
$routes->get('timer/create', 'Timer::create');
$routes->post('timer/store', 'Timer::store');
$routes->get('timer/edit/(:any)', 'Timer::edit/$1');
$routes->post('timer/update/(:any)', 'Timer::update/$1');
$routes->get('timer/delete/(:any)', 'Timer::delete/$1');
$routes->post('timer/complete/(:any)', 'Timer::complete/$1');
$routes->get('timer/run/(:any)', 'Timer::run/$1');

//Routes member
$routes->get('member', 'Member::index');
$routes->get('member/create', 'Member::create');
$routes->post('member/store', 'Member::store');
$routes->get('member/edit/(:any)', 'Member::edit/$1');
$routes->post('member/update/(:any)', 'Member::update/$1');
$routes->get('member/delete/(:any)', 'Member::delete/$1');

//Routes profile
$routes->get('profile', 'Profile::index');
$routes->get('profile/edit', 'Profile::edit');
$routes->post('profile/update', 'Profile::update');

//Routes admin
$routes->get('admin', 'Admin::index');
$routes->get('admin/tasks', 'Admin::tasks');
$routes->get('admin/pomodoros', 'Admin::pomodoros');
$routes->get('admin/reminders', 'Admin::reminders');
$routes->get('admin/reports', 'Admin::reports');
$routes->get('admin/timers', 'Admin::timers');
$routes->get('admin/members', 'Admin::members');
$routes->get('admin/tasks/delete/(:any)', 'Admin::deleteTask/$1');
$routes->get('admin/pomodoros/delete/(:any)', 'Admin::deletePomodoro/$1');
$routes->get('admin/reminders/delete/(:any)', 'Admin::deleteReminder/$1');
$routes->get('admin/reports/delete/(:any)', 'Admin::deleteReport/$1');
$routes->get('admin/timers/delete/(:any)', 'Admin::deleteTimer/$1');
$routes->get('admin/members/delete/(:any)', 'Admin::deleteMember/$1');

// $routes->setDefaultNamespace('App\Controllers');
