<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="bootstrap/icon/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.10.1/sweetalert2.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.10.1/sweetalert2.all.min.js"></script>

    <style>
         
          *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
          }

          body{
            font-family: 'Prompt', sans-serif;
          }

          nav{
            width: 100%;
            height: 3rem;
            background-color: #000;
          }

          .nav_list{
            display: flex;
            justify-content: center;
          }

          .nav_list li{
            margin-top: 10px;
            margin-left: 50px;
            display: flex;
            background: none;
            gap: 1rem;
          }

          li a{
            text-decoration: none;
            color: #bbbbbbff;
          }

          li a:hover{
            text-decoration: none;
            color: #ffffffff;
          }

          #header{
            background-image: url(img/headerback.jpg);
            margin-top: 20rem;
            text-align: center;
          }

          #header h1{
            font-weight: 800;
          }

    </style>

</head>
<body>

     <nav class="nav navbar-nav fixed-header">
        <div class="container-fluid">
            <ul class="nav_list">
                <li align="center"><a href="index.php">หน้าแรก</a></li>
                <li align="center"><a href="#shop">สินค้า/บริการ</a></li>
                <li align="center"><a href="#reservation">จองคิว</a></li>
                <li align="center"><a href="#contact">ติดต่อ</a></li>
                <li><a href="login.php">สมัครบัญชี/เข้าสู่ระบบ</a></li>
            </ul>
        </div>
     </nav>

     <section id="header">
            <div class="text">
                <h1><strong>Reservation Website</strong></h1>
                <h2>สำหรับการจองสินค้าและบริการต่างๆ</p>
            </div>
     </section>
    
</body>
</html>