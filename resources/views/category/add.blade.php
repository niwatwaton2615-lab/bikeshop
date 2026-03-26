@extends('layout.master')

@section('title')
    Category | Add
@endsection

@section('content')
    {!! Form::open([
        'action' => 'App\Http\Controllers\CategoryController@onInsert',
        'method' => 'post',
        'enctype' => 'multipart/form-data',
    ]) !!}
    <ul class="breadcrumb">
        <li><a href="/product">หน้าสินค้า</a></li>
        <li><a href="#">เพิ่มประเภทสินค้า</a></li>
    </ul>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="panel panel-default">
        <div class="panel-header">
            <h1 style="margin: 40px 10px;">เพิ่มประเภทสินค้า</h1>
        </div>

        <div class="panel-body">
            <table>

                <tr>
                    <td>{{ Form::label('name', 'ชื่อประเภทสินค้า ') }}</td>
                    <td>{{ Form::text('name', Request::old('name'), ['class' => 'form-control']) }}</td>
                </tr>
            </table>
        </div>

        <div class="panel-footer">
            <a href="{{ URL::to('category') }}" class="btn btn-danger">ยกเลิก</a>
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> บันทึก</button>
        </div>
    </div>
    {!! Form::close() !!}
@endsection
