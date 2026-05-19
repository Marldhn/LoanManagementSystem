<?php

// ======================
// AUTH ROUTES
// ======================
$router->get('/login', 'AuthController@login');
$router->post('/login', 'AuthController@authenticate');
$router->get('/logout', 'AuthController@logout');


// ======================
// DASHBOARD
// ======================
$router->get('/', 'DashboardController@index');
$router->get('/dashboard', 'DashboardController@index');


// ======================
// BORROWERS MODULE
// ======================
$router->get('/borrowers', 'BorrowerController@index');
$router->get('/borrowers/create', 'BorrowerController@create');
$router->post('/borrowers/store', 'BorrowerController@store');

$router->get('/borrowers/edit', 'BorrowerController@edit');
$router->post('/borrowers/update', 'BorrowerController@update');

$router->get('/borrowers/delete', 'BorrowerController@delete');


// ======================
// LOANS MODULE
// ======================
$router->get('/loans', 'LoanController@index');
$router->get('/loans/create', 'LoanController@create');
$router->post('/loans/store', 'LoanController@store');

$router->get('/loans/view', 'LoanController@view');

$router->get('/loans/edit', 'LoanController@edit');
$router->post('/loans/update', 'LoanController@update');

$router->get('/loans/delete', 'LoanController@delete');


// ======================
// PAYMENTS MODULE
// ======================
$router->get('/payments', 'PaymentController@index');
$router->get('/payments/create', 'PaymentController@create');
$router->post('/payments/store', 'PaymentController@store');


// ======================
// CAPITAL MODULE
// ======================
$router->get('/capital', 'CapitalController@index');
$router->get('/capital/create', 'CapitalController@create');
$router->post('/capital/store', 'CapitalController@store');

$router->get('/capital/delete', 'CapitalController@delete');


// ======================
// EXPENSES MODULE
// ======================
$router->get('/expenses', 'ExpenseController@index');
$router->get('/expenses/create', 'ExpenseController@create');
$router->post('/expenses/store', 'ExpenseController@store');

$router->get('/expenses/delete', 'ExpenseController@delete');


// ======================
// PENALTIES MODULE
// ======================

// Penalty Rules
$router->get('/penalties/rules', 'PenaltyController@rules');
$router->get('/penalties/rules/create', 'PenaltyController@createRule');
$router->post('/penalties/rules/store', 'PenaltyController@storeRule');

// Applied Penalties
$router->get('/penalties', 'PenaltyController@index');


// ======================
// NOTIFICATIONS
// ======================
$router->get('/notifications', 'NotificationController@index');


// ======================
// REPORTS
// ======================
$router->get('/reports/income', 'ReportController@income');
$router->get('/reports/cashflow', 'ReportController@cashflow');
$router->get('/reports/loans', 'ReportController@loans');


// ======================
// OPTIONAL API STYLE ROUTES (FUTURE USE)
// ======================
$router->get('/api/borrowers', 'BorrowerController@apiList');
$router->get('/api/loans', 'LoanController@apiList');