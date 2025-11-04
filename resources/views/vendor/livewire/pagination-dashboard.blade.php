<div>
    <style>
        .card-danger:not(.card-outline)>.card-header a.page-link {
            color: rgba(0, 0, 0, 0.7);
        }
        .card-success:not(.card-outline)>.card-header a.page-link {
            color: rgba(0, 0, 0, 0.7);
        }
    </style>
    @if ($paginator->hasPages())
    <nav>
        <ul class="pagination pagination-sm float-right">
            @if ($paginator->onFirstPage())
            <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                <span class="page-link" aria-hidden="true"><i class='bx bx-chevrons-left'></i></span>
            </li>
            @else
            <li class="page-item">
                <a href="#" class="page-link" wire:click.prevent="setPage('{{ $paginator->url(1) }}')" rel="previous" aria-label="@lang('pagination.previous')"><i class='bx bx-chevrons-left'></i></a>
            </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
            <li class="page-item disabled" aria-disabled="true"><span class="page-link">{{ $element }}</span></li>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
            @foreach ($element as $page => $url)
            @if ($page == $paginator->currentPage())
            <li class="page-item active" aria-current="page"><span class="page-link">{{ $page }}</span></li>
            @else
            <li class="page-item"><a href="#" class="page-link" wire:click.prevent="setPage('{{ $url }}')">{{ $page }}</a></li>
            @endif
            @endforeach
            @endif
            @endforeach

            @if ($paginator->hasMorePages())
            <li class="page-item">
                <a href="#" class="page-link" wire:click.prevent="setPage('{{ $paginator->url($paginator->lastPage()) }}')" rel="next" aria-label="@lang('pagination.next')"><i class='bx bx-chevrons-right'></i></a>
            </li>
            @else
            <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                <span class="page-link" aria-hidden="true"><i class='bx bx-chevrons-right'></i></span>
            </li>
            @endif
        </ul>
    </nav>
    @endif
</div>
