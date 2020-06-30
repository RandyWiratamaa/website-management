@extends('layouts.app')

@section('content')
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header">
            Setting Application
          </div>
          <div class="body">
            {!! Form::open(['route' => ['settings.update', $setting->id], 'method' => 'put']) !!}
              <div class="form-group @if($errors->has('name')) has-error @endif">
                {!! Form::label('Nama Instansi') !!}
                {!! Form::text('name', $setting->name, ['class' => 'form-control', 'placeholder' => 'Nama Instansi']) !!}
                @if ($errors->has('name'))
                    <span class="help-block">{!! $errors->first('name') !!}</span>@endif
              </div>
              <div class="form-group @if($errors->has('alamat')) has-error @endif">
                {!! Form::label('Alamat Instansi') !!}
                {!! Form::text('alamat', $setting->alamat, ['class' => 'form-control', 'placeholder' => 'Alamat Instansi']) !!}
                @if ($errors->has('alamat'))
                    <span class="help-block">{!! $errors->first('alamat') !!}</span>@endif
              </div>
              <div class="form-group @if($errors->has('telp')) has-error @endif">
                {!! Form::label('No. Telp') !!}
                {!! Form::tel('telp', $setting->telp, ['class' => 'form-control', 'placeholder' => 'No. Telp']) !!}
                @if ($errors->has('telp'))
                    <span class="help-block">{!! $errors->first('telp') !!}</span>@endif
              </div>
              {{-- <div class="input-group control-group increment">
                {!! Form::file('image[]', ['class' =>'form-control']) !!}
                @if ($errors->has('image'))<span
                        class="help-block">{!! $errors->first('image') !!}</span>@endif
                <div class="input-group-btn">
                  <button type="button" class="btn btn-success"><i class="glyphicon glyphicon-plus"></i>Add</button>
                </div>
              </div>

              <div class="clone hide">
                <div class="form-group @if($errors->has('image')) has-error @endif">
                    {!! Form::label('Image', null, ['style' => 'display: block;']) !!}
                    {!! Form::file('image[]', ['class' => 'form-control']) !!}
                    <div class="input-group-btn">
                      <button type="button" class="btn btn-danger"><i class="glyphicon glyphicon-remove"></i>Remove</button>
                    </div>
                </div>
              </div> --}}
              {!! Form::submit('Update',['class' => 'btn btn-sm btn-warning']) !!}
            {!! Form::close() !!}
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('javascript')
  <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js" type="text/javascript" charset="utf-8">
      $(document).ready(function() {
        $(".btn-success").click(function(){
            var html = $(".clone").html();
            $(".increment").after(html);
        });
        $("body").on("click",".btn-danger",function(){
            $(this).parents(".control-group").remove();
        });
      });
  </script>
@endsection
