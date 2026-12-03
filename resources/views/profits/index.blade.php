@extends('layouts.app')

@section('content-title')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-start mb-0">أصول الربحية</h2>
            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">الرئيسية</a>
                    </li>
                    <li class="breadcrumb-item active">
                        <a href="#">اصول الربحية</a>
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
        <h3 class="card-title">أصول الربحية</h3>
        <div class="card-action">
            <button type="button" class="btn btn-success waves-effect waves-float waves-light" data-bs-toggle="modal" data-bs-target="#addItem">
                إضافة اصل جديد 
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <tr>
                    <th>اسم البند</th>
                    <th>الرصيد</th>
                    <th>إجراء</th>
                </tr>
            
                @forelse ($profitItems as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td>{{ number_format($item->profits->sum('amount')) }}</td>
                        <td>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#editItem"
                                data-id="{{ $item->id }}" data-name="{{ $item->name }}"
                                class="editItemBtn btn btn-icon btn-success waves-effect waves-float waves-light editBtn"
                                title="تعديل">
                                    <i data-feather='edit'></i>
                            </a>     
                            <a href="{{ route('profit.item.show', $item->id) }}"
                                class="btn btn-icon btn-info waves-effect waves-float waves-light delBtn"
                             >
                                 <i data-feather='eye'></i>
                            </a>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#delItem"
                                data-id="{{ $item->id }}"
                                class="delItemBtn btn btn-icon btn-danger waves-effect waves-float waves-light delBtn"
                                title="حذف">
                                 <i data-feather='trash'></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr class="text-center">
                        <td colspan="2">لا يوجد أصول مضافة</td>
                    </tr>
                @endforelse
            </table>            
        </div>
    </div>
</div>

@include('profits.models')
@endsection

@section('js')
<script>
    $(function(){
        $(document).on('click', '.editItemBtn', function(){
            let id = $(this).data('id');
            let name = $(this).data('name');

            $("#editItem input[name='id']").val(id);
            $("#editItem input[name='name']").val(name);
        });

        $(document).on('click', '.delItemBtn', function(){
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

    })
</script>
@endsection