@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">Telepacs /</span> Users Form</h4>
    <div id="user-form">
        <!-- Add Product -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">
            <div class="d-flex flex-column justify-content-center">
                <h4 class="mb-1 mt-3">Edit an User</h4>
                {{-- <p>Orders placed across your store</p> --}}
            </div>
            <div class="d-flex align-content-center flex-wrap gap-3">
                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Back</a>
                <button type="button" id="btn-save" class="btn btn-primary">Save</button>
            </div>
        </div>

        <div class="row">
            <!-- First column-->
            <div class="col-12 col-lg-12">
                <!-- Product Information -->
                <div class="card mb-4">
                    {{-- <div class="card-header">
                        <h5 class="card-tile mb-0">Product information</h5>
                    </div> --}}
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-sm-9">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" class="form-control" id="name" placeholder="Input account name" value="{{ $user->name }}"
                                        name="name" aria-label="Name" />
                                    <label for="name">Name</label>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" class="form-control" id="email" placeholder="Input account email" value="{{ $user->email }}"
                                        name="email" aria-label="Email" />
                                    <label for="email">Email</label>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-sm-5">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" class="form-control" id="nik" placeholder="Input identity number" value="{{ $user->nik }}"
                                        name="nik" aria-label="Nik" />
                                    <label for="nik">NIK</label>
                                </div>
                            </div>
                            <div class="col-sm-5">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" class="form-control" id="phone" placeholder="Input account phone" value="{{ $user->phone }}"
                                        name="phone" aria-label="Phone" />
                                    <label for="phone">Phone</label>
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" class="form-control date-picker" id="birth_date"
                                        placeholder="Input account birth date" value="{{ $user->patient?->birth_date }}" name="birth_date" aria-label="Birth Date" />
                                    <label for="birth-date">Birth Date</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Product Information -->
            </div>
            <!-- /Second column -->
        </div>
    </div>
@endsection