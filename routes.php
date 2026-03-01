<?php

// ============================================
// 1. Using $router->get()
// ============================================
$router->get('/', 'home.php');

$router->get('/about', 'about.php');


// ============================================
// 2. Using $router->post()
// ============================================
$router->post('/submit', 'submit.php');

$router->post('/login', 'login.php');


// ============================================
// 3. Routing with Closure / Anonymous Function
// ============================================
$router->get('/hello', function() {
    echo "Hello from a Closure / Anonymous Function!";
});

$router->post('/greet', function() {
    echo "POST request received via Closure!";
});


// ============================================
// 4. Routing with Parameters
// ============================================
$router->get('/user/{id}', function($id) {
    echo "User ID: " . $id;
});

$router->get('/post/{id}/comment/{commentId}', function($id, $commentId) {
    echo "Post: $id | Comment: $commentId";
});

$router->get('/product/{name}', function($name) {
    echo "Product: " . $name;
});


// ============================================
// 5. Routing with Groupings
// ============================================
$router->group(['prefix' => '/api'], function() use ($router) {

    $router->get('/users', function() {
        echo json_encode(['users' => ['Alice', 'Bob', 'Charlie']]);
    });

    $router->get('/users/{id}', function($id) {
        echo json_encode(['user_id' => $id]);
    });

    $router->post('/users', function() {
        echo json_encode(['message' => 'User created!']);
    });

});

$router->group(['prefix' => '/admin'], function() use ($router) {

    $router->get('/dashboard', function() {
        echo "Admin Dashboard";
    });

    $router->get('/settings', function() {
        echo "Admin Settings";
    });

});