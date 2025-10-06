index.blade.php file content

{{-- display a list of comments in laravel blade view --}}

<ul>
    @foreach ($comments as $comment)
        <li>{{ $comment->id }}: {{ $comment->content }} <a href="/comments/delete/{{ $comment->id }}"
                type="delete">{{ $comment->id }}</a>
        </li>
    @endforeach
</ul>

<a href="/comments/create">wewe</a>

{{-- create a link back to create form --}}
