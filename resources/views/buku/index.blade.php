@extends('layouts.app')

@section('title', 'Daftar Buku')
@section('page-title', 'MyDigitalLibrary')

@section('content')

<div class="row">

    @foreach($buku as $item)

    <div class="col-md-3 mb-4">

        <div class="card h-100 shadow-sm">

            @if($item->sampul)
            <img 
                src="{{ asset('storage/sampul/'.$item->sampul) }}"
                class="card-img-top"
                style="height:250px; object-fit:cover;"
            >
            @endif

            <div class="card-body">

                <h5 class="card-title">{{ $item->judul }}</h5>

                <p class="card-text">
                    Penulis: {{ $item->penulis }}
                </p>

                <span class="badge bg-info">
                    {{ $item->kategori }}
                </span>

                <br><br>

                <a 
                    href="{{ route('buku.show',$item->id) }}"
                    class="btn btn-primary btn-sm"
                >
                    Detail
                </a>

            </div>

        </div>

    </div>

    @endforeach

</div>


<!-- Pagination -->
<div class="mt-4 d-flex justify-content-center">

    {{ $buku->links('pagination::bootstrap-5') }}

</div>

@endsection