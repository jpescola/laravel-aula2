<h1>Novo membro</h1>

<form method="POST" action="{{ route('members.store') }}">
    @csrf

    <input type="text" name="firstname" placeholder="First Name"><br />
    <input type="text" name="lastname" placeholder="Last Name"><br />
    <button type="submit">Salvar</button>
</form>