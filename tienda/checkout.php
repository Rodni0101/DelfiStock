<?php
require 'config/app.php';
$user=require_auth();$items=cart_items();$addresses=[];$pdo=db();if($pdo){$s=$pdo->prepare('SELECT * FROM direcciones WHERE usuario_id=:user ORDER BY es_principal DESC,id DESC');$s->execute(['user'=>$user['id']]);$addresses=$s->fetchAll();}$default=$addresses[0]??[];
if(!$items){header('Location: carrito.php');exit;}
$error=flash('checkout_error');$pageTitle='Finalizar compra';require 'includes/header.php';
?>
<section class="page-intro"><div class="container"><span class="eyebrow">FINALIZAR COMPRA</span><h1>Datos de entrega</h1><p>Revisaremos tu pedido antes de prepararlo.</p></div></section>
<section class="section"><div class="container cart-layout">
<form class="auth-card" method="post" action="acciones.php"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="place_order">
<?php if($error): ?><p class="form-note" role="alert"><?= e($error) ?></p><?php endif; ?>
<label>Dirección<input name="address" value="<?= e((string)($default['direccion']??'')) ?>" required maxlength="255" autocomplete="street-address"></label><label>Ciudad<input name="city" value="<?= e((string)($default['ciudad']??'')) ?>" required maxlength="120" autocomplete="address-level2"></label><label>Teléfono<input name="phone" value="<?= e((string)($default['telefono']??'')) ?>" required maxlength="30" autocomplete="tel"></label>
<fieldset><legend>Método de pago</legend><label><input type="radio" name="payment" value="contra_entrega" required> Contraentrega</label><label><input type="radio" name="payment" value="transferencia"> Transferencia bancaria</label></fieldset>
<button class="button button-primary full" type="submit">Confirmar pedido</button></form>
<aside class="summary"><h2>Resumen</h2><?php foreach($items as $p): ?><div><span><?= e($p['name']) ?> × <?= $p['quantity'] ?></span><strong><?= money($p['total']) ?></strong></div><?php endforeach; ?><hr><div class="summary-total"><span>Total</span><strong><?= money(array_sum(array_column($items,'total'))) ?></strong></div></aside>
</div></section><?php require 'includes/footer.php'; ?>
