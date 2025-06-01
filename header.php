<?php
include 'koneksi.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Cek hanya untuk halaman selain index.php
$current_page = basename($_SERVER['PHP_SELF']);
$pages_without_login = ['index.php', 'about.php', 'contact.php', 'single-product.php']; // halaman bebas

if (!isset($_SESSION['user_id']) && !in_array($current_page, $pages_without_login)) {
    header('Location: login.php');
    exit;
}
$isLoggedIn = isset($_SESSION['user_id']);

$totalCartQty = 0;
$totalPrice = 0;

if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    $stmt = $conn->prepare("
        SELECT ci.cart_item_id, ci.qty, ci.item_price, p.name
        FROM cart_items ci
        JOIN cart c ON ci.cart_id = c.cart_id
        JOIN products p ON ci.product_id = p.product_id
        WHERE c.user_id = ?
    ");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $items = [];

    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
        $totalCartQty += $row['qty'];
        $totalPrice += $row['qty'] * $row['item_price'];
    }
}
?>
<!DOCTYPE html>
<html>
  <head>
    <title>Memoar</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="format-detection" content="telephone=no">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="author" content="">
    <meta name="keywords" content="">
    <meta name="description" content="">
    <link rel="stylesheet" type="text/css" href="css/vendor.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Jost:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
  </head>
  <body>
    <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
      <symbol xmlns="http://www.w3.org/2000/svg" id="angle-right" viewBox="0 0 32 32">
        <path fill="currentColor" d="M12.969 4.281L11.53 5.72L21.812 16l-10.28 10.281l1.437 1.438l11-11l.687-.719l-.687-.719z"/>
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="angle-left" viewBox="0 0 32 32">
        <path fill="currentColor" d="m19.031 4.281l-11 11l-.687.719l.687.719l11 11l1.438-1.438L10.187 16L20.47 5.719z"/>
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="chevron-down" viewBox="0 0 24 24">
        <path fill="currentColor" d="M7.41 8.58L12 13.17l4.59-4.59L18 10l-6 6l-6-6l1.41-1.42Z"/>
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="arrow-right" viewBox="0 0 32 32">
        <path fill="currentColor" d="M18.719 6.781L17.28 8.22L24.063 15H4v2h20.063l-6.782 6.781l1.438 1.438l8.5-8.5l.687-.719l-.687-.719z"/>
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="arrow-left" viewBox="0 0 32 32">
        <path fill="currentColor" d="m13.281 6.781l-8.5 8.5l-.687.719l.687.719l8.5 8.5l1.438-1.438L7.938 17H28v-2H7.937l6.782-6.781z"/>
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="play" viewBox="0 0 24 24">
        <path fill="currentColor" d="M8 5.14v14l11-7l-11-7Z"/>
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="facebook" viewBox="0 0 24 24">
        <path fill="currentColor" d="M9.198 21.5h4v-8.01h3.604l.396-3.98h-4V7.5a1 1 0 0 1 1-1h3v-4h-3a5 5 0 0 0-5 5v2.01h-2l-.396 3.98h2.396v8.01Z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="youtube" viewBox="0 0 32 32">
        <path fill="currentColor" d="M29.41 9.26a3.5 3.5 0 0 0-2.47-2.47C24.76 6.2 16 6.2 16 6.2s-8.76 0-10.94.59a3.5 3.5 0 0 0-2.47 2.47A36.13 36.13 0 0 0 2 16a36.13 36.13 0 0 0 .59 6.74a3.5 3.5 0 0 0 2.47 2.47c2.18.59 10.94.59 10.94.59s8.76 0 10.94-.59a3.5 3.5 0 0 0 2.47-2.47A36.13 36.13 0 0 0 30 16a36.13 36.13 0 0 0-.59-6.74ZM13.2 20.2v-8.4l7.27 4.2Z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="twitter" viewBox="0 0 256 256">
        <path fill="currentColor" d="m245.66 77.66l-29.9 29.9C209.72 177.58 150.67 232 80 232c-14.52 0-26.49-2.3-35.58-6.84c-7.33-3.67-10.33-7.6-11.08-8.72a8 8 0 0 1 3.85-11.93c.26-.1 24.24-9.31 39.47-26.84a110.93 110.93 0 0 1-21.88-24.2c-12.4-18.41-26.28-50.39-22-98.18a8 8 0 0 1 13.65-4.92c.35.35 33.28 33.1 73.54 43.72V88a47.87 47.87 0 0 1 14.36-34.3A46.87 46.87 0 0 1 168.1 40a48.66 48.66 0 0 1 41.47 24H240a8 8 0 0 1 5.66 13.66Z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="instagram" viewBox="0 0 256 256">
        <path fill="currentColor" d="M128 80a48 48 0 1 0 48 48a48.05 48.05 0 0 0-48-48Zm0 80a32 32 0 1 1 32-32a32 32 0 0 1-32 32Zm48-136H80a56.06 56.06 0 0 0-56 56v96a56.06 56.06 0 0 0 56 56h96a56.06 56.06 0 0 0 56-56V80a56.06 56.06 0 0 0-56-56Zm40 152a40 40 0 0 1-40 40H80a40 40 0 0 1-40-40V80a40 40 0 0 1 40-40h96a40 40 0 0 1 40 40ZM192 76a12 12 0 1 1-12-12a12 12 0 0 1 12 12Z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="linkedin" viewBox="0 0 24 24">
        <path fill="currentColor" d="M6.94 5a2 2 0 1 1-4-.002a2 2 0 0 1 4 .002zM7 8.48H3V21h4V8.48zm6.32 0H9.34V21h3.94v-6.57c0-3.66 4.77-4 4.77 0V21H22v-7.93c0-6.17-7.06-5.94-8.72-2.91l.04-1.68z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="cart-outline" viewBox="0 0 16 16">
        <path fill="currentColor" d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .49.598l-1 5a.5.5 0 0 1-.465.401l-9.397.472L4.415 11H13a.5.5 0 0 1 0 1H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5zM3.102 4l.84 4.479 9.144-.459L13.89 4H3.102zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="quality" viewBox="0 0 16 16">
        <path fill="currentColor" d="M9.669.864 8 0 6.331.864l-1.858.282-.842 1.68-1.337 1.32L2.6 6l-.306 1.854 1.337 1.32.842 1.68 1.858.282L8 12l1.669-.864 1.858-.282.842-1.68 1.337-1.32L13.4 6l.306-1.854-1.337-1.32-.842-1.68L9.669.864zm1.196 1.193.684 1.365 1.086 1.072L12.387 6l.248 1.506-1.086 1.072-.684 1.365-1.51.229L8 10.874l-1.355-.702-1.51-.229-.684-1.365-1.086-1.072L3.614 6l-.25-1.506 1.087-1.072.684-1.365 1.51-.229L8 1.126l1.356.702 1.509.229z" />
        <path fill="currentColor" d="M4 11.794V16l4-1 4 1v-4.206l-2.018.306L8 13.126 6.018 12.1 4 11.794z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="price-tag" viewBox="0 0 16 16">
        <path fill="currentColor" d="M6 4.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm-1 0a.5.5 0 1 0-1 0 .5.5 0 0 0 1 0z" />
        <path fill="currentColor" d="M2 1h4.586a1 1 0 0 1 .707.293l7 7a1 1 0 0 1 0 1.414l-4.586 4.586a1 1 0 0 1-1.414 0l-7-7A1 1 0 0 1 1 6.586V2a1 1 0 0 1 1-1zm0 5.586 7 7L13.586 9l-7-7H2v4.586z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="shield-plus" viewBox="0 0 16 16">
        <path fill="currentColor" d="M5.338 1.59a61.44 61.44 0 0 0-2.837.856.481.481 0 0 0-.328.39c-.554 4.157.726 7.19 2.253 9.188a10.725 10.725 0 0 0 2.287 2.233c.346.244.652.42.893.533.12.057.218.095.293.118a.55.55 0 0 0 .101.025.615.615 0 0 0 .1-.025c.076-.023.174-.061.294-.118.24-.113.547-.29.893-.533a10.726 10.726 0 0 0 2.287-2.233c1.527-1.997 2.807-5.031 2.253-9.188a.48.48 0 0 0-.328-.39c-.651-.213-1.75-.56-2.837-.855C9.552 1.29 8.531 1.067 8 1.067c-.53 0-1.552.223-2.662.524zM5.072.56C6.157.265 7.31 0 8 0s1.843.265 2.928.56c1.11.3 2.229.655 2.887.87a1.54 1.54 0 0 1 1.044 1.262c.596 4.477-.787 7.795-2.465 9.99a11.775 11.775 0 0 1-2.517 2.453 7.159 7.159 0 0 1-1.048.625c-.28.132-.581.24-.829.24s-.548-.108-.829-.24a7.158 7.158 0 0 1-1.048-.625 11.777 11.777 0 0 1-2.517-2.453C1.928 10.487.545 7.169 1.141 2.692A1.54 1.54 0 0 1 2.185 1.43 62.456 62.456 0 0 1 5.072.56z" />
        <path fill="currentColor" d="M8 4.5a.5.5 0 0 1 .5.5v1.5H10a.5.5 0 0 1 0 1H8.5V9a.5.5 0 0 1-1 0V7.5H6a.5.5 0 0 1 0-1h1.5V5a.5.5 0 0 1 .5-.5z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="memoar-pesan-nyala" viewBox="0 0 16 16">
    <title>Pesan dalam Nyala</title>
    <path fill="currentColor" d="M7 10.5h2v4H7z" />
    <path fill="currentColor" d="M8 3C6.5 4.5 6 6 6 7.5c0 1.5.5 3 2 4s1.5-2.5 2-4S9.5 4.5 8 3z" />
    <path fill="currentColor" d="M6.75 6.75h2.5v0.75h-2.5z" />
    <path fill="currentColor" d="M6.75 8h2.5v0.75h-2.5z" />
  </symbol>
  <symbol xmlns="http://www.w3.org/2000/svg" id="memoar-memori-aroma" viewBox="0 0 16 16">
    <title>Memori dan Aroma</title>
    <path fill="currentColor" d="M11.5 6.5A2.5 2.5 0 0 0 9 4a2.5 2.5 0 0 0-2.5 2.5c-1.1 0-2 .9-2 2s.9 2 2 2h5c1.1 0 2-.9 2-2s-.9-2-2-2z"/>
    <path fill="currentColor" d="M3 13.5c2-1.5 4-1.5 6 0s4-1.5 6 0" stroke="currentColor" stroke-width="1" fill="none"/>
    <path fill="currentColor" d="M3 11.5c2-1.5 4-1.5 6 0s4-1.5 6 0" stroke="currentColor" stroke-width="1" fill="none"/>
  </symbol>
  <symbol xmlns="http://www.w3.org/2000/svg" id="memoar-hadiah-personal" viewBox="0 0 16 16">
    <title>Hadiah yang Personal</title>
    <path fill="currentColor" d="M3.5 7.5h9v6h-9z" />
    <path fill="currentColor" d="M3 6h10v1.5H3z" />
    <path fill="currentColor" d="M7.25 6h1.5v7.5h-1.5z" />
    <path fill="currentColor" d="M3 8.75h10v1.5H3z" />
    <path fill="currentColor" d="M8 8.25C7.2 8.25 6.5 8.75 6.5 9.5c0 .75.75 1.25 1.5 2c.75-.75 1.5-1.25 1.5-2c0-.75-.7-1.25-1.5-1.25z" />
  </symbol>
    </svg>
    
    <header id="header" class="site-header">
      <nav id="header-nav" class="navbar navbar-expand-lg p-3 p-lg-0">
        <div class="container">
          <a class="navbar-brand d-lg-none" href="index.php">
            <img src="images/logo.png" class="logo img-fluid" style="max-height: 75px; width: auto;">
          </a>
          <button class="navbar-toggler d-flex d-lg-none order-3 p-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#bdNavbar" aria-controls="bdNavbar" aria-expanded="false" aria-label="Toggle navigation">Menu</button>
          <div class="offcanvas offcanvas-end" tabindex="-1" id="bdNavbar" aria-labelledby="bdNavbarOffcanvasLabel">
            <div class="offcanvas-header px-4 pb-0">
              <a class="navbar-brand" href="index.php">
                <img src="images/logo.png" class="logo img-fluid" style="max-height: 75px; width: auto;">
              </a>
              <button type="button" class="btn-close btn-close-black" data-bs-dismiss="offcanvas" aria-label="Close" data-bs-target="#bdNavbar"></button>
            </div>
            <div class="offcanvas-body d-block">
              <ul id="navbar" class="navbar-nav w-100 py-4 d-none d-lg-flex justify-content-between align-items-center border-bottom border-dark">
                <a class="navbar-brand d-none d-lg-block me-0" href="index.php">
                  <img src="images/logo.png" class="logo img-fluid" style="max-height: 75px; width: auto;">
                </a>
    
                <ul class="list-unstyled d-lg-flex justify-content-between align-items-center">
                  <!-- <li class="nav-item ms-5 search-item">
                    <div id="search-bar" class="border-right d-lg-block">
                      <form action="" autocomplete="on">
                        <input id="search" class="text-dark" name="search" type="text" placeholder="Search Here...">
                        <a type="submit" class="nav-link me-0" href="#">Search</a>
                      </form>
                    </div>
                  </li> -->
        <?php if (!isset($_SESSION['user_id'])): ?>
            <li class="cart-dropdown nav-item ms-5 dropdown">
                <a href="#" class="nav-link dropdown-toggle me-0" onclick="redirectToLogin(event)">
                    Cart
                </a>
            </li>

            <script>
                function redirectToLogin(event) {
                    event.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Oops!',
                        text: 'Silakan login terlebih dahulu untuk mengakses cart.',
                        confirmButtonText: 'Login',
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = 'login.php';
                        }
                    });
                }
            </script>
            <?php else: ?>
                <li class="cart-dropdown nav-item ms-5 dropdown">
                    <a class="nav-link dropdown-toggle me-0" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">
                        Cart(<?= $totalCartQty ?>)
                    </a>
                    <div class="dropdown-menu dropdown-menu-end p-3" style="min-width: 320px;">
                        <h4 class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-primary">Your cart</span>
                            <span class="badge bg-primary rounded-pill"><?= $totalCartQty ?></span>
                        </h4>
                        <ul class="list-group mb-3">
                            <?php foreach ($items as $item): ?>
                            <li class="list-group-item bg-transparent border-dark">
                                <div>
                                    <h5 class="fs-6 mb-1"><?= htmlspecialchars($item['name']) ?></h5>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="input-group input-group-sm" style="max-width: 120px;">
                                            <button class="btn btn-outline-secondary btn-sm update-cart" data-id="<?= $item['cart_item_id'] ?>" data-action="decrease">−</button>
                                            <input type="text" class="form-control form-control-sm text-center" value="<?= $item['qty'] ?>" readonly>
                                            <button class="btn btn-outline-secondary btn-sm update-cart" data-id="<?= $item['cart_item_id'] ?>" data-action="increase">+</button>
                                        </div>
                                        <span class="fw-bold text-primary ms-3">
                                            <?= "Rp " . number_format($item['item_price'] * $item['qty'], 0, ',', '.') ?>
                                        </span>
                                    </div>
                                </div>
                            </li>
                            <?php endforeach; ?>
                            <li class="list-group-item bg-transparent border-dark d-flex justify-content-between">
                                <span class="text-uppercase"><b>Total</b></span>
                                <strong><?= "Rp " . number_format($totalPrice, 0, ',', '.') ?></strong>
                            </li>
                        </ul>
                        <div class="d-flex flex-wrap justify-content-center">
                            <a href="cart-page.php" class="w-100 btn btn-dark mb-1">View Cart</a>
                            <a href="checkout.php" class="w-100 btn btn-primary">Go to checkout</a>
                        </div>
                    </div>
                </li>
            <?php endif; ?>

                  <?php if(isset($_SESSION['user_id'])): ?>
                    <li class="nav-item dropdown ms-5">
                      <a class="nav-link dropdown-toggle me-0" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <?php echo htmlspecialchars($_SESSION['name']); ?>
                      </a>
                      <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                        <li><a class="dropdown-item" href="orders.php">Orders</a></li>
                        <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                      </ul>
                    </li>
                  <?php else: ?>
                    <li class="nav-item ms-5">
                      <a class="nav-link me-0" href="login.php">Account</a>
                    </li>
                  <?php endif; ?>
                </ul>
              </ul>
              <ul class="list-unstyled d-lg-flex m-0 py-2">
                <li class="nav-item me-5">
                  <a class="nav-link ms-0" href="index.php">Home</a>
                </li>
                <li class="nav-item me-5">
                  <a class="nav-link ms-0" href="index.php#about">About</a>
                </li>
                <li class="nav-item me-5 dropdown">
                  <a class="nav-link dropdown-toggle ms-0" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">Shop<svg class="bi" width="18" height="18"><use xlink:href="#chevron-down"></use></svg></a>
                  <ul class="dropdown-menu">
                    <li>
                      <a href="index.php#products" class="dropdown-item fs-5 fw-medium">Products</a>
                    </li>
                    <li>
                      <a href="index.php#latest-drops" class="dropdown-item fs-5 fw-medium">Latest Drops</a>
                    </li>
                    <li>
                      <a href="index.php#check-your-scent" class="dropdown-item fs-5 fw-medium">Check Your Scent</a>
                    </li>
                  </ul>
                </li>
                <li class="nav-item me-5">
                  <a class="nav-link ms-0" href="index.php#faq">FAQ</a>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </nav>
    </header>