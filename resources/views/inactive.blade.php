@extends('layouts.auth')

@section('css')
    <style>
        .support {
            display: flex;
            flex-direction: column;
            align-content: center;
            justify-content: center;
        }
        .support h3 {
            background-color: #f5f5f5;
            padding: 10px;
            text-align: center;
        }
    </style>
@endsection

@section('content')
<div class="card mb-0">
    <div class="card-body">
        <div class="support">
            <h3>حدثت مشكلة ما</h3>
        </div>
    </div>
</div>
@endsection
