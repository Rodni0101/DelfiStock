<?php
declare(strict_types=1);

function load_env_file(): void
{
    $file = dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env';
    if (!is_readable($file)) return;
    foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) continue;
        [$key, $value] = explode('=', $line, 2);
        $key = trim($key); $value = trim($value);
        if ($key === '' || getenv($key) !== false) continue;
        if (strlen($value) >= 2 && (($value[0] === '"' && $value[-1] === '"') || ($value[0] === "'" && $value[-1] === "'"))) $value = substr($value, 1, -1);
        putenv($key . '=' . $value);
    }
}
load_env_file();
session_name('delfistock_session');
session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_start();

const STORE_NAME = 'Tienda Los Delfines';
const STORE_CURRENCY = 'COP';

function db(): ?PDO
{
    static $pdo = false;
    if ($pdo instanceof PDO) return $pdo;
    if ($pdo === null) return null;
    $host = getenv('DELFINES_DB_HOST') ?: '127.0.0.1';
    $port = getenv('DELFINES_DB_PORT') ?: '3306';
    $name = getenv('DELFINES_DB_NAME') ?: 'DelfiStock';
    $user = getenv('DELFINES_DB_USER');
    $user = $user === false ? 'root' : $user;
    $pass = getenv('DELFINES_DB_PASS') ?: '';
    $dsn = getenv('DELFINES_DB_DSN') ?: "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";
    try {
        $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES=>false]);
    } catch (PDOException $e) {
        error_log('DelfiStock DB: '.$e->getMessage());
        $pdo = null;
    }
    return $pdo;
}

function demo_products(): array { return [
 ['id'=>1,'name'=>'Teclado mecánico Delfines','description'=>'Respuesta rápida, iluminación RGB y diseño cómodo para trabajar o jugar.','brand'=>'Delfines','sku'=>'DLF-TEC-001','price'=>159900,'stock'=>12,'category'=>'Tecnología','category_id'=>1,'image'=>'⌨️'],
 ['id'=>2,'name'=>'Audífonos Wave Pro','description'=>'Sonido envolvente, micrófono integrado y hasta 30 horas de batería.','brand'=>'Wave','sku'=>'DLF-AUD-002','price'=>89900,'stock'=>8,'category'=>'Tecnología','category_id'=>1,'image'=>'🎧'],
 ['id'=>3,'name'=>'Mochila urbana azul','description'=>'Compartimento acolchado para portátil y materiales resistentes al uso diario.','brand'=>'Delfines','sku'=>'DLF-MOC-003','price'=>124900,'stock'=>5,'category'=>'Accesorios','category_id'=>2,'image'=>'🎒'],
 ['id'=>4,'name'=>'Botella térmica océano','description'=>'Conserva tus bebidas frías o calientes durante todo el día.','brand'=>'Delfines','sku'=>'DLF-BOT-004','price'=>69900,'stock'=>0,'category'=>'Hogar','category_id'=>3,'image'=>'🧴'],
 ['id'=>5,'name'=>'Lámpara de escritorio','description'=>'Luz cálida regulable para crear un espacio de trabajo agradable.','brand'=>'Lumen','sku'=>'DLF-LAM-005','price'=>109900,'stock'=>16,'category'=>'Hogar','category_id'=>3,'image'=>'💡'],
 ['id'=>6,'name'=>'Camiseta ola clásica','description'=>'Camiseta de algodón suave con estampado inspirado en el mar.','brand'=>'Delfines','sku'=>'DLF-CAM-006','price'=>59900,'stock'=>21,'category'=>'Moda','category_id'=>4,'image'=>'👕']
]; }
function normalize_product(array $p): array { return ['id'=>(int)$p['id'],'name'=>$p['nombre']??$p['name']??'','description'=>$p['descripcion']??$p['description']??'','brand'=>$p['marca']??$p['brand']??'','sku'=>$p['sku']??'','price'=>(float)($p['precio']??$p['price']??0),'stock'=>(int)($p['stock']??0),'category'=>$p['category']??'General','category_id'=>(int)($p['categoria_id']??$p['category_id']??0),'image'=>$p['imagen']??$p['image']??'🐬']; }
function product_image_url(string $image): string { $image=trim($image);if($image===''||$image==='🐬')return '';if(preg_match('#^https?://#i',$image))return $image;return 'assets/uploads/products/'.basename($image); }
function product_matches(array $p,array $f): bool { $q=strtolower(trim((string)($f['search']??''))); $hay=strtolower(implode(' ',[$p['name'],$p['description'],$p['brand'],$p['sku']])); return (!$q||str_contains($hay,$q))&&(empty($f['category'])||$p['category_id']==(int)$f['category'])&&(($f['availability']??'')!=='available'||$p['stock']>0); }
function products(array $f=[]): array { $pdo=db(); if(!$pdo)return array_values(array_filter(demo_products(),fn($p)=>product_matches($p,$f))); try { $w=['1=1'];$a=[];if(($q=trim((string)($f['search']??'')))!==''){$w[]='(p.nombre LIKE :q OR p.descripcion LIKE :q OR p.marca LIKE :q OR p.sku LIKE :q)';$a['q']="%{$q}%";}if(!empty($f['category'])){$w[]='p.categoria_id=:category';$a['category']=(int)$f['category'];}if(($f['availability']??'')==='available')$w[]='p.stock>0';$s=$pdo->prepare('SELECT p.*,c.nombre AS category FROM productos p LEFT JOIN categorias c ON c.id=p.categoria_id WHERE '.implode(' AND ',$w).' ORDER BY p.id DESC');$s->execute($a);return array_map('normalize_product',$s->fetchAll()); } catch(PDOException $e){error_log('DelfiStock productos: '.$e->getMessage());return[];} }
function product(int $id): ?array { foreach(products() as $p)if($p['id']===$id)return$p;return null; }
function money(float $amount): string{return '$'.number_format($amount,0,',','.');}
function cart_count(): int{return array_sum(array_map('intval',$_SESSION['cart']??[]));}
function cart_items(): array{$ids=array_map('intval',array_keys($_SESSION['cart']??[]));if(!$ids)return[];$out=[];foreach(products() as $p)if(in_array($p['id'],$ids,true)){$p['quantity']=min((int)($_SESSION['cart'][$p['id']]??0),$p['stock']);if($p['quantity']>0){$p['total']=$p['price']*$p['quantity'];$out[]=$p;}}return$out;}
function categories(): array{$pdo=db();if($pdo)try{$r=$pdo->query('SELECT id,nombre AS name FROM categorias ORDER BY nombre')->fetchAll();return array_map(fn($c)=>$c+['icon'=>'◈'],$r);}catch(PDOException $e){error_log('DelfiStock categorías: '.$e->getMessage());}return[['id'=>1,'name'=>'Tecnología','icon'=>'✦'],['id'=>2,'name'=>'Accesorios','icon'=>'◈'],['id'=>3,'name'=>'Hogar','icon'=>'⌂'],['id'=>4,'name'=>'Moda','icon'=>'◌']];}
function csrf_token(): string{return $_SESSION['csrf']??=bin2hex(random_bytes(32));}
function verify_csrf(): void{if(!hash_equals((string)($_SESSION['csrf']??''),(string)($_POST['csrf']??''))){http_response_code(419);exit('Solicitud no válida.');}}
function current_user(): ?array{return $_SESSION['user']??null;}
function require_auth(): array{if(!current_user()){header('Location: login.php');exit;}return current_user();}
function is_admin(): bool{return in_array((string)(current_user()['role']??''),['admin','administrador','superadmin'],true);}
function require_admin(): array{if(!is_admin()){http_response_code(403);exit('Acceso no autorizado.');}return current_user();}
function require_superadmin(): array{if((string)(current_user()['role']??'')!=='superadmin'){http_response_code(403);exit('Se requiere permiso de superusuario.');}return current_user();}
function order_statuses(): array{return ['pendiente'=>'Pendiente','confirmado'=>'Confirmado','preparando'=>'Preparando','enviado'=>'Enviado','entregado'=>'Entregado','cancelado'=>'Cancelado'];}
function flash(string $key, ?string $value=null): ?string{if($value!==null){$_SESSION['_flash'][$key]=$value;return null;}$value=$_SESSION['_flash'][$key]??null;unset($_SESSION['_flash'][$key]);return$value;}
function e(string $v): string{return htmlspecialchars($v,ENT_QUOTES,'UTF-8');}
