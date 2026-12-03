@extends('layouts.app')

@section('content-title')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-start mb-0">عرض صلاحيات {{ $user->name }}</h2>
            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('users.roles') }}">قائمة المستخدمين</a>
                    </li>
                    <li class="breadcrumb-item active">
                        <a href="#">تعديل الصلاحيات</a>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="card">

    {{-- ✅ Card Header مع الأزرار --}}
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">صلاحيات المستخدم</h4>
        <div>
            <button type="button" id="select-all" class="btn btn-sm btn-success me-1">
                تحديد الكل
            </button>
            <button type="button" id="deselect-all" class="btn btn-sm btn-danger">
                إلغاء التحديد
            </button>
        </div>
    </div>

    <form action="{{ route('users.permissions.update') }}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $user->id }}">
        <div class="card-body">
            <div class="row">
                @foreach($pages as $page)
                    <div class="col-md-4 mb-2">
                        <div class="form-check">
                            <input type="checkbox" 
                                class="form-check-input permission-checkbox"
                                id="page-{{ $page->id }}"
                                name="permissions[]" 
                                value="{{ $page->route_name }}"
                                {{ $user->hasPermissionTo($page->route_name) ? 'checked' : '' }}>
                            <label class="form-check-label" for="page-{{ $page->id }}">
                                {{ $page->name }}
                            </label>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="card-footer">
            <button class="btn btn-primary">حفظ الصلاحيات</button>
            <a href="{{ route('users.roles') }}" class="btn btn-secondary">رجوع</a>
        </div>
    </form>
</div>
@endsection

@section('js')
<script>
    $(document).ready(function () {
        // تحديد الكل
        $("#select-all").click(function () {
            $(".permission-checkbox").prop("checked", true);
        });

        // إلغاء التحديد
        $("#deselect-all").click(function () {
            $(".permission-checkbox").prop("checked", false);
        });
    });
</script>
@endsection
