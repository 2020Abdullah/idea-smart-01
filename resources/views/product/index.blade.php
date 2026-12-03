@extends('layouts.app')

@section('content-title')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-start mb-0">المنتجات</h2>
            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">الرئيسية</a>
                    </li>
                    <li class="breadcrumb-item active">
                        <a href="#">المنتجات</a>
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
                <div class="col-md-6 mb-1">
                    <label class="form-label">التصنيف</label>
                    <select name="category_id" class="form-select categorySelect select2">
                        <option value="">اختر ...</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" >
                                {{ $cat->fullPath }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-1">
                    <label class="form-label">المنتج</label>
                    <select name="product_id" class="form-select productSelect select2">
                        <option value="">اختر ...</option>
                    </select>
                </div>
                <div class="col-md-12 mb-1">
                    <button type="submit" class="btn btn-outline-success waves-effect mt-2">بحث</button>
                </div>
            </div>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">المنتجات</h3>
        <div class="card-action">
            <a href="{{ route('product.add') }}" class="btn btn-success waves-effect waves-float waves-light">
                إضافة منتج جديد 
            </a>
            {{-- <a href="{{ route('export.products') }}" class="btn btn-primary">⬇ تحميل المنتجات</a>
            <button type="button" class="btn btn-info waves-effect waves-float waves-light" data-bs-toggle="modal" data-bs-target="#importData">
                استيراد البيانات 
            </button> --}}
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            @include('product.product_table')
        </div>
    </div>
</div>

<!-- model delete product -->
<div class="modal fade text-start modal-danger" id="delProduct" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تحذير !</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('product.delete') }}" method="POST">
                @csrf
                <input type="hidden" name="id" class="id">
                <div class="modal-body">
                    <label class="form-label">هل أنت متأكد من حذف المنتج سيتم حذف كل شئ مرتبط به ؟</label>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger waves-effect waves-float waves-light">تأكيد الحذف</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- model import product -->
<div class="modal fade text-start modal-success" id="importData" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">استيراد البيانات</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('import.products') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id" class="id">
                <div class="modal-body">
                    <label class="form-label">استيراد من شيت اكسيل</label>
                    <input type="file" class="form-control" name="file" required>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger waves-effect waves-float waves-light">استيراد البيانات</button>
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

        $(document).on('click', '.delBtn', function(){
            let id = $(this).data('id');
            $("#delProduct input[name='id']").val(id);
        });

        // filter search 
        $(document).on('submit', '#searchForm', function(e){
            e.preventDefault();

            let formData = $(this).serialize();

            // // تدمير DataTable قبل التحديث
            // if ($.fn.DataTable.isDataTable('#product-table')) {
            //     $('#product-table').DataTable().destroy();
            // }

            $.ajax({
                url: "{{ route('product.filter') }}",
                type: "POST",
                data: formData,
                beforeSend: function () {
                    $('#loading-excute').fadeIn(300);
                },
                success: function (response) {
                    $('.table-responsive').html(response);

                    // // إعادة تفعيل DataTable
                    // $('#product-table').DataTable({
                    //     responsive: true,
                    //     searching: true,
                    //     ordering: true,
                    //     paging: true,
                    //     language: {
                    //         search: "بحث:",
                    //         paginate: {
                    //             next: "التالي",
                    //             previous: "السابق"
                    //         }
                    //     },
                    //     columnDefs: [
                    //         { orderable: false, targets: 2 }
                    //     ]
                    // });

                    feather.replace();
                },
                complete: function(){
                    $('#loading-excute').fadeOut(300);
                },
                error: function(xhr){
                    console.log(xhr.responseText);
                }
            });
        });


        // عند اختيار تصنيف، جلب المنتجات
        $(document).on('change', '.categorySelect' ,function() {
            const categoryId = $(this).val();
            const productSelect = $('.productSelect');

            if (categoryId) {
                $.ajax({
                    url: '{{ route("getProducts") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        category_id: categoryId
                    },
                    success: function(response) {
                        productSelect.empty().append(`<option value="">اختر منتج</option>`);
                        response.data.forEach(item => {
                            productSelect.append(`<option value="${item.id}">${item.name}</option>`);
                        });
                    }
                });
            }
            else {
                select.empty().append(`<option value="">اختر منتج</option>`);
            }
        });
    })
</script>
@endsection
