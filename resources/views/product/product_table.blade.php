<table class="table table-bordered" id="product-table">
    <thead>
        <tr>
            <th>التصنيف</th>
            <th>المنتج</th>
            <th>إجراء</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($products as $p)
            <tr>
                <td>{{ $p->category?->fullPath() ?? 'لا يوجد' }}</td>
                <td>{{ $p->name }}</td>
                <td>
                    <a href="{{ route('product.edit', $p->id) }}" class="btn btn-icon btn-success">
                        <i data-feather="edit"></i>
                    </a>
                    <a href="#" data-id="{{ $p->id }}" class="btn btn-icon btn-danger delBtn">
                        <i data-feather="trash-2"></i>
                    </a>
                </td>
            </tr>
        @empty
            <tr class="text-center">
                <td colspan="3">لا يوجد منتجات</td>
            </tr>
        @endforelse
    </tbody>
</table>
