<h1 class="nombre-pagina">Login</h1>
<p class="descripcion-pagina">Iniciar sesión con tus datos</p>

<form action="/" class="formulario" method="post">
    <div class="campo">
        <label for="email">Email</label>
        <input 
            type="email"
            id="email"
            name="email"
            placeholder="Ingrese su Email" 
        >
    </div>
    <div class="campo">
        <label for="password">Passeord</label>
        <input 
            type="password"
            id="password"
            name="password"
            placeholder="Ingrese su password"
        >
    </div>
    <div class="contenedor-boton">
        <input type="submit" class="boton" value="Iniciar Sesión">
    </div>
</form>

<div class="acciones">
    <a href="/register">¿Aun no te has registrado?</a>
    <a href="/restore-password">¿Olvidaste tu contraseña?</a>
</div>