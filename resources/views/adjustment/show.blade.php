@extends('layouts.app')

@section('content-title')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-9">
            <h2 class="content-header-title float-start mb-0">صفحة الجرد</h2>
            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">الرئيسية</a></li>
                    <li class="breadcrumb-item active">عرض الجرد</li>
                </ol>
            </div>
        </div>
        <div class="col-3">
            <a href="{{ route('adjustment.export-pdf', ['id' => $adjustment->id]) }}" class="btn btn-primary">
                <i class="fa fa-file-pdf"></i> 
                <span>تحميل التقرير PDF</span>
            </a>
        </div>
    </div>
</div>
@endsection

@section('css')
<style>
    .inventory-card { border-top: 4px solid #7367f0; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
    .status-badge { padding: 5px 15px; border-radius: 20px; font-weight: bold; }
    .bg-light-success { background-color: #dff9fb; color: #009432; }
    .bg-light-danger { background-color: #ffcccc; color: #c23616; }
    .bg-light-info { background-color: #e1f5fe; color: #0288d1; }
</style>
@endsection

@section('content')
<section class="inventory-section">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card inventory-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="brand-info">
                            <img src="{{ asset('elfateh/public/' . $company->logo) }}" alt="Logo" style="width: 60px;">
                            <h4 class="mt-2">{{ $company->company_name }}</h4>
                        </div>
                        <div class="text-end">
                            <h3 class="fw-bold">تقرير جرد المخزن</h3>
                            @if($adjustment->items()->sum('difference') > 0)
                                <span class="badge badge-glow bg-warning">يوجد فائض في المخزن</span>
                            @elseif($adjustment->items()->sum('difference') < 0)
                                <span class="badge badge-glow bg-danger">يوجد عجز في المخزن</span>
                            @else 
                                <span class="badge badge-glow bg-success">لا يوجد عجز او فائض</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="row border-top pt-3">
                        <div class="col-md-4"><strong>المخزن: </strong>{{ $adjustment->storeHouse->name }}</div>
                        <div class="col-md-4"><strong>تاريخ الجرد: </strong>{{ $adjustment->date }}</div>
                        <div class="col-md-4"><strong>المسؤول: </strong>{{ $adjustment->user->name ?? '' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h4 class="card-title">تفاصيل الجرد</h4></div>
        <div class="table-responsive">
            <table class="table table-hover text-center">
                <thead class="table-light">
                    <tr>
                        <th>الصنف</th>
                        <th>الكمية في النظام</th>
                        <th>الكمية الفعلية</th>
                        <th>الفرق</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($adjustment->items as $item)
                        <tr>
                            <td>{{ $item->stock->category->full_path }} / {{ $item->stock->product->name }}</td>
                            <td>{{ $item->system_qty }}</td>
                            <td>{{ $item->actual_qty }}</td>
                            <td>{{ $item->difference }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection