@extends('web.layouts.base')
@section('content')
    <div class="container-fluid py-3 px-5">

        <div class="card shadow-sm">
            <h3 class="mb-4 text-center"> Application Form</h3>

            <!-- Step Indicators -->
            <div class="step-indicator" id="stepIndicator">
                <div class="active" data-step="0">1.User Registration</div>
                <div data-step="1">2.Creare a User</div>
               
            </div>

            <form id="registrationForm">
                <!-- Step 1 -->
                <div class="form-step active">
                    <h5>Step 1:User Registration</h5>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Full Name</label>
                            <input type="text" class="form-control" name="fullName" required>
                        </div>
                        <div class="col-md-6">
                            <label>Address</label>
                            <input type="text" class="form-control" name="address" >
                        </div>
                    </div>
                    <div class="row mb-3">

                        <div class="col-md-6">
                            <label>Registration No</label>
                            <input type="text" class="form-control" name="registration_no" >
                        </div>

                        <div class="col-md-6">
                            <label>VAT/PAN no</label>
                            <input type="text" class="form-control" name="pan_vat_no" >
                        </div>
                    </div>
                    <div class="row mb-3">

                        <div class="col-md-6">
                            <label>Contact No</label>
                            <input type="text" class="form-control" name="contact_no" >
                        </div>

                        <div class="col-md-6">
                            <label>Email</label>
                            <input type="text" class="form-control" name="email" >
                        </div>
                    </div>

                    <h5>Authorized Person</h5>
                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Full Name</label>
                            <input type="text" class="form-control" name="authorize_name" >
                        </div>
                        <div class="col-md-6">
                            <label>Address</label>
                            <input type="text" class="form-control" name="authorize_address" >
                        </div>
                    </div>

                    <div class="row mb-3">

                        <div class="col-md-6">
                            <label>Citizenship No Or NID</label>
                            <input type="text" class="form-control" name="authorize_citizenship_no" >
                        </div>

                        <div class="col-md-6">
                            <label>Phone No</label>
                            <input type="text" class="form-control" name="authorize_phone_no" >
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="button" class="btn btn-primary next-step">Next</button>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="form-step">
                    <h5>Step 2: Creare a User</h5>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Email</label>
                            <input type="email" class="form-control" name="email" >
                        </div>
            
                    </div>
                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary prev-step">Previous</button>
                        <button type="submit" class="btn btn-success">Submit</button>
                    </div>
                </div>
 
            </form>
        </div>
    </div>
@endsection
