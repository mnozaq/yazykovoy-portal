<?php
function fail($s){http_response_code(400);echo "<meta charset='utf-8'><link rel='stylesheet' href='assets/style.css'><main class='formpage'><h1>Ошибка формы</h1><p>".htmlspecialchars($s,ENT_QUOTES,"UTF-8")."</p><a class='btn' href='signup.php'>Назад</a></main>";exit;}
if($_SERVER["REQUEST_METHOD"]!=="POST"){header("Location: signup.php");exit;}
$n=trim($_POST["fullname"]??"");$p=trim($_POST["phone"]??"");$e=trim($_POST["email"]??"");$c=trim($_POST["course"]??"");
if(!preg_match('/^[А-Яа-яЁё\s-]+$/u',$n))fail("Проверьте ФИО.");
if(!preg_match('/^\+7\([0-9]{3}\)-[0-9]{3}-[0-9]{2}-[0-9]{2}$/',$p))fail("Телефон: +7(XXX)-XXX-XX-XX.");
if(!filter_var($e,FILTER_VALIDATE_EMAIL))fail("Введите корректную почту.");
if(!in_array($c,["Английский","Испанский","Немецкий","Французский"],true))fail("Выберите курс.");
if(empty($_POST["consent"]))fail("Подтвердите согласие на обработку данных.");
try{$db=new PDO("mysql:host=localhost;dbname=language_portal;charset=utf8mb4","root","",[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);$q=$db->prepare("INSERT INTO applications(fullname,phone,email,course) VALUES(?,?,?,?)");$q->execute([$n,$p,$e,$c]);}catch(PDOException $x){fail("Не подключилась база. Импортируйте database.sql и проверьте параметры подключения. ".$x->getMessage());}
?><meta charset="utf-8"><link rel="stylesheet" href="assets/style.css"><main class="formpage"><h1>Заявка отправлена!</h1><p>Спасибо, <?=htmlspecialchars($n,ENT_QUOTES,"UTF-8")?>. Менеджер свяжется с вами.</p><a class="btn" href="index.php">На главную</a></main>