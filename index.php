<!doctype html>
<html  lang="ru">
<head>
  	 <meta charset="utf-8">
	   <meta name="viewport" content="width=device-width, initial-scale=1">

     <meta name="description" content="Веб-приложения для компании по ремонту смартфонов. Выполнено студентом как практическое задание."/>
     
	   <title>Ремонт смартфонов</title>
	      <link href="css/style.css" rel="stylesheet" type="text/css">
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>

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
    <nav id="nav" class="navbar sticky-top bg-body navbar-expand-lg shadow-sm p-3 mb-5 text-primary" > <!-- Начало меню -->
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
<form method="POST" action="" class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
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
<section>
      <div class="container  mb-3 g-4 mx-auto mt-2 shadow rounded p-2 animate__animated animate__slideInDown" style="width: 90%;">
          <img src="img/main-img.webp" class="img-fluid rounded float-end m-5 mt-1"style="max-width: 20%;">
  <h1 class="dark fw-weight-bold fs-1 mt-3 m-5 fw-bold">Ремонт, обслуживание и гарантия телефонов в Калининграде!</h1> 

  <p class="text-left mt-3 m-5 fw-light">Сломался телефон? Звоните! Ремонт за 1 час!
Диагностика всегда бесплатно. Бесплатная парковка.
Гарантия на работу и запчасти. Любые способы оплаты.</p>

</section>
  <!-- Первая секция -->
    <section id="Reg" style="" class="">
      <div class="container  mb-3 g-4 mx-auto mt-2 shadow rounded p-2 animate__animated animate__slideInDown" style="width: 60%;">
<h1 class="dark fw-weight-bold fs-1 mt-3 m-5 fw-bold">Запись на ремонт</h1> 
        <form  method="POST" action=""class="container mt-5 m-5">
        <div class="mb-3" >
          <label  for="inputEmail" class="form-label fs-5 fw-bold">Электронная почта</label>
          <input style="width: 90%;" type="email" name="mail" required class="form-control" placeholder="телефончик@gmail.com" id="inputEmail" aria-describedby="emailHelp">
        </div>
        <div class="mb-3">
          <label  for="inputTel" class="form-label fs-5 fw-bold">Номер телефона</label>
          <input style="width: 90%;" type="tel" name="num" required class="form-control" laceholder="+7 (999) 999-99-99" id="inputTel" aria-describedby="telHelp">
        </div>
        <div class="mb-3">
          <label for="inputProblem"  class="form-label fs-5 fw-bold">Коротко опишите проблему</label>
          <input style="width: 90%;" type="text" name="about" required class="form-control" data-id="report" id="inputProblem">
        </div>
        <button type="submit"  class="btn colorcustom btn-primary  shadow  fs-4 fw-bold"> Записаться</button>
        </form>
      </div>
    </section>
    <section>
      <div class="container  mb-3 g-4 mx-auto mt-2 shadow rounded p-2 animate__animated animate__slideInDown" style="width: 90%;">
      <table class="table">
  <tbody>
      <thead class="thead-dark">
    <tr>
      <th scope="col">Наименование услуги</th>
      <th scope="col">Стоимость</th>
      <th scope="col">Время</th>
      <th scope="col">Гарантия</th>
    </tr>
  </thead>
    <tr>
      <td>⏰Срочная диагностика</td>
      <td>0 руб.</td>
      <td>от 5 мин.</td>
      <td></td>
    </tr>
    <tr>
      <td>📱Замена стекла без дисплея</td>
      <td>от 2500 руб.</td>
      <td>2 часа</td>
      <td>3 мес.</td>
    </tr>
    <tr>
      <td>📱Замена стекла с дисплеем</td>
      <td>1500 руб.</td>
      <td>1 час</td>
      <td>3 мес.</td>
    </tr>
    <tr>
      <td>📱Замена задней крышки</td>
      <td>1300 руб.</td>
      <td>30 мин.</td>
      <td>3 мес.</td>
    </tr>
    <tr>
      <td>🔋Замена аккумулятора</td>
      <td>1300 руб.</td>
      <td>30 мин.</td>
      <td>3 мес.</td>
    </tr>
    <tr>
      <td>🔈Чистка динамиков, микрофонов</td>
      <td>1500 руб.</td>
      <td>30 мин.</td>
      <td></td>
    </tr>
        <tr>
      <td>📞Не нашли свою неисправность</td>
      <td>звоните</td>
    </tr>
  </tbody>
