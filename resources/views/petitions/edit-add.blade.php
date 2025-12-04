@extends('layouts.public')
@section('content')
    <section class="py-5">
        <div class="container">
            @if(session('error'))
                <div class="alert alert-danger">{{session('error')}}</div>
            @endif
                <h1 class="fw-bold mb-4">Crear una nueva petición</h1>
                <form action="{{route("petition.store")}}" method="post" class="d-flex flex-column p-md-5 mt-4" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Título</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    {{-- DESTINATARIO --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Dirigido a</label>
                        <input type="text" name="destinatary" class="form-control" required>
                    </div>

                    {{-- DESCRIPCIÓN --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Descripción</label>
                        <textarea name="description" rows="5" class="form-control" required></textarea>
                    </div>
                    <div class="mb-3 ">
                        <label for="exampleFormControlInput1" class="form-label">Categoria de la peticion </label>
                        <select name="category" class="form-control" required>
                            <option value="">-- Selecciona una categoría --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <div class="mt-4">
                            <h4 class="fw-bold fs-3 mt-2">Añade una imagen (opcional)</h4>
                            <p class="fs-5">Las peticiones con imágenes consiguen hasta seis veces más firmas.</p>
                        </div>
                        <div class="mb-3">

                            <input class="form-control" type="file" name="file" id="formFile">
                            <label for="formFile" class="form-label mt-1">Las imágenes de 1200 x 675 pixeles como mínimo se
                                verán
                                bien en cualquier tipo de pantalla</label>
                        </div>
                        <button type="submit" class="btn btn-danger btn-lg fw-bold">
                            Crear petición
                        </button>
                    </div>
                </form>
        </div>

    </section>



@endsection
