<!doctype html>
<html  lang="ru">
<head>
  	 <meta charset="utf-8">
	   <meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Главная</title>
	      <link href="css/style.css" rel="stylesheet" type="text/css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
        <script src="js/script.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
        <style>
          .colorcustom { background: #1a1088; border-color: #1a1088;}
          .colorcustom:hover { background: #6f42c1; border-color: #6f42c1; }
          .textmy {color: #4243e3;}
        </style>


</head>
<body class="">
  <main>
    <nav id="nav" class="navbar sticky-top bg-body navbar-expand-lg shadow p-3 mb-5 text-primary" > <!-- Начало меню -->
      <div class="container top-50" >
        <a class="navbar-brand fs-2 fw-bolder font-monospace " href="#">ремонт<span class="font-monospace navbar-brand fs-2 fw-bolder " style="color: #4243e3">сейчас</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Переключатель навигации"><span class="navbar-toggler-icon"></span></button>
          <div class="collapse navbar-collapse " id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
              <li class="nav-item"><a class="nav-link active fs-5 " aria-current="page" href="#">Главная</a></li>
              <li><a class="nav-link active fs-5" href="#About">О нас</a></li>
              <li><a class="nav-link active fs-5" href="#contacts">Контакты</a></li>
            </ul>
            <form class="d-flex row gx-5">
      	     <div class="container px-4">
  				      <div class="row gx-5">
    					   <div class="col">
                  <a type="button" class="m-2 dark fw-bold p-auto textmy" style="text-decoration: none;" data-bs-toggle="modal" data-bs-target="#staticBackdrop" ><i class="bi bi-envelope-check"></i> Авторизация</a></a>
                    <a href="tel:+79005614946" style="text-decoration: none;" class="m-2 danger fw-bold p-auto textmy"><i class="bi bi-telephone"></i>  +79005614946</a>
                    <a  href="ы"  data-bs-toggle="button" style="text-decoration: none;" class=" m-2 success fw-bold p-auto textmy"><i class="bi bi-map"></i> Краснооктябрьская 13</a>
                  </div>
                </div>
              </div>
            </form>
          </div>
      </div> 
    </nav>  

<!-- Окно регистрациии!! -->


<!-- Модальное окно -->
<form class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
    <div class="modal-header  ">
      <h5 class="modal-title" id="exampleModalLabel">Регистрация</h5>
    </div>
    <div class="modal-body" >
      <h5 class="dark fw-weight-bold">Логин</h5> 
      <input type="text" name="login" class="form-control" value="логин" required>
      <p></p>
      <h5 class="dark fw-weight-bold">Пароль</h5> 
      <input type="password" name="password" class="form-control" value="пароль" required>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Закрыть</button>
      <button type="submit" name="myActionName" class="btn btn-primary colorcustom  ">Войти</button>
    </div>
    </div>
  </div>
  </form>

  <!-- Первая секция -->
    <section id="Reg" style="" class="">
      <div class="container mt-5 m-5 mb-5 g-4 mx-auto shadow rounded p-2 animate__animated animate__slideInDown" style="width: 80%;">
        <img src="img/main-img.webp" class="img-fluid rounded float-end m-5 mt-1"style="width: 30%;">
        <form>
	       <h5 class="dark fw-weight-bold fs-1 mt-5 m-5 fw-bold" style="width: 50%;">Ремонт, обслуживание и гарантия телефонов в Калининграде!</h5> 
        </form>
        <form class="container mt-5 m-5" style="width: 50%;">
        <div class="mb-3" >
          <label  for="inputEmail" class="form-label fs-5 fw-bold">Запись на ремонт!</label>
          <input type="email" class="form-control" placeholder="телефончик@gmail.com" id="inputEmail" aria-describedby="emailHelp">
          <div id="emailHelp" class="form-text">Напишите вашу почту, без ошибок, а то мы вас не найдем :(</div>
        </div>
        <div class="mb-3">
          <label  for="inputTel" class="form-label fs-5 fw-bold">Номер телефона</label>
          <input type="tel" class="form-control"  laceholder="+7 (999) 999-99-99" id="inputTel" aria-describedby="telHelp">
        </div>
        <div class="mb-3">
          <label for="inputProblem" class="form-label fw-bold">Коротко опишите проблему</label>
          <input type="text" class="form-control" id="inputProblem">
        </div>
        <div class="mb-3 form-check">
          <input type="checkbox" class="form-check-input" id="exampleCheck1">
          <label class="form-check-label" for="exampleCheck1">Срочный ремонт</label>
        </div>
        <button type="submit" style="" class="btn colorcustom btn-primary  shadow  fs-4 fw-bold"> Записаться</button>
        </form>
      </div>
    </section>

    <section id="About">
      <div class="container m-5 row row-cols-1 p-3 mb-5 g-4 mx-auto " style="width: 80%;" >
        <div class="container-fluid mt-5 m-5 row row-cols-1 p-3 mb-5 row-cols-md-3 g-4 mx-auto" >
          <div class="col">
            <div class="card h-100 shadow border-0 animate__animated animate__flipInX">
              <img src="img/about.svg" class="card-img-top" alt="...">
              <div class="card-body">
                <h5 class="card-title fw-bold">Выясним проблему!</h5>
                <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 shadow border-0">
              <img src="img/meme.svg" class="card-img-top" alt="...">
              <div class="card-body">
                <h5 class="card-title fw-bold">Предложим разные варианты!</h5>
                <p class="card-text">This card has supporting text below as a natural lead-in to additional content.</p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 shadow border-0">
              <img src="img/FAQs.svg" class="card-img-top" alt="...">
              <div class="card-body">
                <h5 class="card-title fw-bold">Гарантия после ремонта!</h5>
                <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This card has even longer content than the first to show that equal height action.</p>
              </div>
            </div>
          </div>
        </div>

        <div  class="card mb-3 h-100 border-0 shadow"  style="background: rgba(171, 87, 255, 0.5);">
          <div class="row g-0">
            <div class="col-md-4">
              <img src="img/about.svg" class="img-fluid rounded-start" alt="...">
            </div>
          <div class="col-md-8">
            <div class="card-body">
              <h2 class="card-title fw-bold" >Большая клиентская база</h2>
              <p class="card-text" fw-bold >Это более широкая карта с вспомогательным текстом ниже в качестве естественного перехода к дополнительному контенту. Этот контент немного длиннее.</p>
            </div>
          </div>
          </div>
        </div>



        <div class="card mb-3 h-100 border-0 shadow" style="background: rgba(25, 71, 229, 0.5)">
          <div class="row g-0">
            <div class="col-md-4">
              <img src="img/meme4.svg" class="img-fluid rounded-start" alt="...">
            </div>
            <div class="col-md-8">
              <div class="card-body">
                <h2 class="card-title fw-bold" style="color: #231F20">Отзывы и поддержка</h2>
                <p class="card-text " style="color: #231F20">Это более широкая карта с вспомогательным текстом ниже в качестве естественного перехода к дополнительному контенту. Этот контент немного длиннее.</p>
              </div>
            </div>
          </div>
        </div>

        <div class="card mb-3 h-100 border-0 shadow" style="background: rgba(106, 173, 243, 0.7);">
          <div class="row g-0">
            <div class="col-md-4">
              <img src="img/FAQs.svg" class="img-fluid rounded-start" alt="...">
            </div>
            <div class="col-md-8">
              <div class="card-body">
                <h2 class="card-title fw-bold">Продуманные решения</h2>
                <p class="card-text">Это более широкая карта с вспомогательным текстом ниже в качестве естественного перехода к дополнительному контенту. Этот контент немного длиннее.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section>
      <div class="container m-5 row row-cols-1 p-3 mb-5 g-4 mx-auto " style="width: 80%;" >
         <h5 class="dark fw-weight-bold fs-1 mt-5 m-5 fw-bold text-center wow animate__animated animate__fadeInUp" data-wow-duration="700ms" data-wow-delay="200ms">С какими брендами мы работаем?</h5> 
        <div class="container-fluid mt-5 m-5 row row-cols-1 p-3 mb-5 row-cols-md-3 g-4 mx-auto" >

          <div class="col">
            <div class="card h-80 shadow border-0">
              <img src="img/png/1.png" class="card-img-top rounded mx-auto d-block" style="height: 60%; width: 60%;" alt="apple">
              <div class="card-body">
                <h5 class="card-title fw-bold text-center">Apple</h5>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-80 shadow border-0">
              <img src="img/png/xiaomi.png" class="card-img-top rounded mx-auto d-block" style="height: 60%; width: 60%;" alt="...">
              <div class="card-body">
                <h5 class="card-title fw-bold text-center">Xiaomi</h5>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-80 shadow border-0">
              <img src="img/png/samsung.png" class="card-img-top rounded mx-auto d-block" style="height: 60%; width: 60%;" alt="..." alt="...">
              <div class="card-body">
                <h5 class="card-title fw-bold text-center">Samsung</h5>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-80 shadow border-0">
              <img src="img/png/onepluspp.png" class="card-img-top rounded mx-auto d-block" style="height: 60%; width: 60%;" alt="..." alt="...">
              <div class="card-body">
                <h5 class="card-title fw-bold text-center">One Plus</h5>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-80 shadow border-0">
              <img src="img/png/meizu.jpg" class="card-img-top rounded mx-auto d-block" style="height: 60%; width: 60%;" alt="..." alt="...">
              <div class="card-body">
                <h5 class="card-title fw-bold text-center">HTC</h5>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-80 shadow border-0">
              <img src="img/png/huawei.png" class="card-img-top rounded mx-auto d-block" style="height: 60%; width: 60%;" alt="..." alt="...">
              <div class="card-body">
                <h5 class="card-title fw-bold text-center">Huawei</h5>
              </div>
            </div>
          </div>
        </div>
    </section>  
    <section id="contacts">
      <h5 class="dark fw-weight-bold fs-1 mt-5 m-5 fw-bold text-center wow animate__animated animate__fadeInUp" data-wow-duration="700ms" data-wow-delay="200ms">Как нас найти?</h5> 
<div style="position:relative;overflow:hidden;text-align: center;"><a href="https://yandex.ru/maps/22/kaliningrad/?utm_medium=mapframe&utm_source=maps" style="color:#eee;font-size:12px;position:absolute;top:0px;">Калининград</a><a href="https://yandex.ru/maps/22/kaliningrad/house/krasnooktyabrskaya_ulitsa_13/ZkkYcwdpSUIAQFtufXtxc39kZA==/?ll=20.509172%2C54.702219&utm_medium=mapframe&utm_source=maps&z=18" style="color:#eee;font-size:12px;position:absolute;top:14px;">Краснооктябрьская улица, 13 — Яндекс Карты</a><iframe src="https://yandex.ru/map-widget/v1/-/CCUbrGrd2C" width="560" height="400" frameborder="1" allowfullscreen="true" style="position:relative;"></iframe></div>
    </section>
    <!-- Footer -->  
<hr class="shadow">
<footer class="text-center text-white">
  <div class="container pt-4">
    <section class="mb-4">
      <a
        class="btn btn-link btn-floating btn-lg text-dark m-1"
        href="https://vk.com/lintemian"
        role="button"
        data-mdb-ripple-color="dark"
        ><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M12 2c5.514 0 10 4.486 10 10s-4.486 10-10 10-10-4.486-10-10 4.486-10 10-10zm0-2c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm.581 15.997c.304 0 .429-.204.425-.458-.016-.958.356-1.474 1.03-.802.744.744.896 1.26 1.801 1.26h1.601c.403 0 .562-.13.562-.334 0-.432-.711-1.194-1.312-1.752-.844-.783-.882-.802-.156-1.744.9-1.169 2.079-2.667 1.037-2.667h-1.991c-.387 0-.414.217-.551.542-.498 1.173-1.443 2.693-1.803 2.461-.377-.243-.204-1.203-.175-2.63.008-.377.006-.636-.571-.77-.314-.073-.621-.103-.903-.103-1.137 0-1.922.477-1.477.56.785.146.711 1.846.527 2.58-.319 1.278-1.518-1.012-2.018-2.152-.12-.275-.155-.488-.586-.488h-1.627c-.247 0-.394.08-.394.258 0 .301 1.479 3.36 2.892 4.885 1.379 1.487 2.742 1.354 3.689 1.354z"/></svg>
      </a>
      
    </section>
  </div>
  <div class="text-center text-dark p-3">
    © 2022 Copyright
    <h5 class="text-primary textmy" href="#">Mой сайтик</h5>
  </div>
  <!-- Copyright -->
</footer>

</body>
</html>

<?

 $host = 'localhost';
 $user = 'root';
 $pass = '';
 $name = 'blog';

 
 $link = mysqli_connect($host, $user, $pass, $name);
 mysqli_query($link, "SET NAMES 'utf8'");

if (isset($_POST['myActionName']) and (!empty($_POST['password'])) and !empty($_POST['login'])) {
	
	$login = $_POST['login'];
	$password = $_POST['password'];

	$query = "SELECT * FROM User WHERE login= '$login' AND password='$password'";
	$result = mysqli_query($link, $query);
	$user = mysqli_fetch_assoc($result);

	if (!empty($user)) {
		session_start();
			header('Location: index2.php');
	} else {
		echo "Иди в жопу";
	}
 }	
 


?>
