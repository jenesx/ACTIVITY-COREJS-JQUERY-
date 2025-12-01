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
<script src="https://unpkg.com/alpinejs" defer></script>
<style>
@font-face {
  font-family: 'Kingsman Demo';
  src: url('font/KingsmanDemo.ttf') format('truetype');
}
.font-kingsman { font-family: 'Kingsman Demo', sans-serif; }
</style>
</head>

<body class="bg-[#e4c6ff] min-h-screen flex flex-col" x-data="posApp()">
<nav class="bg-[#510495] py-5 shadow-md" data-aos="fade-down">
  <div class="mx-auto flex max-w-screen-xl items-center justify-between px-4">
    <a class="flex items-center space-x-4">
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
    <p class="text-xl italic text-white font-kingsman" data-aos="zoom-in" data-aos-delay="100">
      Welcome, <?php echo htmlspecialchars($user['firstname']); ?>!
    </p>
  </div>

  <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
    <template x-for="item in products" :key="item.id">
      <div class="bg-[#510495] rounded-3xl shadow-2xl shadow-[#8707f9] overflow-hidden" data-aos="zoom-in">
        <img :src="item.image || 'https://via.placeholder.com/400'" class="w-full h-60 object-cover">
        <div class="p-4">
          <h2 class="text-2xl text-[#e5d7f2] font-kingsman mb-2" x-text="item.name"></h2>
          <p class="italic text-lg text-[#e5d7f2] font-kingsman mb-8">₱<span x-text="item.price"></span></p>
          <button class="px-6 py-2 bg-black text-white rounded-2xl hover:bg-[#8707f9]"
                  @click="addToCart(item)">
            Order
          </button>
        </div>
      </div> 
    </template>
  </div>

  <div class="flex justify-center px-4 mt-16 mb-10">
    <div class="bg-[#e4c6ff] border-2 border-[#510495] rounded-3xl bg-gradient-to-r from-[#510495] via-[#e4c6ff] to-[#510495] shadow-2xl shadow-[#8707f9] p-6 w-full max-w-sm text-center">
      <h2 class="text-4xl font-kingsman mb-4 text-white">Receipt</h2>

      <ul class="mb-4 space-y-2 text-left text-white">
        <template x-for="(item, i) in cart" :key="i">
          <li class="flex justify-between border-b pb-1 text-sm font-kingsman">
            <span x-text="item.name"></span>
            <span>₱<span x-text="item.price.toFixed(2)"></span></span>
          </li>
        </template>
      </ul>

      <p class="text-2xl italic font-kingsman text-white">
        Total: ₱<span x-text="total.toFixed(2)"></span>
      </p>

      <input type="number" placeholder="Enter amount"
             class="mt-4 w-full px-4 py-2 font-kingsman text-xl border border-white rounded-2xl focus:ring-2 focus:ring-[#510495]"
             x-model="amount">

      <button class="mt-4 px-4 py-2 bg-black text-white text-large font-kingsman rounded-2xl hover:bg-[#e4c6ff] w-full"
              @click="pay()">
        Pay
      </button>
    </div>
  </div>
</section>

<script>
AOS.init();

function posApp() {
  return {
    products: [],
    cart: [],
    total: 0,
    amount: '',

    loadProducts() {
      fetch('api/products.php')
        .then(res => res.json())
        .then(data => {
          if (data.success) this.products = data.products;
        });
    },

    addToCart(item) {
      this.cart.push({ id: item.id, name: item.name, price: parseFloat(item.price), quantity: 1 });
      this.total += parseFloat(item.price);
    },

    pay() {
      const amt = parseFloat(this.amount);
      if (isNaN(amt) || amt < this.total) {
        alert("Invalid or insufficient amount");
        return;
      }
      if (this.cart.length === 0) {
        alert("No items in order");
        return;
      }

      const orderData = new FormData();
      orderData.append('products', JSON.stringify(this.cart.map(i => i.id)));
      orderData.append('quantity', JSON.stringify(Object.fromEntries(this.cart.map(i => [i.id, i.quantity]))));

      fetch('api/create_order.php', {
        method: 'POST',
        body: orderData
      })
      .then(res => res.json())
      .then(response => {
        if (response.success) {
          alert("Order received successfully! Change: ₱" + (amt - this.total).toFixed(2));
          this.cart = [];
          this.total = 0;
          this.amount = '';
        } else {
          alert("Server Error: " + response.message);
        }
      })
      .catch(err => alert("Error: " + err));
    },

    init() {
      this.loadProducts();
    }
  }
}
</script>

</body>
</html>
