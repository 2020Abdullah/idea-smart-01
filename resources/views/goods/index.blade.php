@extends('layouts.app')

@section('content-title')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-start mb-0">عرض إذون استلام البضاعة</h2>
            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">الرئيسية</a>
                    </li>
                    <li class="breadcrumb-item active">
                        <a href="#">صفحة إذون استلام بضاعة</a>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<!-- show all errors -->
@if ($errors->any())
    @foreach ($errors->all() as $error)
        <div class="alert alert-danger">
            <div class="alert-body">
                <span>{{$error}}</span>
            </div>
        </div>
    @endforeach
@endif
<div class="card">
    <div class="card-header">
        <h3 class="card-title">إذون استلام بضاعة</h3>
        <div class="card-action">
            <a href="{{ route('goods.add') }}" class="btn btn-success waves-effect waves-float waves-light">
                إضافة إذن استلام بضاعة 
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <tr>
                    <th>كود الإذن</th>
                    <th>تاريخ الإذن</th>
                    <th>العميل / المورد</th>
                    <th>كود الفاتورة</th>
                    <th>الحالة</th>
                    <th>ملاحظات</th>
                    <th>إجراء</th>
                </tr>
                <tbody>
                    @forelse ($goods as $good)
                        <tr>
                            <td>{{ $good->code }}</td>
                            <td>{{ $good->date }}</td>
                            <td>{{ $good->related->name ?? '-' }}</td>
                            <td>{{ $good->invoiceable->invoice_code ?? $good->invoiceable->code }}</td>
                            <td>
                                @if($good->status === 'received_full')
                                    <span class="badge bg-success">تم الإستلام بالكامل</span>
                                @else 
                                    <span class="badge bg-danger">يوجد خطأ في الكميات</span>
                                @endif
                            </td>
                            <td>{{ $good->notes ?? '_' }}</td>
                            <td>
                                <a href="{{ route('goods.export.PDF', ['id' => $good->id]) }}" class="btn btn-sm btn-success">استخراج ملف pdf</a>
                                <a href="#" class="btn btn-sm btn-danger delBtn" data-id="{{ $good->id }}" data-bs-toggle="modal" data-bs-target="#delGood">حذف</a>
                            </td>
                        </tr>
                    @empty
                        <tr class="text-center">
                            <td colspan="6">لا يوجد إذون تم إنشاءها</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>            
        </div>
    </div>
</div>

<!-- model delete good -->
<div class="modal fade text-start modal-danger" id="delGood" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تحذير !</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('good.delete') }}" class="submitDel" method="POST">
                @csrf
                <input type="hidden" name="id" class="id">
                <div class="modal-body">
                    <label class="form-label">هل أنت متأكد من حذف هذا الإذن ؟</label>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger waves-effect waves-float waves-light">تأكيد الحذف</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('js')
    <script>
        $(function(){
            $(document).on('click', '.delBtn', function(){
                let id = $(this).data('id');
                $("#delGood input[name='id']").val(id);
            });
        })
    </script>
@endsection

