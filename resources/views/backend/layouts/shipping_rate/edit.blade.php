@extends('backend.app')
@section('title', 'Edit Shipping Rate')
@section('content')
    <!--begin::Toolbar-->
    <div class="toolbar" id="kt_toolbar">
        <div class=" container-fluid  d-flex flex-stack flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex flex-column align-items-start justify-content-center flex-wrap me-2">
                <!--begin::Title-->
                <h1 class="text-dark fw-bold my-1 fs-2">
                    Dashboard <small class="text-muted fs-6 fw-normal ms-1"></small>
                </h1>
                <!--end::Title-->

                <!--begin::Breadcrumb-->
                <ul class="breadcrumb fw-semibold fs-base my-1">
                    <li class="breadcrumb-item text-muted">
                        <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary"> Home </a>
                    </li>

                    <li class="breadcrumb-item text-muted"> Edit Shipping Rate </li>

                </ul>
                <!--end::Breadcrumb-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--end::Toolbar-->

    <section>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-body">
                        <h1 class="mb-4">Edit Shipping Rate</h1>
                        <form action="{{ route('admin.shipping_rate.update',$data->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                 <div class="mt-4 col-lg-4">
                                    <label for="load_country_id" class="form-label">Load Country</label>
                                    <select name="load_country_id" id="load_country_id" class="form-control @error('load_country_id') is-invalid @enderror">

                                        <option value="">Select country</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->id }}" {{ old('load_country_id',$data->load_country_id) == $country->id ? 'selected' : ''}}>{{ $country->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('load_country_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="mt-4 col-lg-4">
                                    <label for="unload_country_id" class="form-label ">Unload Country</label>
                                    <select name="unload_country_id" id="unload_country_id" class="form-control @error('unload_country_id',$data->unload_country_id) is-invalid @enderror">
                                        <option value="">Select country</option>

                                        @foreach ($countries as $country)
                                            <option value="{{ $country->id }}" {{ old('unload_country_id',$data->unload_country_id) == $country->id ? 'selected' : ''}}>{{ $country->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('unload_country_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mt-4 col-lg-4">
                                    <label for="shipping_area_name" class="form-label">Shipping Area</label>
                                    <input type="text" class="form-control @error('shipping_area_name') is-invalid @enderror" placeholder="Shipping area name" name="shipping_area_name" value="{{ old('shipping_area_name',$data->shipping_area_name) }}">
                                    @error('shipping_area_name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mt-4 col-lg-4">
                                    <label for="load_postal_code" class="form-label">Load Postal Code</label>
                                    <input type="text" class="form-control @error('load_postal_code') is-invalid @enderror" placeholder="Enter load area postal code" name="load_postal_code" value="{{ old('load_postal_code',$data->load_postal_code) }}">
                                    @error('load_postal_code')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mt-4 col-lg-4">
                                    <label for="unload_postal_code" class="form-label">Unload Postal Code</label>
                                    <input type="text" class="form-control @error('unload_postal_code') is-invalid @enderror" placeholder="Enter Unload area postal code" name="unload_postal_code" value="{{ old('unload_postal_code',$data->unload_postal_code) }}">
                                    @error('unload_postal_code')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mt-4 col-lg-4">
                                    <label for="max_weight_ton" class="form-label">Max Weight (Ton)</label>
                                    <input type="text" class="form-control @error('max_weight_ton') is-invalid @enderror" placeholder="Enter Max weight in Ton" name="max_weight_ton" value="{{ old('max_weight_ton',$data->max_weight_ton) }}">
                                    @error('max_weight_ton')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mt-4 col-lg-4">
                                    <label for="ldm" class="form-label">LDM (Ton)</label>
                                    <input type="text" class="form-control @error('ldm') is-invalid @enderror" placeholder="Enter LDM in Ton" name="ldm" value="{{ old('ldm',$data->ldm) }}">
                                    @error('ldm')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mt-4 col-lg-4">
                                    <label for="estimated_time" class="form-label">Estimated Time</label>
                                    <input type="text" class="form-control @error('estimated_time') is-invalid @enderror" placeholder="Enter estimated time in hour" name="estimated_time" value="{{ old('estimated_time',$data->estimated_time) }}">
                                    @error('estimated_time')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mt-4 col-lg-4">
                                    <label for="price_eur" class="form-label">Price</label>
                                    <input type="text" class="form-control @error('price_eur') is-invalid @enderror" placeholder="Enter Price in Euro" name="price_eur" value="{{ old('price_eur',$data->price_eur) }}">
                                    @error('price_eur')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="mt-4">
                                <input type="submit" class="btn btn-primary btn-lg" value="Submit">
                                <a href="{{ route('admin.shipping_rate.index') }}" class="btn btn-danger btn-lg">Back</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@push('script')
    <script>
        ClassicEditor
            .create(document.querySelector('#description'))
            .catch(error => {
                console.error(error);
            });

    </script>
@endpush
