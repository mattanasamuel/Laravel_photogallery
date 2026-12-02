<x-default>
    <div class="row">
        @foreach($albums as $album)
            <div class="col-sm-4 col-md-3 col-lg-2 my-2">
                <div class="card">
                    <a href="{{route('gallery.album.images', $album->id)}}">
                        <img src="{{asset($album->path)}}" class="card-img-top img-fluid rounded" alt="{{$album->album_name}}" title="{{$album->album_name}}">
                    </a>
                    <div class="card-body">
                        <h4 class="card-title">{{$album->album_name}}</h4>
                        <p class="card-text">created {{$album->created_at->diffForHumans()}} by {{$album->user->name}}</p>
                        <div class="card">
                            <ul>
                                @if($album->categories->count())
                                    @foreach($album->categories as $category)

                                        <li><!-- tramite eloquent mi ottengo la subquery delle categorie per album con una join -->
                                            <a @if(!isset($selected_category) || ($selected_category->category_name != $category->category_name))
                                                   href="{{route('gallery.albums.category', ['category' => $category->id ])}}"
                                                @endif
                                            >{{$category->category_name}}</a>
                                        </li>
                                    @endforeach
                                @else
                                    <li>No categories yet!</li>
                                @endif


                            </ul>
                        </div>
                    </div>
                </div>
            </div>

        @endforeach

    </div>

</x-default>
