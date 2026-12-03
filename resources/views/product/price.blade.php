@extends('layouts.app')

@section('content-title')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-start mb-0">تكلفة أسعار البضاعة</h2>
            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">الرئيسية</a>
                    </li>
                    <li class="breadcrumb-item active">
                        <a href="#">عرض أسعار البضاعة</a>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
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
        <h3 class="card-title">بحث متقدم</h3>
    </div>
    <div class="card-body">
        <form action="#" id="searchForm" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-2 mb-1">
                    <label class="form-label">من</label>
                    <input type="date" class="form-control start_date" name="start_date" placeholder="YYY-MMM-DDD">
                </div>
                <div class="col-md-2 mb-1">
                    <label class="form-label">إلي</label>
                    <input type="date" class="form-control end_date" name="end_date" placeholder="YYY-MMM-DDD">
                </div>
                <div class="col-md-2 mb-1">
                    <label class="form-label">اختر المورد</label>
                    <input type="text" class="form-control supplier" name="supplier" placeholder="بحث بالمورد ...">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">التصنيف</label>
                    <select name="category_id" class="form-select select2">
                        <option value="">اختر ...</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" 
                                {{ ($filters['category_id'] ?? '') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">المنتج</label>
                    <select name="product_id" class="form-select select2">
                        <option value="">اختر ...</option>
                        @foreach ($products as $prod)
                            <option value="{{ $prod->id }}" 
                                {{ ($filters['product_id'] ?? '') == $prod->id ? 'selected' : '' }}>
                                {{ $prod->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-1 mb-1">
                    <button type="submit" class="btn btn-outline-success waves-effect mt-2">بحث</button>
                </div>
            </div>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">عرض أسعار البضاعة</h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            @include('product.price_table')
        </div>
    </div>
    <div class="card-footer">
        {{ $ProductCost->links() }}
    </div>
</div>

<!-- model edit cost -->
<div class="modal fade text-start modal-success" id="editCost" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تعيين يدوى لسعر التكلفة والشراء للشحنة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('product.setCost') }}" method="POST">
                @csrf
                <input type="hidden" name="id" class="id">
                <div class="modal-body">
                    <div class="mb-1">
                        <label class="form-label">سعر الشراء للوحدة</label>
                        <input type="text" class="form-control base_cost" name="base_cost">
                    </div>
                    <div class="mb-1">
                        <label class="form-label">سعر التكلفة للوحدة</label>
                        <input type="text" class="form-control cost_share" name="cost_share">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success waves-effect waves-float waves-light">تأكيد</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('js')
<script>
    $(function(){
        $('.select2').select2({
            dir: "rtl",
            width: '100%'
        });

        $(document).on('click', '.editPriceBtn', function(){
            let id = $(this).attr('data-id');
            let base_cost = $(this).attr('data-base_cost');
            let cost_share = $(this).attr('data-cost_share');
            $("#editCost input[name='id']").val(id);
            $("#editCost input[name='base_cost']").val(base_cost);
            $("#editCost input[name='cost_share']").val(cost_share);
        });

        // filter search 
        $(document).on('submit', '#searchForm', function(e){
            e.preventDefault();
            let formData = $(this).serialize();
            $.ajax({
                url: "{{ route('product.Price.filter') }}",
                method: 'POST',
                data: formData,
                beforeSend: function () {
                    $('#loading-excute').fadeIn(500);
                },
                success: function (response) {
                    $('.table-responsive').html(response);
                },
                error: function(xhr){
                    console.log(xhr);
                },
                complete: function(){
                    $('#loading-excute').fadeOut(500);
                    feather.replace();
                }
            });
        })
    })
</script>
@endsection
