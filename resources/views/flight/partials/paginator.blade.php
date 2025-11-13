@php
    $currentPage = $paginator->currentPage();
    $lastPage = $paginator->lastPage();
@endphp

<ul class="paginations">
    @if ($paginator->onFirstPage())
        <li class="disabled"><a href="#"><span class="flaticon-left-arrow-2"></span></a></li>
    @else
        <li><a href="{{ $paginator->previousPageUrl() }}"><span class="flaticon-left-arrow-2"></span></a></li>
    @endif

    @for ($i = 1; $i <= $lastPage; $i++)
        @if ($i == $currentPage)
            <li class="active"><a href="#">{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}</a></li>
        @else
            <li><a href="{{ $paginator->url($i) }}">{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}</a></li>
        @endif
    @endfor

    @if ($paginator->hasMorePages())
        <li><a href="{{ $paginator->nextPageUrl() }}"><span class="flaticon-next-2"></span></a></li>
    @else
        <li class="disabled"><a href="#"><span class="flaticon-next-2"></span></a></li>
    @endif
</ul>
