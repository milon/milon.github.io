@if(count($page->getCategories()))
    <p class="category-tags" lang="en">
        @foreach ($page->getCategories() as $category)
            <a href="{{ $page->categoryPath($category) }}">#{{ $category }}</a>
        @endforeach
    </p>
@endif
