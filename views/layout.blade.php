<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>@yield('title', 'My Shop')</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>My Shop</h1>
    <nav><a href="products.php">Products</a> <a href="login.php">Login</a></nav>
</header>
<main>
@yield('content')
</main>
<footer><p>&copy; 5CS045 Full Stack Web Development</p></footer>
</body>
</html>

