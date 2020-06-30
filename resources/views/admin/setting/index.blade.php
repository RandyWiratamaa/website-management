@extends('layouts.app')

@section('content')
  <div class="container">
    <div class="row">
      <div class="col">
        @if (Session::has('message'))
          <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
            {{ Session('message') }}
          </div>
        @endif

        @if (Session::has('delete-message'))
          <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
            {{ Session('delete-message') }}
          </div>
        @endif
      </div>
    </div>

    <div class="row justify-content-center">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header">

          </div>
          <div class="body">
            <table class="table table-bordered mb-0">
              <thead class="text-center">
                <tr>
                  <th scope="col" width="60">#</th>
                  <th scope="col">Nama Instansi</th>
                  <th scope="col" width="200">Alamat</th>
                  <th scope="col">No. Telp</th>
                  <th scope="col">Image</th>
                  <th scope="col">Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($settings as $setting)
                  <tr>
                    <td>{{ $setting->id }}</td>
                    <td>{{ $setting->name }}</td>
                    <td>{{ $setting->alamat }}</td>
                    <td>{{ $setting->telp }}</td>
                    <td>{{ asset('storage/galleries/' . $setting->images) }}</td>
                    <td>
                        <a href="{{ route('settings.edit', $setting->id) }}"
                           class="btn btn-sm btn-primary">Edit</a>
                        {!! Form::open(['route' => ['settings.destroy', $setting->id], 'method' => 'delete', 'style' => 'display:inline']) !!}
                        {!! Form::submit('Delete', ['class' => 'btn btn-sm btn-danger']) !!}
                        {!! Form::close() !!}
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>

    </div>
  </div>
@endsection
