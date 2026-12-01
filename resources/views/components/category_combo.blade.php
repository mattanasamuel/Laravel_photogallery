<select name="categories[]" id="categories" class="form-select" multiple aria-label="Multiple select example">
    <option disabled>select one or more categories for this album</option>
    @foreach($categories as $category)
        <option
            @if(isset($selectedCategories))
                {{in_array($category->id, $selectedCategories, true) ? 'selected' : ''}}
            @endif
            value="{{$category->id}}">{{$category->category_name}}
        </option>
    @endforeach
</select>