</table>
</div>
    </section>
    <section id="About">
      <h5 class="dark fw-weight-bold fs-1 mt-5 fw-bold text-center wow animate__animated animate__fadeInUp" data-wow-duration="700ms" data-wow-delay="200ms">Почему клиенты выбирают нас</h5> 
      <div class="container row row-cols-1 p-3 mb-5 g-4 mx-auto " style="width: 90%;" >
        <div class="container-fluid mt-5 m-5 row row-cols-1 p-3 mb-5 row-cols-md-3 g-4 mx-auto" >
          <div class="col">
            <div class="card h-100 shadow border-0 animate__animated animate__flipInX">
              <img src="img/about.svg" class="card-img-top" alt="немного про нас">
              <div class="card-body">
                <h5 class="card-title fw-bold text-center">Выясним проблему!</h5>
                <p class="card-text text-center">Бесплатная диагностика оборудования</p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 shadow border-0">
              <img src="img/meme.svg" class="card-img-top" alt="о наших специалистов">
              <div class="card-body"> 
                <h5 class="card-title fw-bold text-center">Отличные специалисты!</h5>
                <p class="card-text text-center">У нас работают вежливые и опытные мастера</p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 shadow border-0">
              <img src="img/FAQs.svg" class="card-img-top" alt="гарантия">
              <div class="card-body">
                <h5 class="card-title fw-bold text-center">Гарантия после ремонта!</h5>
                <p class="card-text text-center">Вы получаете бесплатную гарантию от 3 месяцев</p>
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
              <p class="card-text" fw-bold >Нам доверяют большое количество клиентов!</p>
                <li class="list-group-item">Предоставляем бесплатную и срочную диагностику телефонов </li>
                <li class="list-group-item">Выполняем ремонт в вашем присутствии или в день обращения;</li>
 <li class="list-group-item">Даем гарантию на все виды работ и запчасти;</li>
 <li class="list-group-item">Предлагаем удобные способы оплаты: от наличных до рассрочки в банке;</li>
 <li class="list-group-item">Есть курьерская служба доставки техники в сервисный центр и обратно;</li>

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
                <h2 class="card-title fw-bold">Продуманный ремонт</h2>
                <p class="card-text">Наши мастера сделают всё, чтобы в случае чего не испортить ваши телефоны!</p>
                                <li class="list-group-item">Модульный ремонт: восстановление после механических повреждений;</li>
                <li class="list-group-item">Компонентный ремонт: восстановление после попадания жидкости;</li>
 <li class="list-group-item">Последствия не квалифицированного ремонта и многое другое;</li>
 <li class="list-group-item">Ремонт любой сложности.</li>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section>
      <div class="container m-5 row row-cols-1 p-3 mb-5 g-4 mx-auto " style="width: 90%;" >
         <h5 class="dark fw-weight-bold fs-1  fw-bold text-center wow animate__animated animate__fadeInUp" data-wow-duration="700ms" data-wow-delay="200ms">С какими брендами мы работаем?</h5> 
        <div class="container-fluid mt-5 m-5 row row-cols-1 p-3 mb-5 row-cols-md-3 g-4 mx-auto" >

          <div class="col">
            <div class="card h-80 shadow border-0">
              <img src="img/png/1.png" class="card-img-top rounded mx-auto d-block" data-bs-toggle="modal" data-bs-target="#exampleModa2" style="height: 60%; width: 60%;" alt="apple">
              <div class="card-body">
                <h5 class="card-title fw-bold text-center">Apple</h5>
              </div>
            </div>
          </div>

          <div class="modal fade" id="exampleModa2" tabindex="-1" aria-labelledby="exampleModalLabel2" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="exampleModalLabel2">Ремонт Apple iPhone</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                  </div>
                <div class="modal-body">
                  <p >К сожалению, смартфоны iPhone, как и другие девайсы компании Apple, со временем могут терять свои изначальные технические характеристики и требуется ремонт Apple в Калининграде. Слегка заторможенная реакция на команды, потертости на экране и корпусе, низкая емкость аккумулятора и прочее. Мастера нашей компании в кратчайшие сроки по вполне приемлемой цене произведут ремонт айфона и вернут вашему гаджету былую «молодость».</p>
                  <p class="textmy fw-bold">Примеры услуг для владельцев Iphone</p>
                  <ul>
                  <li class=""><a >Замена разбитого стекла у смартфона iPhone 8</a></li>
                  <li class=""><a>Профессиональная пайка микросхем iPhone 9</a></li>
                  <li class=""><a>Замена битого стекла у черного iPhone 11</a></li>
                  <li class=""><a>Замена стекла и поляризации у белого iPhone 10</a></li>
                  <li class=""><a>Apple iPhone 6S Plus. Замена разбитого стекла</a></li>
                  </ul>
                </div>
                </div>
            </div>
          </div>

          <div class="col">
            <div class="card h-80 shadow border-0">
              <img src="img/png/xiaomi.png" class="card-img-top rounded mx-auto d-block" data-bs-toggle="modal" data-bs-target="#exampleModal1" style="height: 60%; width: 60%;" alt="...">
              <div class="card-body">
                <h5 class="card-title fw-bold text-center">Xiaomi</h5>
              </div>
            </div>
          </div>

    <div class="modal fade" id="exampleModal1" tabindex="-1" aria-labelledby="exampleModalLabel1" aria-hidden="true">
      <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="exampleModalLabel1">Ремонт Xiaomi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                  </div>
                <div class="modal-body">
                  <p>Практически через год после своего основания производитель выпускает первый мобильный телефон, оснащенный операционной системой. Модель MI-One работает под управлением Android OS, в продажу поставляется с интегрированной программной оболочкой MIUI, которая объединила в себе основные компоненты стилей AppleiOS и Samsung TouchWiz. Для любителей упрощенных версий компания позаботилась о выпуске так называемой «чистой» модели, основанной на пустом Андроиде.</p>
                  <p class="textmy fw-bold">Частые проблемы с телефонами Xiaomi</p>
                  <ul>
                  <li><a>Программные сбои</a></li>
                  <li><a>Замена стекла для всех моделей Redmi, Note</a></li>
                  <li><a>Устранение дефектов стекла</a></li>
                  <li><a>Ремонт процессора</a></li>
                  <li><a>Замена аккумулятора для всех моделей Redmi, Note</a></li>
                  </ul>
                </div>
                </div>
            </div>
    </div>


          <div class="col">
            <div class="card h-80 shadow border-0">
              <img src="img/png/samsung.png" class="card-img-top rounded mx-auto d-block" data-bs-toggle="modal" data-bs-target="#exampleModal3" style="height: 60%; width: 60%;" alt="..." alt="...">
              <div class="card-body">
                <h5 class="card-title fw-bold text-center">Samsung</h5>
              </div>
            </div>
          </div>

