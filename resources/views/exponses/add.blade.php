@extends('layouts.app')

@section('content-title')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-start mb-0">إضافة بند تكلفة</h2>
            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">الرئيسية</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('expenses.items') }}">بنود التكاليف</a>
                    </li>
                    <li class="breadcrumb-item active">
                        <a href="#">إضافة بند تكلفة</a>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">إضافة بند تكلفة</h3>
    </div>
    <form action="{{ route('expenses.item.store') }}" class="formSubmit" method="POST">
        @csrf
        <div class="card-body">
            <div class="mb-1">
                <label class="form-label">اسم البند *</label>
                <input type="text" class="form-control name" required name="name" placeholder="بند التكلفة" value="{{ old('name') }}">
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btnSubmit btn btn-relief-success">حفظ البيانات</button>
        </div>
    </form>
</div>

@endsection

@section('js')
<script>
     $(document).ready(function() {
        $(document).on('submit', '.formSubmit', function(e){
            e.preventDefault();
            if(!$(this).find('.name').val()){
                e.preventDefault();
                toastr.info('يرجي ملئ بيانات الحقول !');
            }
            else {
                $(this).find('.btnSubmit').prop('disabled', true).addClass('disabled');
                e.currentTarget.submit();
            }
        });
    });
</script>
@endsection