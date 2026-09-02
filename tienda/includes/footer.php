</main>
<footer class="footer">
    <div class="container footer-grid">
        <div><a class="brand light" href="<?= e($basePath ?? '') ?>index.php"><span class="brand-mark">◒</span><span>Tienda <strong>Los
                        Delfines</strong></span></a>
            <p>Productos pensados para acompañar tu día.</p>
        </div>
        <div>
            <h4>Información</h4><a href="<?= e($basePath ?? '') ?>productos.php">Productos</a><a href="<?= e($basePath ?? '') ?>login.php">Mi cuenta</a><a
                href="<?= e($basePath ?? '') ?>carrito.php">Carrito</a>
        </div>
        <div>
            <h4>Contacto</h4>
            <p>hola@losdelfines.co<br>+57 300 000 0000<br>Colombia</p>
        </div>
    </div>
    <div class="container copyright">© <?= date('Y') ?> Tienda Los Delfines. Todos los derechos reservados.</div>
</footer>
<script src="<?= e($basePath ?? '') ?>assets/js/tienda.js"></script>
</body>

</html>
