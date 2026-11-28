<?php
require('dbconnect.php');
?>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Navbar</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php">หน้าแรก</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="login.php">เข้าสู่ระบบพนักงาน</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            หน่วยงานภายใน
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <?php
            $sqldepart = "SELECT * FROM department";
            $resultdepart = mysqli_query($con, $sqldepart);
            //$count = mysqli_num_rows($result);
            while ($rowdepart = mysqli_fetch_assoc($resultdepart)) {
            ?>
              <li><a class="dropdown-item" href="#"><?php echo htmlspecialchars((string)$rowdepart["d_name"], ENT_QUOTES, 'UTF-8'); ?></a></li>
            <?php } ?>
          </ul>
        </li>
      </ul>
      <form class="d-flex">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
    </div>
  </div>
</nav>