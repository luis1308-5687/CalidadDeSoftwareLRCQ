<form action="/personas" method="POST">
    @csrf
    <input type="text" name="nombre">
    <button type="submit">Enviar</button>
</form>