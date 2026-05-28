<!doctype html>
<html  lang="ru">
<head>
  	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Главная</title>
	<link href="index.css" rel="stylesheet" type="text/css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <script src="script.js"></script>

</head>
<body>
<nav class="navbar navbar-expand-lg shadow-sm p-3 mb-5 bg-body rounded text-primary" > <!-- Начало меню -->
  <div class="container-fluid top-50" >
    <a class="navbar-brand fs-2 fw-bolder font-monospace" href="#">ремонт<span class="font-monospace navbar-brand fs-2 fw-bolder " style="color: #0d6efd;">сейчас</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Переключатель навигации">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse " id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active fs-5 " aria-current="page" href="#scrollspyHeading2">Главная</a>
        </li>
            <li><a class="nav-link active fs-5" href="#">Отзывы</a></li>
            <li><a class="nav-link active fs-5" href="#">Контакты</a></li>
      </ul>
      <form class="d-flex row gx-5" role="search">
      	<div class="container px-4">
  				<div class="row gx-5">
    					<div class="col">
        <a class=" m-2 dark fw-bold p-auto" style="text-decoration: none;" data-bs-toggle="modal" data-bs-target="#exampleModal" ><i class="bi bi-envelope-check"></i>  Записаться</a>
        <a href="tel:+79005614946" style="text-decoration: none;" class="m-2 danger fw-bold p-auto"><i class="bi bi-telephone"></i>  +79005614946</a>
         <a  href="ы"  data-bs-toggle="button" style="text-decoration: none;" class=" m-2 success fw-bold p-auto"><i class="bi bi-map"></i> Краснооктябрьская 13</a>
      </div>
    </div>
  </div>
      </form>
    </div>
  </div> <!-- Окно регистрациии!! -->
  <form method="POST" action="" class="modal fade modal-fullscreen-md-down " id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog">
	  <div class="modal-content">
		<div class="modal-header  ">
		  <h5 class="modal-title" id="exampleModalLabel">Регистрация</h5>
		</div>
		<div class="modal-body" >
		  <h5 class="dark fw-bold">Логин</h5> 
		  <input type="text" name="login" class="form-control" value="логин" required>
		  <p></p>
		  <h5 class="dark fw-bold">Пароль</h5> 
		  <input type="password" name="password" class="form-control" value="пароль" required>
		</div>
		<div class="modal-footer">
		  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
		  <button type="submit" name="myActionName" class="btn btn-primary">Войти</button>
		</div>
	  </div>
	</div>
  </form>
</nav>

<!-- Окно запи-пи-ськи!! -->
  <img src="img/main-img.webp" class="img-fluid rounded float-end m-5 mt-1"style="width: 30%;   transition-duration: .5s; ">
<form>
	<h5 class="dark fw-bold fs-1 mt-5 m-5 fw-bold" style="width: 50%;">Ремонт, обслуживание и гарантия телефонов в Калининграде!</h5> 
</form>
<form class="container-fluid mt-5 m-5" style="width: 50%;">
<div>

</div>
  <div class="mb-3">
    <label  for="exampleInputEmail1" class="form-label fs-5 fw-bold">Запись на ремонт!</label>
    <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">

    <div id="emailHelp" class="form-text">Напишите вашу почту, без ошибок, а то мы вас не найдем :(</div>
  </div>
    <div class="mb-3">
      <label  for="exampleInputEmail1" class="form-label fs-5 fw-bold">Номер телефона</label>
    <input type="tel" class="form-control" id="exampleInputEmail1" aria-describedby="telHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label fw-bold">Коротко опишите проблему</label>
    <input type="password" class="form-control" id="exampleInputPassword1">
  </div>
  <div class="mb-3 form-check">
    <input type="checkbox" class="form-check-input" id="exampleCheck1">
    <label class="form-check-label" for="exampleCheck1">Срочный ремонт</label>
  </div>
  <button type="submit" style="" class="btn btn-primary fs-4 fw-bold"> Записаться!</button>
</form>
<form id="scrollspyHeading2 ">
<div class="container-fluid mt-5 m-5 row row-cols-1 p-3 mb-5 row-cols-md-3 g-4 mx-auto" >
  <div class="col">
    <div class="card h-100 shadow-sm">
      <img src="img/about.svg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title fw-bold">Огромная клиентская база</h5>
        <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="card h-100 shadow-sm">
      <img src="img/meme.svg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title fw-bold">Отзывы и поддержка</h5>
        <p class="card-text">This card has supporting text below as a natural lead-in to additional content.</p>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="card h-100 shadow-sm">
      <img src="img/FAQs.svg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title fw-bold">Продуманные решения</h5>
        <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This card has even longer content than the first to show that equal height action.</p>
      </div>
    </div>
  </div>
</div>
</form>
 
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
