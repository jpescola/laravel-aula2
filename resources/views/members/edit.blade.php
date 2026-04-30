<h1>Editando membro</h1>

<form method="POST" action="{{ route('members.update', $member->id) }}">
    @csrf
    @method('PUT')

    <input type="text" name="firstname" placeholder="First Name" value="{{ $member->firstname }}"><br />
    <input type="text" name="lastname" placeholder="Last Name" value="{{ $member->lastname }}"><br />
    <button type="submit">Atualizar</button>
</form>
