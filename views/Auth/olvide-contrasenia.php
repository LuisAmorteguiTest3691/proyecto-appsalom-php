<h1 class="nombre-pagina">Olvide Password</h1>
<p class="descripcion-pagina">Reestablece tu password </p>
<form action="/restore-password" class="formulario" method="post">
    <div class="campo">
        <label for="email">Email</label>
        <input 
            type="email"
            id="email"
            name="email"
            placeholder="Tu Emaila"
        />
    </div>
    <input type="submit" class="boton" value="Enviar Instrucciones">
</form> 
<div class="acciones">
    <a href="/">¿Ya tiene cuenta? Iniciar Sesión</a>
    <a href="/register">¿Aun no te has registrado?</a>
</div>