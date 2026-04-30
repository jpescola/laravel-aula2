<h1>Lista de membros</h1>

<a href="{{ route('members.create') }}">Novo</a>

<ul>
    @foreach ($members as $member)
    <li>
        <a href="{{ route('members.edit', $member->id) }}">
            {{ $member->firstname }} - {{ $member->lastname }}
        </a>

        <form method="POST" action="{{ route('members.destroy', $member->id) }}" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" onclick="return confirm('Confirma exclusão?') ">
                Excluir
            </button>

        </form>

    </li>
    @endforeach
</ul>