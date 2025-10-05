<?php

include('../connect.php');

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>لوحة التحكم - أدمن</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <link rel="stylesheet" href="./assets/css/style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>

  <div class="dashboard-container">
    <!-- Sidebar -->
    <aside class="sidebar">
      <h2 class="logo">لوحة التحكم</h2>
      <nav>
        <ul>
          <li><a href="http://localhost/Soutenance/index.php">الذهاب الى الموقع</a></li>
          <li><a href="./dashboard.php"> <i class='bx bxs-home'> </i>الرئيسية </a></li>
          <li><a href="./users_manip.php"> <i class='bx bxs-user'> </i>المستخدمين </a></li>
          <li><a href="categories.php"> <i class='bx bxs-category'></i>إدارة الفئات</a></li>
          <li><a href="./adm_donation.php"><i class='bx bxs-donate-heart'></i>إدارة التبرعات</a></li>
          <li><a href="./products_ntf.php"><i class='bx bxs-bell-ring' ></i>إشعارات التبرع<strong class="ntf text-danger"></strong></a></li>
          <li><a href="./confirmed.php" class="active"><i class='bx bxs-check-circle'></i>الطلبات المؤكدة</a></li>
          <li><a href="#"><i class='bx bx-log-in-circle' ></i>تسجيل الخروج</a></li>
        </ul>
      </nav>
    </aside>

    <!-- Main Content -->

    
    <main class="main-content">
      <header class="topbar mb-3">
        <h3>الطلبات المؤكدة</h3>
      </header>

      <section class="confirmed-orders  bg-white">
  <div class="container">
    
    <div class="row g-4">
      
      <section class="confirmed-section">
  <div class="search-bar">
    <input type="search" id="searchInput" placeholder="🔍 ابحث..." onkeyup="searchShowConfirmed()" class="form-control container w-50 mb-5">
  </div>

  <div class="cards-container" id="cardsContainer">
    
    <div class="device-card" id="device-card">
      <h3>كرسي متحرك</h3>
      <p><strong>المستفيد:</strong> محمد بن عمر</p>
      <p><strong>الولاية:</strong> الجزائر</p>
      <p><strong>تاريخ التأكيد:</strong> 2025-06-01</p>
    </div>

  </div>
</section>

<style>
.confirmed-section {
  padding: 40px 20px;
  background-color: #f9f9f9;
  font-family: 'Segoe UI', sans-serif;
  direction: rtl;
}

.cards-container {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
  gap: 20px;
}

.device-card {
  background: #fff;
  padding: 20px;
  border-radius: 16px;
  box-shadow: 0 6px 12px rgba(0,0,0,0.1);
  border-right: 5px solid #2C3E50;
  transition: transform 0.3s, box-shadow 0.3s;
}

.device-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}

.device-card h3 {
  margin-top: 0;
  color: #2C3E50;
}

.device-card p {
  margin: 6px 0;
  color: #555;
}
</style>

<script>
function filterCards() {
  let input = document.getElementById('searchInput').value.toLowerCase();
  let cards = document.querySelectorAll('.device-card');

  cards.forEach(card => {
    if (card.innerText.toLowerCase().includes(input)) {
      card.style.display = '';
    } else {
      card.style.display = 'none';
    }
  });
}
</script>

      
      
      
      

      <!-- يمكنك نسخ البطاقة أعلاه وتكرارها لطلبات أخرى -->

    </div>
  </div>
</section>


    </main>
  </div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<script src="./assets/js/jquery.js"></script>
<script src="./assets/js/admin_script.js"></script>
</body>
</html>