<div class="modal fade" id="exampleModal3" tabindex="-1" aria-labelledby="exampleModalLabel3" aria-hidden="true">
      <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="exampleModalLabel3">Ремонт Samsung</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                  </div>
                <div class="modal-body">
                  <p>Продукция компании Samsung на сегодняшний день занимает лидирующие позиции во многих отраслях электроники, включая мобильные девайсы. Это имя сегодня у многих ассоциируется с качеством и надежностью. Тем не менее, даже эта продукция иногда может выходить из строя. В большинстве случаев смартфоны теряют свою работоспособность по вине самого пользователя, однако, бывают случаи, не зависящие от владельца девайса.</p>
                  <p class="textmy fw-bold">Частые проблемы с телефонами Samsung</p>
                  <ul>
                  <li><a>Попадание влаги</a></li>
                  <li><a>Неполадки с экранным модулем</a></li>
                  <li><a>Не работают кнопки</a></li>
                  <li><a>Неисправности динамика или микрофона</a></li>
                  <li><a>Проблемы с АКБ</a></li>
                  </ul>
                </div>
                </div>
            </div>
    </div>


          <div class="col">
            <div class="card h-80 shadow border-0">
              <img src="img/png/onepluspp.png" class="card-img-top rounded mx-auto d-block" data-bs-toggle="modal" data-bs-target="#exampleModal4" style="height: 60%; width: 60%;" alt="..." alt="...">
              <div class="card-body">
                <h5 class="card-title fw-bold text-center">One Plus</h5>
              </div>
            </div>
          </div>

          <div class="modal fade" id="exampleModal4" tabindex="-1" aria-labelledby="exampleModalLabel4" aria-hidden="true">
      <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="exampleModalLabel4">Ремонт One Plus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                  </div>
                <div class="modal-body">
                  <p>Практически через год после своего основания производитель выпускает первый мобильный телефон, оснащенный операционной системой. Модель MI-One работает под управлением Android OS, в продажу поставляется с интегрированной программной оболочкой MIUI, которая объединила в себе основные компоненты стилей AppleiOS и Samsung TouchWiz. Для любителей упрощенных версий компания позаботилась о выпуске так называемой «чистой» модели, основанной на пустом Андроиде.</p>
                  <p class="textmy fw-bold">Частые проблемы с телефонами One Plus</p>
                  <ul>
                  <li><a>Программные сбои</a></li>
                  <li><a>Замена стекла для всех моделей Plus</a></li>
                  <li><a>Устранение дефектов стекла</a></li>
                  <li><a>Ремонт процессора</a></li>
                  <li><a>Замена аккумулятора для всех моделей Plus</a></li>
                  </ul>
                </div>
                </div>
            </div>
    </div>

          <div class="col">
            <div class="card h-80 shadow border-0">
              <img src="img/png/meizu.jpg" class="card-img-top rounded mx-auto d-block" data-bs-toggle="modal" data-bs-target="#exampleModal5" style="height: 60%; width: 60%;" alt="..." alt="...">
              <div class="card-body">
                <h5 class="card-title fw-bold text-center">Meizu</h5>
              </div>
            </div>
          </div>

          <div class="modal fade" id="exampleModal5" tabindex="-1" aria-labelledby="exampleModalLabel5" aria-hidden="true">
      <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="exampleModalLabel5">Ремонт Meizu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                  </div>
                <div class="modal-body">
                  <p>Свою невероятную популярность в мире современных мобильных устройств смартфоны Meizu обрели, благодаря очевидному сходству с моделями iPhone. В своем стремлении создать более доступный аналог престижного и дорогого девайса китайские разработчики представили миру вполне достойный внимания продукт. Конечно, по целому ряду параметров китайский смартфон уступает своему именитому прототипу.</p>
                  <p class="textmy fw-bold">Возможные проблемы Meizu </p>
                  <ul>
                  <li><a>Всевозможные проблемы с дисплеем</a></li>
                  <li><a>Сбой ПО</a></li>
                  <li><a>Выход из строя разъемов</a></li>
                  <li><a>Проблемы работы процессора</a></li>
                  <li><a>Слабый АКБ</a></li>
                  </ul>
                </div>
                </div>
            </div>
    </div>

          <div class="col">
            <div class="card h-80 shadow border-0">
              <img src="img/png/huawei.png" class="card-img-top rounded mx-auto d-block" data-bs-toggle="modal" data-bs-target="#exampleModal6" style="height: 60%; width: 60%;" alt="..." alt="...">
              <div class="card-body">
                <h5 class="card-title fw-bold text-center">Huawei</h5>
              </div>
            </div>
          </div>
        </div>

                  <div class="modal fade" id="exampleModal6" tabindex="-1" aria-labelledby="exampleModalLabel6" aria-hidden="true">
      <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="exampleModalLabel6">Ремонт Huawei</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                  </div>
                <div class="modal-body">
                  <p>Как и любые современные средства связи, мобильные телефоны Huawei имеют свои сильные и слабые стороны. Важным недостатком таких устройств являются хрупкие компоненты, часто выходящие из строя и требующие дорогостоящего ремонта. Как отмечают специалисты нашего сервисного центра, чаще всего владельцы устройств марки Huawei жалуются на неполадки, связанные с экранами своих девайсов.</p>
                  <p class="textmy fw-bold">Частые услуги для телефонов Huawei </p>
                  <ul>
                  <li><a>Замена тачскрина</a></li>
                  <li><a>Замена экрана, дисплея</a></li>
                  <li><a>Замена динамиков и микрофона</a></li>
                  <li><a>Замена разъема зарядки, USB</a></li>
                  <li><a>Слабый АКБ</a></li>
                  </ul>
                </div>
                </div>
            </div>
    </div>

    </section>       
    <section id="Uslugi" >
        <h5 class="dark fw-weight-bold fs-1 mt-5 m-5 fw-bold text-center wow animate__animated animate__fadeInUp" data-wow-duration="700ms" data-wow-delay="200ms">Быстрые услуги по ремонту</h5> 
        <div class="list-group container text-center shadow-sm" style="width: 50%;">
        <a href="#" ><button type="button" data-action="report" class="border-0 fw-bold fs-5 textmy" style="background: white;" data-repeat="Диагностика, Ремонт, Замена экрана, Замена АКБ"></button></a>

        </div>
      </section>
    <section id="contacts">
      <h5 class="dark fw-weight-bold fs-1 mt-5 m-5 fw-bold text-center wow animate__animated animate__fadeInUp" data-wow-duration="700ms" data-wow-delay="200ms">Как нас найти?</h5> 
    <div style="position:relative;overflow:hidden;text-align: center;"><a href="https://yandex.ru/maps/22/kaliningrad/?utm_medium=mapframe&utm_source=maps" style="color:#eee;font-size:12px;position:absolute;top:0px;">Калининград</a><a href="https://yandex.ru/maps/22/kaliningrad/house/krasnooktyabrskaya_ulitsa_13/ZkkYcwdpSUIAQFtufXtxc39kZA==/?ll=20.509172%2C54.702219&utm_medium=mapframe&utm_source=maps&z=18" style="color:#eee;font-size:12px;position:absolute;top:14px;">Краснооктябрьская улица, 13 — Яндекс Карты</a><iframe src="https://yandex.ru/map-widget/v1/-/CCUbrGrd2C" width="560" height="400" frameborder="1" allowfullscreen="true" style="position:relative;"></iframe></div>
    </section>
    <!-- Footer -->  
