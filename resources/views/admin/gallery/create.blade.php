@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">Gallery - create</div>

                    <div class="card-body">
                        {!! Form::open(['route' => 'galleries.store', 'enctype' => 'multipart/form-data']) !!}

                        <div class="form-group @if($errors->has('image_url')) has-error @endif">
                            {!! Form::label('Image url', null, ['style' => 'display: block;']) !!}
                            {!! Form::file('image_url[]', ['multiple' => 'multiple']) !!}
                            @if ($errors->has('image_url'))<span
                                    class="help-block">{!! $errors->first('image_url') !!}</span>@endif
                        </div>
                        <div class="form-group">
                            {!! Form::label('Cover') !!}
                            {!! Form::select('as_covered', [1 => 'Cover', 0 => 'Gallery Only'], null, ['class' => 'form-control']) !!}
                        </div>

                        {!! Form::submit('Create',['class' => 'btn btn-sm btn-primary']) !!}
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
