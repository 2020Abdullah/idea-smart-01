@forelse ($Stocks_adjustment as $stock)
    <tr>
        <td>{{ $stock->date }}</td>
        <td>{{ $stock->storeHouse->name }}</td>
        <td>
            @if($stock->items()->sum('difference') > 0)
                <span class="badge badge-glow bg-warning">يوجد فائض في المخزن</span>
            @elseif($stock->items()->sum('difference') < 0)
                <span class="badge badge-glow bg-danger">يوجد عجز في المخزن</span>
            @else 
                <span class="badge badge-glow bg-success">لا يوجد عجز او فائض</span>
            @endif
        </td>
        <td>{{ $stock->note ?? 'لا يوجد' }}</td>
        <td>
            <div class="dropdown position-static">
                <button class="btn btn-outline-primary dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                    <i data-feather="settings"></i>
                </button>

                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="{{ route('adjustment.show', ['id' => $stock->id]) }}">
                            <i data-feather='eye'></i>
                            <span>عرض</span>
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item delBtn text-danger" href="#" data-id="{{ $stock->id }}" data-bs-toggle="modal" data-bs-target="#delModel">
                            <i data-feather='trash-2'></i>
                            <span>حذف</span>
                        </a>
                    </li>
                </ul>
            </div>
        </td>
    </tr>
@empty
    <tr class="text-center">
        <td colspan="5">لا يوجد اى جرد حتي الآن</td>
    </tr>
@endforelse