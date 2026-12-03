@extends('layouts.app')

@section('content-title')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-start mb-0">صفحة الجرد</h2>
            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">الرئيسية</a>
                    </li>
                    <li class="breadcrumb-item active">
                        <a href="#">صفحة الجرد</a>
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
        <h3 class="card-title">إدارة الجرود</h3>
        <div class="card-action">
            <a href="{{ route('adjustment.add') }}" class="btn btn-success waves-effect waves-float waves-light">
                <i data-feather='plus'></i>
                <span>إنشاء جرد جديد</span>
            </a>
        </div>
    </div>
    <div class="card-body">
        <form action="#" method="POST" id="formSearch" class="mb-2">
            @csrf
            <div class="row">
                <div class="col-md-3">
                    <div class="mb-1">
                        <label class="form-label">تاريخ الجرد</label>
                        <input type="date" class="form-control date" name="date" placeholder="تاريخ الجرد ...">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-1">
                        <label class="form-label">اختر المخزن</label>
                        <select name="store_id" class="form-select store_id">
                            <option value="" selected>-- اختر المخزن --</option>
                            @foreach ($store_list as $store)
                                <option value="{{ $store->id }}">{{ $store->name }}</option>                            
                            @endforeach
                        </select>
                    </div>
                </div>                
                <div class="col-md-3">
                    <div class="mt-2">
                        <button type="submit" class="btn btn-primary searchStocks">عرض الجرد</button>
                    </div>
                </div>                
            </div>
        </form>
        <div class="table-responsive">
            <table class="table table-bordered stocks-table-body">
                <thead>
                    <tr>
                        <th>تاريخ الجرد</th>
                        <th>المخزن</th>
                        <th>نتيجة الجرد</th>
                        <th>ملاحظات</th>
                        <th>إجراء (تعديل / حذف)</th>
                    </tr>
                </thead>
                <tbody>
                    @include('adjustment.adjustment_table')
                </tbody>
            </table>        
        </div>
    </div>
</div>

<!-- model delete inventory -->
<div class="modal fade text-start modal-danger" id="delModel" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تحذير !</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('adjustment.delete') }}" class="submitDel" method="POST">
                @csrf
                <input type="hidden" name="id" class="id">
                <div class="modal-body">
                    <label class="form-label">هل أنت متأكد من حذف الجرد سيتم حذف كل أصنافه أيضاً لا يمكن التراجع عن هذه الخطوة ؟</label>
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
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(document).on('click', '.delBtn', function(){
            let id = $(this).data('id');
            $("#delModel input[name='id']").val(id);
        });

        $(document).on('submit', '#formSearch', function(e){
            e.preventDefault();
            $.ajax({
                url: "{{ route('adjustmentFilter') }}",
                method: 'POST',
                data: {
                    store_id: $(".store_id").val(),
                    date: $(".date").val(),
                },
                beforeSend: function () {
                    $('#loading-excute').fadeIn(500);
                },
                success: function (response) {     
                    $('.stocks-table-body tbody').html(response);
                },
                error: function(xhr){
                    console.log(xhr);
                },
                complete: function(){
                    $('#loading-excute').fadeOut(500);
                    feather.replace();
                }
            });
        });

    })
</script>
@endsection

