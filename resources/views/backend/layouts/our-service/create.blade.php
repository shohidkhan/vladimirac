@extends('backend.app')
@section('title', 'Our Service')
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

                    <li class="breadcrumb-item text-muted"> Create Our Service </li>

                </ul>
                <!--end::Breadcrumb-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--end::Toolbar-->

    <section>
        <div class="container-fluid">
            <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-7">
                        <div class="card card-body">
                            <h1 class="mb-4">Add Service</h1>

                            <div class="mt-4">
                                <label for="title" class="form-label">Title</label>
                                <input type="text" name="title" id="title"
                                    class="form-control @error('title') is-invalid @enderror" placeholder="Enter title"
                                    value="{{ old('title') }}">
                                @error('title')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="mt-4">
                                <label for="address" class="form-label">Address</label>
                                <textarea name="address" id="address" class="form-control @error('address') is-invalid @enderror"
                                    placeholder="Enter address" value="{{ old('address') }}" rows="3"></textarea>
                                @error('address')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mt-4">
                                        <label for="annual_meter" class="form-label">Annual Meter</label>
                                        <input type="text" name="annual_meter" id="annual_meter"
                                            class="form-control @error('annual_meter') is-invalid @enderror" placeholder="Enter Annual Meter"
                                            value="{{ old('annual_meter') }}">
                                        @error('annual_meter')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mt-4">
                                        <label for="annual_tons" class="form-label">Annual Tons</label>
                                        <input type="text" name="annual_tons" id="annual_tons"
                                            class="form-control @error('annual_tons') is-invalid @enderror" placeholder="Enter Annual Tons"
                                            value="{{ old('annual_tons') }}">
                                        @error('annual_tons')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mt-4">
                                        <label for="annual_shipment" class="form-label">Annual Shipment</label>
                                        <input type="text" name="annual_shipment" id="annual_shipment"
                                            class="form-control @error('annual_shipment') is-invalid @enderror" placeholder="Enter Annual Shipment"
                                            value="{{ old('annual_shipment') }}">
                                        @error('annual_shipment')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mt-4">
                                        <label for="per_year_client" class="form-label">Per Year Client</label>
                                        <input type="text" name="per_year_client" id="per_year_client"
                                            class="form-control @error('per_year_client') is-invalid @enderror" placeholder="Enter Per Year Client"
                                            value="{{ old('per_year_client') }}">
                                        @error('per_year_client')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4">
                                <label for="description" class="form-label">Description</label>
                                <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror"
                                    placeholder="Enter description" value="{{ old('description') }}" rows="7"></textarea>
                                @error('description')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="mt-4">
                                <label for="image" class="form-label">Icon</label>
                                <input type="file" name="image" id="image"
                                    class="form-control @error('image') is-invalid @enderror">
                                @error('image')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="mt-4">
                                <input type="submit" class="btn btn-primary btn-lg" value="Submit">
                                <a href="{{ route('admin.faqs.index') }}" class="btn btn-danger btn-lg">Back</a>
                            </div>

                        </div>
                    </div>
                    <div class="col-md-5">
                         <div class="card card-body">
                            <h1 class="mb-4">Add Service Feature 
                                <button type="button" class="btn btn-primary btn-sm float-end">Add Feature</button>
                            </h1>
                            <div class="card card-body">
                                
                            </div>

                         </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection
