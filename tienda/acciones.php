<?php
require 'config/app.php';
verify_csrf();
$action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';

if ($action === 'add') {
    $id = is_scalar($_POST['id'] ?? null) ? (int)$_POST['id'] : 0;
    $qty = max(1, is_scalar($_POST['quantity'] ?? null) ? (int)$_POST['quantity'] : 1);
    $p = product($id);
    if ($p && $p['stock'] > 0) $_SESSION['cart'][$p['id']] = min($p['stock'], ($_SESSION['cart'][$p['id']] ?? 0) + $qty);
} elseif ($action === 'update') {
    $quantities = is_array($_POST['quantity'] ?? null) ? $_POST['quantity'] : [];
    foreach ($quantities as $id=>$qty) {
        $id=(int)$id; $p=product($id); $qty=is_scalar($qty)?(int)$qty:0;
        if($p && $qty>0) $_SESSION['cart'][$p['id']]=min($p['stock'],$qty); else unset($_SESSION['cart'][$id]);
    }
} elseif ($action === 'remove') {
    $id=is_scalar($_POST['id']??null)?(int)$_POST['id']:0; unset($_SESSION['cart'][$id]);
} elseif ($action === 'clear') {
    $_SESSION['cart']=[];
} elseif ($action === 'place_order') {
    $user=require_auth(); $address=trim((string)($_POST['address']??'')); $city=trim((string)($_POST['city']??'')); $phone=trim((string)($_POST['phone']??'')); $payment=(string)($_POST['payment']??'');
    if($address===''||$city===''||$phone===''||!in_array($payment,['contra_entrega','transferencia'],true)){flash('checkout_error','Completa todos los datos de entrega y selecciona un método de pago.');header('Location: checkout.php');exit;}
    $pdo=db();
    try {
        if(!$pdo) throw new RuntimeException('Base de datos no disponible.');
        $pdo->beginTransaction(); $lines=[]; $subtotal=0.0;
        foreach($_SESSION['cart']??[] as $id=>$qty){$id=(int)$id;$qty=(int)$qty;if($id<1||$qty<1)continue;$s=$pdo->prepare('SELECT id,nombre,sku,precio,stock FROM productos WHERE id=:id FOR UPDATE');$s->execute(['id'=>$id]);$row=$s->fetch();if(!$row||(int)$row['stock']<$qty)throw new RuntimeException('El stock cambió. Revisa tu carrito e inténtalo de nuevo.');$total=(float)$row['precio']*$qty;$subtotal+=$total;$lines[]=['row'=>$row,'quantity'=>$qty,'total'=>$total];}
        if(!$lines)throw new RuntimeException('Tu carrito está vacío.');
        $number='DLF-'.date('YmdHis').'-'.random_int(100,999);$s=$pdo->prepare('INSERT INTO pedidos (numero,usuario_id,metodo_pago,subtotal,envio,total,direccion,ciudad,telefono) VALUES (:number,:user,:payment,:subtotal,0,:total,:address,:city,:phone)');$s->execute(['number'=>$number,'user'=>$user['id'],'payment'=>$payment,'subtotal'=>$subtotal,'total'=>$subtotal,'address'=>$address,'city'=>$city,'phone'=>$phone]);$orderId=(int)$pdo->lastInsertId();
        $item=$pdo->prepare('INSERT INTO pedido_items (pedido_id,producto_id,nombre_producto,sku,precio_unitario,cantidad,total) VALUES (:order,:product,:name,:sku,:price,:quantity,:total)');$stock=$pdo->prepare('UPDATE productos SET stock=stock-:quantity WHERE id=:id AND stock>=:quantity');$move=$pdo->prepare('INSERT INTO movimientos_inventario (producto_id,usuario_id,tipo,cantidad,motivo) VALUES (:product,:user,\"venta\",:quantity,:reason)');
        foreach($lines as $line){$row=$line['row'];$stock->execute(['quantity'=>$line['quantity'],'id'=>$row['id']]);if($stock->rowCount()!==1)throw new RuntimeException('No fue posible reservar el inventario.');$item->execute(['order'=>$orderId,'product'=>$row['id'],'name'=>$row['nombre'],'sku'=>$row['sku'],'price'=>$row['precio'],'quantity'=>$line['quantity'],'total'=>$line['total']]);$move->execute(['product'=>$row['id'],'user'=>$user['id'],'quantity'=>$line['quantity'],'reason'=>'Pedido '.$number]);}
        $pdo->commit();$_SESSION['cart']=[];header('Location: pedido.php?id='.$orderId);exit;
    } catch(Throwable $e){if($pdo&&$pdo->inTransaction())$pdo->rollBack();error_log('DelfiStock pedido: '.$e->getMessage());flash('checkout_error','No se pudo crear el pedido. Inténtalo nuevamente.');header('Location: checkout.php');exit;}
}
header('Location: carrito.php'); exit;
