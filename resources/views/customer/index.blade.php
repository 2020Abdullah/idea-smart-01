@extends('layouts.app')

@section('content-title')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-start mb-0">العملاء</h2>
            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">الرئيسية</a>
                    </li>
                    <li class="breadcrumb-item active">
                        <a href="#">العملاء</a>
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
                <div class="col-md-6">
                    <label class="form-label">بحث بإسم العميل ...</label>
                    <input type="text" class="form-control customer" name="customer" placeholder="بحث بإسم العميل ...">
                </div>
                <div class="col-md-6">
                    <button type="submit" class="btn btn-outline-success waves-effect mt-2">بحث</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">العملاء</h3>
        <div class="card-action">
            <a href="{{ route('customer.add') }}" class="btn btn-success waves-effect waves-float waves-light">
                إضافة عميل جديد 
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <div class="table-items">
                @include('customer.customer_list')
            </div>
        </div>
    </div>
    <div class="card-footer">
        {{ $customer_list->links() }}
    </div>
</div>

<!-- model import file -->
<div class="modal fade text-start modal-success" id="importFile" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">استيراد شيت اكسيل</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('import.customer') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label">الملف</label>
                        <input type="file" class="form-control" name="file">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success waves-effect waves-float waves-light">حفظ البيانات</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- customer delete -->
<div class="modal fade text-start modal-danger" id="delCustomer" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تنبيه !</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('customer.delete') }}" method="POST">
                @csrf
                <input type="hidden" name="customer_id" class="customer_id">
                <div class="modal-body">
                    <label class="form-label">هل أنت متأكد من حذف هذا العميل لا يمكن التراجع عن هذه العملية ؟</label>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger waves-effect waves-float waves-light">تأكيد</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('js')
<script>
    $(document).ready(function(){
        // delete customer
        $(document).on('click', '.delBtn', function(e){
            let customer_id = $(this).data('customer_id');
            $("#delCustomer .customer_id").val(customer_id);
        });

        // filter search 
        $(document).on('submit', '#searchForm', function(e){
            e.preventDefault();
            let formData = $(this).serialize();
            $.ajax({
                url: "{{ route('customer.filter') }}",
                method: 'POST',
                data: formData,
                beforeSend: function () {
                    $('#loading-excute').fadeIn(500);
                },
                success: function (response) {
                    $('.table-items').html(response);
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

{{-- @section('js')
<script>
    // // delete category 
    // $(document).on('click', '.delBtn' ,function(){
    //     let id = $(this).attr('data-id');
    //     $("#deleteCate .id").val(id);
    // })
    
    // item select only

    $(document).on('change', '.selectItem', function(){
        getRecoards();
    });

    // item select All
    $(document).on('change', '#selectAll' ,function(){

        $('.selectItem').prop('checked', this.checked);

        getRecoards();

    });

    function getRecoards(){
        let recardsIds = [];

        $.each($('.selectItem:checked'), function(){
            recardsIds.push($(this).val());
        })

        $('.recardsIds').val(JSON.stringify(recardsIds));

        if(recardsIds.length > 0){
            $(".exportData").attr('disabled', false);
            $(".exportData").removeClass('disabled');
        }
        else {
            $(".exportData").attr('disabled', true);
            $(".exportData").addClass('disabled');
        }
    }

</script>
@endsection --}}
