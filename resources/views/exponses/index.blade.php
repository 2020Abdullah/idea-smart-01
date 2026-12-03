@extends('layouts.app')

@section('content-title')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-start mb-0">التكاليف</h2>
            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">الرئيسية</a>
                    </li>
                    <li class="breadcrumb-item active">
                        <a href="#">بنود التكاليف</a>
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
        <h3 class="card-title">بنود التكاليف</h3>
        <div class="card-action">
            <a href="#" data-bs-toggle="modal" data-bs-target="#addItem" class="btn btn-success waves-effect waves-float waves-light">
                إضافة بند تكلفة
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="expenses-table">
                <thead class="thead-dark">
                    <tr>
                        <th>#</th>
                        <th>بند التكلفة</th>
                        <th>الرصيد</th>
                        <th>إجراء</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenseItems as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <a href="{{ route('expenses.item.show', $item->id) }}">
                                    {{ $item->name }}
                                </a>
                            </td>
                            <td>{{ number_format($item->exponses->sum('amount') ?? 0, 2) }}</td>
                            <td>
                                <a href="#" data-bs-toggle="modal" data-bs-target="#editItem" data-id="{{ $item->id }}" data-name="{{ $item->name }}" class="editBtn btn btn-icon btn-success waves-effect waves-float waves-light">
                                    <i data-feather='edit'></i>
                                </a>
                                <a href="#" data-bs-toggle="modal" data-bs-target="#delItem"
                                    data-id="{{ $item->id }}"
                                    class="btn btn-icon btn-danger waves-effect waves-float waves-light delBtn"
                                    >
                                    <i data-feather='trash-2'></i>
                                </a>
                                <button href="#"
                                class="paymentBtn btn btn-icon btn-primary waves-effect waves-float waves-light"
                                data-bs-toggle="modal" data-bs-target="#paymentModel"
                                data-id="{{ $item->id }}"
                                >
                                    <i data-feather='credit-card'></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">لا توجد بنود</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@include('exponses.models')
@endsection

@section('js')
<script>
    $(document).ready(function(){
        $(document).on('click', '.editBtn', function(){
            let id = $(this).data('id');
            let name = $(this).data('name');

            $("#editItem input[name='id']").val(id);
            $("#editItem input[name='name']").val(name);
        });

        $(document).on('click', '.delBtn', function(){
            let id = $(this).data('id');
            $("#delItem input[name='id']").val(id);
        });

        $(document).on('submit', '.formSubmit', function(e){
            e.preventDefault();
            if($(this).find('.name').val() == ''){
                e.preventDefault();
                toastr.info('يرجي ملئ بيانات الحقول !');
            }
            else {
                $(this).find('.btnSubmit').prop('disabled', true).addClass('disabled');
                e.currentTarget.submit();
            }
        });

        $(document).on('submit', '.submitDel', function(e){
            e.preventDefault();
            $(this).find('.btnSubmit').prop('disabled', true).addClass('disabled');
            e.currentTarget.submit();
        });

        $(document).on('click', '.paymentBtn', function(){
            let id = $(this).data('id');
            $("#paymentModel input[name='expenseItemId']").val(id);
        });


        $(document).on('change', '.warehouse_id', function(){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                url: "{{ route('getWallets') }}",
                method: 'POST',
                data: {
                    warehouse_id: $(this).val() 
                },
                success: function (response) {
                    $('.wallet_id').empty();
                    $('.wallet_id').append(`<option value="">-- اختر محفظة --</option>`)
                    $.each(response.data, function(index, item){
                        $('.wallet_id').append(`<option value="${item.id}" data-balance="${item.current_balance}" data-method="${item.method}">${item.name}</option>`)
                    })
                },
                error: function(xhr){
                    console.log(xhr);
                },
            });
        })
    })
</script>
@endsection