<hr class="shadow">

<footer class="text-center text-white footer">
  <div class="container pt-4">
  </div>
  <div class="text-center text-dark p-3">
    <a style="--bs-link-opacity: .5" href="vk.com/lintemian">ВКонтакте</a>
    <a style="--bs-link-opacity: .5" href="">Telegram</a>
    <a style="--bs-link-opacity: .5" href="">Youtube</a>
    <p>🗺️ Краснооктябрьская 13</p>
    <p>📞 +7 900 561 49 46</p>
    © 2023 Copyright
    <h5 class=" textmy" href="#">Ремонт Сейчас 2023</h5>
  </div>
  <!-- Copyright -->
</footer>


<script>
  ;(function(){
  'use strict';

  var insertAfter = function (elem, refElem) {
    var parent = refElem.parentNode;
    var next = refElem.nextSibling;
    if (next) {
      return parent.insertBefore(elem, next);
    } else {
      return parent.appendChild(elem);
    }
  }; 

  var repeats = document.querySelectorAll('[data-repeat]');

  var inputs = document.querySelectorAll('[data-id]');
  
  repeats.forEach(function(wanted){
    var itemList = wanted.dataset.repeat.split(',');
    itemList.forEach(function(value) {
      var cloneElem = wanted.cloneNode();
      cloneElem.addEventListener('click', function(){
        inputs.forEach(function(input){
          if (input.dataset.id === wanted.dataset.action) {
            input.value += input.value ? ', ' + value : value;
          }
        });
      });
      cloneElem.innerText = value;
      insertAfter(cloneElem, wanted);
    });
    wanted.remove();
  });
})();
</script>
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
			header('Location: index.php');
      echo "Всё верно, всё работает:)";
	} else {
		echo "Пин-код неправльный";
	}
 }	
 

$host = 'localhost';
 $user = 'root';
 $pass = '';
 $name = 'custumers';

 
 $link = mysqli_connect($host, $user, $pass, $name);
 mysqli_query($link, "SET NAMES 'utf8'");
  if (!empty($_POST)) {

  $mail = $_POST['mail'];
  $num = $_POST['num'];
  $about = $_POST['about'];
  $query = "INSERT INTO Zakaz SET mail='$mail', num='$num', about='$about'";
  mysqli_query($link, $query) or die(mysqli_error($link)); }
?>