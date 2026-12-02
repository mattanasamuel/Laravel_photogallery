<x-mail::message>
    Hello {{$admin->name}}
# New album {{$album->album_name}} created!

<x-mail::button :url="route('albums.edit', $album->id)">
    {{$album->album_name}}
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
