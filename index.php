<?php
// ЛР7. Основы PHP. Сичкар Савелий Александрович, ИВТ-6.
function h($v){return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function power($val,$pow){
 if($pow===0)return 1;
 if($pow<0)return 1/power($val,-$pow);
 $half=power($val,intdiv($pow,2));
 return $half*$half*($pow%2?$val:1);
}
function word($n,$forms){
 $r=$n%10;
 return $forms[($n%100>=11 && $n%100<=14)?2:($r===1?0:($r>=2 && $r<=4?1:2))];
}
function clockText(){
 $t=time();$h=(int)date('G',$t);$m=(int)date('i',$t);
 return $h.' '.word($h,['час','часа','часов']).' '.$m.' '.word($m,['минута','минуты','минут']);
}
function translit($s){return strtr($s,['а'=>'a','б'=>'b','в'=>'v','г'=>'g','д'=>'d','е'=>'e','ё'=>'yo','ж'=>'zh','з'=>'z','и'=>'i','й'=>'y','к'=>'k','л'=>'l','м'=>'m','н'=>'n','о'=>'o','п'=>'p','р'=>'r','с'=>'s','т'=>'t','у'=>'u','ф'=>'f','х'=>'kh','ц'=>'ts','ч'=>'ch','ш'=>'sh','щ'=>'shch','ъ'=>'','ы'=>'y','ь'=>'','э'=>'e','ю'=>'yu','я'=>'ya','А'=>'A','Б'=>'B','В'=>'V','Г'=>'G','Д'=>'D','Е'=>'E','Ё'=>'Yo','Ж'=>'Zh','З'=>'Z','И'=>'I','Й'=>'Y','К'=>'K','Л'=>'L','М'=>'M','Н'=>'N','О'=>'O','П'=>'P','Р'=>'R','С'=>'S','Т'=>'T','У'=>'U','Ф'=>'F','Х'=>'Kh','Ц'=>'Ts','Ч'=>'Ch','Ш'=>'Sh','Щ'=>'Shch','Ъ'=>'','Ы'=>'Y','Ь'=>'','Э'=>'E','Ю'=>'Yu','Я'=>'Ya']);}
function slug($s){return str_replace(' ','_',translit($s));}
$regions=['Московская область'=>['Клин','Коломна','Подольск'],'Ленинградская область'=>['Выборг','Кингисепп','Всеволожск'],'Рязанская область'=>['Рязань','Касимов','Скопин']];
function cities($filter){
 global $regions;
 foreach($regions as $name=>$row){
  if($filter)$row=array_filter($row,fn($city)=>str_starts_with($city,'К'));
  echo '<p>'.$name.': '.implode(', ',$row).'</p>';
 }
}
$a=$_POST['a']??12;$b=$_POST['b']??3;$op=$_POST['op']??'+';
$x=$_POST['x']??2;$n=$_POST['n']??8;
$line=$_POST['line']??'Карта города';
$message='';
if(isset($_FILES['upload'])){
 $f=$_FILES['upload'];$message='Выберите TXT, JPG или PNG до 2 МБ.';
 if(!$f['error'] && $f['size']<=2097152){
  $file=$f['tmp_name'];$ext=strtolower(pathinfo($f['name'],PATHINFO_EXTENSION));
  $valid=$ext==='txt'?preg_match('//u',file_get_contents($file)):in_array($ext,['jpg','jpeg','png']) && in_array((@getimagesize($file))[2]??0,[2,3]);
  if($valid){
   $dir=sys_get_temp_dir().'/web7-files';
   if(!is_dir($dir))mkdir($dir,0700);
   $message=move_uploaded_file($file,$dir.'/'.bin2hex(random_bytes(12)).'.dat')?'Загружен файл '.basename($f['name']):'Ошибка сохранения';
  }
 }
}
?>
<!doctype html>
<!-- ЛР7. Основы PHP. Сичкар Савелий Александрович, ИВТ-6 -->
<html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Основы PHP</title>
<link rel="stylesheet" href="style.css"></head>
<body><header><nav>WEB / 07 · Серверные сценарии</nav></header><main><h1>Основы PHP</h1><div class="grid">
<section id="power"><h2>1. Степень</h2><form method="post" action="#power"><label>Число <input type="number" step="any" name="x" required value="<?=h($x)?>"></label><label>Степень <input type="number" name="n" min="-100" max="100" required value="<?=h($n)?>"></label><button>Вычислить</button></form>
<output><?php try{if(!is_numeric($x)||filter_var($n,FILTER_VALIDATE_INT)===false||abs($n)>100)throw new Exception();$v=power((float)$x,(int)$n);echo is_finite($v)?$v:'Переполнение';}catch(Throwable $e){echo 'Недопустимые аргументы';}?></output></section>
<section><h2>2. Текущее время</h2><?=clockText()?> (МСК)</section>
<section><h2>3. Кратные трём</h2><?php $i=0;while($i<=100){if($i%3===0)echo $i.' ';$i++;}?></section>
<section><h2>4. Чётность</h2><?php $i=0;do{echo $i.' - '.($i===0?'это ноль':($i%2?'нечётное число':'чётное число')).'<br>';$i++;}while($i<=10);?></section>
<section><h2>5. Цикл без тела</h2><?php for($i=0;$i<10;print($i++.' ')){} ?></section>
<section><h2>6. Области и города</h2><?php cities(false);?></section>
<section><h2>7. Города на «К»</h2><?php cities(true);?></section>
<section id="latin"><h2>8. Транслитерация</h2><form method="post" action="#latin"><input aria-label="Текст" required name="line" value="<?=h($line)?>"><button>Преобразовать</button></form><output><?=h(translit($line))?></output></section>
<section><h2>9. Замена пробелов</h2><?=h(slug($line))?></section>
<section id="calc"><h2>10. Калькулятор</h2><form method="post" action="#calc"><input aria-label="Первое число" required type="number" step="any" name="a" value="<?=h($a)?>"><input aria-label="Второе число" required type="number" step="any" name="b" value="<?=h($b)?>">
<?php foreach(['+','-','*','/'] as $s)echo '<button name="op" value="'.$s.'">'.$s.'</button>';?></form>
<output><?php if(is_numeric($a)&&is_numeric($b))echo h("$a $op $b = ").match($op){'+'=>$a+$b,'-'=>$a-$b,'*'=>$a*$b,'/'=>$b==0?'Деление на ноль невозможно':$a/$b,default=>'Ошибка'};?></output></section>
<section id="file"><h2>11. Загрузка файла</h2><form method="post" enctype="multipart/form-data" action="#file"><label>TXT, JPG или PNG до 2 МБ<input type="file" name="upload" accept=".txt,.png,.jpg,.jpeg" required></label><button>Загрузить</button></form><output><?=h($message)?></output></section></div></main></body></html>