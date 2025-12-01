<?php
require_once __DIR__ . '/config.php';
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['cashier', 'superadmin'])) {
    header('Location: login.php');
    exit;
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>POS | Nejx Dessert House</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css"/>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
@font-face {
  font-family: 'Kingsman Demo';
  src: url('font/KingsmanDemo.ttf') format('truetype');
}
.font-kingsman { font-family: 'Kingsman Demo', sans-serif; }
</style>
</head>

<body class="bg-[#e4c6ff] min-h-screen flex flex-col">
<nav class="bg-[#510495] py-5 shadow-md" data-aos="fade-down">
  <div class="mx-auto flex max-w-screen-xl items-center justify-between px-4">
    <a href="#" class="flex items-center space-x-4">
      <img src="https://img.icons8.com/?size=100&id=rKu2K7cx9rG8&format=png&color=FFFFFF" class="h-10 w-10">
      <span class="text-2xl text-white font-kingsman">Nejx Dessert House</span>
    </a>
    <div class="text-white font-kingsman">
      <a href="products_manage.php" class="ml-4 hover:text-yellow-400">Products</a>
      <a href="reports.php" class="ml-4 hover:text-yellow-400">Reports</a>
      <a href="logout.php" class="ml-4 hover:text-yellow-400">Logout</a>
    </div>
  </div>
</nav>

<section class="px-6 py-10 mx-auto max-w-screen-xl">
  <div class="mb-10 text-center">
    <h2 class="text-7xl text-white font-kingsman" data-aos="zoom-in">Order Management</h2>
    <p class="text-xl italic text-white font-kingsman" data-aos="zoom-in" data-aos-delay="100">Welcome, <?php echo htmlspecialchars($user['firstname']); ?>!</p>
  </div>

  <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4" id="menu-container"></div>

  <div class="flex justify-center px-4 mt-16 mb-10">
    <div class="bg-[#e4c6ff] border-2 border-[#510495] rounded-3xl bg-gradient-to-r from-[#510495] via-[#e4c6ff] to-[#510495] shadow-2xl shadow-[#8707f9] p-6 w-full max-w-sm text-center">
      <h2 class="text-4xl font-kingsman mb-4 text-white">Receipt</h2>
      <ul id="receiptItems" class="mb-4 space-y-2 text-left text-white"></ul>
      <p class="text-2xl italic font-kingsman text-white">Total: ₱<span id="receiptTotal">0</span></p>
      <input id="amountInput" type="number" placeholder="Enter amount" class="mt-4 w-full px-4 py-2 font-kingsman text-xl border border-white rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#510495]">
      <button id="payBtn" class="mt-4 px-4 py-2 bg-black text-white text-large font-kingsman rounded-2xl hover:bg-[#e4c6ff] w-full">Pay</button>
    </div>
  </div>
</section>

<script>
AOS.init();

let cart = [];
let total = 0;

function loadProducts() {
  $.get('api/products.php', function(response) {
    if (response.success) {
      const data = response.products;
      $('#menu-container').empty();
      data.forEach(function(item) {
        $('#menu-container').append(`
          <div class="bg-[#510495] rounded-3xl shadow-2xl shadow-[#8707f9] overflow-hidden" data-aos="zoom-in">
            <img src="${item.image || 'https://via.placeholder.com/400'}" class="w-full h-60 object-cover" alt="${item.name}">
            <div class="p-4">
              <h2 class="text-2xl text-[#e5d7f2] font-kingsman mb-2">${item.name}</h2>
              <p class="italic text-lg text-[#e5d7f2] font-kingsman mb-8">₱${item.price}</p>
              <button class="orderBtn px-6 py-2 bg-black text-white rounded-2xl hover:bg-[#8707f9]" data-id="${item.id}" data-price="${item.price}" data-name="${item.name}">Order</button>
            </div>
          </div>
        `);
      });
    } else {
      alert("Error loading products.");
    }
  }, 'json').fail(function(xhr) {
    alert("Failed to load products: " + xhr.responseText);
  });
}

loadProducts();

$(document).on('click', '.orderBtn', function() {
  const id = $(this).data('id');
  const name = $(this).data('name');
  const price = parseFloat($(this).data('price'));
  cart.push({ id, name, price, quantity: 1 });
  total += price;
  $('#receiptItems').append(`<li class="flex justify-between border-b pb-1 text-sm font-kingsman">${name} - ₱${price}</li>`);
  $('#receiptTotal').text(total.toFixed(2));
});

$('#payBtn').click(function() {
    $.ajax{
        url: 'api/create_order.php'
    }

  const orderData = {
    products: cart.map(item => item.id),
    quantity: Object.fromEntries(cart.map(item => [item.id, item.quantity]))
  };

  $.ajax({
    url: 'api/create_order.php',
    type: 'POST',
    data: orderData,
    dataType: 'json',
    success: function(response) {
      if (response.success) {
        alert("Order received successfully! Change: ₱" + (amount - total).toFixed(2));
        $('#receiptItems').empty();
        $('#receiptTotal').text('0');
        $('#amountInput').val('');
        total = 0;
        cart = [];
      } else {
        alert("Server Error: " + response.message);
      }
    },
    error: function(xhr) {
      alert("AJAX Error: " + xhr.responseText);
    }
  });
});
</script>
</body>
</html>
