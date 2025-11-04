@if($sortBy !== $field)
<i style="color: rgba(255,255,255,.4)" class='bx bxs-sort-alt ml-1'></i>
@elseif($sortDirection == 'asc')
<i style="color: rgba(255,255,255,.9)" class='bx bx-caret-up ml-1' style="font-size: 18px;"></i>
@else
<i style="color: rgba(255,255,255,.9)" class='bx bx-caret-down ml-1'></i>
@endif