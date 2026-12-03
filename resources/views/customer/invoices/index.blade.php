@extends('layouts.app')

@section('css')
<style>
    .category_choose {
        display: flex;
        justify-content: space-around;
        align-items: center;
    }
    .category_choose .cate-item a {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        flex-direction: column;
        padding: 10px 15px;
        color: #333;
        transition: all 0.4s ease-in-out;
    }
    .category_choose .cate-item a:hover {
       background-color: var(--bs-teal);
       color: var(--bs-white);
    }
</style>
@endsection

@section('content-title')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-start mb-0">فواتير المبيعات</h2>
            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">الرئيسية</a>
                    </li>
                    <li class="breadcrumb-item active">
                        <a href="#">فواتير المبيعات</a>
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
        <h3 class="card-title">بحث متقدم</h3>
    </div>
    <div class="card-body">
        <form action="#" id="searchForm" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-4 mb-1">
                    <label class="form-label">من</label>
                    <input type="date" class="form-control start_date" name="start_date" placeholder="YYY-MMM-DDD">
                </div>
                <div class="col-md-4 mb-1">
                    <label class="form-label">إلي</label>
                    <input type="date" class="form-control end_date" name="end_date" placeholder="YYY-MMM-DDD">
                </div>
                <div class="col-md-4">
                    <label class="form-label">بحث بكود الفاتورة أو اسم العميل ...</label>
                    <input type="text" class="form-control searchText" name="searchText" placeholder="بحث بالإسم أو بالكود ...">
                </div>
            </div>
           <button type="submit" class="btn btn-outline-success waves-effect mt-2">بحث</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">فواتير المبيعات ({{ $invoices_list->count() }})</h3>
        <div class="card-action">
            <button type="button" class="btn btn-success btn-sm waves-effect waves-float waves-light" data-bs-toggle="modal" data-bs-target="#cateInv">
                <i data-feather="plus" class="me-1"></i>
                <span>إضافة فاتورة جديدة</span>
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            @include('customer.invoices.invoice_table')
        </div>
    </div>
    <div class="card-footer">
        {{ $invoices_list->links() }}
    </div>
</div>

<!-- model delete invoice -->
<div class="modal fade text-start modal-danger" id="delInvoice" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تحذير !</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('customer.invoice.delete') }}" method="POST">
                @csrf
                <input type="hidden" name="id" class="id">
                <input type="hidden" name="customer_id" class="customer_id">
                <div class="modal-body">
                    <label class="form-label">هل أنت متأكد من عمل مرتجع لهذه الفاتورة لا يمكن التراجع عن هذه العملية ؟</label>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger waves-effect waves-float waves-light">تأكيد</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- model choose category invoice -->
<div class="modal fade text-start modal-primary" id="cateInv" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">اختر نوع الفاتورة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="category_choose">
                    <div class="cate-item">
                        <a href="{{ route('customer.invoice.add') }}?tab=la7amat">
                            <i class="fa fa-wrench fa-2x" aria-hidden="true"></i>
                            <span>فاتورة لحامات</span>
                        </a>
                    </div>
                    <div class="cate-item">
                        <a href="{{ route('customer.invoice.add') }}?tab=toridate">
                            <i class="fa fa-store fa-2x"></i>
                            <span>فاتورة توريدات</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
    <script>
        $(document).ready(function(){
            // delete invoice
            $(document).on('click', '.delBtn', function(e){
                let id = $(this).data('id');
                let customer_id = $(this).data('customer_id');

                $("#delInvoice .id").val(id);
                $("#delInvoice .customer_id").val(customer_id);

            })


            // filter search 
            $(document).on('submit', '#searchForm', function(e){
                e.preventDefault();
                let formData = $(this).serialize();
                $.ajax({
                    url: "{{ route('customer.invoice.filter') }}",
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
